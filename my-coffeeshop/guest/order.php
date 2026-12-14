<?php
require_once __DIR__ . '/../auth/session.php';
require_role('guest');
require_once __DIR__ . '/../auth/config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if (!$productId || !$quantity || $quantity < 1 || $quantity > 20) {
        $message = 'Produk atau jumlah pesanan tidak valid.';
    } else {
        $stmt = $pdo->prepare('SELECT id, price FROM products WHERE id = :id AND is_available = 1');
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch();

        if (!$product) {
            $message = 'Produk tidak ditemukan atau sedang tidak tersedia.';
        } else {
            $total = (float)$product['price'] * $quantity;
            $insert = $pdo->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, status) VALUES (:user_id,:product_id,:quantity,:total,'Pending')");
            $insert->execute([
                'user_id' => $_SESSION['user_id'],
                'product_id' => $productId,
                'quantity' => $quantity,
                'total' => $total,
            ]);
            $message = 'Pesanan berhasil dibuat.';
        }
    }
}
$products = $pdo->query('SELECT id,name,price FROM products WHERE is_available = 1 ORDER BY name')->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Place Order</title>
<style>body{font-family:Arial;background:#0D1321;color:#F0EBD8;padding:24px}.panel{max-width:700px;margin:auto;background:#1D2D44;padding:26px;border-radius:14px}label{display:block;margin:14px 0 6px}select,input,button{padding:11px;border-radius:7px;width:100%;max-width:100%}button{margin-top:16px;background:#F0EBD8;border:0;font-weight:bold}a{color:#F0EBD8}</style></head><body><main class="panel">
<h1>Place an Order</h1><?php if ($message): ?><p><?= e($message) ?></p><?php endif; ?>
<form method="post"><label>Product</label><select name="product_id" required><option value="">Choose product</option>
<?php foreach ($products as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> — Rp <?= number_format((float)$p['price'],0,',','.') ?></option><?php endforeach; ?>
</select><label>Quantity (1–20)</label><input type="number" name="quantity" min="1" max="20" value="1" required><button type="submit">Submit Order</button></form>
<p><a href="/guest/dashboard.php">Dashboard</a> · <a href="/guest/my_orders.php">My Orders</a></p></main></body></html>
