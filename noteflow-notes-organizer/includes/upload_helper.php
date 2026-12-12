<?php
/**
 * Ensures the notes table has the attachment_path column (safe for existing SQLite DBs).
 */
function ensureNotesAttachmentColumn(PDO $pdo): void {
    $cols = $pdo->query("PRAGMA table_info(notes)")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $col) {
        if ($col['name'] === 'attachment_path') {
            return;
        }
    }
    $pdo->exec("ALTER TABLE notes ADD COLUMN attachment_path VARCHAR(255) DEFAULT NULL");
}

/**
 * Validates and uploads a note attachment with strict extension, MIME type, and 5 MB size checks.
 * Returns ['path' => ?string, 'error' => ?string].
 */
function handleNoteFileUpload(array $fileInput, int $userId): array {
    if (!isset($fileInput['error']) || $fileInput['error'] === UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }

    if ($fileInput['error'] !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'File upload failed (error code ' . $fileInput['error'] . ').'];
    }

    $maxBytes = 5 * 1024 * 1024; // 5 MB
    if ($fileInput['size'] > $maxBytes) {
        return ['path' => null, 'error' => 'File exceeds the 5 MB maximum size limit.'];
    }

    $allowedMimeMap = [
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'txt'  => ['text/plain'],
        'png'  => ['image/png'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
    ];

    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $detectedMime = finfo_file($finfo, $fileInput['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowedMimeMap[$ext]) || !in_array($detectedMime, $allowedMimeMap[$ext], true)) {
        return [
            'path'  => null,
            'error' => 'Invalid file type. Only PDF, DOC, DOCX, TXT, PNG, and JPG files are allowed.'
        ];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/notes/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safeName = 'note_' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $targetPath = $uploadDir . $safeName;

    if (!move_uploaded_file($fileInput['tmp_name'], $targetPath)) {
        return ['path' => null, 'error' => 'Server error: could not save uploaded file.'];
    }

    return ['path' => 'uploads/notes/' . $safeName, 'error' => null];
}

/**
 * Safely deletes a stored attachment file from disk if it exists.
 */
function deleteNoteAttachmentFile(?string $relativePath): void {
    if (empty($relativePath)) {
        return;
    }
    $fullPath = dirname(__DIR__) . '/' . ltrim($relativePath, '/');
    if (is_file($fullPath)) {
        unlink($fullPath);
    }
}
