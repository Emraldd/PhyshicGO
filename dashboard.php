<?php
require_once 'config.php';require_once 'course.php';$u=current_user($pdo);
$q=$pdo->prepare('SELECT COUNT(*) FROM lesson_progress WHERE user_id=?');$q->execute([$u['id']]);$done=(int)$q->fetchColumn();
$next=min(10,$done+1);$percent=(int)round($done/10*100);
$pageTitle='Главная';require 'header.php';?>
<section class="hero"><div><span class="eyebrow">ТВОЯ ВСЕЛЕННАЯ ЗНАНИЙ</span><h1>Физика начинается<br>с одного шага.</h1><p class="muted">Короткие уроки, практика и игровой прогресс — от нуля до уверенного понимания.</p><a class="btn primary" href="lessons.php">Продолжить обучение →</a></div><div class="orb">⚛</div></section>
<div class="stats"><div class="stat"><small>РЕЙТИНГ</small><strong>⭐ <?=number_format((int)$u['rating'])?></strong></div><div class="stat"><small>УРОКОВ ПРОЙДЕНО</small><strong><?= $done ?>/10</strong></div><div class="stat"><small>ТЕКУЩИЙ ЭТАП</small><strong>🪵 Деревянный</strong></div></div>
<section class="card"><div class="section-head"><div><span class="eyebrow">ТВОЙ ПРОГРЕСС</span><h2>Деревянный этап</h2></div><b><?=$percent?>%</b></div><div class="progress"><span style="width:<?=$percent?>%"></span></div><p class="muted"><?= $done ?> из 10 заданий завершено.</p><a href="lessons.php" class="text-link">Открыть карту обучения →</a></section>
<div class="tiles"><a class="tile" href="profile.php"><span>👤</span><b>Мой профиль</b><small>Статистика и достижения</small></a><a class="tile" href="leaderboard.php"><span>🏆</span><b>Рейтинг</b><small>Сравни прогресс</small></a><a class="tile pro-tile" href="pro.php"><span>💎</span><b>PhysicGo Pro</b><small>Больше возможностей</small></a></div>
<?php require 'footer.php'; ?>
