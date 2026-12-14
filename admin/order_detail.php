
<?php
session_start();
require_once "../auth/config.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid order ID.");
}

$stmt = $pdo->prepare("
    SELECT
        orders.*,
        users.name AS customer_name,
        users.email,
        products.name AS product_name,
        products.price
    FROM orders
    INNER JOIN users ON orders.user_id = users.id
    INNER JOIN products ON orders.product_id = products.id
    WHERE orders.id = ?
");

$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    http_response_code(404);
    exit("Order not found.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
</head>
<body>

<h1>Order Details #<?= (int)$order["id"] ?></h1>

<p>Customer: <?= htmlspecialchars($order["customer_name"]) ?></p>
<p>Email: <?= htmlspecialchars($order["email"]) ?></p>
<p>Product: <?= htmlspecialchars($order["product_name"]) ?></p>
<p>Price: Rp <?= number_format($order["price"], 0, ",", ".") ?></p>
<p>Quantity: <?= (int)$order["quantity"] ?></p>
<p>Total: Rp <?= number_format($order["total_price"], 0, ",", ".") ?></p>
<p>Date: <?= htmlspecialchars($order["created_at"]) ?></p>
<p>Current Status: <?= htmlspecialchars($order["status"]) ?></p>

<hr>

<h3>Update Order Status</h3>

<form action="update_status.php" method="POST">
    <input type="hidden" name="order_id" value="<?= (int)$order["id"] ?>">

    <select name="status" required>
        <option value="Pending" <?= $order["status"] === "Pending" ? "selected" : "" ?>>
            Pending
        </option>

        <option value="Diproses" <?= $order["status"] === "Diproses" ? "selected" : "" ?>>
            Diproses
        </option>

        <option value="Selesai" <?= $order["status"] === "Selesai" ? "selected" : "" ?>>
            Selesai
        </option>
    </select>

    <button type="submit">Update Status</button>
</form>

<p><a href="dashboard.php">Back to Dashboard</a></p>

</body>
</html>
