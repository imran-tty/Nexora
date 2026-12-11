<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$noteId = (int)($_GET['id'] ?? $_POST['note_id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ? AND user_id = ?');
$stmt->execute([$noteId, $userId]);
$note = $stmt->fetch();

if (!$note) {
    header('Location: 404.php');
    exit();
}

$subStmt = $pdo->prepare('SELECT * FROM subjects WHERE user_id = ? ORDER BY name ASC');
$subStmt->execute([$userId]);
$subjects = $subStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectId = (int)($_POST['subject_id'] ?? $note['subject_id']);
    $title = trim($_POST['title'] ?? '');
    $tag = trim($_POST['tag'] ?? 'Lecture');
    $content = trim($_POST['content'] ?? '');

    if ($title !== '' && $content !== '') {
        $update = $pdo->prepare('UPDATE notes SET subject_id = ?, title = ?, tag = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ?');
        $update->execute([$subjectId, $title, $tag, $content, $noteId, $userId]);
        header('Location: dashboard.php?msg=Note+updated');
        exit();
    }
}

require_once 'includes/header.php';
?>

<div class="card" style="max-width: 640px; margin: 0 auto;">
  <h2 style="margin-bottom: 16px;">Edit Class Note</h2>
  <form method="POST" action="edit_note.php" class="needs-validation" novalidate>
    <input type="hidden" name="note_id" value="<?= $note['id'] ?>">
    <div class="grid-2">
      <div class="form-group">
        <label for="subject_id">Subject</label>
        <select id="subject_id" name="subject_id" class="form-control">
          <?php foreach ($subjects as $sub): ?>
            <option value="<?= $sub['id'] ?>" <?= $sub['id'] == $note['subject_id'] ? 'selected' : '' ?>>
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
      <label for="content">Content</label>
      <textarea id="content" name="content" rows="6" class="form-control" required><?= htmlspecialchars($note['content']) ?></textarea>
    </div>
    <div style="display: flex; gap: 10px;">
      <button type="submit" class="btn btn-primary">Save Changes</button>
      <a href="dashboard.php" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
