<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Tambah Jabatan</h2>

<form action="/positions/store" method="post">

    <label>Nama Jabatan</label><br>
    <input type="text" name="position_name" required><br><br>

    <button type="submit">Simpan</button>
    <a href="/positions">Kembali</a>

</form>

<?= $this->endSection() ?>