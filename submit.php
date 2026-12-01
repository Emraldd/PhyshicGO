<?php
require_once 'config.php';require 'course.php';$u=current_user($pdo);
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: lessons.php');exit;}verify_csrf();
$n=(int)($_POST['lesson']??0);$answers=$_POST['answers']??[];
if(!isset($lessons[$n])){exit('Некорректный урок');}
$q=$pdo->prepare('SELECT COUNT(*) FROM lesson_progress WHERE user_id=?');$q->execute([$u['id']]);if($n>(int)$q->fetchColumn()+1){flash('Сначала выполни предыдущее задание!','error');header('Location: lessons.php');exit;}
$q=$pdo->prepare('SELECT 1 FROM lesson_progress WHERE user_id=? AND lesson_no=?');$q->execute([$u['id'],$n]);if($q->fetch()){header('Location: lessons.php');exit;}
$questions=$lessons[$n]['questions'];$correct=0;$details=[];
foreach($questions as $i=>$question){$chosen=isset($answers[$i])?(int)$answers[$i]:-1;$ok=$chosen===$question['correct'];if($ok)$correct++;$details[]=['question'=>$question['q'],'ok'=>$ok,'why'=>$question['why']];}
$minimum=($n===10)?3:ceil(count($questions)*0.5);
if($correct<$minimum){$_SESSION['retry']=['lesson'=>$n,'correct'=>$correct,'total'=>count($questions),'details'=>$details];header('Location: result.php');exit;}
$baseReward=20+($correct*5);$reward=$baseReward;
try{$pdo->beginTransaction();
$q=$pdo->prepare('INSERT INTO lesson_progress(user_id,lesson_no,rating_earned) VALUES(?,?,?)');$q->execute([$u['id'],$n,$reward]);
$q=$pdo->prepare('UPDATE users SET rating=rating+?, completed_lessons=completed_lessons+1 WHERE id=?');$q->execute([$reward,$u['id']]);
$q=$pdo->prepare('INSERT INTO daily_activity(user_id,activity_date,completed_count) VALUES(?,CURDATE(),1) ON DUPLICATE KEY UPDATE completed_count=completed_count+1');$q->execute([$u['id']]);
$pdo->commit();
}catch(Throwable $e){$pdo->rollBack();exit('Не удалось сохранить результат. Попробуйте ещё раз.');}
$_SESSION['result']=['lesson'=>$n,'correct'=>$correct,'total'=>count($questions),'reward'=>$reward,'details'=>$details];
header('Location: result.php');exit;
