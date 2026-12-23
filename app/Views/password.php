<?= $this->extend('layout') ?>
<?= $this->section('title') ?>Change password<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="panel narrow">
    <h1>Change password</h1>
    <p class="hint">Use at least 8 characters.</p>

    <form id="passwordForm" action="<?= site_url('password') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <label for="newPassword">New password</label>
        <input id="newPassword" name="new_password" type="password" autocomplete="new-password">
        <?php if (isset($errors['new_password'])): ?><p id="newPasswordError" class="field-error"><?= esc($errors['new_password']) ?></p><?php endif ?>

        <label for="confirmPassword">Confirm new password</label>
        <input id="confirmPassword" name="confirm_password" type="password" autocomplete="new-password">
        <?php if (isset($errors['confirm_password'])): ?><p id="confirmPasswordError" class="field-error"><?= esc($errors['confirm_password']) ?></p><?php endif ?>

        <button id="btnChangePassword" type="submit">Change password</button>
    </form>
</section>
<?= $this->endSection() ?>
