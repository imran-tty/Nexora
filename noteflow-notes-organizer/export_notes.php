<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$selectedSubject = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$search = trim($_GET['search'] ?? '');

$sql = 'SELECT subjects.name AS subject_name, subjects.course_code, notes.title, notes.tag, notes.content, notes.updated_at
        FROM notes
        JOIN subjects ON notes.subject_id = subjects.id
        WHERE notes.user_id = ?';
$params = [$userId];

if ($selectedSubject > 0) {
    $sql .= ' AND notes.subject_id = ?';
    $params[] = $selectedSubject;
}

if ($search !== '') {
    $sql .= ' AND (notes.title LIKE ? OR notes.content LIKE ? OR notes.tag LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql .= ' ORDER BY notes.updated_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = 'noteflow_notes_' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// CSV Column Headers
fputcsv($output, ['Subject', 'Course Code', 'Note Title', 'Tag', 'Content', 'Last Updated']);

// CSV Data Rows
foreach ($notes as $row) {
    fputcsv($output, [
        $row['subject_name'],
        $row['course_code'],
        $row['title'],
        $row['tag'],
        $row['content'],
        $row['updated_at']
    ]);
}

fclose($output);
exit();
