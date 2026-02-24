<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Tambah Pegawai</h2>

<form action="/employees/store" method="post" enctype="multipart/form-data">

    <label>User</label><br>
    <select name="user_id">
        <?php foreach($users as $u): ?>
            <option value="<?= $u['id'] ?>"><?= $u['name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Departemen</label><br>
    <select name="department_id">
        <?php foreach($departments as $d): ?>
            <option value="<?= $d['id'] ?>"><?= $d['department_name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Jabatan</label><br>
    <select name="position_id">
        <?php foreach($positions as $p): ?>
            <option value="<?= $p['id'] ?>"><?= $p['position_name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <input type="text" name="nip" placeholder="NIP"><br><br>
    <input type="text" name="phone" placeholder="Phone"><br><br>
    <input type="text" name="salary" placeholder="Gaji"><br><br>

    <select name="gender">
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select><br><br>

    <textarea name="address" placeholder="Alamat"></textarea><br><br>

    <input type="file" name="photo"><br><br>

    <button type="submit">Simpan</button>

</form>

<?= $this->endSection() ?>