<?php
require '../config/koneksi.php'; wajib_admin();
$id = (int)($_GET['id'] ?? 0);
$d = ['nama' => '', 'kota' => '', 'kategori' => '', 'deskripsi' => '', 'harga' => '0', 'agensi' => '', 'gambar' => 'sakura.svg'];
if ($id) {
    $d = query('SELECT * FROM destinasi WHERE id = ?', [$id])->fetch_assoc();
    if (!$d) { header('Location: data.php'); exit; }
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    foreach (['nama', 'kota', 'kategori', 'deskripsi', 'harga', 'agensi'] as $f) $d[$f] = trim((string)($_POST[$f] ?? ''));
    $isi = [$d['nama'], $d['kota'], $d['kategori'], $d['deskripsi'], $d['harga'], $d['agensi']];
    if (in_array('', $isi, true)) $error = 'Semua kolom wajib diisi.';
    elseif (mb_strlen($d['nama']) > 100 || mb_strlen($d['kota']) > 60 || mb_strlen($d['kategori']) > 40 || mb_strlen($d['agensi']) > 100) $error = 'Isian terlalu panjang.';
    elseif (!ctype_digit($d['harga']) || strlen($d['harga']) > 7) $error = 'Harga harus angka 0 sampai 9999999.';
    $file = $_FILES['gambar'] ?? null;
    if (!$error && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $jenis = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $ext = $file['error'] === UPLOAD_ERR_OK ? ($jenis[mime_content_type($file['tmp_name'])] ?? null) : null;
        $baru = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!$ext || $file['size'] > 2000000) $error = 'Gambar harus JPG, PNG, atau WEBP, maksimal 2 MB.';
        elseif (!move_uploaded_file($file['tmp_name'], "../assets/img/$baru")) $error = 'Gambar gagal disimpan.';
        else $d['gambar'] = $baru;
    }
    if (!$error) {
        $isi[] = $d['gambar'];
        if ($id) query('UPDATE destinasi SET nama=?, kota=?, kategori=?, deskripsi=?, harga=?, agensi=?, gambar=? WHERE id=?', [...$isi, $id]);
        else query('INSERT INTO destinasi (nama, kota, kategori, deskripsi, harga, agensi, gambar) VALUES (?,?,?,?,?,?,?)', $isi);
        header('Location: data.php'); exit;
    }
}
$judul = $id ? 'Ubah destinasi' : 'Tambah destinasi'; $base = '../';
require '../includes/header.php';
?>
<h1><?= e($judul) ?></h1>
<p class="error"><?= e($error) ?></p>
<form method="post" class="isian" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= token() ?>">
  <label>Nama <input name="nama" maxlength="100" required value="<?= e($d['nama']) ?>"></label>
  <label>Kota <input name="kota" maxlength="60" required value="<?= e($d['kota']) ?>"></label>
  <label>Kategori <input name="kategori" maxlength="40" required value="<?= e($d['kategori']) ?>"></label>
  <label>Deskripsi <textarea name="deskripsi" rows="6" required><?= e($d['deskripsi']) ?></textarea></label>
  <label>Harga tiket (yen, 0 = gratis) <input type="number" name="harga" min="0" max="9999999" required value="<?= e($d['harga']) ?>"></label>
  <label>Agensi <input name="agensi" maxlength="100" required value="<?= e($d['agensi']) ?>"></label>
  <label>Foto (opsional, maks 2 MB) <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"></label>
  <button>Simpan</button>
</form>
<?php require '../includes/footer.php'; ?>
