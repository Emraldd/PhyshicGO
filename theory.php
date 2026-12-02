<?php
require 'config.php';
require 'course.php';
$user = current_user($pdo)['id'];
$lesson = next_lesson(catalog($pdo,$user));
if (!$lesson || $lesson['id'] != ($_GET['lesson'] ?? 0)) go('lessons.php');
$blocks = query_db($pdo,'SELECT heading,body FROM theory_blocks WHERE lesson_id=? ORDER BY position',[$lesson['id']])->fetchAll();
$pageTitle = $lesson['title'];
require 'header.php';
?>
<a href="lessons.php" class="text-link">← Карта обучения</a>
<div class="page-heading"><small><?=e($lesson['stage'])?> этап · около 5 минут</small><h1><?=e($pageTitle)?></h1></div>
<?php foreach ($blocks as $index=>$block): ?>
<section class="card theory-step" id="block-<?=$index+1?>" tabindex="-1">
    <small>Теория · <?=$index+1?> из <?=count($blocks)?></small>
    <h2><?=e($block['heading'])?></h2><p><?=e($block['body'])?></p>
    <?php if ($index+1<count($blocks)): ?><a class="btn secondary" href="#block-<?=$index+2?>">Дальше ↓</a><?php endif; ?>
</section>
<?php endforeach; ?>
<form action="submit.php" method="post">
    <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
    <input type="hidden" name="lesson" value="<?=$lesson['id']?>">
    <button class="btn primary" name="start" value="lesson">Перейти к практике →</button>
</form>
<?php require 'footer.php'; ?>
