<?php
require_once 'config/database.php';
require_once 'includes/header.php';

// Fetch the names of all tables in your SQLite database
$tablesQuery = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
$tables = $tablesQuery->fetchAll(PDO::FETCH_COLUMN);
?>

<h1 style="margin-bottom: 8px;">Database Inspector</h1>
<p style="color: var(--color-muted); margin-bottom: 24px;">Live view of all tables and saved records inside <code>database/notes_app.sqlite</code>.</p>

<?php foreach ($tables as $tableName): ?>
  <?php
    $rows = $pdo->query("SELECT * FROM " . $tableName)->fetchAll();
  ?>
  <div class="card" style="margin-bottom: 24px; overflow-x: auto;">
    <h2 style="margin-bottom: 12px;">Table: <code><?= htmlspecialchars($tableName) ?></code> (<?= count($rows) ?> rows)</h2>

    <?php if (empty($rows)): ?>
      <p style="color: var(--color-muted);">No records inserted into this table yet.</p>
    <?php else: ?>
      <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
        <thead>
          <tr style="border-bottom: 2px solid var(--color-border); background-color: var(--color-bg);">
            <?php foreach (array_keys($rows[0]) as $colName): ?>
              <th style="padding: 10px;"><?= htmlspecialchars($colName) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr style="border-bottom: 1px solid var(--color-border);">
              <?php foreach ($row as $value): ?>
                <td style="padding: 10px; max-width: 260px; overflow: hidden; text-overflow: ellipsis;">
                  <?= htmlspecialchars((string)$value) ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>