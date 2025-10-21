<?php
// create_db.php - run once to create the SQLite DB and sample data
require_once __DIR__ . '/db.php';

try {
    $cfg = require __DIR__ . '/config.php';
    $dbpath = $cfg['db_path'];
    $db = get_db();

    $db->exec("CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        first_name TEXT NOT NULL,
        last_name TEXT NOT NULL,
        grade TEXT,
        parent_email TEXT
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS attendance (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id INTEGER NOT NULL,
        date TEXT NOT NULL,
        status TEXT NOT NULL CHECK(status IN ('present','absent')),
        FOREIGN KEY(student_id) REFERENCES students(id)
    )");

    // Insert sample student
    $stmt = $db->prepare('SELECT COUNT(*) as c FROM students');
    $stmt->execute();
    $c = $stmt->fetchColumn();
    if ($c == 0) {
        $ins = $db->prepare('INSERT INTO students (first_name, last_name, grade, parent_email) VALUES (?, ?, ?, ?)');
        $ins->execute(['Alice', 'Anderson', '1A', 'parent.alice@example.com']);
        $ins->execute(['Bob', 'Baker', '2B', 'parent.bob@example.com']);
        echo "Sample students inserted.<br>\n";
    } else {
        echo "Students already exist.<br>\n";
    }

    $real = realpath($dbpath) ?: $dbpath;
    echo "Database ready: " . htmlspecialchars($real) . "<br>\n";
} catch (Exception $e) {
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>\n";
    echo "Check folder permissions and that PHP can write to the project folder.";
}
