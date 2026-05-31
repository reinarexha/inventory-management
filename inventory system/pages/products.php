<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

$productModel = new Product();
$categoryModel = new Category();
$categories = $categoryModel->all();
$editing = null;

if (isset($_GET['edit'])) {
    $editing = $productModel->find((int)$_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'category_id' => (int)($_POST['category_id'] ?? 0),
        'price' => (float)($_POST['price'] ?? 0),
        'quantity' => (int)($_POST['quantity'] ?? 0),
        'min_stock_level' => (int)($_POST['min_stock_level'] ?? 0),
    ];

    if ($data['name'] === '' || $data['category_id'] <= 0 || $data['price'] < 0 || $data['quantity'] < 0 || $data['min_stock_level'] < 0) {
        flash('error', 'Please enter valid product information.');
    } elseif (!empty($_POST['id'])) {
        $productModel->update((int)$_POST['id'], $data);
        log_activity('Updated product: ' . $data['name']);
        flash('success', 'Product updated successfully.');
        redirect('pages/products.php');
    } else {
        $productModel->create($data);
        log_activity('Added product: ' . $data['name']);
        flash('success', 'Product added successfully.');
        redirect('pages/products.php');
    }
}

if (isset($_GET['delete'])) {
    if (current_user()['role_name'] !== 'Admin') {
        flash('error', 'Only administrators can delete products.');
        redirect('pages/products.php');
    }
    $productModel->delete((int)$_GET['delete']);
    log_activity('Deleted product #' . (int)$_GET['delete']);
    flash('success', 'Product deleted successfully.');
    redirect('pages/products.php');
}

$search = $_GET['search'] ?? '';
$categoryFilter = $_GET['category'] ?? '';
$products = $productModel->all($search, $categoryFilter);
$pageTitle = 'Product Management';
$pageSubtitle = 'Add, edit, delete, search, and filter products.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="content-grid form-list">
    <div class="panel">
        <div class="panel-header"><h2><?= $editing ? 'Edit Product' : 'Add Product'; ?></h2></div>
        <form method="post" class="form">
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? ''); ?>">
            <label>Name
                <input type="text" name="name" required value="<?= e($editing['name'] ?? ''); ?>">
            </label>
            <label>Category
                <select name="category_id" required>
                    <option value="">Choose category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category['id']); ?>" <?= (($editing['category_id'] ?? '') == $category['id']) ? 'selected' : ''; ?>>
                            <?= e($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Price
                <input type="number" name="price" min="0" step="0.01" required value="<?= e($editing['price'] ?? ''); ?>">
            </label>
            <div class="form-row">
                <label>Quantity
                    <input type="number" name="quantity" min="0" required value="<?= e($editing['quantity'] ?? '0'); ?>">
                </label>
                <label>Minimum stock
                    <input type="number" name="min_stock_level" min="0" required value="<?= e($editing['min_stock_level'] ?? '5'); ?>">
                </label>
            </div>
            <button class="button primary" type="submit"><?= $editing ? 'Save Changes' : 'Add Product'; ?></button>
            <?php if ($editing): ?><a class="button ghost" href="<?= BASE_URL; ?>/pages/products.php">Cancel</a><?php endif; ?>
        </form>
    </div>

    <div class="panel wide">
        <div class="panel-header">
            <h2>Product List</h2>
        </div>
        <form method="get" class="filters">
            <input type="search" name="search" placeholder="Search by name" value="<?= e($search); ?>">
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['id']); ?>" <?= ($categoryFilter == $category['id']) ? 'selected' : ''; ?>><?= e($category['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <button class="button secondary" type="submit">Filter</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Qty</th><th>Min</th><th>Created</th><th>Updated</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= e($product['id']); ?></td>
                            <td><?= e($product['name']); ?></td>
                            <td><?= e($product['category_name']); ?></td>
                            <td>$<?= e(number_format((float)$product['price'], 2)); ?></td>
                            <td><?= e($product['quantity']); ?></td>
                            <td><?= e($product['min_stock_level']); ?></td>
                            <td><?= e($product['created_at']); ?></td>
                            <td><?= e($product['updated_at']); ?></td>
                            <td class="actions">
                                <a href="?edit=<?= e($product['id']); ?>">Edit</a>
                                <?php if (current_user()['role_name'] === 'Admin'): ?>
                                    <a class="danger-link" data-confirm="Delete this product?" href="?delete=<?= e($product['id']); ?>">Delete</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$products): ?><tr><td colspan="9" class="empty">No products found.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
