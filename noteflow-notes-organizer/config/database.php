<?php
// config/database.php: SQLite PDO connection with friendly error handling

$dbDir = dirname(__DIR__) . '/database';
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0755, true);
}

$dbPath = $dbDir . '/notes_app.sqlite';
$schemaPath = dirname(__DIR__) . '/sql/schema.sql';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    if (file_exists($schemaPath)) {
        $schemaSql = file_get_contents($schemaPath);
        $pdo->exec($schemaSql);
    }
} catch (PDOException $e) {
    // Friendly error message instead of exposing raw database paths or stack traces
    http_response_code(500);
    die('<div style="font-family: sans-serif; max-width: 500px; margin: 60px auto; padding: 20px; border: 1px solid #FCA5A5; background: #FEE2E2; color: #991B1B; border-radius: 8px;">
            <h3>Something went wrong</h3>
            <p>We could not connect to the database right now. Please try again in a moment.</p>
         </div>');
}
