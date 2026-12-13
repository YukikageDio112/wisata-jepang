<div class="grid">
<?php foreach ($daftar as $d): ?>
  <a class="kartu" href="detail.php?id=<?= (int)$d['id'] ?>">
    <img src="assets/img/<?= e($d['gambar']) ?>" alt="<?= e($d['nama']) ?>">
    <h3><?= e($d['nama']) ?></h3>
    <small><?= e($d['kota']) ?>, <?= e($d['kategori']) ?></small>
    <p><?= e(mb_strimwidth($d['deskripsi'], 0, 100, '...')) ?></p>
    <b class="harga"><?= harga($d['harga']) ?></b>
    <small><?= e($d['agensi']) ?></small>
  </a>
<?php endforeach; ?>
</div>
<?php if (!$daftar): ?><p>Belum ada destinasi yang cocok.</p><?php endif; ?>
