<?php
require_once __DIR__ . '/includes/init.php';

if (Auth::check()) {
    redirect(url('dashboard/'));
}

$error    = null;
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } elseif (Auth::attempt($email, $password)) {
        flash('success', 'Welcome back!');
        redirect(url('dashboard/'));
    } else {
        $error = 'Invalid credentials or account is inactive.';
    }
}

$pageTitle = 'Log in - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card mt-4">
            <div class="card-body p-4">
                <h4 class="mb-3">Log in</h4>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= e($email) ?>" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Sign in</button>
                </form>
                <p class="small text-center text-muted mt-3 mb-0">
                    New here? <a href="<?= url('register.php') ?>">Create an account</a>.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
