<?php
require '../config/koneksi.php'; wajib_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    query('DELETE FROM destinasi WHERE id = ?', [(int)($_POST['id'] ?? 0)]);
}
header('Location: data.php');
