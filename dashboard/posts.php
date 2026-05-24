<?php
require_once __DIR__ . '/../includes/init.php';
Auth::require();

$activePage = 'posts';
$me         = Auth::user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_verify();
    $deleteId = (int) $_POST['delete_id'];

    if (!$me->isAdmin && !Post::isOwnedBy($deleteId, $me->id)) {
        http_response_code(403);
        exit('Forbidden');
    }
    Post::delete($deleteId);
    flash('success', 'Post deleted.');
    redirect(url('dashboard/posts.php'));
}

$status = $_GET['status'] ?? null;
$posts  = Post::forUser($me->id, $status);

$pageTitle = 'My posts - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>My posts</h3>
    <a href="<?= url('dashboard/post-form.php') ?>" class="btn btn-primary">+ New post</a>
</div>

<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link <?= $status === null ? 'active' : '' ?>" href="<?= url('dashboard/posts.php') ?>">All</a></li>
    <li class="nav-item"><a class="nav-link <?= $status === 'published' ? 'active' : '' ?>" href="<?= url('dashboard/posts.php?status=published') ?>">Published</a></li>
    <li class="nav-item"><a class="nav-link <?= $status === 'draft' ? 'active' : '' ?>" href="<?= url('dashboard/posts.php?status=draft') ?>">Drafts</a></li>
</ul>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Title</th><th>Status</th><th>Updated</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $p): ?>
                    <tr>
                        <td>
                            <strong><?= e($p->title) ?></strong>
                            <div class="text-muted small"><?= e(excerpt($p->excerpt ?: $p->content, 100)) ?></div>
                        </td>
                        <td>
                            <?php if ($p->status === 'published'): ?>
                                <span class="badge bg-success">Published</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= format_date($p->updatedAt) ?></td>
                        <td class="text-end">
                            <?php if ($p->status === 'published'): ?>
                                <a href="<?= url('post.php?slug=' . urlencode($p->slug)) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">View</a>
                            <?php endif; ?>
                            <a href="<?= url('dashboard/post-form.php?id=' . $p->id) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this post permanently?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="delete_id" value="<?= $p->id ?>">
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($posts)): ?>
                    <tr><td colspan="4" class="text-muted text-center py-4">No posts here yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
