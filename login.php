<?php
require_once 'config.php';if(logged_in()){header('Location: dashboard.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$username=trim($_POST['username']??'');$password=$_POST['password']??'';
 $q=$pdo->prepare('SELECT id,password_hash FROM users WHERE username=?');$q->execute([$username]);$u=$q->fetch();
 if($u && password_verify($password,$u['password_hash'])){
  session_regenerate_id(true);$_SESSION['user_id']=(int)$u['id'];header('Location: dashboard.php');exit;
 } else $error='Неверный логин или пароль.';
}
$pageTitle='Вход';require 'header.php';?>
<section class="auth card"><span class="eyebrow">СНОВА В ДЕЛЕ</span><h1>Войти в PhysicGo</h1><p class="muted">Продолжи свой путь к знаниям.</p>
<?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Логин</label><input name="username" required autocomplete="username">
<label>Пароль</label><input type="password" name="password" required autocomplete="current-password">
<button class="btn primary full">Войти</button></form><p class="muted">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p></section>
<?php require 'footer.php'; ?>
