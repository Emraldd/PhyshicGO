<?php
require_once 'config.php';require 'course.php';$u=current_user($pdo);
$q=$pdo->prepare('SELECT COUNT(*) FROM lesson_progress WHERE user_id=?');$q->execute([$u['id']]);$done=(int)$q->fetchColumn();$stage=$done>=10?'Каменный':'Деревянный';
$achievements=[
 ['🎯','Первый шаг','Выполнить 1 задание',$done>=1],
 ['📚','Ученик','Выполнить 5 заданий',$done>=5],
 ['🏆','Первый этап','Завершить деревянный этап',$done>=10],
 ['⚡','Без ошибок','Выполнить задание без ошибок',false],
 ['🔥','Постоянство','Завершить 3 задания',$done>=3],
 ['🧠','Любознательный','Выполнить 10 заданий',$done>=10]
];$pageTitle='Профиль';require 'header.php';?>
<section class="profile-hero card"><div class="avatar">👤</div><div><span class="eyebrow">ПРОФИЛЬ ИГРОКА</span><h1><?=e($u['username'])?></h1><p class="muted">ID игрока: #<?=str_pad((string)$u['id'],6,'0',STR_PAD_LEFT)?></p></div><div class="profile-rating">⭐ <?=number_format((int)$u['rating'])?></div></section>
<div class="stats"><div class="stat"><small>РЕЙТИНГ</small><strong>⭐ <?=number_format((int)$u['rating'])?></strong></div><div class="stat"><small>УРОКИ</small><strong><?=$done?></strong></div><div class="stat"><small>ЭТАП</small><strong><?=$stage?></strong></div></div>
<section class="card"><span class="eyebrow">КОЛЛЕКЦИЯ</span><h2>Достижения</h2><div class="achievements"><?php foreach($achievements as $a):?><div class="achievement <?=$a[3]?'unlocked':'locked'?>"><span><?=$a[0]?></span><b><?=e($a[1])?></b><small><?=e($a[2])?></small><em><?=$a[3]?'Получено':'Не получено'?></em></div><?php endforeach;?></div></section>
<?php require 'footer.php'; ?>
