<?php
require_once __DIR__ . '/../includes/init.php';
Auth::require();

$activePage = 'profile';
$me         = Auth::user();

$input = [
    'name'             => $me->name,
    'bio'              => $me->bio ?? '',
    'password'         => '',
    'password_confirm' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $input['name'] = trim((string) ($_POST['name'] ?? ''));
    $input['bio']  = trim((string) ($_POST['bio']  ?? ''));
    $input['password']         = (string) ($_POST['password']         ?? '');
    $input['password_confirm'] = (string) ($_POST['password_confirm'] ?? '');

    if ($input['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    }
    if ($input['password'] !== '' && strlen($input['password']) < 6) {
        $errors['password'] = 'New password must be at least 6 characters.';
    }
    if ($input['password'] !== $input['password_confirm']) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }

    $avatarName = null;
    if (empty($errors)) {
        try {
            $avatarName = handle_image_upload($_FILES['avatar'] ?? []);
        } catch (Throwable $e) {
            $errors['avatar'] = $e->getMessage();
        }
    }

    if (empty($errors)) {
        $data = ['name' => $input['name'], 'bio' => $input['bio']];
        if ($avatarName)             $data['avatar']   = $avatarName;
        if ($input['password'] !== '') $data['password'] = $input['password'];

        User::updateProfile($me->id, $data);
        $_SESSION['user_name'] = $input['name'];
        flash('success', 'Profile updated.');
        redirect(url('dashboard/profile.php'));
    }
}

$pageTitle = 'My profile - ' . SITE_NAME;
require __DIR__ . '/_layout_top.php';
?>

<h3 class="mb-4">My profile</h3>

<form method="post" enctype="multipart/form-data" class="card">
    <div class="card-body">
        <?= csrf_field() ?>

        <div class="d-flex align-items-center mb-4">
            <img src="<?= e(avatar_url($me->avatar, $me->email)) ?>" class="rounded-circle me-3" style="width:72px;height:72px">
            <div>
                <label class="form-label mb-1">Avatar (optional)</label>
                <input type="file" name="avatar" class="form-control form-control-sm <?= isset($errors['avatar']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['avatar'])): ?><div class="invalid-feedback"><?= e($errors['avatar']) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($input['name']) ?>">
            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" value="<?= e($me->email) ?>" disabled>
            <small class="text-muted">Email cannot be changed.</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Bio</label>
            <textarea name="bio" rows="3" class="form-control"><?= e($input['bio']) ?></textarea>
        </div>

        <hr>
        <p class="text-muted small">Leave both password fields blank to keep your current password.</p>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">New password</label>
                <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Confirm new password</label>
                <input type="password" name="password_confirm" class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['password_confirm'])): ?><div class="invalid-feedback"><?= e($errors['password_confirm']) ?></div><?php endif; ?>
            </div>
        </div>

        <button class="btn btn-primary">Save profile</button>
    </div>
</form>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
