<?php
require_once __DIR__ . '/../auth/config.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Jalankan file ini melalui terminal/PowerShell.\n");
}
$name = trim($argv[1] ?? '');
$email = trim($argv[2] ?? '');
$password = $argv[3] ?? '';

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    exit("Cara pakai:\nphp tools/create_admin.php \"Nama Admin\" admin@example.com \"PasswordKuat123\"\n");
}
$check = $pdo->prepare('SELECT id FROM users WHERE email=:email LIMIT 1');
$check->execute(['email' => $email]);
if ($check->fetch()) exit("Email sudah terdaftar.\n");

$insert = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (:name,:email,:password,'admin')");
$insert->execute(['name' => $name, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
echo "Admin berhasil dibuat.\n";
