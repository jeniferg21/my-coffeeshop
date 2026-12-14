
<?php
session_start();
require_once "../auth/config.php";

// Hanya Admin yang boleh masuk
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

// Ambil seluruh pesanan
$stmt = $pdo->query("
    SELECT
        orders.id,
        users.name AS customer_name,
        users.email,
        products.name AS product_name,
        orders.quantity,
        orders.total_price,
        orders.status,
        orders.created_at
    FROM orders
    INNER JOIN users ON orders.user_id = users.id
    INNER JOIN products ON orders.product_id = products.id
    ORDER BY orders.created_at DESC
");

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik pesanan
$totalOrders = count($orders);
$pending = 0;
$processing = 0;
$completed = 0;

foreach ($orders as $order) {
    if ($order["status"] === "Pending") $pending++;
    if ($order["status"] === "Diproses") $processing++;
    if ($order["status"] === "Selesai") $completed++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - My Coffee Shop</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5eee6;
            color: #3b2921;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .stats {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            flex: 1;
            min-width: 130px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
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

    <h1>Admin Dashboard</h1>

    <p>
        Welcome, <?= htmlspecialchars($_SESSION["name"]) ?>!
        | <a href="../auth/logout.php">Logout</a>
    </p>

    <h2>Order Statistics</h2>

    <div class="stats">
        <div class="card">
            <h3><?= $totalOrders ?></h3>
            <p>Total Orders</p>
        </div>

        <div class="card">
            <h3><?= $pending ?></h3>
            <p>Pending</p>
        </div>

        <div class="card">
            <h3><?= $processing ?></h3>
            <p>Diproses</p>
        </div>

        <div class="card">
            <h3><?= $completed ?></h3>
            <p>Selesai</p>
        </div>
    </div>

    <h2>All Customer Orders</h2>

    <?php if (empty($orders)): ?>
        <p>Belum ada pesanan pelanggan.</p>
    <?php else: ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= (int)$order["id"] ?></td>
                <td>
                    <?= htmlspecialchars($order["customer_name"]) ?><br>
                    <small><?= htmlspecialchars($order["email"]) ?></small>
                </td>
                <td><?= htmlspecialchars($order["product_name"]) ?></td>
                <td><?= (int)$order["quantity"] ?></td>
                <td>
                    Rp <?= number_format($order["total_price"], 0, ",", ".") ?>
                </td>
                <td><?= htmlspecialchars($order["status"]) ?></td>
                <td><?= htmlspecialchars($order["created_at"]) ?></td>
                <td>
                    <a href="order_detail.php?id=<?= (int)$order["id"] ?>">
                        Details
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php endif; ?>

</div>
</body>
</html>
