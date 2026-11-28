<?php
require_once __DIR__.'/config/config.php'; require_login(); verify_csrf();
$code=strtoupper(trim($_POST['product_code']??'')); $uid=current_user()['id'];
if ($code==='' || strlen($code)>40) { flash('error','Please enter a valid product code.'); redirect('/dashboard.php'); }
try {
 $pdo=db(); $pdo->beginTransaction();
 $q=$pdo->prepare('SELECT * FROM product_codes WHERE code_hash=? FOR UPDATE'); $q->execute([hash('sha256',$code)]); $product=$q->fetch();
 if (!$product) { $pdo->rollBack(); log_security($uid,'invalid_product_code','Invalid product code submitted'); flash('error','This product code is invalid or unavailable.'); redirect('/dashboard.php'); }
 if ($product['status']!=='active' || ($product['expires_at'] && strtotime($product['expires_at'])<time())) {
  $pdo->rollBack(); log_security($uid,'unavailable_product_code','Inactive, expired or used code submitted'); flash('error','This product code has already been used or is no longer valid.'); redirect('/dashboard.php');
 }
 $ins=$pdo->prepare('INSERT INTO code_redemptions(product_code_id,user_id,points_awarded,created_at) VALUES(?,?,?,NOW())');
 $ins->execute([$product['id'],$uid,$product['points']]);
 $pdo->prepare("UPDATE product_codes SET status='redeemed' WHERE id=?")->execute([$product['id']]);
 $pdo->prepare("INSERT INTO point_transactions(user_id,points_delta,transaction_type,reference_id,note,created_at) VALUES(?,?,'earn',?,'Verified product purchase',NOW())")->execute([$uid,$product['points'],$product['id']]);
 $pdo->commit(); flash('success','Purchase verified! '.$product['points'].' points have been added to your account.');
} catch(Throwable $e) {
 if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
 log_security($uid,'code_verification_error','A code verification transaction failed'); flash('error','We could not process this code. Please try again.');
}
redirect('/dashboard.php');
