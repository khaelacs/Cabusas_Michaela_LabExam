<?php
require __DIR__.'/../app/bootstrap.php'; require __DIR__.'/../app/layout.php';
if (!isset($_SESSION['user'])) redirect('login.php');
$user=$_SESSION['user']; $success=get_flash(); page_start('My Account'); ?>
<main class="auth-layout login-layout"><?php hero('Welcome to MediLuna','You are now signed in to your account.','login.jpg','MediLuna pharmacy workspace'); ?>
<section class="form-card login-card account-card"><h1>Welcome, <?= e($user['name']) ?>!</h1><div class="alert success" role="status"><?= e($success ?: 'You are logged in.') ?></div><p class="intro">Your account has been authenticated successfully.</p><p>Signed in as <strong><?= e($user['email']) ?></strong></p><form action="logout.php" method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="button submit" type="submit">Log Out</button></form></section></main>
<?php page_end(); ?>
