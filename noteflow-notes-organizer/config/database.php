<?php
// config/database.php: Connects to SQLite automatically (no XAMPP MySQL needed)
$dbFolder = __DIR__ . '/../database';
if (!is_dir($dbFolder)) {
    mkdir($dbFolder, 0777, true);
}

$dbPath = $dbFolder . '/notes_app.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    $schemaSql = file_get_contents(__DIR__ . '/../sql/schema.sql');
    $pdo->exec($schemaSql);
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
?>
