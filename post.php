<?php
require_once __DIR__ . '/includes/init.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$post = $slug !== '' ? Post::findPublishedBySlug($slug) : null;

if ($post === null) {
    http_response_code(404);
    $pageTitle = 'Post not found - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<div class="text-center py-5"><h3>Post not found</h3><a href="' . url('/') . '" class="btn btn-primary mt-3">Back to home</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$comments = Comment::approvedForPost($post->id);
$author   = User::find($post->userId);

$pageTitle       = $post->title . ' - ' . SITE_NAME;
$pageDescription = $post->excerpt ?: excerpt($post->content);
require __DIR__ . '/includes/header.php';
?>

<article class="row justify-content-center">
    <div class="col-lg-8">
        <?php if ($post->categoryName): ?>
            <a href="<?= url('category.php?slug=' . urlencode($post->categorySlug)) ?>" class="tag-pill mb-3"><?= e($post->categoryName) ?></a>
        <?php endif; ?>

        <h1 class="mt-3 mb-3"><?= e($post->title) ?></h1>

        <div class="post-meta d-flex align-items-center mb-4">
            <?php if ($author): ?>
                <img src="<?= e(avatar_url($author->avatar, $author->email)) ?>" alt="" class="rounded-circle me-2" style="width:36px;height:36px">
                <span>By <a href="<?= url('author.php?id=' . $author->id) ?>" class="text-decoration-none fw-bold"><?= e($author->name) ?></a></span>
            <?php endif; ?>
            <span class="mx-2">&middot;</span>
            <span><?= format_date($post->publishedAt ?: $post->createdAt) ?></span>
            <span class="mx-2">&middot;</span>
            <span><?= reading_time($post->content) ?> min read</span>
        </div>

        <?php if ($post->featuredImage): ?>
            <img src="<?= e(UPLOAD_URL . '/' . $post->featuredImage) ?>" class="img-fluid rounded mb-4" alt="">
        <?php endif; ?>

        <div class="post-content">
            <?= nl2br(e($post->content)) ?>
        </div>

        <hr class="my-5">

        <section id="comments">
            <h4 class="mb-4"><?= count($comments) ?> comment<?= count($comments) === 1 ? '' : 's' ?></h4>

            <?php if (empty($comments)): ?>
                <p class="text-muted">Be the first to share what you think.</p>
            <?php else: ?>
                <?php foreach ($comments as $c): ?>
                    <div class="comment">
                        <strong><?= e($c->authorName) ?></strong>
                        <span class="text-muted small ms-2"><?= format_date($c->createdAt) ?></span>
                        <p class="mb-0 mt-1"><?= nl2br(e($c->content)) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <hr class="my-4">

            <h5>Leave a comment</h5>
            <form data-ajax-comment action="<?= url('ajax/submit_comment.php') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="post_id" value="<?= $post->id ?>">
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <input class="form-control" name="author_name" placeholder="Your name" required>
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" type="email" name="author_email" placeholder="Your email" required>
                    </div>
                </div>
                <textarea class="form-control mb-2" name="content" rows="4" placeholder="Share your thoughts" required></textarea>
                <button type="submit" class="btn btn-primary">Post comment</button>
                <div data-comment-status></div>
            </form>
        </section>
    </div>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
