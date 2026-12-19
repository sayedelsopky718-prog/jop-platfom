<?php
require_once 'includes/functions.php';
require_login();
$stmt = $pdo->prepare(
    'SELECT a.*, j.title, c.name AS company_name
     FROM applications a
     JOIN jobs j ON j.id = a.job_id
     JOIN companies c ON c.id = j.company_id
     WHERE a.user_id = ?
     ORDER BY a.id DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$apps = $stmt->fetchAll();
$pageTitle = 'My Applications';
include 'includes/header.php';
?>
<div class="page-head"><h2>My Applications</h2></div>
<div class="table-wrap">
<table>
  <tr><th>Job</th><th>Company</th><th>Status</th><th>Date</th><th>Actions</th></tr>
  <?php foreach ($apps as $a): ?>
  <tr>
    <td><?= e($a['title']) ?></td>
    <td><?= e($a['company_name']) ?></td>
    <td><span class="tag"><?= e($a['status']) ?></span></td>
    <td><?= e(substr($a['created_at'], 0, 10)) ?></td>
    <td class="actions">
      <a class="btn small" href="application_edit.php?id=<?= (int)$a['id'] ?>">Edit</a>
      <form method="post" action="delete.php" class="inline confirm-delete">
        <input type="hidden" name="type" value="application">
        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
        <button class="small danger" type="submit">Withdraw</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$apps): ?><tr><td colspan="5">You have not applied to any job yet.</td></tr><?php endif; ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>
