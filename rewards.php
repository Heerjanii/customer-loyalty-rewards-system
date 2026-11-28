<?php
require_once __DIR__.'/config/config.php'; require_login();
$rewards=db()->query("SELECT * FROM rewards WHERE is_active=1 AND (stock IS NULL OR stock>0) ORDER BY points_required")->fetchAll();
$balance=points_balance(current_user()['id']); page_header('Rewards'); ?>
<div class="page-heading"><div><span class="eyebrow">MAKE YOUR POINTS COUNT</span><h1>Rewards worth earning.</h1><p class="muted">Choose a reward and redeem it when you have enough points.</p></div><div class="balance-pill"><?=number_format($balance)?> points available</div></div>
<div class="reward-grid"><?php foreach($rewards as $r):?><article class="reward-card"><div class="reward-symbol">✧</div><span class="eyebrow"><?=number_format($r['points_required'])?> POINTS</span><h2><?=e($r['name'])?></h2><p class="muted"><?=e($r['description'])?></p><form method="post" action="redeem.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="reward_id" value="<?=$r['id']?>"><button class="btn <?=($balance >= $r['points_required']?'primary':'secondary')?> full" <?=($balance < $r['points_required']?'disabled':'')?>><?=($balance >= $r['points_required']?'Redeem reward':'Not enough points')?></button></form></article><?php endforeach;?></div>
<?php if(!$rewards):?><div class="panel empty">No rewards are available right now. Please check again later.</div><?php endif;?>
<?php page_footer(); ?>
