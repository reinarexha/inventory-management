<?php
require_once __DIR__ . '/includes/init.php';

if (!empty($_SESSION['user'])) {
    redirect('pages/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || $password === '') {
        $error = 'Please enter a valid email and password.';
    } else {
        $auth = new Auth();
        if ($auth->login($email, $password)) {
            redirect('pages/dashboard.php');
        }
        $error = 'Invalid email, password, or inactive account.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/style.css">
</head>
<body class="login-page">
    <section class="login-card">
        <div class="brand login-brand">
            <span class="brand-mark">IM</span>
            <div>
                <strong>Inventory System</strong>
                <small>University software engineering project</small>
            </div>
        </div>
        <h1>Welcome back</h1>
        <p>Sign in to manage products, users, stock movements, and reports.</p>
        <?php if ($error): ?>
            <div class="alert error"><?= e($error); ?></div>
        <?php endif; ?>
        <form method="post" class="form">
            <label>Email
                <input type="email" name="email" required placeholder="admin@example.com">
            </label>
            <label>Password
                <input type="password" name="password" required placeholder="admin123">
            </label>
            <button class="button primary" type="submit">Login</button>
        </form>
        <div class="demo-note">
            Admin: admin@example.com / admin123<br>
            User: user@example.com / user123
        </div>
    </section>
</body>
</html>
