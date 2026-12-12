<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$isDarkMode = false;

if ($isLoggedIn) {
    if (!isset($_SESSION['dark_mode']) && isset($pdo)) {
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

        $themeStmt = $pdo->prepare('SELECT dark_mode FROM users WHERE id = ?');
        $themeStmt->execute([$_SESSION['user_id']]);
        $row = $themeStmt->fetch();
        $_SESSION['dark_mode'] = (int)($row['dark_mode'] ?? 0);
    }
    $isDarkMode = !empty($_SESSION['dark_mode']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NoteFlow — Class Notes Organizer</title>
  <!-- Bootstrap 5 CSS for responsive grid & components -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom NoteFlow modular CSS -->
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="<?= $isDarkMode ? 'dark-mode' : '' ?>">
  <header class="navbar">
    <div class="container nav-inner">
      <a href="index.php" class="brand" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
        <img src="assets/images/logo.svg" alt="NoteFlow Logo" style="height: 32px;">
        <span>Note<strong style="color: var(--color-primary);">Flow</strong></span>
      </a>
      <nav class="nav-links" style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
        <a href="index.php">Home</a>
        <a href="about.html">About</a>
        <?php if ($isLoggedIn): ?>
          <a href="dashboard.php">Dashboard</a>
          <a href="profile.php">Profile</a>
          <a href="settings.php">Settings</a>
          <button type="button" id="darkModeToggle" class="btn btn-outline" style="padding: 5px 12px; font-size: 13px;" title="Toggle Dark Mode">
            <?= $isDarkMode ? '&#9728; Light' : '&#9790; Dark' ?>
          </button>
          <a href="logout.php" class="btn btn-outline" style="padding: 5px 12px; font-size: 13px;">Log Out</a>
        <?php else: ?>
          <a href="login.php">Log In</a>
          <a href="signup.php" class="btn btn-primary" style="padding: 6px 14px; font-size: 14px;">Sign Up</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container" style="padding-top: 28px; padding-bottom: 48px;">
