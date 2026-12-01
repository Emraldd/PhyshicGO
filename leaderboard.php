<?php
require_once 'config.php';$u=current_user($pdo);$top=$pdo->query('SELECT id,username,rating FROM users ORDER BY rating DESC, id ASC LIMIT 20')->fetchAll();
$q=$pdo->prepare('SELECT COUNT(*)+1 FROM users WHERE rating>?');$q->execute([$u['rating']]);$place=(int)$q->fetchColumn();$pageTitle='Рейтинг';require 'header.php';?>
<div class="page-heading"><span class="eyebrow">СОРЕВНОВАНИЕ</span><h1>🏆 Таблица лидеров</h1><p class="muted">Топ-20 игроков PhysicGo по рейтингу.</p></div>
<section class="card"><div class="leaderboard"><?php foreach($top as $i=>$player):?><div class="leader-row <?=$player['id']==$u['id']?'you':''?>"><span class="rank"><?=$i+1?></span><span class="leader-avatar"><?=$i===0?'👑':'👤'?></span><b><?=e($player['username'])?> <?=$player['id']==$u['id']?'(ты)':''?></b><strong>⭐ <?=number_format((int)$player['rating'])?></strong></div><?php endforeach;?></div>
<div class="your-place"><span>Твоё место</span><b>#<?=$place?></b><strong>⭐ <?=number_format((int)$u['rating'])?></strong></div></section>
<?php require 'footer.php'; ?>
