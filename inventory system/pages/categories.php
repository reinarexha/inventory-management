<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

$categoryModel = new Category();
$editing = isset($_GET['edit']) ? $categoryModel->find((int)$_GET['edit']) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        flash('error', 'Category name is required.');
    } elseif (!empty($_POST['id'])) {
        $categoryModel->update((int)$_POST['id'], $name, $description);
        log_activity('Updated category: ' . $name);
        flash('success', 'Category updated successfully.');
        redirect('pages/categories.php');
    } else {
        $categoryModel->create($name, $description);
        log_activity('Added category: ' . $name);
        flash('success', 'Category added successfully.');
        redirect('pages/categories.php');
    }
}

if (isset($_GET['delete'])) {
    if (current_user()['role_name'] !== 'Admin') {
        flash('error', 'Only administrators can delete categories.');
        redirect('pages/categories.php');
    }
    try {
        $categoryModel->delete((int)$_GET['delete']);
        log_activity('Deleted category #' . (int)$_GET['delete']);
        flash('success', 'Category deleted successfully.');
    } catch (Exception $exception) {
        flash('error', 'Cannot delete a category that has products.');
    }
    redirect('pages/categories.php');
}

$categories = $categoryModel->all();
$pageTitle = 'Category Management';
$pageSubtitle = 'Organize products into clear business categories.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="content-grid form-list">
    <div class="panel">
        <div class="panel-header"><h2><?= $editing ? 'Edit Category' : 'Add Category'; ?></h2></div>
        <form method="post" class="form">
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? ''); ?>">
            <label>Name
                <input type="text" name="name" required value="<?= e($editing['name'] ?? ''); ?>">
            </label>
            <label>Description
                <textarea name="description" rows="4"><?= e($editing['description'] ?? ''); ?></textarea>
            </label>
            <button class="button primary" type="submit"><?= $editing ? 'Save Changes' : 'Add Category'; ?></button>
            <?php if ($editing): ?><a class="button ghost" href="<?= BASE_URL; ?>/pages/categories.php">Cancel</a><?php endif; ?>
        </form>
    </div>
    <div class="panel wide">
        <div class="panel-header"><h2>Category List</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Created</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= e($category['id']); ?></td>
                            <td><?= e($category['name']); ?></td>
                            <td><?= e($category['description']); ?></td>
                            <td><?= e($category['created_at']); ?></td>
                            <td class="actions">
                                <a href="?edit=<?= e($category['id']); ?>">Edit</a>
                                <?php if (current_user()['role_name'] === 'Admin'): ?>
                                    <a class="danger-link" data-confirm="Delete this category?" href="?delete=<?= e($category['id']); ?>">Delete</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$categories): ?><tr><td colspan="5" class="empty">No categories found.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
