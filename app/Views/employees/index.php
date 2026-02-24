<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Data Pegawai</h2>

<a href="/employees/create">Tambah Pegawai</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Foto</th>
        <th>Nama</th>
        <th>NIP</th>
        <th>Departemen</th>
        <th>Jabatan</th>
        <th>Gaji</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($employees as $e): ?>
    <tr>
        <td>
            <?php if($e['photo']): ?>
                <img src="<?= base_url('uploads/employees/'.$e['photo']) ?>" width="70">
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <td><?= $e['name'] ?></td>
        <td><?= $e['nip'] ?></td>
        <td><?= $e['department_name'] ?></td>
        <td><?= $e['position_name'] ?></td>
        <td><?= $e['salary'] ?></td>
        <td>
            <a href="/employees/edit/<?= $e['id'] ?>">Edit</a> |
            <a href="/employees/delete/<?= $e['id'] ?>"
               onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?= $this->endSection() ?>