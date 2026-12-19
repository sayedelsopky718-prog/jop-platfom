<?php
require_once 'includes/functions.php';
require_login();
$companies = $pdo->query('SELECT * FROM companies ORDER BY id DESC')->fetchAll();
$pageTitle = 'Companies';
include 'includes/header.php';
?>
<div class="page-head">
  <h2>Companies</h2>
  <a class="btn" href="company_form.php">+ Add company</a>
</div>
<div class="table-wrap">
<table>
  <tr><th>Name</th><th>City</th><th>Website</th><th>Actions</th></tr>
  <?php foreach ($companies as $c): ?>
  <tr>
    <td><?= e($c['name']) ?></td>
    <td><?= e($c['city']) ?></td>
    <td><?= e($c['website']) ?></td>
    <td class="actions">
      <a class="btn small" href="company_form.php?id=<?= (int)$c['id'] ?>">Edit</a>
      <form method="post" action="delete.php" class="inline confirm-delete">
        <input type="hidden" name="type" value="company">
        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <button class="small danger" type="submit">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$companies): ?><tr><td colspan="4">No companies yet.</td></tr><?php endif; ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>
