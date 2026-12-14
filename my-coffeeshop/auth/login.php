<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . (($_SESSION['role'] ?? '') === 'admin' ? '/admin/dashboard.php' : '/guest/dashboard.php'));
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Masukkan email dan password yang valid.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header('Location: ' . ($user['role'] === 'admin' ? '/admin/dashboard.php' : '/guest/dashboard.php'));
            exit;
        }
        $error = 'Email atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | My Coffee Shop</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;background:#0D1321;color:#F0EBD8;font-family:Arial,sans-serif}
.card{width:min(100%,420px);padding:36px;background:#1D2D44;border:1px solid #3E5C76;border-radius:18px;box-shadow:0 15px 40px #0005}
.logo{text-align:center;font-size:34px}h1{text-align:center;margin:12px 0 8px}.sub{text-align:center;color:#c4ced8;margin:0 0 28px;line-height:1.5}
label{display:block;margin:16px 0 8px}input{width:100%;padding:13px;border:1px solid #748CAB;border-radius:8px;background:#0D1321;color:#F0EBD8}
button{width:100%;padding:14px;margin-top:22px;border:0;border-radius:8px;background:#F0EBD8;color:#0D1321;font-weight:bold;cursor:pointer}
a{color:#F0EBD8}.links{text-align:center;margin-top:22px;color:#c4ced8}.error{padding:12px;background:#5c2630;border-radius:8px;color:#ffe0e0}
</style></head>
<body><main class="card">
<div class="logo">☕</div><h1>Welcome Back</h1><p class="sub">Login to your My Coffee Shop account.</p>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post">
<label for="email">Email Address</label><input id="email" type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required autocomplete="email">
<label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password">
<button type="submit">LOGIN</button>
</form>
<p class="links">Don't have an account? <a href="/auth/register.php">Register</a><br><br><a href="/index.php">Back to Home</a></p>
</main></body></html>
