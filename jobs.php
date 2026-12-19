<?php
require_once 'includes/functions.php';
require_login();

$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';
$stmt = $pdo->prepare(
    'SELECT j.*, c.name AS company_name
     FROM jobs j JOIN companies c ON c.id = j.company_id
     WHERE j.title LIKE ? OR c.name LIKE ? OR j.location LIKE ?
     ORDER BY j.id DESC'
);
$stmt->execute([$like, $like, $like]);
$jobs = $stmt->fetchAll();

$pageTitle = 'Jobs';
include 'includes/header.php';
?>
<div class="page-head">
  <h2>Jobs</h2>
  <a class="btn" href="job_form.php">+ Add job</a>
</div>
<form method="get" class="search">
  <input type="text" name="q" placeholder="Search by title, company or location" value="<?= e($q) ?>">
  <button type="submit">Search</button>
</form>
<div class="grid">
  <?php foreach ($jobs as $j): ?>
  <div class="card">
    <h3><?= e($j['title']) ?></h3>
    <p class="muted"><?= e($j['company_name']) ?> &middot; <?= e($j['location']) ?> &middot; <span class="tag"><?= e($j['type']) ?></span></p>
    <p><?= e(mb_strimwidth($j['description'], 0, 140, '...')) ?></p>
    <div class="actions">
      <a class="btn small" href="apply.php?job_id=<?= (int)$j['id'] ?>">Apply</a>
      <a class="btn small secondary" href="job_form.php?id=<?= (int)$j['id'] ?>">Edit</a>
      <form method="post" action="delete.php" class="inline confirm-delete">
        <input type="hidden" name="type" value="job">
        <input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
        <button class="small danger" type="submit">Delete</button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php if (!$jobs): ?><p>No jobs found.</p><?php endif; ?>
<?php include 'includes/footer.php'; ?>
