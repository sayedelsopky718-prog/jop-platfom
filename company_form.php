<?php
require_once 'includes/functions.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$company = ['name' => '', 'city' => '', 'website' => ''];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM companies WHERE id = ?');
    $stmt->execute([$id]);
    $company = $stmt->fetch();
    if (!$company) { header('Location: companies.php'); exit; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company['name'] = trim($_POST['name'] ?? '');
    $company['city'] = trim($_POST['city'] ?? '');
    $company['website'] = trim($_POST['website'] ?? '');

    if ($company['name'] === '') $errors[] = 'Company name is required.';

    if (!$errors) {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE companies SET name = ?, city = ?, website = ? WHERE id = ?');
            $stmt->execute([$company['name'], $company['city'], $company['website'], $id]);
            flash('Company updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO companies (name, city, website, created_by) VALUES (?, ?, ?, ?)');
            $stmt->execute([$company['name'], $company['city'], $company['website'], $_SESSION['user_id']]);
            flash('Company added.');
        }
        header('Location: companies.php');
        exit;
    }
}
$pageTitle = $id ? 'Edit company' : 'Add company';
include 'includes/header.php';
?>
<div class="card narrow">
  <h2><?= e($pageTitle) ?></h2>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" class="validate" novalidate>
    <label>Name</label>
    <input type="text" name="name" value="<?= e($company['name']) ?>" required>
    <label>City</label>
    <input type="text" name="city" value="<?= e($company['city']) ?>">
    <label>Website</label>
    <input type="text" name="website" value="<?= e($company['website']) ?>">
    <button type="submit">Save</button>
    <a class="btn secondary" href="companies.php">Cancel</a>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
