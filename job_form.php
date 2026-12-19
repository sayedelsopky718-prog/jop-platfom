<?php
require_once 'includes/functions.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$job = ['title' => '', 'description' => '', 'location' => '', 'type' => 'Full-time', 'company_id' => ''];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ?');
    $stmt->execute([$id]);
    $job = $stmt->fetch();
    if (!$job) { header('Location: jobs.php'); exit; }
}
$companies = $pdo->query('SELECT id, name FROM companies ORDER BY name')->fetchAll();
$types = ['Full-time', 'Part-time', 'Internship'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job['title'] = trim($_POST['title'] ?? '');
    $job['description'] = trim($_POST['description'] ?? '');
    $job['location'] = trim($_POST['location'] ?? '');
    $job['type'] = $_POST['type'] ?? '';
    $job['company_id'] = (int)($_POST['company_id'] ?? 0);

    if ($job['title'] === '') $errors[] = 'Title is required.';
    if ($job['description'] === '') $errors[] = 'Description is required.';
    if (!in_array($job['type'], $types, true)) $errors[] = 'Invalid job type.';
    if ($job['company_id'] <= 0) $errors[] = 'Choose a company.';

    if (!$errors) {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE jobs SET title = ?, description = ?, location = ?, type = ?, company_id = ? WHERE id = ?');
            $stmt->execute([$job['title'], $job['description'], $job['location'], $job['type'], $job['company_id'], $id]);
            flash('Job updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO jobs (title, description, location, type, company_id) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$job['title'], $job['description'], $job['location'], $job['type'], $job['company_id']]);
            flash('Job added.');
        }
        header('Location: jobs.php');
        exit;
    }
}
$pageTitle = $id ? 'Edit job' : 'Add job';
include 'includes/header.php';
?>
<div class="card narrow">
  <h2><?= e($pageTitle) ?></h2>
  <?php if (!$companies): ?>
    <div class="alert error">Add a company first, then come back to add a job. <a href="company_form.php">Add company</a></div>
  <?php else: ?>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" class="validate" novalidate>
    <label>Title</label>
    <input type="text" name="title" value="<?= e($job['title']) ?>" required>
    <label>Company</label>
    <select name="company_id" required>
      <option value="">-- choose --</option>
      <?php foreach ($companies as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $c['id'] == $job['company_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Location</label>
    <input type="text" name="location" value="<?= e($job['location']) ?>">
    <label>Type</label>
    <select name="type">
      <?php foreach ($types as $t): ?>
        <option <?= $t === $job['type'] ? 'selected' : '' ?>><?= e($t) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Description</label>
    <textarea name="description" rows="5" required><?= e($job['description']) ?></textarea>
    <button type="submit">Save</button>
    <a class="btn secondary" href="jobs.php">Cancel</a>
  </form>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
