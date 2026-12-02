<?php
require 'config.php';
require 'course.php';
$user = current_user($pdo)['id'];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('lessons.php');
verify_csrf();
try {
    $path = course_transaction($pdo,$user,function () use ($pdo,$user) {
        if (isset($_POST['start'])) {
            $lesson = $_POST['start'] === 'review' ? null : (int)($_POST['lesson'] ?? 0);
            $id = start_attempt($pdo,$user,$lesson);
        } else {
            $id = (int)($_POST['attempt'] ?? 0);
            $attempt = attempt_data($pdo,$user,$id);
            if ($attempt['status'] === 'active') advance_attempt($pdo,$attempt,$_POST);
        }
        $status = attempt_data($pdo,$user,$id)['status'];
        return ($status === 'active' ? 'exercise.php' : 'result.php').'?attempt='.$id;
    });
    go($path);
} catch (DomainException $error) {
    flash($error->getMessage(),'info');
    go('dashboard.php');
}
