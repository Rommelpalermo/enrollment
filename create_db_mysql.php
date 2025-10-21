<?php
// create_db_mysql.php - one-shot script to create MySQL DB and tables on XAMPP
require_once __DIR__ . '/mysql_db.php';
$cfg = require __DIR__ . '/mysql_config.php';

try {
    $pdo = get_mysql_db();
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . preg_replace('/[^a-z0-9_]/i','', $cfg['db']) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . $cfg['db'] . "`");

    // Create tables
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  grade VARCHAR(20),
  parent_email VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
SQL
    );

    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  date DATE NOT NULL,
  status ENUM('present','absent') NOT NULL,
  FOREIGN KEY (student_id) REFERENCES students(id)
);
SQL
    );

    // Insert sample students if none
    $stmt = $pdo->query('SELECT COUNT(*) as c FROM students');
    $c = $stmt->fetchColumn();
    if ($c == 0) {
        $ins = $pdo->prepare('INSERT INTO students (first_name,last_name,grade,parent_email) VALUES (?,?,?,?)');
        $ins->execute(['Alice','Anderson','1A','parent.alice@example.com']);
        $ins->execute(['Bob','Baker','2B','parent.bob@example.com']);
        echo "Inserted sample students.<br>\n";
    } else {
        echo "Students already exist.<br>\n";
    }

    echo "MySQL database '" . htmlspecialchars($cfg['db']) . "' is ready.<br>\n";
} catch (Exception $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
