<?php
require __DIR__.'/../app/bootstrap.php';
require __DIR__.'/../app/layout.php';
if (isset($_SESSION['user'])) redirect('dashboard.php');
$errors=[]; $name=''; $email=''; $agreed=false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=trim(post('name')); $email=strtolower(trim(post('email'))); $password=post('password'); $confirm=post('confirm'); $agreed=post('terms')==='1';
    if (!valid_csrf()) $errors['general']='Your form expired. Please try again.';
    if ($name==='' || strlen($name)>120) $errors['name']='Enter a full name.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254) $errors['email']='Please enter a valid email address.';
    if (strlen($password)<8 || strlen($password)>72 || str_contains($password,"\0") || !preg_match('/[A-Za-z]/',$password) || !preg_match('/[0-9]/',$password)) $errors['password']='Password must be at least 8 characters long, including at least one letter and one number.';
    if ($confirm==='' || $confirm!==$password) $errors['confirm']='Passwords do not match. Please confirm your password.';
    if (!$agreed) $errors['terms']='Please accept the Terms & Conditions and Privacy Policy.';
    if (!$errors) {
        try {
            $created=account_store(function(array &$users) use($name,$email,$password): bool {
                foreach($users as $u) if ($u['email']===$email) return false;
                $users[]=['name'=>$name,'email'=>$email,'password_hash'=>password_hash($password,PASSWORD_DEFAULT)];
                return true;
            });
            if ($created) { flash('Registration successful! You may now log in.'); redirect('login.php'); }
            $errors['email']='An account with this email already exists.';
        } catch (Throwable $ex) { error_log($ex->getMessage()); $errors['general']='Unable to save your account. Please try again.'; }
    }
}
page_start('Registration'); ?>
<main class="auth-layout registration-layout">
<?php hero('Better care starts here.','Join MediLuna and experience a more convenient way to access your medicines, anytime and anywhere.','registration.jpg','Woman using a smartphone beside a pharmacy bag'); ?>
<section class="form-card registration-card"><h1>Create an Account</h1><p class="intro">Join MediLuna to manage your orders and prescriptions</p>
<?php if(isset($errors['general'])): ?><div class="alert error" role="alert"><?= e($errors['general']) ?></div><?php endif; ?>
<form action="register.php" method="post" novalidate><input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<div class="field"><label for="name">FULL NAME</label><input id="name" name="name" type="text" autocomplete="name" placeholder="Enter your full name" value="<?= e($name) ?>" required<?= error_attrs($errors,'name') ?>><?php field_error($errors,'name'); ?></div>
<div class="field"><label for="email">EMAIL ADDRESS</label><input id="email" name="email" type="email" autocomplete="email" placeholder="Enter your email address" value="<?= e($email) ?>" required<?= error_attrs($errors,'email') ?>><?php field_error($errors,'email'); ?></div>
<?php password_field('password','PASSWORD','Create a password',$errors,'new-password'); password_field('confirm','CONFIRM PASSWORD','Re-enter your password',$errors,'new-password'); ?>
<div class="terms-row"><input id="terms-check" name="terms" type="checkbox" value="1" <?= $agreed?'checked':'' ?> required<?= error_attrs($errors,'terms') ?>><div><label for="terms-check">I agree to the </label><button class="text-link" type="button" data-dialog="terms">Terms &amp; Conditions</button> and <button class="text-link" type="button" data-dialog="privacy">Privacy Policy.</button></div></div><?php field_error($errors,'terms'); ?>
<button class="button submit" type="submit">Create Account</button></form><p class="switch">Already have an account? <a href="login.php">Log In</a></p></section></main>
<?php page_end(); ?>
