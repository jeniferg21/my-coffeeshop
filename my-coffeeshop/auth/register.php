<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: /guest/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Nama dan email yang valid wajib diisi.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);
        if ($check->fetch()) {
            $error = 'Email sudah terdaftar.';
        } else {
            $insert = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (:name,:email,:password,'guest')");
            $insert->execute([
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            header('Location: /auth/login.php?registered=1');
            exit;
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register | My Coffee Shop</title><style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;background:#0D1321;color:#F0EBD8;font-family:Arial,sans-serif}
.card{width:min(100%,440px);padding:34px;background:#1D2D44;border:1px solid #3E5C76;border-radius:18px}
h1{text-align:center}.sub{text-align:center;color:#c4ced8;margin-bottom:24px}label{display:block;margin:14px 0 7px}
input{width:100%;padding:12px;border:1px solid #748CAB;border-radius:8px;background:#0D1321;color:#F0EBD8}
button{width:100%;padding:13px;margin-top:22px;border:0;border-radius:8px;background:#F0EBD8;color:#0D1321;font-weight:bold;cursor:pointer}
a{color:#F0EBD8}.links{text-align:center;color:#c4ced8;margin-top:20px}.error{padding:11px;background:#5c2630;border-radius:8px}
</style></head><body><main class="card"><h1>Create Account</h1><p class="sub">Join My Coffee Shop as a Guest.</p>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post">
<label>Full Name</label><input name="name" required maxlength="120" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<label>Email</label><input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<label>Password (minimum 8 characters)</label><input type="password" name="password" required minlength="8">
<label>Confirm Password</label><input type="password" name="confirm_password" required minlength="8">
<button type="submit">REGISTER</button></form>
<p class="links">Already registered? <a href="/auth/login.php">Login</a></p></main></body></html>
