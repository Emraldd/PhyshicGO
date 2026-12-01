<?php
require_once 'config.php';
if(logged_in()){header('Location: dashboard.php');exit;}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $username=trim($_POST['username']??''); $password=$_POST['password']??''; $repeat=$_POST['repeat_password']??'';
 if(!preg_match('/^[a-zA-Z0-9_]{3,24}$/',$username)) $errors[]='Логин: 3–24 символа, только латинские буквы, цифры и _.';
 if(strlen($password)<8) $errors[]='Пароль должен содержать минимум 8 символов.';
 if($password!==$repeat) $errors[]='Пароли не совпадают.';
 if(!$errors){
  $q=$pdo->prepare('SELECT id FROM users WHERE username=?');$q->execute([$username]);
  if($q->fetch()) $errors[]='Этот логин уже занят.';
 }
 if(!$errors){
  $q=$pdo->prepare('INSERT INTO users(username,password_hash) VALUES(?,?)');
  $q->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);
  session_regenerate_id(true);$_SESSION['user_id']=(int)$pdo->lastInsertId();
  header('Location: dashboard.php');exit;
 }
}
$pageTitle='Регистрация';require 'header.php';
?>
<section class="auth card"><span class="eyebrow">НАЧНИ С НУЛЯ</span><h1>Создать аккаунт</h1><p class="muted">Твой путь в физику начинается здесь.</p>
<?php foreach($errors as $error): ?><div class="notice error"><?=e($error)?></div><?php endforeach; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Логин</label><input name="username" required minlength="3" maxlength="24" autocomplete="username" value="<?=e($_POST['username']??'')?>">
<label>Пароль</label><input type="password" name="password" required minlength="8" autocomplete="new-password">
<label>Повторите пароль</label><input type="password" name="repeat_password" required minlength="8" autocomplete="new-password">
<button class="btn primary full">Зарегистрироваться</button></form><p class="muted">Уже есть аккаунт? <a href="login.php">Войти</a></p></section>
<?php require 'footer.php'; ?>
