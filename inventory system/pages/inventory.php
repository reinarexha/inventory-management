<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

$productModel = new Product();
$inventoryModel = new Inventory();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $newQuantity = (int)($_POST['new_quantity'] ?? -1);
    $note = trim($_POST['note'] ?? '');

    if ($productId <= 0 || $newQuantity < 0) {
        flash('error', 'Please choose a product and enter a valid quantity.');
    } elseif ($inventoryModel->updateStock($productId, $newQuantity, current_user()['id'], $note)) {
        flash('success', 'Stock updated and logged successfully.');
        redirect('pages/inventory.php');
    } else {
        flash('error', 'Stock update failed.');
    }
}

$products = $productModel->all();
$logs = $inventoryModel->logs();
$pageTitle = 'Inventory Management';
$pageSubtitle = 'Update stock levels and review recent stock changes.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="content-grid form-list">
    <div class="panel">
        <div class="panel-header"><h2>Update Stock</h2></div>
        <form method="post" class="form">
            <label>Product
                <select name="product_id" required>
                    <option value="">Choose product</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= e($product['id']); ?>">
                            <?= e($product['name']); ?> (current: <?= e($product['quantity']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>New Quantity
                <input type="number" min="0" name="new_quantity" required>
            </label>
            <label>Note
                <textarea name="note" rows="3" placeholder="Reason for stock change"></textarea>
            </label>
            <button class="button primary" type="submit">Update Quantity</button>
        </form>
    </div>

    <div class="panel wide">
        <div class="panel-header"><h2>Current Stock</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Product</th><th>Category</th><th>Quantity</th><th>Minimum</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php $isLow = (int)$product['quantity'] <= (int)$product['min_stock_level']; ?>
                        <tr>
                            <td><?= e($product['name']); ?></td>
                            <td><?= e($product['category_name']); ?></td>
                            <td><?= e($product['quantity']); ?></td>
                            <td><?= e($product['min_stock_level']); ?></td>
                            <td><span class="badge <?= $isLow ? 'danger' : 'ok'; ?>"><?= $isLow ? 'Low stock' : 'Available'; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-header"><h2>Stock Change History</h2></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Product</th><th>Changed By</th><th>Old Qty</th><th>New Qty</th><th>Change</th><th>Note</th></tr></thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= e($log['created_at']); ?></td>
                        <td><?= e($log['product_name']); ?></td>
                        <td><?= e($log['full_name'] ?? 'System'); ?></td>
                        <td><?= e($log['old_quantity']); ?></td>
                        <td><?= e($log['new_quantity']); ?></td>
                        <td><?= e($log['quantity_change']); ?></td>
                        <td><?= e($log['note']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$logs): ?><tr><td colspan="7" class="empty">No stock changes yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
