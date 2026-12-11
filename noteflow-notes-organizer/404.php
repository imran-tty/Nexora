<?php
http_response_code(404);
require_once 'includes/header.php';
?>

<div class="card" style="text-align: center; max-width: 500px; margin: 40px auto; padding: 40px;">
  <h1 style="font-size: 56px; color: var(--color-primary);">404</h1>
  <h2 style="margin: 10px 0;">Page Not Found</h2>
  <p style="color: var(--color-muted); margin-bottom: 24px;">The note or page you are looking for does not exist or was moved.</p>
  <a href="index.php" class="btn btn-primary">Return to Home</a>
</div>

<?php require_once 'includes/footer.php'; ?>
