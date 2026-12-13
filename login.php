<?php
require '../config/koneksi.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $a = query('SELECT * FROM admin WHERE username = ?', [trim((string)($_POST['username'] ?? ''))])->fetch_assoc();
    if ($a && password_verify((string)($_POST['password'] ?? ''), $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $a['username'];
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password salah.';
}
$judul = 'Login admin'; $base = '../';
require '../includes/header.php';
?>
<h1>Login admin</h1>
<p class="error"><?= e($error) ?></p>
<form method="post" class="isian">
  <input type="hidden" name="token" value="<?= token() ?>">
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Masuk</button>
</form>
<?php require '../includes/footer.php'; ?>
