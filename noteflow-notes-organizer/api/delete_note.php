<?php
// api/delete_note.php: JSON endpoint for deleting a note via Fetch (Ajax) without reloading
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/upload_helper.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized. Please log in.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$noteId = (int)($input['note_id'] ?? $_POST['note_id'] ?? 0);
$userId = (int)$_SESSION['user_id'];

if ($noteId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid note ID.']);
    exit();
}

try {
    // Permission check: verify the note belongs to the logged-in user before deleting
    $checkStmt = $pdo->prepare('SELECT id, attachment_path FROM notes WHERE id = ? AND user_id = ?');
    $checkStmt->execute([$noteId, $userId]);
    $note = $checkStmt->fetch();

    if (!$note) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Permission denied or note not found.']);
        exit();
    }

    // Delete physical attachment file if present
    if (!empty($note['attachment_path'])) {
        deleteNoteAttachmentFile($note['attachment_path']);
    }

    $delStmt = $pdo->prepare('DELETE FROM notes WHERE id = ? AND user_id = ?');
    $delStmt->execute([$noteId, $userId]);

    echo json_encode(['success' => true, 'deleted_id' => $noteId]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Something went wrong while deleting the note. Please try again.']);
}
exit();
