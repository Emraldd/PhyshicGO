<?php
require_once 'config.php';require 'course.php';$u=current_user($pdo);$n=(int)($_GET['lesson']??1);
if(!isset($lessons[$n])){http_response_code(404);exit('Урок не найден');}
$q=$pdo->prepare('SELECT 1 FROM lesson_progress WHERE user_id=? AND lesson_no=?');$q->execute([$u['id'],$n]);if($q->fetch()){flash('Задание уже выполнено.','info');header('Location: lessons.php');exit;}
$q=$pdo->prepare('SELECT COUNT(*) FROM lesson_progress WHERE user_id=?');$q->execute([$u['id']]);if($n>(int)$q->fetchColumn()+1){flash('Сначала выполни предыдущее задание!','error');header('Location: lessons.php');exit;}
$q=$pdo->prepare('SELECT completed_count FROM daily_activity WHERE user_id=? AND activity_date=CURDATE()');$q->execute([$u['id']]);$daily=(int)($q->fetchColumn()?:0);
if($daily>=5){flash('На сегодня бесплатный лимит завершённых заданий исчерпан. Загляни в PhysicGo Pro!','error');header('Location: pro.php');exit;}
$lesson=$lessons[$n];$pageTitle='Практика';require 'header.php';?>
<div class="lesson-top"><a href="theory.php?lesson=<?=$n?>" class="text-link">← К теории</a><span class="pill">ПРАКТИКА · <?=$n?>/10</span></div>
<section class="card quiz-card"><div class="quiz-head"><div><span class="eyebrow"><?=$n===10?'БОСС-БИТВА':'ПРОВЕРЬ СЕБЯ'?></span><h1><?=e($lesson['title'])?></h1></div><span class="quiz-count" id="quizCount">1 / <?=count($lesson['questions'])?></span></div>
<form id="quizForm" method="post" action="submit.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="lesson" value="<?=$n?>">
<?php foreach($lesson['questions'] as $i=>$question):?><fieldset class="question" <?=$i===0?'':'hidden'?> data-question="<?=$i?>"><legend><?=($i+1)?>. <?=e($question['q'])?></legend><?php foreach($question['a'] as $j=>$answer):?><label class="answer"><input type="radio" name="answers[<?=$i?>]" value="<?=$j?>" required><span><?=e($answer)?></span></label><?php endforeach; ?></fieldset><?php endforeach;?>
<div class="quiz-actions"><button type="button" id="nextQuestion" class="btn primary">Далее →</button><button type="submit" id="finishQuiz" class="btn primary" hidden>Завершить задание</button></div>
</form></section><script>window.quizTotal=<?=count($lesson['questions'])?>;</script>
<?php require 'footer.php'; ?>
