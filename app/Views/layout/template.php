<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pegawai</title>
</head>
<body>

<h3>Sistem Manajemen Pegawai</h3>

<?php if(session()->get('logged_in')): ?>
    <p>
        Login sebagai: <b><?= session()->get('name') ?></b> |
        <a href="/dashboard">Dashboard</a> |
        <a href="/profile">Profile</a> |
        <a href="/logout">Logout</a>
    </p>
<?php endif; ?>

<hr>

<?= $this->renderSection('content') ?>

</body>
</html>