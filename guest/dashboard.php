
<?php
session_start();
require_once "../auth/config.php";

// Pastikan user sudah login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "guest") {
    header("Location: ../index.php");
    exit;
}

$name = $_SESSION["name"] ?? "Guest";

// Ambil daftar produk
$stmt = $pdo->query("
    SELECT id, name, price
    FROM products
    WHERE is_available = 1
    ORDER BY name ASC
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Dashboard - My Coffee Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5eee6;
            color: #3b2921;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header, .product {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .product {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        button, .link {
            background: #684333;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        input {
            width: 55px;
            padding: 8px;
        }

        nav {
            margin: 20px 0;
        }

        nav a {
            margin-right: 15px;
            color: #684333;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Welcome, <?= htmlspecialchars($name) ?>!</h1>
        <p>Welcome to My Coffee Shop.</p>

        <nav>
            <a href="dashboard.php">Home</a>
            <a href="my_orders.php">My Orders</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </div>

    <h2>Our Coffee Products</h2>

    <?php if (empty($products)): ?>
        <p>No products available yet.</p>
    <?php endif; ?>

    <?php foreach ($products as $product): ?>
        <div class="product">
            <div>
                <h3><?= htmlspecialchars($product["name"]) ?></h3>
                <p>Rp <?= number_format($product["price"], 0, ",", ".") ?></p>
            </div>

            <form action="order.php" method="POST">
                <input
                    type="hidden"
                    name="product_id"
                    value="<?= (int)$product["id"] ?>"
                >

                <input
                    type="number"
                    name="quantity"
                    value="1"
                    min="1"
                    max="20"
                    required
                >

                <button type="submit">Order Now</button>
            </form>
        </div>
    <?php endforeach; ?>

</div>
</body>
</html>
