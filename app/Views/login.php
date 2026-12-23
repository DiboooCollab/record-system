<?= $this->extend('layout') ?>
<?= $this->section('title') ?>Log in<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="panel narrow">
    <h1>Parcel Customer Records</h1>
    <p class="hint">Log in to manage customer records.</p>

    <form id="loginForm" action="<?= site_url('login') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <label for="username">Username</label>
        <input id="username" name="username" type="text" value="<?= old('username') ?>" autocomplete="username">

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password">

        <button id="btnLogin" type="submit">Log in</button>
    </form>
</section>
<?= $this->endSection() ?>
