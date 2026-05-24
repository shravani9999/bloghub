<?php
require_once __DIR__ . '/../includes/init.php';
Auth::require();

$activePage = 'comments';
$me         = Auth::user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $commentId = (int) ($_POST['comment_id'] ?? 0);
    $action    = (string) ($_POST['action']  ?? '');

    $stmt = Database::connection()->prepare(
        'SELECT p.user_id FROM comments c JOIN posts p ON p.id = c.post_id WHERE c.id = :id'
    );
    $stmt->execute([':id' => $commentId]);
    $postAuthorId = (int) $stmt->fetchColumn();

    if (!$me->isAdmin && $postAuthorId !== $me->id) {
        http_response_code(403);
        exit('Forbidden');
    }

    if ($action === 'approve') {
        Comment::setStatus($commentId, 'approved');
        flash('success', 'Comment approved.');
    } elseif ($action === 'spam') {
        Comment::setStatus($commentId, 'spam');
        flash('success', 'Comment marked as spam.');
    } elseif ($action === 'pending') {
        Comment::setStatus($commentId, 'pending');
        flash('success', 'Comment moved back to pending.');
    } elseif ($action === 'delete') {
        Comment::delete($commentId);
        flash('success', 'Comment deleted.');
    }
    redirect(url('dashboard/comments.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : '')));
}

$status   = $_GET['status'] ?? null;
$comments = Comment::visibleTo($me, $status);

$pageTitle = 'Comments - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<h3 class="mb-3">Comments</h3>

<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link <?= $status === null ? 'active' : '' ?>" href="<?= url('dashboard/comments.php') ?>">All</a></li>
    <li class="nav-item"><a class="nav-link <?= $status === 'pending' ? 'active' : '' ?>" href="<?= url('dashboard/comments.php?status=pending') ?>">Pending</a></li>
    <li class="nav-item"><a class="nav-link <?= $status === 'approved' ? 'active' : '' ?>" href="<?= url('dashboard/comments.php?status=approved') ?>">Approved</a></li>
    <li class="nav-item"><a class="nav-link <?= $status === 'spam' ? 'active' : '' ?>" href="<?= url('dashboard/comments.php?status=spam') ?>">Spam</a></li>
</ul>

<?php if (empty($comments)): ?>
    <p class="text-muted">No comments to show.</p>
<?php else: ?>
    <?php foreach ($comments as $c): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong><?= e($c->authorName) ?></strong>
                        <span class="text-muted small ms-2"><?= e($c->authorEmail) ?></span>
                        <span class="badge bg-light text-dark ms-2"><?= e($c->status) ?></span>
                    </div>
                    <span class="text-muted small"><?= format_date($c->createdAt) ?></span>
                </div>
                <p class="mb-2 mt-2"><?= nl2br(e($c->content)) ?></p>
                <p class="text-muted small mb-3">On post: <em><?= e($c->postTitle) ?></em></p>

                <form method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="comment_id" value="<?= $c->id ?>">
                    <?php if ($c->status !== 'approved'): ?>
                        <button name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                    <?php endif; ?>
                    <?php if ($c->status !== 'pending'): ?>
                        <button name="action" value="pending" class="btn btn-sm btn-outline-secondary">Mark pending</button>
                    <?php endif; ?>
                    <?php if ($c->status !== 'spam'): ?>
                        <button name="action" value="spam" class="btn btn-sm btn-outline-warning">Mark spam</button>
                    <?php endif; ?>
                    <button name="action" value="delete" class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Delete this comment?')">Delete</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
