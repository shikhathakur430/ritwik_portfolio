<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $q      = trim((string) ($_GET['q'] ?? ''));
    $status = trim((string) ($_GET['status'] ?? 'All'));
    $source = trim((string) ($_GET['source'] ?? 'All'));
    $date   = trim((string) ($_GET['date'] ?? ''));

    $where = ['1=1'];
    $params = [];
    if ($q !== '') {
        $where[] = '(`name` LIKE ? OR `email` LIKE ? OR `phone` LIKE ? OR `service` LIKE ? OR `message` LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($status !== '' && $status !== 'All') {
        $where[] = '`status` = ?';
        $params[] = $status;
    }
    if ($source !== '' && $source !== 'All') {
        $where[] = '`source_form` = ?';
        $params[] = $source;
    }
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $where[] = 'DATE(`created_at`) = ?';
        $params[] = $date;
    }

    $stmt = $pdo->prepare('SELECT * FROM `enquiries` WHERE ' . implode(' AND ', $where) . ' ORDER BY `created_at` DESC, `id` DESC');
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    if (($_GET['export'] ?? '') === 'csv') {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="enquiries-' . date('Ymd-His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Service', 'Consulting Focus', 'Budget', 'Message', 'Source Form', 'Page URL', 'Status', 'Created At']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'], $r['name'], $r['email'], $r['phone'], $r['service'], $r['website_type'],
                $r['budget'], $r['message'], $r['source_form'], $r['page_url'], $r['status'], $r['created_at'],
            ]);
        }
        fclose($out);
        exit;
    }

    $sources = $pdo->query("SELECT DISTINCT `source_form` FROM `enquiries` ORDER BY `source_form` ASC")->fetchAll(PDO::FETCH_COLUMN);
    $counts = $pdo->query("SELECT `status`, COUNT(*) AS cnt FROM `enquiries` GROUP BY `status`")->fetchAll();

    adminJson(['ok' => true, 'items' => $rows, 'sources' => $sources, 'counts' => $counts]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$action = (string) ($input['action'] ?? 'status');

if ($action === 'delete') {
    $pdo->prepare('DELETE FROM `enquiries` WHERE `id` = ?')->execute([(int) ($input['id'] ?? 0)]);
    adminJson(['ok' => true, 'message' => 'Enquiry deleted permanently.']);
}

if ($action === 'status') {
    $id = (int) ($input['id'] ?? 0);
    $status = (string) ($input['status'] ?? '');
    $allowed = ['New', 'Contacted', 'Qualified', 'Converted', 'Closed', 'Resolved'];
    if (!in_array($status, $allowed, true)) {
        adminJson(['ok' => false, 'message' => 'Invalid lead status.'], 422);
    }
    $pdo->prepare('UPDATE `enquiries` SET `status` = ? WHERE `id` = ?')->execute([$status, $id]);
    adminJson(['ok' => true, 'message' => "Lead status updated to $status."]);
}

adminJson(['ok' => false, 'message' => 'Invalid enquiry action.'], 400);
