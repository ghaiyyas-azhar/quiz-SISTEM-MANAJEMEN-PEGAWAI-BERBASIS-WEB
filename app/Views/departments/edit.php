<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Edit Departemen</h2>

<form action="/departments/update/<?= $department['id'] ?>" method="post">

    <label>Nama Departemen</label><br>
    <input type="text"
           name="department_name"
           value="<?= esc($department['department_name']) ?>"
           required><br><br>

    <button type="submit">Update</button>
    <a href="/departments">Kembali</a>

</form>

<?= $this->endSection() ?>