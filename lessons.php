<?php
require_once 'config.php';require 'course.php';$u=current_user($pdo);
$q=$pdo->prepare('SELECT lesson_no FROM lesson_progress WHERE user_id=?');$q->execute([$u['id']]);$done=array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN));$next=count($done)+1;
$pageTitle='Уроки';require 'header.php';?>
<div class="page-heading"><span class="eyebrow">КАРТА ОБУЧЕНИЯ</span><h1>🪵 Деревянный этап</h1><p class="muted">Пройди все испытания, чтобы открыть следующий уровень.</p></div>
<div class="lesson-list"><?php foreach($lessons as $n=>$lesson):$complete=in_array($n,$done,true);$locked=$n>$next;?><article class="lesson-row <?=$complete?'complete':''?> <?=$locked?'locked':''?>">
<div class="lesson-number"><?=$complete?'✓':($n===10?'👑':$n)?></div><div class="lesson-info"><small><?=$n===10?'БОСС ЭТАПА':'УРОК '.$n?></small><b><?=e($lesson['title'])?></b></div>
<?php if($complete): ?><span class="status">Выполнено</span><?php elseif($locked): ?><span class="status">🔒 Закрыто</span><?php else: ?><a class="btn small primary" href="theory.php?lesson=<?=$n?>">Начать</a><?php endif; ?>
</article><?php endforeach; ?></div>
<?php require 'footer.php'; ?>
