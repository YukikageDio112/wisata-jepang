<?php
require '../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { cek_token(); $_SESSION = []; session_destroy(); }
header('Location: login.php');
