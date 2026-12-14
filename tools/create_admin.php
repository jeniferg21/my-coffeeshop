
<?php
/**
 * My Coffee Shop - Create Admin Account
 * Jalankan melalui terminal:
 *
 * php tools/create_admin.php "Admin My Coffee Shop" admin@email.com "PasswordKuat123"
 */

require_once __DIR__ . '/../auth/config.php';

// Pastikan script dijalankan melalui terminal, bukan browser.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Akses ditolak. Jalankan file ini melalui terminal.\n");
}

// Ambil data dari terminal.
$name     = $argv[1] ?? '';
$email    = $argv[2] ?? '';
$password = $argv[3] ?? '';

// Validasi input.
if ($name === '' || $email === '' || $password === '') {
    exit(
        "Cara penggunaan:\n" .
        "php tools/create_admin.php \"Nama Admin\" email@example.com \"PasswordKuat123\"\n"
    );
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Error: Format email tidak valid.\n");
}

if (strlen($password) < 8) {
    exit("Error: Password minimal 8 karakter.\n");
}

try {
    // Periksa apakah email sudah digunakan.
    $check = $pdo->prepare(
        "SELECT id, role FROM users WHERE email = :email LIMIT 1"
    );

    $check->execute([
        ':email' => $email
    ]);

    $existingUser = $check->fetch(PDO::FETCH_ASSOC);

    if ($existingUser) {
        exit("Error: Email tersebut sudah terdaftar.\n");
    }

    // Hash password sebelum disimpan.
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Buat akun Admin.
    $insert = $pdo->prepare(
        "INSERT INTO users (name, email, password, role)
         VALUES (:name, :email, :password, 'admin')"
    );

    $insert->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':password' => $hashedPassword
    ]);

    echo "====================================\n";
    echo " ADMIN BERHASIL DIBUAT!\n";
    echo "====================================\n";
    echo "Nama  : {$name}\n";
    echo "Email : {$email}\n";
    echo "Role  : admin\n";
    echo "====================================\n";
    echo "Silakan login menggunakan akun Admin.\n";

} catch (PDOException $e) {
    exit("Database error: " . $e->getMessage() . "\n");
}
