<?php
require_once __DIR__ . '/../includes/init.php';
Auth::require();

$activePage = 'posts';
$me         = Auth::user();

$id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$editing = $id > 0;
$post    = $editing ? Post::find($id) : null;

if ($editing && $post === null) {
    flash('error', 'Post not found.');
    redirect(url('dashboard/posts.php'));
}
if ($editing && !$me->isAdmin && $post->userId !== $me->id) {
    http_response_code(403);
    exit('Forbidden - you can only edit your own posts.');
}

$categories = Category::all();

$input = [
    'title'       => $post->title       ?? '',
    'category_id' => $post->categoryId  ?? '',
    'excerpt'     => $post->excerpt     ?? '',
    'content'     => $post->content     ?? '',
    'status'      => $post->status      ?? 'draft',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach ($input as $k => $_) {
        $input[$k] = (string) ($_POST[$k] ?? '');
    }

    if (trim($input['title']) === '') {
        $errors['title'] = 'A title is required.';
    }
    if (trim($input['content']) === '') {
        $errors['content'] = 'A post needs some content.';
    }
    if (!in_array($input['status'], ['draft', 'published'], true)) {
        $errors['status'] = 'Invalid status.';
    }

    $imageName = $post->featuredImage ?? null;
    if (empty($errors)) {
        try {
            $uploaded = handle_image_upload($_FILES['featured_image'] ?? []);
            if ($uploaded !== null) {
                $imageName = $uploaded;
            }
        } catch (Throwable $e) {
            $errors['featured_image'] = $e->getMessage();
        }
    }

    if (empty($errors)) {
        $data = [
            'user_id'     => $editing ? $post->userId : $me->id,
            'category_id' => $input['category_id'] !== '' ? (int) $input['category_id'] : null,
            'title'       => trim($input['title']),
            'slug'        => make_unique_slug(trim($input['title']), $editing ? $id : null),
            'excerpt'     => trim($input['excerpt']),
            'content'     => $input['content'],
            'status'      => $input['status'],
        ];
        if ($imageName !== null) {
            $data['featured_image'] = $imageName;
        }

        if ($editing) {
            Post::update($id, $data);
            flash('success', 'Post updated.');
        } else {
            $id = Post::create($data);
            flash('success', $input['status'] === 'published' ? 'Post published!' : 'Draft saved.');
        }
        redirect(url('dashboard/posts.php'));
    }
}

$pageTitle = ($editing ? 'Edit post' : 'New post') . ' - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<h3 class="mb-4"><?= $editing ? 'Edit post' : 'Write a new post' ?></h3>

<form method="post" enctype="multipart/form-data" class="card">
    <div class="card-body">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control form-control-lg <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= e($input['title']) ?>">
            <?php if (isset($errors['title'])): ?><div class="invalid-feedback"><?= e($errors['title']) ?></div><?php endif; ?>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">Uncategorized</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= (int) $input['category_id'] === $cat->id ? 'selected' : '' ?>><?= e($cat->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="draft"     <?= $input['status'] === 'draft'     ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $input['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Short excerpt (shown on listings)</label>
            <textarea name="excerpt" rows="2" class="form-control"><?= e($input['excerpt']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" rows="14" class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>"><?= e($input['content']) ?></textarea>
            <?php if (isset($errors['content'])): ?><div class="invalid-feedback"><?= e($errors['content']) ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Featured image (JPG / PNG / WEBP, max 3 MB)</label>
            <input type="file" name="featured_image" class="form-control <?= isset($errors['featured_image']) ? 'is-invalid' : '' ?>">
            <?php if (isset($errors['featured_image'])): ?><div class="invalid-feedback"><?= e($errors['featured_image']) ?></div><?php endif; ?>

            <?php if ($editing && $post->featuredImage): ?>
                <div class="mt-2">
                    <img src="<?= e(UPLOAD_URL . '/' . $post->featuredImage) ?>" style="max-width:200px;border-radius:6px">
                    <p class="text-muted small mb-0">Current image - leave blank to keep.</p>
                </div>
            <?php endif; ?>
        </div>

        <button class="btn btn-primary"><?= $editing ? 'Save changes' : 'Create post' ?></button>
        <a href="<?= url('dashboard/posts.php') ?>" class="btn btn-link">Cancel</a>
    </div>
</form>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
