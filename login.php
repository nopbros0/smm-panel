<?php
require dirname(__DIR__) . '/app/db.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $st=$pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([strtolower(trim($_POST['email'] ?? ''))]); $u=$st->fetch();
  if ($u && password_verify($_POST['password'] ?? '',$u['password_hash'])) {
    session_regenerate_id(true); $_SESSION['user_id']=$u['id']; $_SESSION['role']=$u['role']; $_SESSION['name']=$u['name'];
    header('Location: dashboard.php'); exit;
  } $error='Invalid email or password.';
}
?><!doctype html><html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><body><main class="narrow"><h1>Login</h1><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button>Login</button></form><a href="register.php">Create account</a></main></body></html>
