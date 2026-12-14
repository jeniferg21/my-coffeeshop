<?php
require_once __DIR__ . '/../auth/session.php';
require_role('admin');
require_once __DIR__ . '/../auth/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('ID pesanan tidak valid.'); }
$stmt = $pdo->prepare("SELECT o.*,u.name AS customer_name,u.email,p.name AS product_name FROM orders o JOIN users u ON u.id=o.user_id JOIN products p ON p.id=o.product_id WHERE o.id=:id");
$stmt->execute(['id' => $id]);
$order = $stmt->fetch();
if (!$order) { http_response_code(404); exit('Pesanan tidak ditemukan.'); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Order Detail</title>
<style>body{font-family:Arial;background:#0D1321;color:#F0EBD8;padding:24px}.panel{max-width:650px;margin:auto;background:#1D2D44;padding:26px;border-radius:14px}label{display:block;margin:16px 0 8px}select,button{padding:12px;width:100%;border-radius:7px}button{margin-top:12px;background:#F0EBD8;border:0;font-weight:bold}a{color:#F0EBD8}</style></head><body><main class="panel">
<h1>Order #<?= (int)$order['id'] ?></h1>
<p>Customer: <?= e($order['customer_name']) ?> (<?= e($order['email']) ?>)</p><p>Product: <?= e($order['product_name']) ?></p><p>Quantity: <?= (int)$order['quantity'] ?></p><p>Total: Rp <?= number_format((float)$order['total_price'],0,',','.') ?></p><p>Date: <?= e($order['created_at']) ?></p>
<form method="post" action="/admin/update_status.php"><input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
<label>Update Status</label><select name="status"><?php foreach (['Pending','Diproses','Selesai'] as $s): ?><option value="<?= $s ?>" <?= $order['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
<button type="submit">Save Status</button></form><p><a href="/admin/dashboard.php">Back to Dashboard</a></p></main></body></html>
