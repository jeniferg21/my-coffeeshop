<?php
declare(strict_types=1);

/*
 * My Coffee Shop - Database connection
 * Sesuaikan DB_NAME, DB_USER, dan DB_PASS dengan MySQL milikmu.
 * Jangan upload password database ke repository publik.
 */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'my_coffeeshop';
const DB_USER = 'root';
const DB_PASS = '';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        $options
    );
} catch (PDOException $e) {
    error_log('My Coffee Shop DB connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa database dan konfigurasi auth/config.php.');
}
