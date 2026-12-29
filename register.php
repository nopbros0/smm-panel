<?php
require dirname(__DIR__) . '/app/db.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name'] ?? ''); $email=strtolower(trim($_POST['email'] ?? '')); $pass=$_POST['password'] ?? '';
  if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<12) $error='Enter a name, valid email, and password of at least 12 characters.';
  else {
    try { $st=$pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)'); $st->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); header('Location: login.php'); exit; }
    catch(PDOException $ex){ $error='Could not create account. Email may already be registered.'; }
  }
}
?><!doctype html><html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><body><main class="narrow"><h1>Create account</h1><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><label>Name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password (12+ characters)<input type="password" name="password" minlength="12" required></label><button>Create account</button></form><a href="login.php">Login</a></main></body></html>
