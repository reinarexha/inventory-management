<?php $user = current_user(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <span class="brand-mark">IM</span>
            <div>
                <strong>Inventory</strong>
                <small>Management System</small>
            </div>
        </div>
        <nav class="nav">
            <a href="<?= BASE_URL; ?>/pages/dashboard.php">Dashboard</a>
            <a href="<?= BASE_URL; ?>/pages/products.php">Products</a>
            <a href="<?= BASE_URL; ?>/pages/categories.php">Categories</a>
            <a href="<?= BASE_URL; ?>/pages/inventory.php">Inventory</a>
            <a href="<?= BASE_URL; ?>/pages/reports.php">Reports</a>
            <?php if ($user && $user['role_name'] === 'Admin'): ?>
                <a href="<?= BASE_URL; ?>/pages/users.php">Users</a>
            <?php endif; ?>
        </nav>
    </aside>
    <main class="main">
        <header class="topbar">
            <button class="icon-button" id="menuButton" type="button" aria-label="Open menu">Menu</button>
            <div>
                <h1><?= e($pageTitle ?? 'Inventory System'); ?></h1>
                <p><?= e($pageSubtitle ?? 'Manage products, stock, and reports.'); ?></p>
            </div>
            <div class="account">
                <span><?= e($user['full_name'] ?? 'Guest'); ?></span>
                <small><?= e($user['role_name'] ?? ''); ?></small>
                <a class="button ghost" href="<?= BASE_URL; ?>/logout.php">Logout</a>
            </div>
        </header>
        <?php if ($flash = flash()): ?>
            <div class="alert <?= e($flash['type']); ?>"><?= e($flash['message']); ?></div>
        <?php endif; ?>
