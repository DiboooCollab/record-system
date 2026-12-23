<?= $this->extend('layout') ?>
<?= $this->section('title') ?>Records<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h1>Records</h1>
    <a id="btnAdd" class="button" href="<?= site_url('records/add') ?>">Add record</a>
</div>

<form id="searchForm" class="search" action="<?= site_url('records') ?>" method="get">
    <div class="grow">
        <label for="searchName">Name</label>
        <input id="searchName" name="name" type="text" value="<?= esc($name, 'attr') ?>">
    </div>
    <div>
        <label for="searchGender">Gender</label>
        <select id="searchGender" name="gender">
            <option value="">All</option>
            <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
        </select>
    </div>
    <div>
        <label for="sortName">Sort by</label>
        <select id="sortName" name="sort">
            <option value="">Newest first</option>
            <option value="asc" <?= $sort === 'asc' ? 'selected' : '' ?>>Name ASC (A-Z)</option>
            <option value="desc" <?= $sort === 'desc' ? 'selected' : '' ?>>Name DESC (Z-A)</option>
        </select>
    </div>
    <button id="btnSearch" type="submit">Search</button>
</form>

<p class="hint"><span id="recordCount"><?= count($records) ?></span> record(s) found</p>

<?php if ($records === []): ?>
    <p id="noRecords" class="panel">No records match your search.</p>
<?php else: ?>
    <div class="table-wrap">
        <table id="recordsTable">
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Email</th><th>State</th><th>Gender</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td class="cell-name"><?= esc($record['name']) ?></td>
                    <td class="cell-phone"><?= esc($record['phone']) ?></td>
                    <td class="cell-email"><?= esc($record['email']) ?></td>
                    <td class="cell-state"><?= esc($record['state']) ?></td>
                    <td class="cell-gender"><?= esc($record['gender']) ?></td>
                    <td>
                        <button class="btn-delete danger-outline" type="button"
                                data-url="<?= site_url('records/delete/' . $record['id']) ?>"
                                data-name="<?= esc($record['name'], 'attr') ?>">Delete</button>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>

<dialog id="deleteDialog" aria-labelledby="deleteTitle">
    <h2 id="deleteTitle">Delete record?</h2>
    <p>You are about to delete <strong id="deleteName"></strong>. This cannot be undone.</p>
    <form id="deleteForm" class="actions" method="post">
        <?= csrf_field() ?>
        <button id="btnCancelDelete" class="secondary" type="button">Cancel</button>
        <button id="btnConfirmDelete" class="danger" type="submit">Delete</button>
    </form>
</dialog>

<script>
    const dialog = document.getElementById('deleteDialog');

    document.querySelectorAll('.btn-delete').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('deleteName').textContent = button.dataset.name;
            document.getElementById('deleteForm').action = button.dataset.url;
            dialog.showModal();
        });
    });

    document.getElementById('btnCancelDelete').addEventListener('click', function () {
        dialog.close();
    });
</script>
<?= $this->endSection() ?>
