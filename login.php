<?php
require_once __DIR__.'/config/config.php';
if (current_user()) redirect('/dashboard.php');
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
 $q=db()->prepare('SELECT * FROM users WHERE email=? AND is_active=1'); $q->execute([$email]); $user=$q->fetch();
 if ($user && password_verify($password,$user['password_hash'])) { login_user($user); redirect('/dashboard.php'); }
 log_security($user ? (int)$user['id'] : null,'login_failed','Failed login for '.substr($email,0,150)); flash('error','Email or password is incorrect.');
}
page_header('Sign in'); ?>
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">WELCOME BACK</span><h1>Sign in</h1><p class="muted">Your rewards are waiting.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email address<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn primary full">Sign in</button></form><p class="muted center">New here? <a href="register.php">Create an account</a></p></div></div>
<?php page_footer(); ?>
