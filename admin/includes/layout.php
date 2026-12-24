<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function renderAdminPage(string $pageKey, string $title, string $subtitle): void
{
    $adminUser = requireAdminAuth(false);
    $pdo = adminPdo();

    $newEnquiries = (int) $pdo->query("SELECT COUNT(*) FROM `enquiries` WHERE `status` = 'New'")->fetchColumn();
    $trashBlogs = (int) $pdo->query('SELECT COUNT(*) FROM `blogs` WHERE `deleted_at` IS NOT NULL')->fetchColumn();
    $trashCs = (int) $pdo->query('SELECT COUNT(*) FROM `case_studies` WHERE `deleted_at` IS NOT NULL')->fetchColumn();

    $boot = [
        'csrfToken' => getCsrfToken(),
        'user' => [
            'id' => (int) $adminUser['id'],
            'username' => (string) $adminUser['username'],
            'email' => (string) $adminUser['email'],
            'full_name' => (string) $adminUser['full_name'],
            'role_title' => (string) ($adminUser['role_title'] ?? ''),
            'bio' => (string) ($adminUser['bio'] ?? ''),
            'avatar_path' => (string) ($adminUser['avatar_path'] ?? ''),
            'rows_per_page' => (int) ($adminUser['rows_per_page'] ?? 10),
            'last_login_at' => (string) ($adminUser['last_login_at'] ?? ''),
        ],
        'counts' => [
            'newEnquiries' => $newEnquiries,
            'trash' => $trashBlogs + $trashCs,
        ],
        'previewDraftKey' => 'rs_admin_preview_draft_v1',
    ];
    ?><!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= adminEsc($title) ?> | Ritwik Sachdeva Admin</title>
  <link rel="icon" type="image/svg+xml" href="../assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/admin.css">
</head>

<body data-admin-page="<?= adminEsc($pageKey) ?>" data-page-title="<?= adminEsc($title) ?>" data-page-subtitle="<?= adminEsc($subtitle) ?>">
  <div id="admin-app"></div>

  <script>
    window.ADMIN_BOOT = <?= json_encode($boot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  </script>
  <script src="js/admin-data.js"></script>
  <script src="js/admin-shell.js"></script>
  <script src="js/admin-pages-content.js"></script>
  <script src="js/admin-pages-tools.js"></script>
</body>

</html>
<?php
}
