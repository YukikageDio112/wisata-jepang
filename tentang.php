<?php
require 'config/koneksi.php';
$judul = 'Jepang dan tata krama';
require 'includes/header.php';
$info = [
 'Sekilas Jepang' => ['Ibu kota: Tokyo. Mata uang: yen. Bahasa: Jepang.', 'Negara kepulauan di Asia Timur dengan 47 prefektur.', 'Pulau utama: Honshu, Hokkaido, Kyushu, dan Shikoku.'],
 'Musim' => ['Semi: sakura mekar, di Tokyo dan Kyoto umumnya akhir Maret sampai awal April.', 'Panas: festival dan kembang api.', 'Gugur: daun momiji memerah.', 'Dingin: salju dan pemandian air panas.'],
 'Budaya' => ['Upacara minum teh, ikebana (merangkai bunga), dan kaligrafi.', 'Kimono dan yukata sebagai busana tradisional.', 'Anime dan manga.'],
 'Makanan' => ['Sushi, ramen, tempura, udon, onigiri, dan takoyaki.'],
];
$krama = [
 'Salam' => ['Membungkuk (ojigi) untuk memberi salam, berterima kasih, atau meminta maaf.'],
 'Di rumah dan penginapan' => ['Lepas sepatu di pintu masuk.', 'Ganti sandal khusus saat ke toilet.'],
 'Saat makan' => ['Ucapkan itadakimasu sebelum makan dan gochisousama sesudahnya.', 'Jangan menancapkan sumpit tegak di nasi.', 'Jangan mengoper makanan dari sumpit ke sumpit.', 'Umumnya tidak perlu memberi tip.'],
 'Di tempat umum' => ['Antre dengan tertib.', 'Jangan menelepon di dalam kereta.', 'Bawa pulang sampah jika tidak ada tempat sampah.'],
 'Di kuil dan onsen' => ['Bersihkan tangan di tempat air sebelum berdoa di kuil Shinto.', 'Mandi dulu sebelum berendam di onsen, dan handuk tidak dicelupkan ke kolam.'],
];
foreach (['Tentang Jepang' => $info, 'Tata krama dan keramahan (omotenashi)' => $krama] as $bagian => $isi): ?>
<h1><?= e($bagian) ?></h1>
<div class="grid">
<?php foreach ($isi as $nama => $poin): ?>
  <section class="kartu"><h3><?= e($nama) ?></h3><ul><?php foreach ($poin as $p): ?><li><?= e($p) ?></li><?php endforeach; ?></ul></section>
<?php endforeach; ?>
</div>
<?php endforeach; require 'includes/footer.php'; ?>
