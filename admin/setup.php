<?php
require_once __DIR__ . '/includes/auth.php';

$dbError = '';
$alreadyConfigured = false;
$error = '';

try {
    $pdo = adminPdo();
    $alreadyConfigured = adminHasAnyUser($pdo);
} catch (Throwable $e) {
    $dbError = 'Unable to connect to local MySQL database ritwik_porfolio. Start MySQL in XAMPP first.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$dbError && !$alreadyConfigured) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and submit again.';
    } else {
        $fullName = adminCleanStr($_POST['full_name'] ?? '', 150);
        $username = strtolower(adminCleanStr($_POST['username'] ?? '', 80));
        $email    = adminCleanStr($_POST['email'] ?? '', 190);
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['confirm_password'] ?? '');

        if ($fullName === '' || $username === '' || !preg_match('/^[a-z0-9._-]{3,80}$/', $username)) {
            $error = 'Full name and a valid username (3-80 lowercase letters, numbers, dot, underscore, or hyphen) are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid admin email address.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters long.';
        } elseif ($password !== $confirm) {
            $error = 'Password and confirmation do not match.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO `admin_users` (`username`, `email`, `full_name`, `role_title`, `password_hash`) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$username, $email, $fullName, 'Founder & Lead Strategist', $hash]);
            session_regenerate_id(true);
            header('Location: login.php?setup=1');
            exit;
        }
    }
}
$csrf = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Initial Admin Setup | Ritwik Sachdeva</title>
  <link rel="icon" type="image/svg+xml" href="../assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/admin.css">
</head>

<body>
  <div class="login-page">
    <div class="login-card">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
        <span class="sidebar-mark">RS</span>
        <div>
          <h1 style="font-size:1.25rem;">Initial Admin Setup</h1>
          <div style="font-size:0.82rem;color:var(--ad-text-muted);">Create your primary CMS administrator account</div>
        </div>
      </div>

      <?php if ($dbError !== ''): ?>
        <div class="demo-notice-box" style="border-color:rgba(179,58,58,0.4);background:var(--ad-danger-bg);color:var(--ad-danger);">
          <?= adminEsc($dbError) ?>
        </div>
      <?php elseif ($alreadyConfigured): ?>
        <div class="demo-notice-box">
          <strong>Setup Already Complete:</strong> An administrator account already exists in MySQL. Setup is locked for security.
        </div>
        <a href="login.php" class="btn btn-primary" style="width:100%;">Go to Admin Login</a>
      <?php else: ?>
        <?php if ($error !== ''): ?>
          <div class="demo-notice-box" style="border-color:rgba(179,58,58,0.4);background:var(--ad-danger-bg);color:var(--ad-danger);">
            <?= adminEsc($error) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="setup.php" novalidate>
          <input type="hidden" name="csrf_token" value="<?= adminEsc($csrf) ?>">
          <div class="form-group">
            <label class="form-label" for="setup-name">Full Name *</label>
            <input type="text" id="setup-name" name="full_name" class="form-control" value="<?= adminEsc($_POST['full_name'] ?? 'Ritwik Sachdeva') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="setup-username">Admin Username *</label>
            <input type="text" id="setup-username" name="username" class="form-control" placeholder="e.g. ritwik" value="<?= adminEsc($_POST['username'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="setup-email">Admin Email *</label>
            <input type="email" id="setup-email" name="email" class="form-control" placeholder="Info@ritwiksachdeva.in" value="<?= adminEsc($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="setup-pw">Password (min 8 characters) *</label>
            <input type="password" id="setup-pw" name="password" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="setup-pw2">Confirm Password *</label>
            <input type="password" id="setup-pw2" name="confirm_password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">Create Admin Account</button>
        </form>
      <?php endif; ?>

      <div style="margin-top:16px;text-align:center;font-size:0.82rem;color:var(--ad-text-muted);">
        <a href="../index.php" style="color:var(--ad-accent);font-weight:600;">&larr; Return to Public Website</a>
      </div>
    </div>
  </div>
</body>

</html>
