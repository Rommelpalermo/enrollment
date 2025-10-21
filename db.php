<?php
// db.php - simple SQLite PDO helper (robust checks for Windows/XAMPP)
function get_db(){
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $cfg = require __DIR__ . '/config.php';
    $path = $cfg['db_path'];

    // Ensure directory exists
    $dir = dirname($path);
    if (!is_dir($dir)) {
        if (!@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException("Failed to create database directory: {$dir}");
        }
    }

    // Ensure file exists or can be created (SQLite will create on connection but this helps with permissions diagnostics)
    if (!file_exists($path)) {
        $fp = @fopen($path, 'c');
        if ($fp === false) {
            throw new RuntimeException("Cannot create database file at {$path}. Check folder permissions.");
        }
        fclose($fp);
    }

    $dsn = "sqlite:" . $path;
    try {
        $pdo = new PDO($dsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        // Re-throw as runtime exception with clearer message
        throw new RuntimeException('Failed to open SQLite database: ' . $e->getMessage());
    }
}
