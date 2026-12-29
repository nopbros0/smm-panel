<?php
require dirname(__DIR__) . '/app/db.php';
$services = $pdo->query('SELECT * FROM services WHERE active=1 ORDER BY platform,name')->fetchAll();
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SMM Services</title><link rel="stylesheet" href="style.css"><body><main>
<header><h1>Social Media Marketing</h1><nav><a href="login.php">Login</a> · <a href="register.php">Create account</a></nav></header>
<p>Choose a legitimate marketing, content or channel-support service.</p>
<div class="grid"><?php foreach($services as $s): ?><article><small><?=e($s['platform'])?></small><h2><?=e($s['name'])?></h2><p><?=e($s['description'] ?? '')?></p><strong>$<?=e((string)$s['price'])?></strong></article><?php endforeach; ?></div>
</main></body></html>
