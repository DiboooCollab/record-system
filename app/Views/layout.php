<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> | Parcel Customer Records</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<?php if (session()->has('user_id')): ?>
    <header class="topbar">
        <a class="brand" href="<?= site_url('records') ?>">Parcel Customer Records</a>
        <nav>
            <a id="navRecords" href="<?= site_url('records') ?>">Records</a>
            <a id="navAdd" href="<?= site_url('records/add') ?>">Add record</a>
            <a id="navPassword" href="<?= site_url('password') ?>">Change password</a>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button id="btnLogout" class="link" type="submit">Log out</button>
            </form>
        </nav>
    </header>
<?php endif ?>

<main>
    <?php if (session()->has('success')): ?>
        <p id="successMessage" class="message success" role="status"><?= esc(session('success')) ?></p>
    <?php endif ?>
    <?php if (session()->has('error')): ?>
        <p id="errorMessage" class="message error" role="alert"><?= esc(session('error')) ?></p>
    <?php endif ?>

    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
