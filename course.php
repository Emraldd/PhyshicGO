<?php
declare(strict_types=1);

function query_db(PDO $db, string $sql, array $params = []): PDOStatement {
    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function catalog(PDO $db, int $user): array {
    return query_db($db, 'SELECT l.*, s.title AS stage, p.completed_at
        FROM lessons l JOIN stages s ON s.id=l.stage_id
        LEFT JOIN lesson_progress p ON p.lesson_no=l.id AND p.user_id=?
        ORDER BY s.position, l.position', [$user])->fetchAll();
}

function next_lesson(array $catalog): ?array {
    foreach ($catalog as $lesson) {
        if ($lesson['completed_at'] === null) return $lesson;
    }
    return null;
}

function go(string $path): never {
    header('Location: '.$path, true, 303);
    exit;
}

function course_conflict(string $message): never {
    throw new DomainException($message);
}

// All attempt mutations take the same user lock before reading progress or quota.
function course_transaction(PDO $db, int $user, callable $work): mixed {
    $db->beginTransaction();
    try {
        query_db($db, 'SELECT id FROM users WHERE id=? FOR UPDATE', [$user])->fetchColumn();
        $result = $work();
        $db->commit();
        return $result;
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}

function daily_count(PDO $db, int $user): int {
    return (int)query_db($db, 'SELECT completed_count FROM daily_activity
        WHERE user_id=? AND activity_date=CURDATE()', [$user])->fetchColumn();
}

function start_attempt(PDO $db, int $user, ?int $lesson): int {
    $active = query_db($db, "SELECT id FROM attempts WHERE user_id=? AND lesson_id <=> ?
        AND status='active'", [$user,$lesson])->fetchColumn();
    if ($active) return (int)$active;

    if ($lesson !== null) {
        if ((int)(next_lesson(catalog($db,$user))['id'] ?? 0) !== $lesson || $lesson < 1)
            course_conflict('Открой доступный урок на карте обучения.');
        if (daily_count($db,$user) >= 5) course_conflict('Сегодня пройдено пять уроков. Можно продолжить повторение.');
        $questions = query_db($db, 'SELECT id FROM questions WHERE lesson_id=? ORDER BY position', [$lesson])->fetchAll(PDO::FETCH_COLUMN);
    } else {
        $questions = query_db($db, 'SELECT (SELECT q.id FROM questions q
            JOIN lessons l ON l.id=q.lesson_id JOIN lesson_progress p ON p.lesson_no=l.id
            WHERE l.topic_id=r.topic_id AND p.user_id=r.user_id ORDER BY RAND() LIMIT 1) AS id
            FROM topic_reviews r WHERE r.user_id=? AND r.due_on<=CURDATE()
            ORDER BY r.due_on,r.topic_id LIMIT 4', [$user])->fetchAll(PDO::FETCH_COLUMN);
    }
    if (!$questions || in_array(null,$questions,true)) course_conflict('Сейчас нет заданий для этой тренировки.');
    query_db($db, 'INSERT INTO attempts(user_id,lesson_id) VALUES(?,?)', [$user,$lesson]);
    $id = (int)$db->lastInsertId();
    foreach ($questions as $index => $question) {
        query_db($db,'INSERT INTO attempt_items(attempt_id,position,question_id) VALUES(?,?,?)',[$id,$index+1,$question]);
    }
    return $id;
}

function attempt_data(PDO $db, int $user, int $id): array {
    $attempt = query_db($db,'SELECT a.*,l.title,l.pass_count,l.topic_id,l.stage_id FROM attempts a
        LEFT JOIN lessons l ON l.id=a.lesson_id WHERE a.id=? AND a.user_id=?',[$id,$user])->fetch();
    if (!$attempt) course_conflict('Тренировка не найдена.');
    return $attempt;
}

function attempt_items(PDO $db, int $id): array {
    return query_db($db,'SELECT i.*,q.kind,q.prompt,q.options_json,q.accepted_json,q.unit,
        q.hint,q.explanation,l.topic_id FROM attempt_items i JOIN questions q ON q.id=i.question_id
        JOIN lessons l ON l.id=q.lesson_id WHERE i.attempt_id=? ORDER BY i.position',[$id])->fetchAll();
}

function answer_matches(array $item, string $answer): bool {
    $accepted = json_decode($item['accepted_json'],true,512,JSON_THROW_ON_ERROR);
    if ($item['kind'] === 'number') {
        $number = str_replace(',','.',$answer);
        if (!preg_match('/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)$/D',$number)) return false;
        foreach ($accepted as $value) {
            if ((float)$number === (float)$value) return true;
        }
        return false;
    }
    if ($item['kind'] === 'formula') {
        $normalize = static fn($value) => preg_replace('/\s+/u','',str_replace('÷','/',$value));
        return in_array($normalize($answer),array_map($normalize,$accepted),true);
    }
    return in_array($answer,$accepted,true);
}

function finish_attempt(PDO $db, array $attempt, array $items): void {
    $user = $attempt['user_id'];
    $correct = array_sum(array_column($items,'first_ok'));
    $reward = 0;
    if ($attempt['lesson_id'] === null) {
        $status = 'reviewed';
        foreach ($items as $item) {
            $params = [$user,$item['topic_id']];
            $old = (int)query_db($db,'SELECT interval_days FROM topic_reviews WHERE user_id=? AND topic_id=?',$params)->fetchColumn();
            $days = $item['first_ok'] ? ([1=>3,3=>7,7=>14,14=>30,30=>30][$old] ?? 1) : 1;
            query_db($db,'UPDATE topic_reviews SET interval_days=?,due_on=DATE_ADD(CURDATE(), INTERVAL ? DAY)
                WHERE user_id=? AND topic_id=?',[$days,$days,...$params]);
        }
    } elseif ($correct < $attempt['pass_count']) {
        $status = 'failed';
    } else {
        if (daily_count($db,$user) >= 5) course_conflict('Лимит на сегодня исчерпан. Заверши урок завтра.');
        $status = 'passed';
        $reward = 20 + 5*$correct;
        query_db($db,'INSERT INTO lesson_progress(user_id,lesson_no,rating_earned) VALUES(?,?,?)',[$user,$attempt['lesson_id'],$reward]);
        $remaining = query_db($db,'SELECT COUNT(*) FROM lessons l LEFT JOIN lesson_progress p
            ON p.lesson_no=l.id AND p.user_id=? WHERE l.stage_id=? AND p.id IS NULL',[$user,$attempt['stage_id']])->fetchColumn();
        if ((int)$remaining === 0) {
            query_db($db,'INSERT INTO completed_stages(user_id,stage_id) VALUES(?,?)
                ON DUPLICATE KEY UPDATE stage_id=completed_stages.stage_id',[$user,$attempt['stage_id']]);
        }
        query_db($db,'UPDATE users SET rating=rating+?,completed_lessons=completed_lessons+1 WHERE id=?',[$reward,$user]);
        query_db($db,'INSERT INTO daily_activity(user_id,activity_date,completed_count) VALUES(?,CURDATE(),1)
            ON DUPLICATE KEY UPDATE completed_count=completed_count+1',[$user]);
        query_db($db,'INSERT INTO topic_reviews(user_id,topic_id,due_on) VALUES(?,?,CURDATE()+INTERVAL 1 DAY)
            ON DUPLICATE KEY UPDATE due_on=LEAST(due_on,CURDATE()+INTERVAL 1 DAY)',[$user,$attempt['topic_id']]);
    }
    query_db($db,'UPDATE attempts SET status=?,reward=? WHERE id=?',[$status,$reward,$attempt['id']]);
}

function advance_attempt(PDO $db, array $attempt, array $post): void {
    $id = $attempt['id'];
    $items = attempt_items($db,$id);
    $step = (int)$attempt['step'];
    $item = $items[$step-1];
    // An old form can be submitted by a second tab or after a network retry.
    if ((int)($post['step'] ?? 0) !== $step || (int)($post['tries'] ?? -1) !== (int)$item['tries']) return;
    if ($item['last_ok'] || $item['tries'] >= 2) {
        if (($post['action'] ?? '') !== 'next') return;
        if ($step === count($items)) finish_attempt($db,$attempt,$items);
        else query_db($db,'UPDATE attempts SET step=step+1 WHERE id=?',[$id]);
        return;
    }
    if (($post['action'] ?? '') !== 'answer') return;
    $answer = is_string($post['answer'] ?? null) ? trim($post['answer']) : '';
    if ($answer === '' || strlen($answer)>2048) return;
    $ok = (int)answer_matches($item,$answer);
    query_db($db,'UPDATE attempt_items SET first_answer=COALESCE(first_answer,?),last_answer=?,
        first_ok=IF(tries=0,?,first_ok),last_ok=?,tries=tries+1 WHERE attempt_id=? AND position=?',
        [$answer,$answer,$ok,$ok,$id,$step]);
}

function stage_progress(array $rows): array {
    $current = next_lesson($rows) ?? end($rows);
    $stage = array_filter($rows,static fn($row) => $row['stage_id']===$current['stage_id']);
    return [
        'name'=>$current['stage'] ?? 'Нет уроков',
        'total'=>count($stage),
        'done'=>count(array_filter(array_column($stage,'completed_at')))
    ];
}
