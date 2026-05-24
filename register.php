<?php
require_once __DIR__ . '/includes/init.php';

if (Auth::check()) {
    redirect(url('dashboard/'));
}

$errors = [];
$input  = ['name' => '', 'email' => '', 'password' => '', 'password_confirm' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach ($input as $k => $_) {
        $input[$k] = (string) ($_POST[$k] ?? '');
    }

    if (trim($input['name']) === '') {
        $errors['name'] = 'Please enter your name.';
    }
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email.';
    } elseif (User::findByEmail(trim($input['email'])) !== null) {
        $errors['email'] = 'An account with that email already exists.';
    }
    if (strlen($input['password']) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }
    if ($input['password'] !== $input['password_confirm']) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $id = User::create(trim($input['name']), trim($input['email']), $input['password']);
        Auth::attempt(trim($input['email']), $input['password']);
        flash('success', 'Welcome to ' . SITE_NAME . '! Time to write your first post.');
        redirect(url('dashboard/'));
    }
}

$pageTitle = 'Create an account - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mt-4">
            <div class="card-body p-4">
                <h4 class="mb-3">Create your author account</h4>
                <form method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($input['name']) ?>">
                        <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($input['email']) ?>">
                        <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                            <?php if (isset($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm password</label>
                            <input type="password" name="password_confirm" class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>">
                            <?php if (isset($errors['password_confirm'])): ?><div class="invalid-feedback"><?= e($errors['password_confirm']) ?></div><?php endif; ?>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100">Create account</button>
                </form>
                <p class="small text-center text-muted mt-3 mb-0">
                    Already have an account? <a href="<?= url('login.php') ?>">Log in</a>.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
