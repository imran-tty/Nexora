<?php require_once 'includes/header.php'; ?>

<section class="hero">
  <span class="badge badge-accent">Built for University Students</span>
  <h1>Organize Every Lecture Note in One Place</h1>
  <p>Stop losing scattered documents. Create subjects, write structured class notes, tag key exam topics, and search everything in seconds.</p>
  <?php if (isset($_SESSION['user_id'])): ?>
    <a href="dashboard.php" class="btn btn-primary">Go to My Dashboard</a>
  <?php else: ?>
    <a href="signup.php" class="btn btn-primary">Create Your Free Account</a>
    <a href="login.php" class="btn btn-outline" style="margin-left: 10px;">Log In</a>
  <?php endif; ?>
</section>

<section class="grid-3">
  <div class="card">
    <h3>1. Group by Subject</h3>
    <p style="color: var(--color-muted); margin-top: 8px;">Create dedicated folders for each course like Web Programming, Database Systems, or Calculus.</p>
  </div>
  <div class="card">
    <h3>2. Tag &amp; Search Fast</h3>
    <p style="color: var(--color-muted); margin-top: 8px;">Label notes as Lecture, Lab, or Exam Prep and filter across all your classes instantly.</p>
  </div>
  <div class="card">
    <h3>3. Private &amp; Secure</h3>
    <p style="color: var(--color-muted); margin-top: 8px;">Your notes are tied to your authenticated account with hashed passwords and prepared SQL queries.</p>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
