<?php
// mysql_db.php - PDO helper for MySQL (XAMPP)
function get_mysql_db(){
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $cfg = require __DIR__ . '/mysql_config.php';
    $dsn = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $cfg['host'], $cfg['port']);
    try {
        $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        throw new RuntimeException('MySQL connection failed: ' . $e->getMessage());
    }
}
