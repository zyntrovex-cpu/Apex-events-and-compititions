<?php
$pageTitle = 'Make Your Post — Submissions';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/crud.php';

// Detect the table lazily so the admin doesn't 500 before the migration runs.
$tableReady = false;
try {
    db()->query("SELECT 1 FROM event_posts LIMIT 1");
    $tableReady = true;
} catch (Throwable $e) { /* table missing — show a nudge below */ }

$status = $_GET['status'] ?? '';
$rows = [];
$count = 0;
if ($tableReady) {
    $where = []; $params = [];
    if ($status !== '') { $where[] = 'status = ?'; $params[] = $status; }
    $sql = 'SELECT id, name, role, institute, contact, status, poster_path, created_at FROM event_posts';
    if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
    $sql .= ' ORDER BY created_at DESC';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $rows  = $stmt->fetchAll();
    $count = count($rows);
}
?>
<div class="admin-card">
  <h2>Make Your Post — submissions (<?= (int)$count ?>)</h2>
  <?php if (!$tableReady): ?>
    <p class="text-slate" style="margin:0">The <code>event_posts</code> table does not exist yet. Import <code>database/apex_database_migrate_event_posts.sql</code> in phpMyAdmin and reload this page.</p>
  <?php else: ?>
    <form method="GET" class="admin-filters">
      <select name="status">
        <option value="">All statuses</option>
        <?php foreach (['new'=>'New','contacted'=>'Contacted','confirmed'=>'Confirmed','rejected'=>'Rejected','cancelled'=>'Cancelled'] as $k => $v): ?>
          <option value="<?= e($k) ?>"<?= $status === $k ? ' selected' : '' ?>><?= e($v) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-ghost btn-sm">Filter</button>
      <a class="btn btn-primary btn-sm" href="csv.php<?= $status !== '' ? '?status=' . urlencode($status) : '' ?>" style="margin-left:auto">Download CSV</a>
    </form>

    <table class="admin-table">
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Role</th><th>Institute</th><th>Contact</th><th>Poster</th><th>Status</th><th>Received</th><th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= e($r['id']) ?></td>
          <td><?= e($r['name']) ?></td>
          <td><?= e($r['role'] ?: '—') ?></td>
          <td><?= e($r['institute']) ?></td>
          <td><?= e($r['contact']) ?></td>
          <td>
            <?php if (!empty($r['poster_path'])): ?>
              <a href="../../<?= e(ltrim($r['poster_path'], '/')) ?>" target="_blank" rel="noopener">View</a>
            <?php else: ?>
              <span class="text-slate">—</span>
            <?php endif; ?>
          </td>
          <td><span class="badge-status bs-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
          <td><?= e(format_date($r['created_at'], 'j M Y H:i')) ?></td>
          <td><a class="btn btn-ghost btn-sm" href="view.php?id=<?= e($r['id']) ?>">Open</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="9" class="text-slate" style="text-align:center;padding:24px 0">No submissions yet.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
