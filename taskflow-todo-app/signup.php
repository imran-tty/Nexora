<?php
$errors = [];
$welcomeMessage = '';
$users = [];

$host = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'myapp';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';

try {
    $dsn = "mysql:host={$host};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // TODO 1: Validate required fields ("Name is required" and "City is required")
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $ageRaw = trim($_POST['age'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $age = ($ageRaw === '') ? null : (int)$ageRaw;

        if ($name === '') {
            $errors[] = 'Name is required';
        }
        if ($city === '') {
            $errors[] = 'City is required';
        }

        // TODO 2: Save the user with a prepared statement
        if (empty($errors)) {
            $stmt = $pdo->prepare('INSERT INTO users (name, age, city) VALUES (:name, :age, :city)');
            $stmt->execute([
                'name' => $name,
                'age'  => $age,
                'city' => $city,
            ]);

            // TODO 3 & 4: Escape output with htmlspecialchars() and show "Welcome Sara from Dhaka!" with user's values
            $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $safeCity = htmlspecialchars($city, ENT_QUOTES, 'UTF-8');
            $welcomeMessage = "Welcome {$safeName} from {$safeCity}!";
        }
    }

    $listStmt = $pdo->query('SELECT id, name, age, city FROM users ORDER BY id DESC');
    $users = $listStmt->fetchAll();
} catch (PDOException $e) {
    $errors[] = 'Database connection error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TaskFlow by NoteFlow — User Signup (PHP &amp; MySQL)</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="navbar">
    <div class="container navbar-inner">
      <a href="index.html" class="logo-link">
        <img src="assets/images/logo.svg" alt="TaskFlow by NoteFlow Logo" height="44">
      </a>
      <nav>
        <ul class="nav-links">
          <li><a href="index.html">My Tasks</a></li>
          <li><a href="index.html#workspace">Workspace</a></li>
          <li><a href="index.html#features">Features</a></li>
          <li><a href="signup.php" class="active btn btn-primary">Signup</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <span class="badge badge-accent">A NoteFlow Company</span>
      <p style="color: #1E293B; font-size: 32px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin-bottom: 10px;">
        <strong>TaskFlow User Registration</strong>
      </p>
      <p style="color: #64748B; font-size: 16px;">
        Connected to <strong style="color: #1E293B;">myapp</strong> MySQL table <code style="color: #4F46E5;">users</code> using PDO prepared statements and escaped output.
      </p>
    </section>

    <section class="card" style="margin-bottom: 24px;">
      <?php if ($welcomeMessage !== ''): ?>
        <div class="badge badge-accent" style="font-size: 15px; padding: 8px 14px; margin-bottom: 16px;">
          <?= $welcomeMessage ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <ul style="margin-bottom: 16px; padding-left: 20px; color: #B91C1C;">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <form method="POST" action="signup.php" class="form-row">
        <input type="text" name="name" class="input" placeholder="Name (e.g. Sara)" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <input type="number" name="age" class="select" placeholder="Age" value="<?= htmlspecialchars($_POST['age'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <input type="text" name="city" class="input" placeholder="City (e.g. Dhaka)" value="<?= htmlspecialchars($_POST['city'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-primary">Sign Up</button>
      </form>
    </section>

    <section class="card">
      <p style="color: #1E293B; font-size: 18px; margin-bottom: 12px;"><strong>Registered Users (myapp.users)</strong></p>
      <?php if (empty($users)): ?>
        <p style="color: #64748B; font-size: 14px;">No users found yet.</p>
      <?php else: ?>
        <ul class="todo-list">
          <?php foreach ($users as $user): ?>
            <li class="todo-item">
              <div>
                <strong style="color: #1E293B;"><?= htmlspecialchars((string)$user['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                <span style="color: #64748B; font-size: 14px;">
                  &bull; Age: <?= htmlspecialchars((string)$user['age'], ENT_QUOTES, 'UTF-8') ?>
                  &bull; City: <?= htmlspecialchars((string)$user['city'], ENT_QUOTES, 'UTF-8') ?>
                </span>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <p>&copy; 2026 TaskFlow &mdash; A NoteFlow Company. All rights reserved.</p>
      <p style="color: #94A3B8; font-size: 13px;">TaskFlow by NoteFlow &bull; Productivity Suite</p>
    </div>
  </footer>
</body>
</html>
