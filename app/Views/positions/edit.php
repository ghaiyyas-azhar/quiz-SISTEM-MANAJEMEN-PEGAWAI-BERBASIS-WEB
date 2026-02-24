<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Edit Jabatan</h2>

<form action="/positions/update/<?= $position['id'] ?>" method="post">

    <input type="text" name="position_name"
           value="<?= $position['position_name'] ?>" required><br><br>

    <button type="submit">Update</button>
    <a href="/positions">Kembali</a>

</form>

<?= $this->endSection() ?>