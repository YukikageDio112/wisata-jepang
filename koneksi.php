<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'wisata_jepang');
$db->set_charset('utf8mb4');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function query($sql, $params = []) {
    global $db;
    $st = $db->prepare($sql);
    if ($params) $st->bind_param(str_repeat('s', count($params)), ...$params);
    $st->execute();
    return $st->get_result();
}
function harga($n) { return $n > 0 ? '¥' . number_format($n, 0, ',', '.') : 'Gratis'; }
function token() { return $_SESSION['token'] ??= bin2hex(random_bytes(32)); }
function cek_token() {
    if (!hash_equals(token(), (string)($_POST['token'] ?? ''))) { http_response_code(403); exit('Permintaan ditolak.'); }
}
function wajib_admin() {
    if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
}
