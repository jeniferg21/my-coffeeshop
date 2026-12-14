
<?php
session_start();
require_once "../auth/config.php";

// Cek login Guest
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "guest") {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$product_id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

if (!$product_id || !$quantity || $quantity < 1 || $quantity > 20) {
    exit("Invalid product or quantity.");
}

try {
    // Ambil produk dari database
    $stmt = $pdo->prepare("
        SELECT id, name, price
        FROM products
        WHERE id = ? AND is_available = 1
    ");

    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        exit("Product not found or unavailable.");
    }

    $total = $product["price"] * $quantity;

    // Simpan pesanan
    $stmt = $pdo->prepare("
        INSERT INTO orders
        (user_id, product_id, quantity, total_price, status, created_at)
        VALUES (?, ?, ?, ?, 'Pending', NOW())
    ");

    $stmt->execute([
        $_SESSION["user_id"],
        $product_id,
        $quantity,
        $total
    ]);

    header("Location: my_orders.php?success=1");
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Failed to process your order. Please try again.");
}
