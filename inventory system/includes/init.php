<?php
session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Category.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Inventory.php';
require_once __DIR__ . '/../classes/Report.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($path)
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function flash($type = null, $message = null)
{
    if ($type && $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        return null;
    }

    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    return null;
}

function require_login()
{
    if (empty($_SESSION['user'])) {
        redirect('index.php');
    }
}

function require_admin()
{
    require_login();
    if ($_SESSION['user']['role_name'] !== 'Admin') {
        flash('error', 'Only administrators can access that page.');
        redirect('pages/dashboard.php');
    }
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function log_activity($action)
{
    if (empty($_SESSION['user']['id'])) {
        return;
    }

    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare('INSERT INTO activity_logs (user_id, action) VALUES (?, ?)');
    $stmt->execute([$_SESSION['user']['id'], $action]);
}
?>
