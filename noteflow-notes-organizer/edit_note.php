<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/upload_helper.php';
requireLogin();
ensureNotesAttachmentColumn($pdo);

$userId = $_SESSION['user_id'];
$noteId = (int)($_GET['id'] ?? $_POST['note_id'] ?? 0);
$error = '';

$stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ? AND user_id = ?');
$stmt->execute([$noteId, $userId]);
$note = $stmt->fetch();

if (!$note) {
    header('Location: dashboard.php?msg=Note+not+found');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectId = (int)($_POST['subject_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $tag = trim($_POST['tag'] ?? 'Lecture');
    $content = trim($_POST['content'] ?? '');
    $removeAttachment = isset($_POST['remove_attachment']);
    $currentAttachment = $note['attachment_path'] ?? null;

    if ($removeAttachment && $currentAttachment) {
        deleteNoteAttachmentFile($currentAttachment);
        $currentAttachment = null;
    }

    $uploadResult = handleNoteFileUpload($_FILES['attachment'] ?? [], $userId);
    if ($uploadResult['error'] !== null) {
        $error = $uploadResult['error'];
    } elseif ($uploadResult['path'] !== null) {
        // Replace old file if a new one was uploaded
        if ($currentAttachment) {
            deleteNoteAttachmentFile($currentAttachment);
        }
        $currentAttachment = $uploadResult['path'];
    }

    if ($error === '' && $subjectId > 0 && $title !== '' && $content !== '') {
        $update = $pdo->prepare('UPDATE notes SET subject_id = ?, title = ?, tag = ?, content = ?, attachment_path = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ?');
        $update->execute([$subjectId, $title, $tag, $content, $currentAttachment, $noteId, $userId]);
        header('Location: dashboard.php?msg=Note+updated+successfully');
        exit();
    }
}

$subStmt = $pdo->prepare('SELECT * FROM subjects WHERE user_id = ? ORDER BY name ASC');
$subStmt->execute([$userId]);
$subjects = $subStmt->fetchAll();

require_once 'includes/header.php';
?>

<div style="max-width: 680px; margin: 0 auto;">
  <div class="card">
    <h2 style="margin-bottom: 16px;">Edit Class Note</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger" style="background-color: #FEE2E2; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="edit_note.php" enctype="multipart/form-data" class="needs-validation" novalidate>
      <input type="hidden" name="note_id" value="<?= $note['id'] ?>">

      <div class="grid-2">
        <div class="form-group">
          <label for="subject_id">Subject</label>
          <select id="subject_id" name="subject_id" class="form-control" required>
            <?php foreach ($subjects as $sub): ?>
              <option value="<?= $sub['id'] ?>" <?= (int)$sub['id'] === (int)$note['subject_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($sub['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="tag">Topic Tag</label>
          <select id="tag" name="tag" class="form-control">
            <?php foreach (['Lecture', 'Lab', 'Exam Prep', 'Assignment'] as $t): ?>
              <option value="<?= $t ?>" <?= $t === $note['tag'] ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="title">Note Title</label>
        <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($note['title']) ?>" required>
      </div>

      <div class="form-group">
        <label for="content">Note Content</label>
        <textarea id="content" name="content" rows="6" class="form-control" required><?= htmlspecialchars($note['content']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="attachment">Study Attachment <small style="color: var(--color-muted);">(PDF, DOC, DOCX, TXT, PNG, JPG up to 5 MB)</small></label>
        <?php if (!empty($note['attachment_path'])): ?>
          <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px; padding: 8px 12px; background: #F8FAFC; border: 1px solid var(--color-border); border-radius: 8px;">
            <a href="<?= htmlspecialchars($note['attachment_path']) ?>" target="_blank" style="font-size: 13px; font-weight: 600;">
              &#128206; Current Attachment (<?= strtoupper(htmlspecialchars(pathinfo($note['attachment_path'], PATHINFO_EXTENSION))) ?>)
            </a>
            <label style="margin: 0; font-size: 13px; color: var(--color-danger); cursor: pointer;">
              <input type="checkbox" name="remove_attachment" value="1"> Remove file
            </label>
          </div>
        <?php endif; ?>
        <input type="file" id="attachment" name="attachment" class="form-control note-file-input" accept=".pdf,.doc,.docx,.txt,.png,.jpg,.jpeg">
      </div>

      <div style="display: flex; gap: 10px;">
        <button type="submit" class="btn btn-primary">Update Note</button>
        <a href="dashboard.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
