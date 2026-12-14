
<?php
session_start();
require_once "../auth/config.php";

// Cek login Guest
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "guest") {
    header("Location: ../index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        orders.id,
        products.name AS product_name,
        orders.quantity,
        orders.total_price,
        orders.status,
        orders.created_at
    FROM orders
    INNER JOIN products
        ON orders.product_id = products.id
    WHERE orders.user_id = ?
    ORDER BY orders.created_at DESC
");

$stmt->execute([$_SESSION["user_id"]]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - My Coffee Shop</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5eee6;
            color: #3b2921;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #684333;
            color: white;
        }

        a {
            color: #684333;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>My Orders</h1>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>

    <?php if (isset($_GET["success"])): ?>
        <p>Your order has been placed successfully!</p>
    <?php endif; ?>

    <?php if (empty($orders)): ?>

        <p>You haven't placed any orders yet.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order["product_name"]) ?></td>
                        <td><?= (int)$order["quantity"] ?></td>
                        <td>
                            Rp <?= number_format($order["total_price"], 0, ",", ".") ?>
                        </td>
                        <td><?= htmlspecialchars($order["status"]) ?></td>
                        <td><?= htmlspecialchars($order["created_at"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</div>
</body>
</html>
