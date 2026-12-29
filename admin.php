<?php
require dirname(__DIR__) . '/app/db.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $id=(int)($_POST['order_id'] ?? 0); $status=$_POST['status'] ?? 'pending';
  $allowed=['pending','in_progress','completed','cancelled','needs_review'];
  if(in_array($status,$allowed,true)){ $st=$pdo->prepare('UPDATE orders SET status=?,admin_note=? WHERE id=?'); $st->execute([$status,trim($_POST['admin_note'] ?? ''),$id]); }
  header('Location: admin.php'); exit;
}
$orders=$pdo->query('SELECT o.*,u.email,s.platform,s.name service_name FROM orders o JOIN users u ON u.id=o.user_id JOIN services s ON s.id=o.service_id ORDER BY o.id DESC')->fetchAll();
?><!doctype html><html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><body><main><header><h1>Admin Panel</h1><nav><a href="dashboard.php">Customer view</a> · <a href="logout.php">Logout</a></nav></header><p>Review each request and update its status after work is verified.</p><?php foreach($orders as $o): ?><article><h2>#<?=$o['id']?> — <?=e($o['platform'].' / '.$o['service_name'])?></h2><p><?=e($o['email'])?> · <?=e($o['target_url'])?> · $<?=e((string)$o['total'])?></p><form method="post"><input type="hidden" name="order_id" value="<?=$o['id']?>"><label>Status<select name="status"><?php foreach(['pending','in_progress','completed','cancelled','needs_review'] as $x): ?><option <?=$o['status']===$x?'selected':''?>><?=$x?></option><?php endforeach; ?></select></label><label>Admin note<textarea name="admin_note"><?=e($o['admin_note'] ?? '')?></textarea></label><button>Update</button></form></article><?php endforeach; ?></main></body></html>
