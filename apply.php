<?php
require_once 'includes/functions.php';
require_login();
$jobId = (int)($_GET['job_id'] ?? $_POST['job_id'] ?? 0);

$stmt = $pdo->prepare('SELECT j.*, c.name AS company_name FROM jobs j JOIN companies c ON c.id = j.company_id WHERE j.id = ?');
$stmt->execute([$jobId]);
$job = $stmt->fetch();
if (!$job) { header('Location: jobs.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = trim($_POST['cover_note'] ?? '');
    if ($note === '') $errors[] = 'Please write a short cover note.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO applications (job_id, user_id, cover_note) VALUES (?, ?, ?)');
            $stmt->execute([$jobId, $_SESSION['user_id'], $note]);
            flash('Application sent.');
            header('Location: applications.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = 'You already applied to this job.';
        }
    }
}
$pageTitle = 'Apply';
include 'includes/header.php';
?>
<div class="card narrow">
  <h2>Apply: <?= e($job['title']) ?></h2>
  <p class="muted"><?= e($job['company_name']) ?></p>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" class="validate" novalidate>
    <input type="hidden" name="job_id" value="<?= $jobId ?>">
    <label>Cover note</label>
    <textarea name="cover_note" rows="5" required></textarea>
    <button type="submit">Send application</button>
    <a class="btn secondary" href="jobs.php">Cancel</a>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
