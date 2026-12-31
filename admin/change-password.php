<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = (string)($_POST['current'] ?? '');
    $new = (string)($_POST['new'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');

    if (!password_verify($current, admin_password_hash())) {
        $error = 'Your current password is incorrect.';
    } elseif (strlen($new) < 12) {
        $error = 'Your new password must be at least 12 characters.';
    } elseif (strlen($new) > 72) {
        $error = 'Your new password is too long. Use 72 characters or fewer.';
    } elseif ($new !== $confirm) {
        $error = 'The two new passwords do not match.';
    } elseif ($new === $current) {
        $error = 'Choose a password different from your current one.';
    } else {
        set_admin_password($new);
        start_admin_session();
        header('Location: change-password?saved=1');
        exit;
    }
}

$pageTitle = 'Change Password';
$activeNav = 'password';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-topbar">
  <h1>Change Password</h1>
</div>

<?php if ($error): ?>
  <div class="alert alert-error admin-alert"><?= e($error) ?></div>
<?php elseif (isset($_GET['saved'])): ?>
  <div class="alert alert-success admin-alert">Your password has been changed. Use the new one next time you log in.</div>
<?php endif; ?>

<div class="admin-card admin-form-card">
  <form method="post">
    <div class="form-group">
      <label for="current">Current password</label>
      <input type="password" id="current" name="current" autocomplete="current-password" required>
    </div>
    <div class="form-group">
      <label for="new">New password (at least 12 characters)</label>
      <input type="password" id="new" name="new" minlength="12" maxlength="72" autocomplete="new-password" required>
    </div>
    <div class="form-group">
      <label for="confirm">New password again</label>
      <input type="password" id="confirm" name="confirm" minlength="12" maxlength="72" autocomplete="new-password" required>
    </div>
    <button type="submit" class="btn btn-primary">Save New Password</button>
  </form>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
