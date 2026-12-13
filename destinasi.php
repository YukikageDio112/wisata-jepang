<?php
require 'config/koneksi.php';
$judul = 'Destinasi';
$cari = trim((string)($_GET['cari'] ?? ''));
$daftar = query('SELECT * FROM destinasi WHERE nama LIKE ? OR kota LIKE ? ORDER BY nama', ["%$cari%", "%$cari%"])->fetch_all(MYSQLI_ASSOC);
require 'includes/header.php';
?>
<h1>Daftar destinasi</h1>
<form class="cari"><input name="cari" value="<?= e($cari) ?>" placeholder="Cari nama atau kota"><button>Cari</button></form>
<?php require 'includes/kartu.php'; require 'includes/footer.php'; ?>
