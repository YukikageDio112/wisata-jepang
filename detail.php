<?php
require 'config/koneksi.php';
$d = query('SELECT * FROM destinasi WHERE id = ?', [(int)($_GET['id'] ?? 0)])->fetch_assoc();
if (!$d) http_response_code(404);
$judul = $d['nama'] ?? 'Tidak ditemukan';
require 'includes/header.php';
?>
<h1><?= e($judul) ?></h1>
<?php if ($d): ?>
  <img class="besar" src="assets/img/<?= e($d['gambar']) ?>" alt="<?= e($d['nama']) ?>">
  <p><b>Kota:</b> <?= e($d['kota']) ?><br><b>Kategori:</b> <?= e($d['kategori']) ?><br><b>Harga tiket:</b> <?= harga($d['harga']) ?><br><b>Agensi:</b> <?= e($d['agensi']) ?></p>
  <p><?= nl2br(e($d['deskripsi'])) ?></p>
<?php endif; ?>
<a href="destinasi.php">Kembali ke daftar</a>
<?php require 'includes/footer.php'; ?>
