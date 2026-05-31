<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

$pageTitle = 'Dashboard';
$pageSubtitle = 'Overview of products, categories, stock alerts, and recent work.';
$productModel = new Product();
$reportModel = new Report();
$lowStock = $productModel->lowStock();
$stockByCategory = $reportModel->stockByCategory();
$recentActivity = $reportModel->recentActivity();
require_once __DIR__ . '/../includes/header.php';
?>
<section class="stats-grid">
    <article class="stat-card">
        <span>Total Products</span>
        <strong><?= e($productModel->count()); ?></strong>
    </article>
    <article class="stat-card">
        <span>Total Categories</span>
        <strong><?= e($reportModel->totalCategories()); ?></strong>
    </article>
    <article class="stat-card warning">
        <span>Low Stock Products</span>
        <strong><?= e(count($lowStock)); ?></strong>
    </article>
    <article class="stat-card">
        <span>Active Role</span>
        <strong><?= e(current_user()['role_name']); ?></strong>
    </article>
</section>

<section class="content-grid two">
    <div class="panel">
        <div class="panel-header">
            <h2>Stock by Category</h2>
        </div>
        <div class="chart-bars">
            <?php foreach ($stockByCategory as $row): ?>
                <?php $width = max(4, min(100, (int)$row['total_stock'] * 2)); ?>
                <div class="bar-row">
                    <span><?= e($row['name']); ?></span>
                    <div class="bar"><i style="width: <?= $width; ?>%"></i></div>
                    <strong><?= e($row['total_stock']); ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="panel">
        <div class="panel-header">
            <h2>Recent Activity</h2>
        </div>
        <ul class="activity-list">
            <?php foreach ($recentActivity as $activity): ?>
                <li>
                    <span><?= e($activity['action']); ?></span>
                    <small><?= e($activity['full_name'] ?? 'System'); ?> | <?= e($activity['created_at']); ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="panel">
    <div class="panel-header">
        <h2>Low Stock Warnings</h2>
        <a class="button ghost" href="<?= BASE_URL; ?>/pages/inventory.php">Update Stock</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Product</th><th>Category</th><th>Quantity</th><th>Minimum</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($lowStock as $product): ?>
                    <tr>
                        <td><?= e($product['name']); ?></td>
                        <td><?= e($product['category_name']); ?></td>
                        <td><?= e($product['quantity']); ?></td>
                        <td><?= e($product['min_stock_level']); ?></td>
                        <td><span class="badge danger">Low stock</span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$lowStock): ?>
                    <tr><td colspan="5" class="empty">No low-stock products right now.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
