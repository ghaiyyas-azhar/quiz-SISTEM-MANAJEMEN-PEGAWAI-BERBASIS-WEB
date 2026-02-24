<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Data Departemen</h2>

<a href="/departments/create">Tambah Departemen</a>

<table border="1">
<?php foreach($departments as $d): ?>
<tr>
    <td><?= $d['department_name'] ?></td>
    <td>
        <a href="/departments/edit/<?= $d['id'] ?>">Edit</a> |
        <a href="/departments/delete/<?= $d['id'] ?>"
           onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?= $this->endSection() ?>