<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Profil Saya</h2>

<?php if($pegawai): ?>

<p><b>Nama:</b> <?= $pegawai['name'] ?></p>
<p><b>NIP:</b> <?= $pegawai['nip'] ?></p>
<p><b>Departemen:</b> <?= $pegawai['department_name'] ?></p>
<p><b>Jabatan:</b> <?= $pegawai['position_name'] ?></p>
<p><b>Gender:</b> <?= $pegawai['gender'] ?></p>
<p><b>Telepon:</b> <?= $pegawai['phone'] ?></p>
<p><b>Alamat:</b> <?= $pegawai['address'] ?></p>
<p><b>Gaji:</b> <?= $pegawai['salary'] ?></p>

<?php if($pegawai['photo']): ?>
    <img src="<?= base_url('uploads/employees/'.$pegawai['photo']) ?>" width="150">
<?php endif; ?>

<?php else: ?>
<p>Data tidak ditemukan</p>
<?php endif; ?>

<?= $this->endSection() ?>