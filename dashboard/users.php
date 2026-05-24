<?php
require_once __DIR__ . '/../includes/init.php';
Auth::requireAdmin();

$activePage = 'users';
$me         = Auth::user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $userId = (int) ($_POST['user_id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');

    if ($userId === $me->id) {
        flash('error', 'You cannot modify your own account from here.');
        redirect(url('dashboard/users.php'));
    }

    switch ($action) {
        case 'promote':
            User::setAdmin($userId, true);
            flash('success', 'User promoted to admin.');
            break;
        case 'demote':
            User::setAdmin($userId, false);
            flash('success', 'Admin role removed.');
            break;
        case 'activate':
            User::setActive($userId, true);
            flash('success', 'User activated.');
            break;
        case 'deactivate':
            User::setActive($userId, false);
            flash('success', 'User deactivated.');
            break;
    }
    redirect(url('dashboard/users.php'));
}

$users     = User::all();
$pageTitle = 'Users (admin) - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<h3 class="mb-3">Users</h3>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u->name) ?><?php if ($u->id === $me->id): ?> <span class="badge bg-info ms-1">You</span><?php endif; ?></td>
                    <td><?= e($u->email) ?></td>
                    <td>
                        <?php if ($u->isAdmin): ?>
                            <span class="badge bg-warning text-dark">Admin</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Author</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($u->isActive): ?>
                            <span class="badge bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted small"><?= format_date($u->createdAt) ?></td>
                    <td class="text-end">
                        <?php if ($u->id !== $me->id): ?>
                            <form method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= $u->id ?>">
                                <button name="action" value="<?= $u->isAdmin ? 'demote' : 'promote' ?>" class="btn btn-sm btn-outline-primary">
                                    <?= $u->isAdmin ? 'Demote' : 'Promote to admin' ?>
                                </button>
                                <button name="action" value="<?= $u->isActive ? 'deactivate' : 'activate' ?>" class="btn btn-sm btn-outline-secondary">
                                    <?= $u->isActive ? 'Deactivate' : 'Activate' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
