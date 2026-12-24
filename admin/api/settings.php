<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $settings = [];
    foreach ($pdo->query('SELECT `setting_key`, `setting_value` FROM `site_settings`')->fetchAll() as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    adminJson([
        'ok'       => true,
        'profile'  => $user,
        'settings' => $settings,
    ]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$section = (string) ($input['section'] ?? 'profile');

if ($section === 'profile') {
    $fullName  = adminCleanStr($input['full_name'] ?? '', 150);
    $email     = adminCleanStr($input['email'] ?? '', 190);
    $roleTitle = adminCleanStr($input['role_title'] ?? '', 150);
    $bio       = trim((string) ($input['bio'] ?? ''));
    $avatar    = adminCleanStr($input['avatar_path'] ?? '', 500) ?: $user['avatar_path'];

    if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        adminJson(['ok' => false, 'message' => 'Valid full name and email are required.'], 422);
    }

    $dup = $pdo->prepare('SELECT id FROM `admin_users` WHERE `email` = ? AND `id` <> ? LIMIT 1');
    $dup->execute([$email, (int) $user['id']]);
    if ($dup->fetch()) {
        adminJson(['ok' => false, 'message' => 'Another admin already uses that email.'], 422);
    }

    $pdo->prepare('UPDATE `admin_users` SET `full_name` = ?, `email` = ?, `role_title` = ?, `bio` = ?, `avatar_path` = ? WHERE `id` = ?')
        ->execute([$fullName, $email, $roleTitle, $bio, $avatar, (int) $user['id']]);
    adminJson(['ok' => true, 'message' => 'Profile saved to MySQL.']);
}

if ($section === 'password') {
    $currentPw = (string) ($input['current_password'] ?? '');
    $newPw     = (string) ($input['new_password'] ?? '');
    $confirmPw = (string) ($input['confirm_password'] ?? '');

    if (strlen($newPw) < 8) {
        adminJson(['ok' => false, 'message' => 'New password must be at least 8 characters.'], 422);
    }
    if ($newPw !== $confirmPw) {
        adminJson(['ok' => false, 'message' => 'New password and confirmation do not match.'], 422);
    }

    $stmt = $pdo->prepare('SELECT `password_hash` FROM `admin_users` WHERE `id` = ? LIMIT 1');
    $stmt->execute([(int) $user['id']]);
    $hash = (string) $stmt->fetchColumn();

    if (!password_verify($currentPw, $hash)) {
        adminJson(['ok' => false, 'message' => 'Current password is incorrect.'], 422);
    }

    $nextHash = password_hash($newPw, PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE `admin_users` SET `password_hash` = ? WHERE `id` = ?')->execute([$nextHash, (int) $user['id']]);
    session_regenerate_id(true);
    adminJson(['ok' => true, 'message' => 'Password updated successfully.']);
}

if ($section === 'preferences') {
    $rows = max(5, min(50, (int) ($input['rows_per_page'] ?? 10)));
    $pdo->prepare('UPDATE `admin_users` SET `rows_per_page` = ? WHERE `id` = ?')->execute([$rows, (int) $user['id']]);
    adminJson(['ok' => true, 'message' => 'Preferences updated.']);
}

if ($section === 'general') {
    $allowedKeys = ['site_title', 'tagline', 'contact_email', 'phone', 'location', 'seo_separator', 'instagram_url', 'linkedin_url', 'facebook_url'];
    if (trim((string) ($input['site_title'] ?? '')) === '') {
        adminJson(['ok' => false, 'message' => 'Site name is required.'], 422);
    }
    $stmt = $pdo->prepare(
        'INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)'
    );
    foreach ($allowedKeys as $k) {
        if (array_key_exists($k, $input)) {
            $stmt->execute([$k, adminCleanStr($input[$k], 500)]);
        }
    }
    adminJson(['ok' => true, 'message' => 'General site settings saved to MySQL.']);
}

adminJson(['ok' => false, 'message' => 'Invalid settings section.'], 400);
