<?php
$activePage = $activePage ?? '';
$currentUser = Auth::user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Dashboard - ' . SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= url('dashboard/') ?>">📝 <?= e(SITE_NAME) ?> Dashboard</a>
        <div class="text-light small">
            Signed in as <strong><?= e($currentUser->name) ?></strong>
            <?php if ($currentUser->isAdmin): ?>
                <span class="badge bg-warning text-dark ms-1">Admin</span>
            <?php endif; ?>
            &middot; <a href="<?= url('/') ?>" class="text-light">View site</a>
            &middot; <a href="<?= url('logout.php') ?>" class="text-light">Logout</a>
        </div>
    </div>
</nav>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 dashboard-sidebar">
            <a href="<?= url('dashboard/') ?>"         class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Overview</a>
            <a href="<?= url('dashboard/posts.php') ?>" class="<?= $activePage === 'posts'    ? 'active' : '' ?>">My posts</a>
            <a href="<?= url('dashboard/comments.php') ?>" class="<?= $activePage === 'comments' ? 'active' : '' ?>">Comments</a>
            <a href="<?= url('dashboard/profile.php') ?>"  class="<?= $activePage === 'profile'  ? 'active' : '' ?>">My profile</a>

            <?php if ($currentUser->isAdmin): ?>
                <hr class="border-secondary">
                <div class="text-muted small px-3 mb-2 text-uppercase">Admin</div>
                <a href="<?= url('dashboard/all-posts.php') ?>"  class="<?= $activePage === 'all-posts'  ? 'active' : '' ?>">All posts</a>
                <a href="<?= url('dashboard/categories.php') ?>" class="<?= $activePage === 'categories' ? 'active' : '' ?>">Categories</a>
                <a href="<?= url('dashboard/users.php') ?>"      class="<?= $activePage === 'users'      ? 'active' : '' ?>">Users</a>
            <?php endif; ?>
        </aside>
        <main class="col-md-10 py-4 px-4">
            <?php if ($msg = flash('success')): ?>
                <div class="alert alert-success"><?= e($msg) ?></div>
            <?php endif; ?>
            <?php if ($msg = flash('error')): ?>
                <div class="alert alert-danger"><?= e($msg) ?></div>
            <?php endif; ?>
