<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPass = $_POST['current_password'] ?? '';
    $newPass = $_POST['new_password'] ?? '';

    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($currentPass, $user['password_hash'])) {
        $error = 'Your current password is incorrect.';
    } elseif (strlen($newPass) < 6) {
        $error = 'New password must be at least 6 characters.';
    } else {
        $newHash = password_hash($newPass, PASSWORD_DEFAULT);
        $update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $update->execute([$newHash, $userId]);
        $message = 'Password updated successfully!';
    }
}

require_once 'includes/header.php';
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
  <h2 style="margin-bottom: 8px;">Account Settings</h2>
  <p style="color: var(--color-muted); margin-bottom: 20px;">Change your account password below.</p>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST" action="settings.php" class="needs-validation" novalidate>
    <div class="form-group">
      <label for="current_password">Current Password</label>
      <input type="password" id="current_password" name="current_password" class="form-control" required>
    </div>
    <div class="form-group">
      <label for="new_password">New Password (min 6 characters)</label>
      <input type="password" id="new_password" name="new_password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Change Password</button>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
