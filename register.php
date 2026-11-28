<?php
require_once __DIR__.'/config/config.php';
if (current_user()) redirect('/dashboard.php');
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) flash('error','Enter a name, valid email and password of at least 8 characters.');
 else {
  try { $q=db()->prepare("INSERT INTO users(name,email,password_hash,role,created_at) VALUES(?,?,?,'customer',NOW())"); $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); login_user(['id'=>(int)db()->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'customer']); redirect('/dashboard.php'); }
  catch(PDOException $e) { flash('error',$e->getCode()==='23000'?'An account with this email already exists.':'Registration could not be completed.'); }
 }
}
page_header('Create account'); ?>
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">GET STARTED</span><h1>Create your account</h1><p class="muted">Start collecting points with every verified purchase.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Full name<input name="name" maxlength="100" required value="<?=e($_POST['name']??'')?>"></label><label>Email address<input type="email" name="email" required value="<?=e($_POST['email']??'')?>"></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="btn primary full">Create account</button></form><p class="muted center">Already registered? <a href="login.php">Sign in</a></p></div></div>
<?php page_footer(); ?>
