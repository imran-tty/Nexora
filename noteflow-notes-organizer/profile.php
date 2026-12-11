<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if ($fullName !== '') {
        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, bio = ? WHERE id = ?');
        $stmt->execute([$fullName, $bio, $userId]);
        $_SESSION['user_name'] = $fullName;
        $success = 'Profile updated successfully!';
    }
}

$stmt = $pdo->prepare('SELECT full_name, email, bio, created_at FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

require_once 'includes/header.php';
?>

<div class="card" style="max-width: 560px; margin: 0 auto;">
  <h2 style="margin-bottom: 6px;">My Student Profile</h2>
  <p style="color: var(--color-muted); margin-bottom: 20px;">Member since <?= htmlspecialchars($user['created_at']) ?></p>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST" action="profile.php" class="needs-validation" novalidate>
    <div class="form-group">
      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
    </div>
    <div class="form-group">
      <label for="email">Email Address (Read-Only)</label>
      <input type="email" id="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
    </div>
    <div class="form-group">
      <label for="bio">Major / Study Goals</label>
      <textarea id="bio" name="bio" rows="3" class="form-control" placeholder="e.g. Computer Science Junior focusing on Web Development"><?= htmlspecialchars($user['bio']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update Profile</button>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
