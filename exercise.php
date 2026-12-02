<?php
require 'config.php';
require 'course.php';
$user = current_user($pdo)['id'];
if (isset($_GET['lesson'])) go('theory.php?lesson='.(int)$_GET['lesson']);
try {
    $attempt = attempt_data($pdo,$user,(int)($_GET['attempt'] ?? 0));
} catch (DomainException $error) {
    go('lessons.php');
}
if ($attempt['status'] !== 'active') go('result.php?attempt='.$attempt['id']);
$items = attempt_items($pdo,$attempt['id']);
$step = $attempt['step'];
$item = $items[$step-1];
$finished = $item['last_ok'] || $item['tries'] >= 2;
$pageTitle = $attempt['title'] ?? 'Повторение';
require 'header.php';
?>
<section class="card quiz-card">
    <small><?= $attempt['lesson_id'] ? 'Практика' : 'Интервальное повторение' ?> · Вопрос <?=$step?> из <?=count($items)?></small>
    <h1><?=e($pageTitle)?></h1>
    <form method="post" action="submit.php">
        <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
        <input type="hidden" name="attempt" value="<?=$attempt['id']?>">
        <input type="hidden" name="step" value="<?=$step?>">
        <input type="hidden" name="tries" value="<?=$item['tries']?>">
        <fieldset class="question"><legend><?=e($item['prompt'])?></legend>
        <?php if ($item['tries']): ?>
            <p>Твой ответ: <strong><?=e($item['last_answer'])?></strong></p>
            <div class="feedback <?=$item['last_ok']?'correct':'retry'?>" role="status">
                <strong><?=$item['last_ok']?'✓ Верно!':($finished?'Разберём ответ':'Попробуй ещё раз')?></strong>
                <?php if ($finished && !$item['last_ok']): ?><p>Правильный ответ: <?=e((string)json_decode($item['accepted_json'],true)[0])?> <?=e($item['unit'])?></p><?php endif; ?>
                <p><?=e($finished?$item['explanation']:$item['hint'])?></p>
            </div>
        <?php endif; ?>
        <?php if (!$finished && $item['kind']==='choice'): ?>
            <?php foreach (json_decode($item['options_json'],true) as $option): ?>
                <label class="answer"><input required type="radio" name="answer" value="<?=e($option)?>"><span><?=e($option)?></span></label>
            <?php endforeach; ?>
        <?php elseif (!$finished): ?>
            <label>Твой ответ <?=e($item['unit'])?>
                <input required maxlength="200" name="answer" autocomplete="off" inputmode="<?=$item['kind']==='number'?'decimal':'text'?>">
            </label>
        <?php endif; ?>
        </fieldset>
        <button class="btn primary" name="action" value="<?=$finished?'next':'answer'?>"><?=$finished?($step==count($items)?'Завершить':'Дальше →'):'Проверить'?></button>
    </form>
</section>
<?php require 'footer.php'; ?>
