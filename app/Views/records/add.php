<?php use App\Models\RecordModel; ?>
<?= $this->extend('layout') ?>
<?= $this->section('title') ?>Add record<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="panel narrow">
    <h1>Add record</h1>

    <form id="addForm" action="<?= site_url('records/save') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="<?= old('name') ?>">
        <?php if (isset($errors['name'])): ?><p id="nameError" class="field-error"><?= esc($errors['name']) ?></p><?php endif ?>

        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" inputmode="numeric" value="<?= old('phone') ?>">
        <?php if (isset($errors['phone'])): ?><p id="phoneError" class="field-error"><?= esc($errors['phone']) ?></p><?php endif ?>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= old('email') ?>">
        <?php if (isset($errors['email'])): ?><p id="emailError" class="field-error"><?= esc($errors['email']) ?></p><?php endif ?>

        <label for="state">State</label>
        <select id="state" name="state">
            <option value="">Choose a state</option>
            <?php foreach (RecordModel::STATES as $state): ?>
                <option value="<?= $state ?>" <?= old('state') === $state ? 'selected' : '' ?>><?= $state ?></option>
            <?php endforeach ?>
        </select>
        <?php if (isset($errors['state'])): ?><p id="stateError" class="field-error"><?= esc($errors['state']) ?></p><?php endif ?>

        <fieldset>
            <legend>Gender</legend>
            <?php foreach (RecordModel::GENDERS as $gender): ?>
                <label class="radio">
                    <input id="gender<?= $gender ?>" name="gender" type="radio" value="<?= $gender ?>"
                        <?= old('gender') === $gender ? 'checked' : '' ?>>
                    <?= $gender ?>
                </label>
            <?php endforeach ?>
        </fieldset>
        <?php if (isset($errors['gender'])): ?><p id="genderError" class="field-error"><?= esc($errors['gender']) ?></p><?php endif ?>

        <div class="actions">
            <a class="button secondary" href="<?= site_url('records') ?>">Cancel</a>
            <button id="btnSave" type="submit">Save record</button>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
