<?php
require_once __DIR__ . '/includes/auth.php';

$dbError = '';
try {
    $pdo = adminPdo();
    if (!adminHasAnyUser($pdo)) {
        header('Location: setup.php');
        exit;
    }
    if (!empty($_SESSION['admin_user_id'])) {
        header('Location: dashboard.php');
        exit;
    }
} catch (Throwable $e) {
    $dbError = 'Database connection failed. Ensure XAMPP MySQL is running and database ritwik_porfolio exists.';
}

$error = '';
$rememberedUser = $_COOKIE['rs_admin_remember_user'] ?? '';
$nextTarget = preg_replace('/[^a-z0-9_.-]/i', '', (string) ($_GET['next'] ?? $_POST['next'] ?? 'dashboard.php'));
if ($nextTarget === '' || !str_ends_with($nextTarget, '.php') || $nextTarget === 'login.php') {
    $nextTarget = 'dashboard.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $dbError === '') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid or expired security token. Please try again.';
    } else {
        $loginId  = adminCleanStr($_POST['identifier'] ?? '', 190);
        $password = (string) ($_POST['password'] ?? '');
        $remember = !empty($_POST['remember_me']);

        if ($loginId === '' || $password === '') {
            $error = 'Enter both your username/email and password.';
        } else {
            $stmt = $pdo->prepare('SELECT id, username, email, full_name, password_hash FROM `admin_users` WHERE `username` = ? OR `email` = ? LIMIT 1');
            $stmt->execute([$loginId, $loginId]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Invalid username/email or password.';
            } else {
                session_regenerate_id(true);
                $_SESSION['admin_user_id'] = (int) $user['id'];
                $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));

                $pdo->prepare('UPDATE `admin_users` SET `last_login_at` = NOW() WHERE `id` = ?')->execute([(int) $user['id']]);

                if ($remember) {
                    setcookie('rs_admin_remember_user', $user['email'], time() + (86400 * 14), '/admin/', '', false, true);
                } else {
                    setcookie('rs_admin_remember_user', '', time() - 3600, '/admin/', '', false, true);
                }

                header('Location: ' . $nextTarget);
                exit;
            }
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
  <title>Admin Login | Ritwik Sachdeva</title>
  <link rel="icon" type="image/svg+xml" href="../assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/admin.css">
</head>

<body>
  <div class="login-page">
    <div class="login-card">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
        <span class="sidebar-mark">RS</span>
        <div>
          <h1 style="font-size:1.3rem;">Ritwik Sachdeva Admin</h1>
          <div style="font-size:0.82rem;color:var(--ad-text-muted);">Content Management System</div>
        </div>
      </div>

      <?php if (isset($_GET['setup'])): ?>
        <div class="demo-notice-box" style="background:var(--ad-success-bg);border-color:rgba(36,107,79,0.3);color:var(--ad-success);">
          Administrator account created. Sign in with your credentials below.
        </div>
      <?php elseif (isset($_GET['logged_out'])): ?>
        <div class="demo-notice-box">
          You have been signed out safely.
        </div>
      <?php endif; ?>

      <?php if ($dbError !== ''): ?>
        <div class="demo-notice-box" style="border-color:rgba(179,58,58,0.4);background:var(--ad-danger-bg);color:var(--ad-danger);">
          <?= adminEsc($dbError) ?>
        </div>
      <?php elseif ($error !== ''): ?>
        <div class="demo-notice-box" style="border-color:rgba(179,58,58,0.4);background:var(--ad-danger-bg);color:var(--ad-danger);">
          <?= adminEsc($error) ?>
        </div>
      <?php endif; ?>

      <form method="post" action="login.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= adminEsc($csrf) ?>">
        <input type="hidden" name="next" value="<?= adminEsc($nextTarget) ?>">

        <div class="form-group">
          <label class="form-label" for="login-identifier">Username or Email</label>
          <input type="text" id="login-identifier" name="identifier" class="form-control"
            placeholder="Username or email" value="<?= adminEsc($_POST['identifier'] ?? $rememberedUser) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="login-password">Password</label>
          <div class="input-row">
            <input type="password" id="login-password" name="password" class="form-control" placeholder="Enter your password" required>
            <button type="button" id="toggle-pw-btn" class="btn btn-secondary btn-sm">Show</button>
          </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;font-size:0.84rem;">
          <label style="display:flex;align-items:center;gap:7px;cursor:pointer;">
            <input type="checkbox" name="remember_me" value="1" <?= $rememberedUser !== '' ? 'checked' : '' ?>>
            <span>Remember username</span>
          </label>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Sign In to Admin Panel</button>
      </form>

      <div style="margin-top:18px;text-align:center;font-size:0.82rem;color:var(--ad-text-muted);">
        <a href="../index.php" style="color:var(--ad-accent);font-weight:600;">&larr; Return to Public Website</a>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var pw = document.getElementById('login-password');
      var btn = document.getElementById('toggle-pw-btn');
      if (pw && btn) {
        btn.addEventListener('click', function () {
          var isHidden = pw.type === 'password';
          pw.type = isHidden ? 'text' : 'password';
          btn.textContent = isHidden ? 'Hide' : 'Show';
        });
      }
    })();
  </script>
</body>

</html>
