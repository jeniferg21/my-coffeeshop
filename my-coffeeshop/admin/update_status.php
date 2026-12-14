<?php
require_once __DIR__ . '/../auth/session.php';
require_role('admin');
require_once __DIR__ . '/../auth/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/dashboard.php');
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$allowed = ['Pending', 'Diproses', 'Selesai'];

if (!$id || !in_array($status, $allowed, true)) {
    http_response_code(400);
    exit('Data status tidak valid.');
}
$stmt = $pdo->prepare('UPDATE orders SET status=:status WHERE id=:id');
$stmt->execute(['status' => $status, 'id' => $id]);
header('Location: /admin/order_detail.php?id=' . $id);
exit;
