<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$userModel = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $roleId = (int)($_POST['role_id'] ?? 0);
    $status = $_POST['status'] === 'inactive' ? 'inactive' : 'active';

    if ($fullName === '' || !$email || strlen($password) < 6 || $roleId <= 0) {
        flash('error', 'Enter valid user data. Password must be at least 6 characters.');
    } else {
        try {
            $userModel->create($fullName, $email, $password, $roleId, $status);
            log_activity('Added user: ' . $fullName);
            flash('success', 'User added successfully.');
            redirect('pages/users.php');
        } catch (Exception $exception) {
            flash('error', 'That email address is already used.');
        }
    }
}

if (isset($_GET['deactivate'])) {
    $id = (int)$_GET['deactivate'];
    if ($id !== (int)current_user()['id']) {
        $userModel->deactivate($id);
        log_activity('Deactivated user #' . $id);
        flash('success', 'User deactivated.');
    } else {
        flash('error', 'You cannot deactivate your own account.');
    }
    redirect('pages/users.php');
}

$users = $userModel->all();
$roles = $userModel->roles();
$pageTitle = 'User Management';
$pageSubtitle = 'Admin-only controls for accounts and role assignment.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="content-grid form-list">
    <div class="panel">
        <div class="panel-header"><h2>Add User</h2></div>
        <form method="post" class="form">
            <label>Full name
                <input type="text" name="full_name" required>
            </label>
            <label>Email
                <input type="email" name="email" required>
            </label>
            <label>Password
                <input type="password" name="password" minlength="6" required>
            </label>
            <label>Role
                <select name="role_id" required>
                    <option value="">Choose role</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= e($role['id']); ?>"><?= e($role['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Status
                <select name="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </label>
            <button class="button primary" type="submit">Add User</button>
        </form>
    </div>
    <div class="panel wide">
        <div class="panel-header"><h2>User List</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Full Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $account): ?>
                        <tr>
                            <td><?= e($account['id']); ?></td>
                            <td><?= e($account['full_name']); ?></td>
                            <td><?= e($account['email']); ?></td>
                            <td><?= e($account['role_name']); ?></td>
                            <td><span class="badge <?= $account['status'] === 'active' ? 'ok' : 'muted'; ?>"><?= e($account['status']); ?></span></td>
                            <td><?= e($account['created_at']); ?></td>
                            <td>
                                <?php if ($account['status'] === 'active' && $account['id'] != current_user()['id']): ?>
                                    <a class="danger-link" data-confirm="Deactivate this user?" href="?deactivate=<?= e($account['id']); ?>">Deactivate</a>
                                <?php else: ?>
                                    <span class="muted-text">No action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
