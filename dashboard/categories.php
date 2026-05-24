<?php
require_once __DIR__ . '/../includes/init.php';
Auth::requireAdmin();

$activePage = 'categories';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'create') {
            $name = trim((string) ($_POST['name'] ?? ''));
            if ($name === '') {
                flash('error', 'Please enter a category name.');
            } else {
                Category::create($name);
                flash('success', 'Category created.');
            }
        } elseif ($action === 'rename') {
            Category::rename((int) $_POST['id'], trim((string) ($_POST['name'] ?? '')));
            flash('success', 'Category renamed.');
        } elseif ($action === 'delete') {
            Category::delete((int) $_POST['id']);
            flash('success', 'Category deleted.');
        }
    } catch (PDOException $e) {
        flash('error', 'Could not save the category (maybe the name is already taken).');
    }
    redirect(url('dashboard/categories.php'));
}

$categories = Category::all();
$pageTitle  = 'Categories (admin) - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<h3 class="mb-3">Categories</h3>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h5>Add category</h5>
                <form method="post" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="create">
                    <input name="name" class="form-control" placeholder="Category name" required>
                    <button class="btn btn-primary">Add</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5>Existing</h5>
                <?php if (empty($categories)): ?>
                    <p class="text-muted mb-0">No categories yet.</p>
                <?php else: ?>
                    <table class="table align-middle mb-0">
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td>
                                    <form method="post" class="d-flex gap-2">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="rename">
                                        <input type="hidden" name="id" value="<?= $c->id ?>">
                                        <input name="name" class="form-control form-control-sm" value="<?= e($c->name) ?>">
                                        <button class="btn btn-sm btn-outline-primary">Save</button>
                                    </form>
                                </td>
                                <td class="text-end" style="width: 1%">
                                    <form method="post" onsubmit="return confirm('Delete this category? Posts will become uncategorized.')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $c->id ?>">
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
