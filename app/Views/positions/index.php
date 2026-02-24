<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Data Jabatan</h2>

<a href="/positions/create">Tambah Jabatan</a>

<table border="1">
<?php foreach($positions as $p): ?>
<tr>
    <td><?= $p['position_name'] ?></td>
    <td>
        <a href="/positions/edit/<?= $p['id'] ?>">Edit</a> |
        <a href="/positions/delete/<?= $p['id'] ?>"
           onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?= $this->endSection() ?>