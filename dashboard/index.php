<?php
require_once __DIR__ . '/../includes/init.php';
Auth::require();

$activePage = 'dashboard';
$me         = Auth::user();

$myPosts        = Post::forUser($me->id);
$publishedCount = count(array_filter($myPosts, fn($p) => $p->status === 'published'));
$draftCount     = count($myPosts) - $publishedCount;
$pendingCount   = Comment::pendingCountForUser($me);

$pageTitle = 'Dashboard - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<h3>Welcome back, <?= e($me->name) ?> 👋</h3>
<p class="text-muted">Here's a quick overview of your activity on <?= e(SITE_NAME) ?>.</p>

<div class="row g-3 my-2">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Published posts</div>
                <div class="fs-3 fw-bold"><?= $publishedCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Drafts</div>
                <div class="fs-3 fw-bold"><?= $draftCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Comments awaiting review</div>
                <div class="fs-3 fw-bold"><?= $pendingCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="small">Ready to write?</div>
                <a href="<?= url('dashboard/post-form.php') ?>" class="btn btn-light btn-sm mt-2">+ New post</a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <h6 class="text-muted text-uppercase small">Your latest posts</h6>
        <?php $recent = array_slice($myPosts, 0, 5); ?>
        <?php if (empty($recent)): ?>
            <p class="text-muted mb-0">You haven't written anything yet. <a href="<?= url('dashboard/post-form.php') ?>">Start your first post</a>.</p>
        <?php else: ?>
            <table class="table mb-0">
                <thead><tr><th>Title</th><th>Status</th><th>Updated</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($recent as $p): ?>
                    <tr>
                        <td><?= e($p->title) ?></td>
                        <td>
                            <?php if ($p->status === 'published'): ?>
                                <span class="badge bg-success">Published</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= format_date($p->updatedAt) ?></td>
                        <td>
                            <a href="<?= url('dashboard/post-form.php?id=' . $p->id) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <?php if ($p->status === 'published'): ?>
                                <a href="<?= url('post.php?slug=' . urlencode($p->slug)) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">View</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
