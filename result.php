<?php
require 'config.php';
require 'course.php';
$u = current_user($pdo);
try {
    $attempt = attempt_data($pdo,$u['id'],(int)($_GET['attempt'] ?? 0));
} catch (DomainException $error) {
    go('lessons.php');
}
if ($attempt['status']==='active') go('exercise.php?attempt='.$attempt['id']);
$items = attempt_items($pdo,$attempt['id']);
$pageTitle = ['reviewed'=>'Повторение завершено','passed'=>'Урок пройден!','failed'=>'Попробуй ещё раз'][$attempt['status']];
require 'header.php';
?>
<section class="result-card card">
    <h1><?=e($pageTitle)?></h1>
    <p>Верно с первой попытки: <?=array_sum(array_column($items,'first_ok'))?> из <?=count($items)?></p>
    <?php if ($attempt['status']==='passed'): ?>
        <div class="reward">⭐ +<?=$attempt['reward']?> очков</div>
        <p>Сегодня можно пройти ещё <?=max(0,5-daily_count($pdo,$u['id']))?> уроков.</p>
    <?php elseif ($attempt['status']==='failed'): ?>
        <p>Для зачёта нужно верных первых ответов: <?=$attempt['pass_count']?>.</p>
        <a class="btn primary" href="theory.php?lesson=<?=$attempt['lesson_id']?>">Повторить урок</a>
    <?php else: ?><p>Расписание повторений обновлено.</p><?php endif; ?>
    <div class="review"><?php foreach ($items as $item): ?>
        <div class="review-item"><b><?=e($item['prompt'])?></b><small><?=$item['first_ok']?'Верно с первой попытки':'Стоит повторить'?> · <?=e($item['explanation'])?></small></div>
    <?php endforeach; ?></div>
    <a class="btn secondary" href="dashboard.php">На главную</a>
    <a class="btn primary" href="lessons.php">Карта обучения</a>
</section>
<?php require 'footer.php'; ?>
