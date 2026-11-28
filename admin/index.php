<?php
require_once dirname(__DIR__).'/config/config.php'; require_admin();
$pdo=db(); $customers=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$codes=(int)$pdo->query("SELECT COUNT(*) FROM code_redemptions")->fetchColumn();
$issued=(int)$pdo->query("SELECT COALESCE(SUM(points_delta),0) FROM point_transactions WHERE points_delta>0")->fetchColumn();
$redeemed=(int)$pdo->query("SELECT COALESCE(SUM(-points_delta),0) FROM point_transactions WHERE points_delta<0")->fetchColumn();
$pending=(int)$pdo->query("SELECT COUNT(*) FROM reward_redemptions WHERE status='pending'")->fetchColumn();
$events=$pdo->query('SELECT se.*,u.email FROM security_events se LEFT JOIN users u ON u.id=se.user_id ORDER BY se.created_at DESC LIMIT 10')->fetchAll();
page_header('Admin dashboard'); ?>
<div class="page-heading"><div><span class="eyebrow">FACTORY OWNER CONSOLE</span><h1>Programme overview.</h1><p class="muted">Monitor loyalty activity and manage the programme.</p></div></div>
<div class="stats"><div class="stat-card dark"><span>CUSTOMERS</span><strong><?=$customers?></strong><small>Registered accounts</small></div><div class="stat-card"><span>VERIFIED CODES</span><strong><?=$codes?></strong><small>Successful purchases</small></div><div class="stat-card"><span>POINTS ISSUED</span><strong><?=number_format($issued)?></strong><small>Total earned</small></div><div class="stat-card"><span>POINTS REDEEMED</span><strong><?=number_format($redeemed)?></strong><small>Including pending rewards</small></div></div>
<div class="admin-links"><a class="panel" href="rewards.php"><b>Manage rewards →</b><small>Create, edit, activate and control stock</small></a><a class="panel" href="codes.php"><b>Product codes →</b><small>Generate and monitor one-time codes</small></a><a class="panel" href="redemptions.php"><b>Redemptions →</b><small>Review and fulfil customer requests</small></a><a class="panel" href="customers.php"><b>Customers →</b><small>Review customer balances and activity</small></a></div>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">SECURITY MONITOR</span><h2>Recent suspicious events</h2></div></div><?php if(!$events):?><p class="empty">No security events recorded.</p><?php else:foreach($events as $ev):?><div class="list-row"><div><b><?=e($ev['event_type'])?></b><small><?=e($ev['email']??'Unknown user')?> · <?=e($ev['detail'])?></small></div><small><?=e($ev['created_at'])?></small></div><?php endforeach;endif;?></section>
<?php page_footer(); ?>
