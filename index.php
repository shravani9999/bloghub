<?php
require_once __DIR__ . '/includes/init.php';

$page   = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$search = isset($_GET['q'])    ? trim((string) $_GET['q']) : null;

$result = Post::paginatePublished($page, $search);
$posts  = $result['posts'];
$total  = $result['total'];
$pages  = (int) ceil($total / POSTS_PER_PAGE);

$categories = Category::all();

$pageTitle       = SITE_NAME . ' - ' . SITE_TAGLINE;
$pageDescription = SITE_TAGLINE;
require __DIR__ . '/includes/header.php';
?>

<?php if (!$search && $page === 1): ?>
    <div class="hero text-center">
        <h1 class="display-5"><?= e(SITE_NAME) ?></h1>
        <p class="lead opacity-75 mb-0"><?= e(SITE_TAGLINE) ?></p>
    </div>
<?php endif; ?>

<div class="row">
    <section class="col-lg-9">
        <?php if ($search): ?>
            <p class="text-muted">Search results for <strong><?= e($search) ?></strong> (<?= $total ?>)</p>
        <?php endif; ?>

        <?php if (empty($posts)): ?>
            <div class="text-center text-muted py-5">
                <h4>No posts yet</h4>
                <p>Be the first to share something - <a href="<?= url('register.php') ?>">sign up</a> and start writing.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6">
                        <article class="card post-card">
                            <a href="<?= url('post.php?slug=' . urlencode($post->slug)) ?>">
                                <?php if ($post->featuredImage): ?>
                                    <img src="<?= e(UPLOAD_URL . '/' . $post->featuredImage) ?>" class="cover" alt="">
                                <?php else: ?>
                                    <div class="cover-placeholder"></div>
                                <?php endif; ?>
                            </a>
                            <div class="card-body">
                                <?php if ($post->categoryName): ?>
                                    <a href="<?= url('category.php?slug=' . urlencode($post->categorySlug)) ?>" class="tag-pill mb-2"><?= e($post->categoryName) ?></a>
                                <?php endif; ?>
                                <h4 class="mt-2">
                                    <a class="text-decoration-none text-dark" href="<?= url('post.php?slug=' . urlencode($post->slug)) ?>"><?= e($post->title) ?></a>
                                </h4>
                                <p class="text-muted"><?= e(excerpt($post->excerpt ?: $post->content)) ?></p>
                                <div class="post-meta d-flex justify-content-between">
                                    <span>By <a href="<?= url('author.php?id=' . $post->userId) ?>" class="text-decoration-none"><?= e($post->authorName) ?></a></span>
                                    <span><?= format_date($post->publishedAt ?: $post->createdAt) ?> &middot; <?= reading_time($post->content) ?> min read</span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                            <?php
                            $qs        = $_GET;
                            $qs['page'] = $i;
                            $link       = url('/?' . http_build_query($qs));
                            ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="<?= e($link) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <aside class="col-lg-3">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="text-uppercase text-muted small mb-3">Categories</h6>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= url('category.php?slug=' . urlencode($cat->slug)) ?>" class="d-block py-1 text-decoration-none"><?= e($cat->name) ?></a>
                <?php endforeach; ?>
                <?php if (empty($categories)): ?>
                    <p class="text-muted mb-0">No categories yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body text-center">
                <h6>Have something to share?</h6>
                <p class="small text-muted">Join BlogHub and publish your first post today.</p>
                <a href="<?= url('register.php') ?>" class="btn btn-primary w-100">Start writing</a>
            </div>
        </div>
    </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
