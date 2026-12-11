<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NoteFlow — Class Notes Organizer</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="navbar">
    <div class="container navbar-inner">
      <a href="index.php" class="logo-link">
        <img src="assets/images/logo.svg" alt="NoteFlow Logo" height="42">
      </a>
      <nav>
        <ul class="nav-links">
          <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a></li>
          <li><a href="about.html">About</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="profile.php" class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">Profile</a></li>
            <li><a href="settings.php" class="<?= $currentPage === 'settings.php' ? 'active' : '' ?>">Settings</a></li>
            <li><a href="logout.php" class="btn btn-outline">Log Out</a></li>
          <?php else: ?>
            <li><a href="login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Log In</a></li>
            <li><a href="signup.php" class="btn btn-primary">Sign Up Free</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>
  <main class="container">
