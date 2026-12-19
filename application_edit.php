<?php
require_once 'includes/functions.php';
require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT a.*, j.title FROM applications a JOIN jobs j ON j.id = a.job_id WHERE a.id = ? AND a.user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$app = $stmt->fetch();
if (!$app) { header('Location: applications.php'); exit; }

$statuses = ['Pending', 'Accepted', 'Rejected'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = trim($_POST['cover_note'] ?? '');
    $status = $_POST['status'] ?? '';
    if ($note === '') $errors[] = 'Cover note is required.';
    if (!in_array($status, $statuses, true)) $errors[] = 'Invalid status.';

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE applications SET cover_note = ?, status = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$note, $status, $id, $_SESSION['user_id']]);
        flash('Application updated.');
        header('Location: applications.php');
        exit;
    }
    $app['cover_note'] = $note;
    $app['status'] = $status;
}
$pageTitle = 'Edit application';
include 'includes/header.php';
?>
<div class="card narrow">
  <h2>Edit application: <?= e($app['title']) ?></h2>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" class="validate" novalidate>
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Cover note</label>
    <textarea name="cover_note" rows="5" required><?= e($app['cover_note']) ?></textarea>
    <label>Status</label>
    <select name="status">
      <?php foreach ($statuses as $s): ?>
        <option <?= $s === $app['status'] ? 'selected' : '' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Save</button>
    <a class="btn secondary" href="applications.php">Cancel</a>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
