<?php
require __DIR__.'/../app/bootstrap.php';
require __DIR__.'/../app/layout.php';
if (isset($_SESSION['user'])) redirect('dashboard.php');
$errors=[]; $success=get_flash(); $email=is_string($_COOKIE['remember_email']??null)?$_COOKIE['remember_email']:''; $remember=$email!=='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=strtolower(trim(post('email'))); $password=post('password'); $remember=post('remember')==='1';
    if (!valid_csrf()) $errors['general']='Your form expired. Please try again.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254) $errors['email']='Please enter a valid email address.';
    if ($password==='') $errors['password']='Please enter your password.';
    if (!$errors) {
        try {
            $user=account_store(function(array &$users) use($email): ?array { foreach($users as $u) if($u['email']===$email) return $u; return null; });
            if ($user && strlen($password)<=72 && !str_contains($password,"\0") && password_verify($password,$user['password_hash'])) {
                session_regenerate_id(true); $_SESSION['user']=['name'=>$user['name'],'email'=>$user['email']]; unset($_SESSION['csrf']);
                setcookie('remember_email',$remember?$email:'',['expires'=>$remember?time()+30*86400:time()-3600,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
                flash('Login successful!'); redirect('dashboard.php');
            }
            $errors['general']='Incorrect email or password.';
        } catch(Throwable $ex) { error_log($ex->getMessage()); $errors['general']='Unable to log in. Please try again.'; }
    }
}
page_start('Login'); ?>
<main class="auth-layout login-layout">
<?php hero('Welcome back!','Your health essentials are just a few clicks away. Log in to manage your orders and prescriptions.','login.jpg','Laptop, medicine and MediLuna bag on a pharmacy counter'); ?>
<section class="form-card login-card"><h1>Log in</h1><p class="intro">Access your MediLuna account to manage your orders and prescriptions.</p>
<?php if($success!==''): ?><div class="alert success" role="status"><?= e($success) ?></div><?php endif; ?>
<?php if(isset($errors['general'])): ?><div class="alert error" role="alert"><?= e($errors['general']) ?></div><?php endif; ?>
<form method="post" action="login.php" novalidate><input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<div class="field"><label for="email">EMAIL</label><input id="email" name="email" type="email" autocomplete="email" value="<?= e($email) ?>" placeholder="Enter email address" required<?= error_attrs($errors,'email') ?>><?php field_error($errors,'email'); ?></div>
<?php password_field('password','PASSWORD','Enter your password',$errors,'current-password'); ?>
<div class="login-options"><label class="remember"><input type="checkbox" name="remember" value="1" <?= $remember?'checked':'' ?>> Remember email</label></div>
<button type="submit" class="button submit">Log In</button></form><p class="switch">Don't have an account? <a href="register.php">Sign Up</a></p></section></main>
<?php page_end(); ?>
