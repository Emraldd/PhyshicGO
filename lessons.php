<?php
require 'config.php';
require 'course.php';
$rows = catalog($pdo,current_user($pdo)['id']);
$next = next_lesson($rows);
$pageTitle = 'Карта обучения';
require 'header.php';
?>
<h1>Карта обучения</h1>
<?php $stage = null; foreach ($rows as $lesson): ?>
    <?php if ($stage !== $lesson['stage_id']): $stage=$lesson['stage_id']; ?>
        <h2><?=e($lesson['stage'])?> этап</h2>
    <?php endif; ?>
    <article class="lesson-row">
        <div class="lesson-number"><?=$lesson['position']?></div>
        <div class="lesson-info"><b><?=e($lesson['title'])?></b></div>
        <?php if ($lesson['completed_at']): ?><span>✓ Пройден</span>
        <?php elseif ($lesson['id']===$next['id']): ?><a class="btn primary small" href="theory.php?lesson=<?=$lesson['id']?>">Начать</a>
        <?php else: ?><span>Закрыто</span><?php endif; ?>
    </article>
<?php endforeach; ?>
<?php require 'footer.php'; ?>
