<?php
// One place for all deletes. Only accepts POST and only known types.
require_once 'includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: jobs.php'); exit; }

$type = $_POST['type'] ?? '';
$id = (int)($_POST['id'] ?? 0);

if ($type === 'company') {
    $stmt = $pdo->prepare('DELETE FROM companies WHERE id = ?');
    $stmt->execute([$id]);
    flash('Company deleted.');
    header('Location: companies.php');
} elseif ($type === 'job') {
    $stmt = $pdo->prepare('DELETE FROM jobs WHERE id = ?');
    $stmt->execute([$id]);
    flash('Job deleted.');
    header('Location: jobs.php');
} elseif ($type === 'application') {
    $stmt = $pdo->prepare('DELETE FROM applications WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $_SESSION['user_id']]);
    flash('Application withdrawn.');
    header('Location: applications.php');
} else {
    header('Location: jobs.php');
}
exit;
