<?php
require_once 'config.php';require 'course.php';$u=current_user($pdo);$n=(int)($_GET['lesson']??1);
if(!isset($lessons[$n])){http_response_code(404);exit('Урок не найден');}
$q=$pdo->prepare('SELECT 1 FROM lesson_progress WHERE user_id=? AND lesson_no=?');$q->execute([$u['id'],$n]);if($q->fetch()){flash('Это задание уже выполнено.','info');header('Location: lessons.php');exit;}
$q=$pdo->prepare('SELECT COUNT(*) FROM lesson_progress WHERE user_id=?');$q->execute([$u['id']]);if($n>(int)$q->fetchColumn()+1){flash('Сначала выполни предыдущее задание!','error');header('Location: lessons.php');exit;}
$lesson=$lessons[$n];$pageTitle='Теория';require 'header.php';?>
<div class="lesson-top"><a href="lessons.php" class="text-link">← Все уроки</a><span class="pill">УРОК <?=$n?> / 10</span></div>
<section class="card theory-card"><span class="eyebrow">ТЕОРИЯ · 2 МИНУТЫ</span><h1><?=e($lesson['title'])?></h1><div class="theory-symbol">📘</div><p class="theory-text"><?=e($lesson['theory'])?></p>
<div class="tip"><b>Запомни</b><p>Не торопись: главное — понять идею, а не просто угадать ответ.</p></div>
<a class="btn primary full" href="exercise.php?lesson=<?=$n?>">Далее: перейти к заданиям →</a></section>
<?php require 'footer.php'; ?>
