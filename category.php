<?php
require_once __DIR__ . '/includes/init.php';

$slug     = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$category = $slug !== '' ? Category::findBySlug($slug) : null;

if ($category === null) {
    http_response_code(404);
    $pageTitle = 'Category not found - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<div class="text-center py-5"><h3>Category not found</h3></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page   = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$result = Post::paginatePublished($page, null, $category->id);
$posts  = $result['posts'];
$total  = $result['total'];
$pages  = (int) ceil($total / POSTS_PER_PAGE);

$pageTitle = $category->name . ' posts - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
    <p class="text-muted text-uppercase small mb-1">Category</p>
    <h2><?= e($category->name) ?></h2>
    <p class="text-muted"><?= $total ?> post<?= $total === 1 ? '' : 's' ?></p>
</div>

<?php if (empty($posts)): ?>
    <p class="text-muted">No posts in this category yet.</p>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-lg-4">
                <article class="card post-card">
                    <a href="<?= url('post.php?slug=' . urlencode($post->slug)) ?>">
                        <?php if ($post->featuredImage): ?>
                            <img src="<?= e(UPLOAD_URL . '/' . $post->featuredImage) ?>" class="cover" alt="">
                        <?php else: ?>
                            <div class="cover-placeholder"></div>
                        <?php endif; ?>
                    </a>
                    <div class="card-body">
                        <h5 class="mt-1">
                            <a class="text-decoration-none text-dark" href="<?= url('post.php?slug=' . urlencode($post->slug)) ?>"><?= e($post->title) ?></a>
                        </h5>
                        <p class="post-meta mb-0">By <?= e($post->authorName) ?> &middot; <?= format_date($post->publishedAt ?: $post->createdAt) ?></p>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= url('category.php?slug=' . urlencode($category->slug) . '&page=' . $i) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
