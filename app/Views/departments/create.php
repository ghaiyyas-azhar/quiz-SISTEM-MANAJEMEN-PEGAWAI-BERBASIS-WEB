<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Tambah Departemen</h2>

<form action="/departments/store" method="post">
    <label>Nama Departemen</label><br>
    <input type="text" name="department_name" required><br><br>

    <button type="submit">Simpan</button>
    <a href="/departments">Kembali</a>
</form>

<?= $this->endSection() ?>