<?php $base = $base ?? ''; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | Wisata Jepang</title>
<link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@700&family=Zen+Kaku+Gothic+New:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>
<header>
  <a class="logo" href="<?= $base ?>index.php">Wisata Jepang</a>
  <nav>
  <?php if ($base && !empty($_SESSION['admin'])): ?>
    <a href="index.php">Dashboard</a><a href="data.php">Data</a><a href="form.php">Tambah</a>
    <form method="post" action="logout.php"><input type="hidden" name="token" value="<?= token() ?>"><button>Logout</button></form>
  <?php else: ?>
    <a href="<?= $base ?>index.php">Home</a><a href="<?= $base ?>destinasi.php">Destinasi</a><a href="<?= $base ?>galeri.php">Galeri</a><a href="<?= $base ?>tentang.php">Jepang &amp; tata krama</a>
  <?php endif; ?>
  </nav>
</header>
<img class="pohon kiri" src="<?= $base ?>assets/img/pohon.svg" alt=""><img class="pohon kanan" src="<?= $base ?>assets/img/pohon.svg" alt="">
<main>
