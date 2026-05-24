<?php
require_once __DIR__ . '/includes/init.php';

$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$author = $id > 0 ? User::find($id) : null;

if ($author === null) {
    http_response_code(404);
    $pageTitle = 'Author not found - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<div class="text-center py-5"><h3>Author not found</h3></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page   = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$result = Post::paginatePublished($page, null, null, $author->id);
$posts  = $result['posts'];
$total  = $result['total'];
$pages  = (int) ceil($total / POSTS_PER_PAGE);

$pageTitle = $author->name . ' - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
    <img src="<?= e(avatar_url($author->avatar, $author->email)) ?>" class="rounded-circle me-3" style="width:72px;height:72px" alt="">
    <div>
        <h3 class="mb-1"><?= e($author->name) ?></h3>
        <p class="text-muted mb-1"><?= $total ?> published post<?= $total === 1 ? '' : 's' ?></p>
        <?php if ($author->bio): ?>
            <p class="mb-0"><?= nl2br(e($author->bio)) ?></p>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($posts)): ?>
    <p class="text-muted">This author hasn't published anything yet.</p>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($posts as $post): ?>
            <a class="list-group-item list-group-item-action" href="<?= url('post.php?slug=' . urlencode($post->slug)) ?>">
                <h5 class="mb-1"><?= e($post->title) ?></h5>
                <p class="post-meta mb-1"><?= e(excerpt($post->excerpt ?: $post->content, 200)) ?></p>
                <small class="text-muted"><?= format_date($post->publishedAt ?: $post->createdAt) ?> &middot; <?= reading_time($post->content) ?> min read</small>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= url('author.php?id=' . $author->id . '&page=' . $i) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
