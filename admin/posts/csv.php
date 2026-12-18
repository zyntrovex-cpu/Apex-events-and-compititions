<?php
/**
 * Download every event_posts row as a CSV file. Respects the same
 * ?status= filter as the list page. Gated by admin login.
 */
require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_admin();

$status = $_GET['status'] ?? '';
$where = []; $params = [];
if ($status !== '') { $where[] = 'status = ?'; $params[] = $status; }

$sql = 'SELECT id, name, role, institute, contact, status, poster_path, admin_notes, ip_address, user_agent, created_at FROM event_posts';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY created_at DESC';

try {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    http_response_code(500);
    exit('Could not read event_posts. Have you run the migration yet?');
}

$filename = 'apex-make-your-post-' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('X-Content-Type-Options: nosniff');

$out = fopen('php://output', 'w');
// UTF-8 BOM so Excel opens Urdu + accented names correctly.
fprintf($out, "\xEF\xBB\xBF");
fputcsv($out, ['ID','Received','Name','Role','Institute','Contact','Status','Poster path','Internal notes','IP address','User agent']);
foreach ($rows as $r) {
    fputcsv($out, [
        $r['id'],
        $r['created_at'],
        $r['name'],
        $r['role'] ?? '',
        $r['institute'],
        $r['contact'],
        $r['status'],
        $r['poster_path'] ?? '',
        $r['admin_notes'] ?? '',
        $r['ip_address'] ?? '',
        $r['user_agent'] ?? '',
    ]);
}
fclose($out);
