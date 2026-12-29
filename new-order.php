<?php
require dirname(__DIR__) . '/app/db.php'; require_login();
$services=$pdo->query('SELECT * FROM services WHERE active=1 ORDER BY platform,name')->fetchAll(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $sid=(int)($_POST['service_id'] ?? 0); $url=trim($_POST['target_url'] ?? ''); $qty=max(1,min(100000,(int)($_POST['quantity'] ?? 1))); $note=trim($_POST['note'] ?? '');
  $st=$pdo->prepare('SELECT * FROM services WHERE id=? AND active=1'); $st->execute([$sid]); $s=$st->fetch();
  if (!$s || !filter_var($url,FILTER_VALIDATE_URL) || !in_array(parse_url($url,PHP_URL_SCHEME),['http','https'],true)) $error='Choose a service and enter a valid public URL.';
  else {
    $total=round((float)$s['price']*$qty,2);
    $st=$pdo->prepare('INSERT INTO orders(user_id,service_id,target_url,quantity,total,customer_note) VALUES(?,?,?,?,?,?)');
    $st->execute([$_SESSION['user_id'],$sid,$url,$qty,$total,$note]);
    header('Location: dashboard.php'); exit;
  }
}
?><!doctype html><html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><body><main class="narrow"><h1>New service request</h1><p>Only submit public links. Never provide account passwords or OTP codes.</p><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><label>Service<select name="service_id" required><?php foreach($services as $s): ?><option value="<?=$s['id']?>"><?=e($s['platform'].' — '.$s['name'].' ($'.$s['price'].')')?></option><?php endforeach; ?></select></label><label>Public URL<input type="url" name="target_url" placeholder="https://..." required></label><label>Quantity / scope<input type="number" name="quantity" min="1" max="100000" value="1" required></label><label>Notes<textarea name="note"></textarea></label><button>Submit request</button></form><a href="dashboard.php">Back</a></main></body></html>
