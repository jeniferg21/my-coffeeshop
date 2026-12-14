
<?php
session_start();
require_once "../auth/config.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$order_id = filter_input(INPUT_POST, "order_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

$allowedStatuses = ["Pending", "Diproses", "Selesai"];

if (!$order_id || !in_array($status, $allowedStatuses, true)) {
    exit("Invalid order or status.");
}

$stmt = $pdo->prepare("
    UPDATE orders
    SET status = ?
    WHERE id = ?
");

$stmt->execute([$status, $order_id]);

header("Location: order_detail.php?id=" . $order_id . "&updated=1");
exit;
