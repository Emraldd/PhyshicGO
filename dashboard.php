<?php
require_once 'config.php';require_once 'course.php';$u=current_user($pdo);
$rows = catalog($pdo,$u['id']);
$next = next_lesson($rows);
$stage = stage_progress($rows);
$done = count(array_filter(array_column($rows,'completed_at')));
$percent = (int)round(100*$stage['done']/max(1,$stage['total']));
$due = (int)query_db($pdo,'SELECT COUNT(*) FROM topic_reviews WHERE user_id=? AND due_on<=CURDATE()',[$u['id']])->fetchColumn();
$pageTitle='Главная';require 'header.php';?>
<section class="hero"><div><span class="eyebrow">ТВОЯ ВСЕЛЕННАЯ ЗНАНИЙ</span><h1>Физика начинается<br>с одного шага.</h1><p class="muted">Короткие уроки, практика и игровой прогресс — от нуля до уверенного понимания.</p><a class="btn primary" href="<?=$next ? 'theory.php?lesson='.$next['id'] : 'lessons.php'?>"><?=$next ? 'Продолжить обучение →' : 'Карта обучения'?></a></div><div class="orb">⚛</div></section>
<div class="stats"><div class="stat"><small>РЕЙТИНГ</small><strong>⭐ <?=number_format((int)$u['rating'])?></strong></div><div class="stat"><small>УРОКОВ ПРОЙДЕНО</small><strong><?= $done ?>/<?=count($rows)?></strong></div><div class="stat"><small>ТЕКУЩИЙ ЭТАП</small><strong><?=e($stage['name'])?></strong></div></div>
<section class="card"><div class="section-head"><div><span class="eyebrow">ТВОЙ ПРОГРЕСС</span><h2><?=e($stage['name'])?> этап</h2></div><b><?=$percent?>%</b></div><div class="progress"><span style="width:<?=$percent?>%"></span></div><p class="muted"><?=$stage['done']?> из <?=$stage['total']?> заданий завершено.</p><a href="lessons.php" class="text-link">Открыть карту обучения →</a></section>
<section class="card"><h2>Повторить</h2><p>Тем на сегодня: <?=$due?>.</p>
<?php if ($due): ?><form action="submit.php" method="post">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<button name="start" value="review" class="btn primary">Начать повторение</button>
</form><?php else: ?><p class="muted">После первого урока его тема появится здесь на следующий день.</p><?php endif; ?></section>
<div class="tiles"><a class="tile" href="profile.php"><span>👤</span><b>Мой профиль</b><small>Статистика и достижения</small></a><a class="tile" href="leaderboard.php"><span>🏆</span><b>Рейтинг</b><small>Сравни прогресс</small></a><a class="tile pro-tile" href="pro.php"><span>💎</span><b>PhysicGo Pro</b><small>Больше возможностей</small></a></div>
<?php require 'footer.php'; ?>
