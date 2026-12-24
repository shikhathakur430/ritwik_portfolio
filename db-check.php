<?php
require_once __DIR__ . '/includes/db.php';

$statusOk = false;
$errorMsg = '';
$dbVersion = '';
$activeDb = '';
$enquiryCount = null;
$recentRows = [];

try {
    $pdo = getDbConnection();
    $statusOk = true;
    $dbVersion = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
    $activeDb = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();

    $tableCheck = $pdo->query("SHOW TABLES LIKE 'enquiries'")->fetchColumn();
    if ($tableCheck) {
        $enquiryCount = (int) $pdo->query('SELECT COUNT(*) FROM `enquiries`')->fetchColumn();
        $recentRows = $pdo->query('SELECT id, name, email, phone, source_form, status, created_at FROM `enquiries` ORDER BY id DESC LIMIT 10')->fetchAll();
    }
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
}

$esc = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>MySQL Connection Check | ritwik_porfolio</title>
  <style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #F7F5F0; color: #252B2A; margin: 0; padding: 32px 18px; line-height: 1.6; }
    .card { max-width: 780px; margin: 0 auto; background: #FFFFFF; border: 1px solid rgba(49,91,85,0.2); border-radius: 16px; padding: 28px; box-shadow: 0 10px 28px rgba(0,0,0,0.06); }
    h1 { margin: 0 0 12px; font-size: 1.45rem; color: #315B55; }
    .badge { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 0.85rem; font-weight: 700; margin-bottom: 16px; }
    .ok { background: rgba(36,107,79,0.13); color: #246B4F; }
    .err { background: rgba(179,58,58,0.13); color: #B33A3A; }
    code { background: #EFECE6; padding: 2px 6px; border-radius: 5px; font-size: 0.9em; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 0.88rem; }
    th, td { border: 1px solid rgba(37,43,42,0.12); padding: 9px 10px; text-align: left; }
    th { background: #EFECE6; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Local MySQL Connection Status (<code><?= $esc(DB_NAME) ?></code>)</h1>
<?php if ($statusOk): ?>
    <div class="badge ok">Connected Successfully</div>
    <p><strong>Host:</strong> <?= $esc(DB_HOST) ?>:<?= $esc(DB_PORT) ?> &bull; <strong>Database:</strong> <code><?= $esc($activeDb) ?></code> &bull; <strong>MySQL Version:</strong> <?= $esc($dbVersion) ?></p>
<?php if ($enquiryCount === null): ?>
    <p>Connected to <code><?= $esc($activeDb) ?></code>, but the <code>enquiries</code> table does not exist yet. Import <code>database/ritwik_porfolio.sql</code> in phpMyAdmin or submit a form to create it automatically.</p>
<?php else: ?>
    <p><strong><code>enquiries</code> rows:</strong> <?= $enquiryCount ?></p>
<?php if ($recentRows): ?>
    <table>
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Form</th><th>Status</th><th>Created</th></tr></thead>
      <tbody>
<?php foreach ($recentRows as $r): ?>
        <tr>
          <td><?= (int) $r['id'] ?></td>
          <td><?= $esc($r['name']) ?></td>
          <td><?= $esc($r['email']) ?></td>
          <td><?= $esc($r['phone'] ?? '-') ?></td>
          <td><?= $esc($r['source_form']) ?></td>
          <td><?= $esc($r['status']) ?></td>
          <td><?= $esc($r['created_at']) ?></td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
<?php endif; ?>
<?php endif; ?>
<?php else: ?>
    <div class="badge err">Connection Failed</div>
    <p><strong>Details:</strong> <?= $esc($errorMsg) ?></p>
    <p>Quick checklist for XAMPP / WAMP / Laragon:</p>
    <ol>
      <li>Start Apache and MySQL in your local control panel.</li>
      <li>Open <code>http://localhost/phpmyadmin/</code> and import <code>database/ritwik_porfolio.sql</code> (creates database <code>ritwik_porfolio</code>).</li>
      <li>If your MySQL user/password differs from <code>root</code> / empty password, update <code>includes/db.php</code>.</li>
    </ol>
<?php endif; ?>
    <p style="margin-top:20px;"><a href="index.php" style="color:#315B55;font-weight:600;">&larr; Back to Homepage</a></p>
  </div>
</body>
</html>
