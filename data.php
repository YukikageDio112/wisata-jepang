<?php
require '../config/koneksi.php'; wajib_admin();
$daftar = query('SELECT * FROM destinasi ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
$judul = 'Data destinasi'; $base = '../';
require '../includes/header.php';
?>
<h1>Data destinasi</h1>
<div class="geser"><table>
<tr><th>Nama</th><th>Kota</th><th>Kategori</th><th>Harga</th><th>Agensi</th><th>Aksi</th></tr>
<?php foreach ($daftar as $d): ?>
<tr>
  <td><?= e($d['nama']) ?></td><td><?= e($d['kota']) ?></td><td><?= e($d['kategori']) ?></td><td><?= harga($d['harga']) ?></td><td><?= e($d['agensi']) ?></td>
  <td class="aksi">
    <a href="form.php?id=<?= (int)$d['id'] ?>">Ubah</a>
    <form method="post" action="hapus.php" data-konfirmasi="Hapus destinasi ini?">
      <input type="hidden" name="token" value="<?= token() ?>">
      <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
      <button>Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table></div>
<?php require '../includes/footer.php'; ?>
