<?php
require '../config/koneksi.php'; wajib_admin();
$total = query('SELECT COUNT(*) n, COUNT(DISTINCT kota) k FROM destinasi')->fetch_assoc();
$judul = 'Dashboard'; $base = '../';
require '../includes/header.php';
?>
<h1>Halo, <?= e($_SESSION['admin']) ?></h1>
<p><?= (int)$total['n'] ?> destinasi tersimpan di <?= (int)$total['k'] ?> kota.</p>
<a class="tombol" href="form.php">Tambah destinasi</a>
<?php require '../includes/footer.php'; ?>
