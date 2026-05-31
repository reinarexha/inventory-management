<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

$reportModel = new Report();
$type = $_GET['type'] ?? 'current';
$rows = $type === 'low' ? $reportModel->lowStock() : $reportModel->currentStock();
$stockByCategory = $reportModel->stockByCategory();
$pageTitle = 'Reports';
$pageSubtitle = 'View printable current stock and low-stock reports.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="panel no-print">
    <div class="panel-header">
        <h2>Report Options</h2>
        <button class="button primary" type="button" onclick="window.print()">Print Report</button>
    </div>
    <div class="tabs">
        <a class="<?= $type === 'current' ? 'active' : ''; ?>" href="?type=current">Current Stock</a>
        <a class="<?= $type === 'low' ? 'active' : ''; ?>" href="?type=low">Low Stock</a>
    </div>
</section>

<section class="content-grid two">
    <div class="panel">
        <div class="panel-header"><h2>Stock by Category</h2></div>
        <canvas id="stockChart" height="220" data-labels='<?= e(json_encode(array_column($stockByCategory, 'name'))); ?>' data-values='<?= e(json_encode(array_map('intval', array_column($stockByCategory, 'total_stock')))); ?>'></canvas>
    </div>
    <div class="panel">
        <div class="panel-header"><h2>Report Summary</h2></div>
        <div class="summary">
            <strong><?= e(count($rows)); ?></strong>
            <span><?= $type === 'low' ? 'products need attention' : 'products in this report'; ?></span>
            <small>Generated on <?= e(date('Y-m-d H:i')); ?></small>
        </div>
    </div>
</section>

<section class="panel report-area">
    <div class="panel-header">
        <h2><?= $type === 'low' ? 'Low-Stock Report' : 'Current Stock Report'; ?></h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Product</th><th>Category</th><th>Price</th><th>Quantity</th><th>Minimum</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php $isLow = (int)$row['quantity'] <= (int)$row['min_stock_level']; ?>
                    <tr>
                        <td><?= e($row['id']); ?></td>
                        <td><?= e($row['name']); ?></td>
                        <td><?= e($row['category_name']); ?></td>
                        <td>$<?= e(number_format((float)$row['price'], 2)); ?></td>
                        <td><?= e($row['quantity']); ?></td>
                        <td><?= e($row['min_stock_level']); ?></td>
                        <td><span class="badge <?= $isLow ? 'danger' : 'ok'; ?>"><?= $isLow ? 'Low stock' : 'Available'; ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="7" class="empty">No report data found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
