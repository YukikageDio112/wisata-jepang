<?php
require 'config/koneksi.php';
$judul = 'Galeri';
$daftar = query('SELECT id, nama, gambar FROM destinasi ORDER BY nama')->fetch_all(MYSQLI_ASSOC);
require 'includes/header.php';
?>
<h1>Galeri sakura</h1>
<div class="grid">
<?php foreach ($daftar as $d): ?>
  <a class="kartu" href="detail.php?id=<?= (int)$d['id'] ?>"><img src="assets/img/<?= e($d['gambar']) ?>" alt=""><h3><?= e($d['nama']) ?></h3></a>
<?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>
