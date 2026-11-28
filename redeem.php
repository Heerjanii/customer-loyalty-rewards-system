<?php
require_once __DIR__.'/config/config.php'; require_login(); verify_csrf();
$uid=current_user()['id']; $rid=(int)($_POST['reward_id']??0); $pdo=db();
try {
 $pdo->beginTransaction();
 $q=$pdo->prepare('SELECT * FROM rewards WHERE id=? FOR UPDATE'); $q->execute([$rid]); $reward=$q->fetch();
 if (!$reward || !$reward['is_active'] || ($reward['stock']!==null && (int)$reward['stock']<1)) throw new RuntimeException('This reward is no longer available.');
 // Lock the customer row so simultaneous redemptions by this customer serialize.
 $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE')->execute([$uid]);
 $q=$pdo->prepare('SELECT COALESCE(SUM(points_delta),0) FROM point_transactions WHERE user_id=?'); $q->execute([$uid]); $balance=(int)$q->fetchColumn();
 if ($balance < (int)$reward['points_required']) throw new RuntimeException('You do not have enough points for this reward.');
 $q=$pdo->prepare("INSERT INTO reward_redemptions(user_id,reward_id,points_spent,status,created_at) VALUES(?,?,?,'pending',NOW())"); $q->execute([$uid,$rid,$reward['points_required']]); $redemptionId=(int)$pdo->lastInsertId();
 $q=$pdo->prepare("INSERT INTO point_transactions(user_id,points_delta,transaction_type,reference_id,note,created_at) VALUES(?,?,'redeem',?,'Reward redemption',NOW())"); $q->execute([$uid,-$reward['points_required'],$redemptionId]);
 if ($reward['stock']!==null) $pdo->prepare('UPDATE rewards SET stock=stock-1 WHERE id=?')->execute([$rid]);
 $pdo->commit(); flash('success','Reward requested successfully. Your redemption is pending admin fulfilment.');
} catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); flash('error',$e instanceof RuntimeException?$e->getMessage():'Redemption failed. Please try again.'); }
redirect('/rewards.php');
