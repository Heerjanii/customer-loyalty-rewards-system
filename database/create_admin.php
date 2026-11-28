<?php
// Run once from a browser after importing schema.sql, then DELETE this file.
// Example: http://localhost/loyalbox/database/create_admin.php
require_once dirname(__DIR__).'/config/config.php';
$email='admin@loyalbox.local'; $password='ChangeMe123!';
$q=db()->prepare('SELECT id FROM users WHERE email=?');$q->execute([$email]);
if(!$q->fetch()){$q=db()->prepare("INSERT INTO users(name,email,password_hash,role,created_at) VALUES('Factory Admin',?,?, 'admin',NOW())");$q->execute([$email,password_hash($password,PASSWORD_DEFAULT)]);}
echo 'Admin account ready.<br>Email: '.e($email).'<br>Temporary password: '.e($password).'<br><b>Change this password immediately and delete this file.</b>';
