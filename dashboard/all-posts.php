<?php
require_once __DIR__ . '/../includes/init.php';
Auth::requireAdmin();

$activePage = 'all-posts';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_verify();
    Post::delete((int) $_POST['delete_id']);
    flash('success', 'Post deleted.');
    redirect(url('dashboard/all-posts.php'));
}

$posts     = Post::allForAdmin();
$pageTitle = 'All posts (admin) - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<h3 class="mb-3">All posts (admin)</h3>
<p class="text-muted">You're seeing every post in the database.</p>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Title</th><th>Author</th><th>Status</th><th>Created</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($posts as $p): ?>
                <tr>
                    <td><?= e($p->title) ?></td>
                    <td><?= e($p->authorName) ?></td>
                    <td><span class="badge bg-<?= $p->status === 'published' ? 'success' : 'secondary' ?>"><?= e($p->status) ?></span></td>
                    <td class="text-muted small"><?= format_date($p->createdAt) ?></td>
                    <td class="text-end">
                        <a href="<?= url('dashboard/post-form.php?id=' . $p->id) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Delete this post?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="delete_id" value="<?= $p->id ?>">
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($posts)): ?>
                <tr><td colspan="5" class="text-muted text-center py-4">No posts yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
