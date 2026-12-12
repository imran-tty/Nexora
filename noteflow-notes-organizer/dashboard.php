<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/upload_helper.php';
requireLogin();
ensureNotesAttachmentColumn($pdo);

$userId = $_SESSION['user_id'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_subject') {
        $subName = trim($_POST['subject_name'] ?? '');
        $code = trim($_POST['course_code'] ?? '');
        if ($subName !== '') {
            $stmt = $pdo->prepare('INSERT INTO subjects (user_id, name, course_code) VALUES (?, ?, ?)');
            $stmt->execute([$userId, $subName, $code]);
            $message = 'Subject added!';
        }
    }

    if ($_POST['action'] === 'add_note') {
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $tag = trim($_POST['tag'] ?? 'Lecture');
        $content = trim($_POST['content'] ?? '');

        $uploadResult = handleNoteFileUpload($_FILES['attachment'] ?? [], $userId);
        if ($uploadResult['error'] !== null) {
            $error = $uploadResult['error'];
        } elseif ($subjectId > 0 && $title !== '' && $content !== '') {
            $stmt = $pdo->prepare('INSERT INTO notes (user_id, subject_id, title, tag, content, attachment_path) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $subjectId, $title, $tag, $content, $uploadResult['path']]);
            $message = 'Note saved successfully!';
        }
    }
}

// Fallback non-JS delete support
if (isset($_GET['delete_note'])) {
    $noteId = (int)$_GET['delete_note'];
    $fileStmt = $pdo->prepare('SELECT attachment_path FROM notes WHERE id = ? AND user_id = ?');
    $fileStmt->execute([$noteId, $userId]);
    $row = $fileStmt->fetch();
    if ($row) {
        deleteNoteAttachmentFile($row['attachment_path']);
    }

    $stmt = $pdo->prepare('DELETE FROM notes WHERE id = ? AND user_id = ?');
    $stmt->execute([$noteId, $userId]);
    header('Location: dashboard.php?msg=Note+deleted');
    exit();
}

if (isset($_GET['delete_subject'])) {
    $subId = (int)$_GET['delete_subject'];
    $filesStmt = $pdo->prepare('SELECT attachment_path FROM notes WHERE subject_id = ? AND user_id = ?');
    $filesStmt->execute([$subId, $userId]);
    foreach ($filesStmt->fetchAll() as $row) {
        deleteNoteAttachmentFile($row['attachment_path']);
    }

    $stmt = $pdo->prepare('DELETE FROM subjects WHERE id = ? AND user_id = ?');
    $stmt->execute([$subId, $userId]);
    header('Location: dashboard.php?msg=Subject+deleted');
    exit();
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}

$subStmt = $pdo->prepare('SELECT * FROM subjects WHERE user_id = ? ORDER BY name ASC');
$subStmt->execute([$userId]);
$subjects = $subStmt->fetchAll();

$selectedSubject = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$search = trim($_GET['search'] ?? '');

// Build WHERE filter for both total count and paginated query
$whereSql = ' WHERE notes.user_id = ?';
$params = [$userId];

if ($selectedSubject > 0) {
    $whereSql .= ' AND notes.subject_id = ?';
    $params[] = $selectedSubject;
}

if ($search !== '') {
    $whereSql .= ' AND (notes.title LIKE ? OR notes.content LIKE ? OR notes.tag LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

// Pagination setup (6 notes per page)
$perPage = 6;
$page = max(1, (int)($_GET['page'] ?? 1));

$countSql = 'SELECT COUNT(*) FROM notes JOIN subjects ON notes.subject_id = subjects.id' . $whereSql;
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalNotes = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalNotes / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$sql = 'SELECT notes.*, subjects.name AS subject_name, subjects.course_code 
        FROM notes 
        JOIN subjects ON notes.subject_id = subjects.id'
        . $whereSql .
        ' ORDER BY notes.updated_at DESC LIMIT ' . $perPage . ' OFFSET ' . $offset;

$noteStmt = $pdo->prepare($sql);
$noteStmt->execute($params);
$notes = $noteStmt->fetchAll();

require_once 'includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
  <div>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
    <p style="color: var(--color-muted);">Manage your courses and study notes below.</p>
  </div>
  <form method="GET" action="dashboard.php" style="display: flex; gap: 8px;">
    <?php if ($selectedSubject > 0): ?>
      <input type="hidden" name="subject_id" value="<?= $selectedSubject ?>">
    <?php endif; ?>
    <input type="text" name="search" class="form-control" placeholder="Search notes or tags..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary">Search</button>
    <?php if ($search || $selectedSubject): ?>
      <a href="dashboard.php" class="btn btn-outline">Reset</a>
    <?php endif; ?>
  </form>
</div>

<?php if ($message): ?>
  <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Live Ajax status banner -->
<div id="ajaxStatusBanner" class="alert alert-success" style="display: none;"></div>

<div class="dashboard-layout">
  <aside class="card">
    <h3 style="margin-bottom: 12px;">My Subjects</h3>
    <ul style="list-style: none; padding-left: 0; margin-bottom: 20px;">
      <li style="margin-bottom: 8px;">
        <a href="dashboard.php" style="font-weight: <?= $selectedSubject === 0 ? '700' : '400' ?>;">
          All Subjects (<?= $totalNotes ?>)
        </a>
      </li>
      <?php foreach ($subjects as $sub): ?>
        <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid var(--color-border);">
          <a href="dashboard.php?subject_id=<?= $sub['id'] ?>" style="font-weight: <?= $selectedSubject === (int)$sub['id'] ? '700' : '400' ?>;">
            <?= htmlspecialchars($sub['name']) ?>
            <?php if ($sub['course_code']): ?>
              <small style="color: var(--color-muted);">(<?= htmlspecialchars($sub['course_code']) ?>)</small>
            <?php endif; ?>
          </a>
          <a href="dashboard.php?delete_subject=<?= $sub['id'] ?>" class="confirm-delete" style="color: var(--color-danger); font-size: 13px;" title="Delete Subject">&times;</a>
        </li>
      <?php endforeach; ?>
    </ul>

    <h4 style="margin-bottom: 10px; font-size: 14px;">+ Add New Subject</h4>
    <form method="POST" action="dashboard.php" class="needs-validation" novalidate>
      <input type="hidden" name="action" value="add_subject">
      <div class="form-group">
        <input type="text" name="subject_name" class="form-control" placeholder="Subject Name (e.g. Web Dev)" required>
      </div>
      <div class="form-group">
        <input type="text" name="course_code" class="form-control" placeholder="Course Code (e.g. CSE-301)">
      </div>
      <button type="submit" class="btn btn-accent" style="width: 100%;">Add Subject</button>
    </form>
  </aside>

  <div>
    <div class="card" style="margin-bottom: 24px;">
      <h3 style="margin-bottom: 14px;">Write a New Class Note</h3>
      <form method="POST" action="dashboard.php" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="action" value="add_note">
        <div class="grid-2">
          <div class="form-group">
            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id" class="form-control" required>
              <?php foreach ($subjects as $sub): ?>
                <option value="<?= $sub['id'] ?>"><?= htmlspecialchars($sub['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="tag">Topic Tag</label>
            <select id="tag" name="tag" class="form-control">
              <option value="Lecture">Lecture</option>
              <option value="Lab">Lab</option>
              <option value="Exam Prep">Exam Prep</option>
              <option value="Assignment">Assignment</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label for="title">Note Title</label>
          <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Week 4: PHP Sessions and PDO" required>
        </div>
        <div class="form-group">
          <label for="content">Note Content</label>
          <textarea id="content" name="content" rows="4" class="form-control" placeholder="Write your key takeaways here..." required></textarea>
        </div>
        <div class="form-group">
          <label for="attachment">Attach Study File <small style="color: var(--color-muted);">(Optional — PDF, DOC, DOCX, TXT, PNG, JPG up to 5 MB)</small></label>
          <input type="file" id="attachment" name="attachment" class="form-control note-file-input" accept=".pdf,.doc,.docx,.txt,.png,.jpg,.jpeg">
        </div>
        <button type="submit" class="btn btn-primary">Save Note</button>
      </form>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
      <h3>Saved Notes (<span id="totalNotesCount"><?= $totalNotes ?></span>)</h3>
      <?php if ($totalNotes > 0): ?>
        <a href="export_notes.php?subject_id=<?= $selectedSubject ?>&search=<?= urlencode($search) ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">
          &#11015; Export CSV
        </a>
      <?php endif; ?>
    </div>

    <?php if (empty($notes)): ?>
      <div class="card" style="text-align: center; color: var(--color-muted);">
        <p>No notes found yet. Use the form above to write your first note!</p>
      </div>
    <?php else: ?>
      <div class="grid-2" id="notesGrid">
        <?php foreach ($notes as $note): ?>
          <article class="card note-card" id="note-card-<?= $note['id'] ?>" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <span class="badge" style="background: #EEF2FF; color: #4F46E5;"><?= htmlspecialchars($note['subject_name']) ?></span>
                <span class="badge badge-accent" style="background: #ECFDF5; color: #059669;"><?= htmlspecialchars($note['tag']) ?></span>
              </div>
              <h4 style="margin-bottom: 8px;"><?= htmlspecialchars($note['title']) ?></h4>
              <p style="color: var(--color-muted); font-size: 14px; white-space: pre-line; margin-bottom: 12px;">
                <?= htmlspecialchars($note['content']) ?>
              </p>
              <?php if (!empty($note['attachment_path'])): ?>
                <div style="margin-bottom: 14px;">
                  <a href="<?= htmlspecialchars($note['attachment_path']) ?>" target="_blank" class="btn btn-outline" style="padding: 4px 10px; font-size: 12px;">
                    &#128206; View Attachment (<?= strtoupper(htmlspecialchars(pathinfo($note['attachment_path'], PATHINFO_EXTENSION))) ?>)
                  </a>
                </div>
              <?php endif; ?>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--color-border); padding-top: 12px;">
              <small style="color: var(--color-muted);">Updated: <?= htmlspecialchars($note['updated_at']) ?></small>
              <div style="display: flex; gap: 8px; align-items: center;">
                <a href="edit_note.php?id=<?= $note['id'] ?>" class="btn btn-outline" style="padding: 5px 10px; font-size: 13px;">Edit</a>
                <button type="button"
                        class="btn btn-danger ajax-delete-note"
                        data-note-id="<?= $note['id'] ?>"
                        style="padding: 5px 10px; font-size: 13px;">
                  Delete
                </button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Pagination Controls -->
      <?php if ($totalPages > 1): ?>
        <nav aria-label="Notes pagination" style="margin-top: 24px; display: flex; justify-content: center; align-items: center; gap: 8px; flex-wrap: wrap;">
          <?php
            $baseQuery = 'dashboard.php?subject_id=' . $selectedSubject . '&search=' . urlencode($search);
          ?>
          <?php if ($page > 1): ?>
            <a href="<?= $baseQuery ?>&page=<?= $page - 1 ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">&laquo; Previous</a>
          <?php endif; ?>

          <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a href="<?= $baseQuery ?>&page=<?= $p ?>"
               class="btn <?= $p === $page ? 'btn-primary' : 'btn-outline' ?>"
               style="padding: 6px 12px; font-size: 13px;">
              <?= $p ?>
            </a>
          <?php endfor; ?>

          <?php if ($page < $totalPages): ?>
            <a href="<?= $baseQuery ?>&page=<?= $page + 1 ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">Next &raquo;</a>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
