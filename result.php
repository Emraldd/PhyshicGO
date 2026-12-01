<?php
require_once 'config.php';$u=current_user($pdo);$r=$_SESSION['result']??$_SESSION['retry']??null;unset($_SESSION['result'],$_SESSION['retry']);if(!$r){header('Location: lessons.php');exit;}
$passed=isset($r['reward']);$q=$pdo->prepare('SELECT completed_count FROM daily_activity WHERE user_id=? AND activity_date=CURDATE()');$q->execute([$u['id']]);$daily=(int)($q->fetchColumn()?:0);$pageTitle='Результат';require 'header.php';?>
<section class="result-card card"><div class="result-icon"><?=$passed?'🎉':'📚'?></div><span class="eyebrow">РЕЗУЛЬТАТ УРОКА</span><h1><?=$passed?'Задание выполнено!':'Почти получилось!'?></h1>
<p class="muted">Правильных ответов: <?=$r['correct']?> из <?=$r['total']?></p>
<?php if($passed):?><div class="reward">⭐ +<?=$r['reward']?> рейтинга</div><p>Твой рейтинг: <b><?=number_format((int)$u['rating'])?></b></p><p class="muted">Бесплатных завершений осталось сегодня: <?=max(0,5-$daily)?></p><?php else:?><p class="muted">Нужно правильно ответить минимум на <?=($r['lesson']===10?3:2)?> вопроса. Повтори теорию и попробуй ещё раз.</p><?php endif;?>
<div class="review"><?php foreach($r['details'] as $d):?><div class="review-item"><b><?=$d['ok']?'✓':'✕'?> <?=e($d['question'])?></b><small><?=e($d['why'])?></small></div><?php endforeach;?></div>
<div class="result-actions"><a class="btn secondary" href="dashboard.php">На главную</a><a class="btn primary" href="<?=$passed?'lessons.php':'theory.php?lesson='.$r['lesson']?>"><?=$passed?'Следующее задание':'Повторить урок'?></a></div></section>
<?php require 'footer.php'; ?>
