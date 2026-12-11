<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullName === '' || $email === '' || strlen($password) < 6) {
        $error = 'Please enter your name, a valid email, and a password of at least 6 characters.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'An account with that email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
            $insert->execute([$fullName, $email, $hash]);

            $userId = $pdo->lastInsertId();

            $starterSub = $pdo->prepare('INSERT INTO subjects (user_id, name, course_code) VALUES (?, ?, ?)');
            $starterSub->execute([$userId, 'General Study', 'GEN-101']);

            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $fullName;
            header('Location: dashboard.php');
            exit();
        }
    }
}

require_once 'includes/header.php';
?>

<div class="card" style="max-width: 460px; margin: 0 auto;">
  <h2 style="margin-bottom: 8px;">Create an Account</h2>
  <p style="color: var(--color-muted); margin-bottom: 20px;">Start organizing your class notes today.</p>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="signup.php" class="needs-validation" novalidate>
    <div class="form-group">
      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" class="form-control" placeholder="e.g. Ayesha Rahman" required>
    </div>
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="student@university.edu" required>
    </div>
    <div class="form-group">
      <label for="password">Password (min 6 characters)</label>
      <input type="password" id="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width: 100%;">Sign Up</button>
  </form>

  <p style="margin-top: 16px; text-align: center; font-size: 14px;">
    Already have an account? <a href="login.php">Log in here</a>
  </p>
</div>

<?php require_once 'includes/footer.php'; ?>
