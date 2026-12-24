<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

$rootDir = dirname(__DIR__, 2);
$uploadDir = $rootDir . '/uploads/media';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

function handleSafeImageUpload(array $file, string $uploadDir): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'message' => 'File upload failed (error code ' . (int) ($file['error'] ?? -1) . ').'];
    }
    $maxBytes = 5 * 1024 * 1024;
    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > $maxBytes) {
        return ['ok' => false, 'message' => 'Image size must be between 1 byte and 5 MB.'];
    }

    $origName = basename((string) ($file['name'] ?? 'upload'));
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowedExts, true)) {
        return ['ok' => false, 'message' => 'Unsupported file extension. Allowed: JPG, JPEG, PNG, WEBP, GIF.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'message' => 'Invalid MIME type detected. Only genuine JPG, PNG, WEBP, or GIF images are allowed.'];
    }

    $imgInfo = @getimagesize($file['tmp_name']);
    if (!is_array($imgInfo)) {
        return ['ok' => false, 'message' => 'File does not appear to be a valid image.'];
    }

    $safeExt = $allowedMimes[$mime];
    $newFilename = 'img-' . date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $safeExt;
    $destPath = $uploadDir . '/' . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'message' => 'Failed to store uploaded file in uploads/media/.'];
    }

    return [
        'ok'         => true,
        'filename'   => $newFilename,
        'orig_name'  => $origName,
        'file_path'  => 'uploads/media/' . $newFilename,
        'mime_type'  => $mime,
        'file_ext'   => strtoupper($safeExt),
        'size_bytes' => $size,
        'width'      => (int) $imgInfo[0],
        'height'     => (int) $imgInfo[1],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $q    = trim((string) ($_GET['q'] ?? ''));
    $type = trim((string) ($_GET['type'] ?? 'All'));

    $where = ['`deleted_at` IS NULL'];
    $params = [];
    if ($q !== '') {
        $where[] = '(`filename` LIKE ? OR `original_name` LIKE ? OR `alt_text` LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($type !== '' && $type !== 'All') {
        $where[] = 'UPPER(`file_ext`) LIKE ?';
        $params[] = '%' . strtoupper($type) . '%';
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM `media_files` WHERE ' . implode(' AND ', $where) . ' ORDER BY `created_at` DESC, `id` DESC'
    );
    $stmt->execute($params);
    adminJson(['ok' => true, 'items' => $stmt->fetchAll()]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$action = (string) ($_POST['action'] ?? $input['action'] ?? 'upload');

if ($action === 'upload') {
    if (empty($_FILES['image'])) {
        adminJson(['ok' => false, 'message' => 'Please select an image file to upload.'], 422);
    }
    $res = handleSafeImageUpload($_FILES['image'], $uploadDir);
    if (!$res['ok']) {
        adminJson($res, 422);
    }
    $alt = adminCleanStr($_POST['alt_text'] ?? '', 255);
    if ($alt === '') {
        $alt = ucwords(str_replace(['-', '_'], ' ', pathinfo($res['orig_name'], PATHINFO_FILENAME)));
    }
    $stmt = $pdo->prepare(
        'INSERT INTO `media_files` (`filename`, `original_name`, `file_path`, `mime_type`, `file_ext`, `file_size_bytes`, `width`, `height`, `alt_text`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $res['filename'],
        $res['orig_name'],
        $res['file_path'],
        $res['mime_type'],
        $res['file_ext'],
        $res['size_bytes'],
        $res['width'],
        $res['height'],
        $alt,
    ]);
    adminJson(['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'file_path' => $res['file_path'], 'message' => 'Image uploaded successfully.']);
}

if ($action === 'replace') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM `media_files` WHERE `id` = ? AND `deleted_at` IS NULL LIMIT 1');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        adminJson(['ok' => false, 'message' => 'Media record not found.'], 404);
    }
    if (empty($_FILES['image'])) {
        adminJson(['ok' => false, 'message' => 'Please select a replacement image file.'], 422);
    }
    $res = handleSafeImageUpload($_FILES['image'], $uploadDir);
    if (!$res['ok']) {
        adminJson($res, 422);
    }

    // Update any blog/case study references if replacing an uploaded file path
    $oldPath = $existing['file_path'];
    $newPath = $res['file_path'];
    $pdo->prepare('UPDATE `blogs` SET `featured_image` = ? WHERE `featured_image` = ?')->execute([$newPath, $oldPath]);
    $pdo->prepare('UPDATE `case_studies` SET `featured_image` = ? WHERE `featured_image` = ?')->execute([$newPath, $oldPath]);

    // Remove old file from disk ONLY if it lived inside uploads/media/
    if (strpos($oldPath, 'uploads/media/') === 0) {
        $oldDisk = $rootDir . '/' . $oldPath;
        if (is_file($oldDisk)) {
            @unlink($oldDisk);
        }
    }

    $pdo->prepare(
        'UPDATE `media_files` SET `filename` = ?, `original_name` = ?, `file_path` = ?, `mime_type` = ?, `file_ext` = ?, `file_size_bytes` = ?, `width` = ?, `height` = ? WHERE `id` = ?'
    )->execute([
        $res['filename'], $res['orig_name'], $newPath, $res['mime_type'], $res['file_ext'], $res['size_bytes'], $res['width'], $res['height'], $id,
    ]);
    adminJson(['ok' => true, 'file_path' => $newPath, 'message' => 'Image replaced successfully.']);
}

if ($action === 'update_alt') {
    $id  = (int) ($input['id'] ?? 0);
    $alt = adminCleanStr($input['alt_text'] ?? '', 255);
    $pdo->prepare('UPDATE `media_files` SET `alt_text` = ? WHERE `id` = ? AND `deleted_at` IS NULL')->execute([$alt, $id]);
    adminJson(['ok' => true, 'message' => 'Image alt text updated.']);
}

if ($action === 'soft_delete') {
    $id = (int) ($input['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT `file_path` FROM `media_files` WHERE `id` = ? AND `deleted_at` IS NULL LIMIT 1');
    $stmt->execute([$id]);
    $path = $stmt->fetchColumn();
    if (!$path) {
        adminJson(['ok' => false, 'message' => 'Image not found.'], 404);
    }

    $bRef = $pdo->prepare('SELECT COUNT(*) FROM `blogs` WHERE `featured_image` = ? AND `deleted_at` IS NULL');
    $bRef->execute([$path]);
    $cRef = $pdo->prepare('SELECT COUNT(*) FROM `case_studies` WHERE `featured_image` = ? AND `deleted_at` IS NULL');
    $cRef->execute([$path]);

    if ((int) $bRef->fetchColumn() > 0 || (int) $cRef->fetchColumn() > 0) {
        adminJson(['ok' => false, 'message' => 'This image is currently assigned as a featured image in active Blogs or Case Studies. Replace it there before deleting.'], 409);
    }

    $pdo->prepare('UPDATE `media_files` SET `deleted_at` = NOW() WHERE `id` = ?')->execute([$id]);
    adminJson(['ok' => true, 'message' => 'Image moved to Trash.']);
}

adminJson(['ok' => false, 'message' => 'Invalid media action.'], 400);
