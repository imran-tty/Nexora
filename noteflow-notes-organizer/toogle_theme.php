<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure dark_mode column exists in SQLite (safe for existing databases)
$cols = $pdo->query("PRAGMA table_info(users)")->fetchAll(PDO::FETCH_ASSOC);
$hasDarkCol = false;
foreach ($cols as $col) {
    if ($col['name'] === 'dark_mode') {
        $hasDarkCol = true;
        break;
    }
}
if (!$hasDarkCol) {
    $pdo->exec("ALTER TABLE users ADD COLUMN dark_mode INTEGER DEFAULT 0");
}

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$userId = (int)$_SESSION['user_id'];
$current = !empty($_SESSION['dark_mode']) ? 1 : 0;
$newMode = $current === 1 ? 0 : 1;

$stmt = $pdo->prepare('UPDATE users SET dark_mode = ? WHERE id = ?');
$stmt->execute([$newMode, $userId]);

$_SESSION['dark_mode'] = $newMode;

echo json_encode(['success' => true, 'dark_mode' => $newMode]);
exit();
