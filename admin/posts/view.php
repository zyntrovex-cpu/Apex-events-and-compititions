<?php
$pageTitle = 'Post submission';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/crud.php';

$id  = (int)($_GET['id'] ?? 0);
$row = $id ? find_row('event_posts', $id) : null;
if (!$row) { flash('err', 'Submission not found.'); redirect('index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    if (isset($_POST['_delete'])) {
        // Also remove the poster file if it's under uploads/posts/.
        if (!empty($row['poster_path']) && str_starts_with($row['poster_path'], 'uploads/posts/')) {
            @unlink(dirname(__DIR__, 2) . '/' . $row['poster_path']);
        }
        delete_row('event_posts', $id);
        flash('ok', 'Submission deleted.');
        redirect('index.php');
    }
    update_row('event_posts', $id, [
        'status'      => $_POST['status'] ?? 'new',
        'admin_notes' => trim($_POST['admin_notes'] ?? ''),
    ]);
    flash('ok', 'Updated.');
    redirect('view.php?id=' . $id);
}

$posterUrl = !empty($row['poster_path']) ? '../../' . ltrim($row['poster_path'], '/') : null;
?>
<div class="admin-card">
  <h2>Submission #<?= e($row['id']) ?> · <?= e($row['name']) ?></h2>
  <p class="text-slate" style="margin:0"><?= e($row['institute']) ?></p>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
  <div class="admin-card">
    <h2>Details</h2>
    <table class="admin-table">
      <?php foreach ([
        'Received'     => format_date($row['created_at'], 'j M Y H:i'),
        'Name'         => $row['name'],
        'Role'         => $row['role'] ?: '—',
        'Institute'    => $row['institute'],
        'Contact'      => $row['contact'],
        'IP address'   => $row['ip_address'] ?: '—',
        'User agent'   => $row['user_agent'] ?: '—',
      ] as $k => $v): ?>
        <tr>
          <td style="width:180px;font-weight:600;background:var(--ivory)"><?= e($k) ?></td>
          <td><?= nl2br(e($v)) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>

    <?php if ($posterUrl): ?>
      <h3 style="margin-top:22px">Poster</h3>
      <a href="<?= e($posterUrl) ?>" target="_blank" rel="noopener">
        <img src="<?= e($posterUrl) ?>" alt="Generated poster for <?= e($row['name']) ?>"
             style="max-width:420px;border:1.5px solid var(--line);border-radius:10px;padding:4px;background:#fff">
      </a>
      <p style="margin:8px 0 0">
        <a class="btn btn-ghost btn-sm" href="<?= e($posterUrl) ?>" download="apex-post-<?= e($row['id']) ?>.jpg">Download poster</a>
      </p>
    <?php else: ?>
      <p class="text-slate" style="margin-top:14px"><i>No poster image was saved with this submission.</i></p>
    <?php endif; ?>
  </div>

  <div class="admin-card">
    <h2>Manage</h2>
    <form method="POST" class="form-inline">
      <?= csrf_field() ?>
      <label>Status
        <select name="status">
          <?php foreach (['new'=>'New','contacted'=>'Contacted','confirmed'=>'Confirmed','rejected'=>'Rejected','cancelled'=>'Cancelled'] as $k => $v): ?>
            <option value="<?= e($k) ?>"<?= $row['status'] === $k ? ' selected' : '' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Internal notes<textarea name="admin_notes" rows="6"><?= e($row['admin_notes']) ?></textarea></label>
      <button class="btn btn-navy">Save</button>
    </form>
    <hr style="margin:22px 0;border:0;border-top:1px solid var(--line)">
    <form method="POST" onsubmit="return confirm('Delete this submission? The poster file will also be removed.')">
      <?= csrf_field() ?>
      <input type="hidden" name="_delete" value="1">
      <button class="btn btn-ghost" style="color:var(--red);border-color:var(--red)">Delete</button>
    </form>
  </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
