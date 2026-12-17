<?php
$c = require __DIR__ . '/config.php';
$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$surat = str_replace('{nama}', $c['nama'], $c['surat']);
$ada_musik = !empty($c['musik']) && file_exists(__DIR__ . '/' . $c['musik']);
$judul_intro = $c['judul_intro'] ?? 'hbd jeyek';
$pesan_hero = str_replace('{nama}', $c['nama'], $c['pesan_hero'] ?? "Halo {nama},\nselamat ulang tahun!");

// Cari gambar pertama yang ada di folder foto/
$cari = function (array $daftar) {
  foreach ($daftar as $f) {
    if (file_exists(__DIR__ . '/foto/' . $f)) return 'foto/' . rawurlencode($f);
  }
  return null;
};
$sinchan = $cari(['halaman1.png','halaman 1.png','halaman1.jpeg','halaman 1.jpeg','halaman1.jpg','halaman 1.jpg']);
$balon = $cari(['halaman2.png','halaman 2.png','halaman2.jpeg','halaman 2.jpeg','halaman2.jpg','halaman 2.jpg']);
$sinchan3 = $cari(['halaman 3.png','halaman3.png','halaman 3.jpg','halaman3.jpg']);
$sinchanBotol = $cari(['halamanbotol.png','halaman botol.png','halamanbotol.jpg']);

// Foto kenangan: semua gambar selain halaman*, sinchan*, kartu*
$dir = __DIR__ . '/foto';
$foto = is_dir($dir) ? array_filter(scandir($dir), fn($n) =>
  preg_match('/\.(jpe?g|png|webp|gif)$/i', $n)
  && !preg_match('/^(halaman|sinchan|kartu)/i', $n)
) : [];
natcasesort($foto);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Untuk <?= $e($c['nama']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;800&family=Nunito:wght@400;600&family=Caveat:wght@600&family=Quicksand:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>

<?php if ($ada_musik): ?>
<audio id="musik" src="<?= $e($c['musik']) ?>" loop></audio>
<div id="pemutar">
  <span class="piringan"></span>
  <span class="info">
    <b><?= $e($c['lagu_judul'] ?? 'Judul lagu') ?></b>
    <small><?= $e($c['lagu_artis'] ?? 'Artis') ?></small>
  </span>
  <span class="eq"><i></i><i></i><i></i></span>
  <button id="tombol-musik" type="button" aria-label="Putar/jeda musik"></button>
</div>
<?php endif; ?>

<div id="progres"></div>

<!-- HALAMAN 1: Sinchan + kado (ketuk 2x) -->
<section class="halaman aktif" id="h-intro">
  <button id="sinchan" type="button" aria-label="Kado">
    <?php if ($sinchan): ?>
      <img src="<?= $e($sinchan) ?>" alt="Sinchan membawa kado" draggable="false">
    <?php else: ?>
      <span class="kado-cadangan">🎁</span>
    <?php endif; ?>
  </button>
  <h1 class="judul-intro"><?= $e($judul_intro) ?></h1>
  <p class="petunjuk-intro">(tap to open)</p>
</section>

<!-- HALAMAN 2: ucapan ulang tahun -->
<section class="halaman" id="h-hero">
  <div class="isi tengah">
    <?php if ($balon): ?>
      <img class="hero-gambar" src="<?= $e($balon) ?>" alt="Happy birthday <?= $e($c['nama']) ?>" draggable="false">
    <?php endif; ?>
    <p class="hero-teks"><?= nl2br($e($pesan_hero)) ?></p>
  </div>
  <div class="aksi"><button class="tombol" type="button" data-lanjut>selanjutnya</button></div>
</section>

<!-- HALAMAN 3: kuis -->
<section class="halaman" id="h-kuis">
  <?php if ($sinchan3): ?>
  <div class="maskot">
    <p class="gelembung" id="gelembung">eits, jawab dulu boskuuw!</p>
    <img src="<?= $e($sinchan3) ?>" alt="Sinchan" draggable="false">
  </div>
  <?php endif; ?>
  <div class="isi" id="kuis" data-kuis="<?= $e(json_encode($c['kuis'])) ?>" data-penutup="<?= $e($c['kuis_penutup'] ?? 'Makasih udah jawab, kamu hebat!') ?>">
    <h2>Yuk main kuis kecil-kecilan dulu</h2>
    <div id="kuis-isi"></div>
  </div>
  <div class="aksi" id="lanjut-kuis" hidden><button class="tombol" type="button" data-lanjut>Selanjutnya</button></div>
</section>

<!-- HALAMAN 5: botol sifat -->
<section class="halaman" id="h-sifat">
  <div class="isi tengah" id="sifat" data-sifat="<?= $e(json_encode($c['sifat'], JSON_UNESCAPED_UNICODE)) ?>">
    <h2 class="judul-botol"><em><?= count($c['sifat']) ?></em> hal tentang kamu <small>menurut aku ♡</small></h2>
    <p class="hitung"><span id="terbuka">0</span> dari <?= count($c['sifat']) ?> sudah keluar</p>

    <div class="botol-area">
      <button class="botol" id="botol" type="button" aria-label="Kocok botol">
        <span class="tutup"></span>
        <span class="leher"></span>
        <span class="badan"></span>
        <span class="catatan-botol" id="catatan-botol"></span>
        <span class="kilap"></span>
      </button>
      <?php if ($sinchanBotol): ?>
        <img class="sinchan-botol" src="<?= $e($sinchanBotol) ?>" alt="Sinchan membawa buket" draggable="false">
      <?php endif; ?>
    </div>

    <button class="tombol-kocok" id="tombol-kocok" type="button">Kocok botolnya!</button>
    <p id="selesai" hidden>Semua udah keluar 🌷</p>
  </div>

  <div class="modal" id="modal-sifat" hidden>
    <div class="kartu-sifat">
      <span class="ikon-sifat">♥</span>
      <p class="no-sifat" id="no-sifat"></p>
      <h3 id="judul-sifat"></h3>
      <p class="cerita-sifat" id="cerita-sifat"></p>
      <button class="tombol-kocok kecil" type="button" id="tutup-sifat">Kocok lagi!</button>
    </div>
  </div>

  <div class="aksi"><button class="tombol" type="button" data-lanjut>Selanjutnya</button></div>
</section>

<!-- HALAMAN 6: kenangan -->
<section class="halaman" id="h-kenang">
  <div class="isi">
    <h2>If we were cartoon characters, we’d probably look just like this :B</h2>
    <div class="polaroid-wrap">
      <?php foreach ($foto as $n): ?>
      <figure class="polaroid">
        <img src="foto/<?= rawurlencode($n) ?>" alt="Foto kenangan">
      </figure>
      <?php endforeach; ?>
      <?php if (!$foto): ?><p>Belum ada foto di folder foto/</p><?php endif; ?>
    </div>
  </div>
<div class="aksi"><button class="tombol" type="button" data-lanjut>Selanjutnya</button></div>
</section>

<!-- HALAMAN 7: 3 kartu ucapan -->
<section class="halaman" id="h-harap">
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <filter id="sobek" x="-5%" y="-5%" width="110%" height="110%">
      <feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="3" seed="4"/>
      <feDisplacementMap in="SourceGraphic" scale="16"/>
    </filter>
  </svg>
  <div class="kc-bungkus">
    <p class="kc-turun">scroll ke bawah ↓</p>
    <div class="kc-kartu">
      <div class="kc-teks kc-1">
        <h2><?= $e($c['ucapan_judul'] ?? 'Selamat ulang tahun!') ?></h2>
        <?php foreach (($c['ucapan'] ?? []) as $p): ?>
          <p><?= nl2br($e(str_replace('{nama}', $c['nama'], $p))) ?></p>
        <?php endforeach; ?>
      </div>

      <div class="kc-teks kc-2">
        <h2><?= $e($c['doa_judul'] ?? 'Doaku untukmu') ?></h2>
        <?php foreach (($c['doa'] ?? []) as $p): ?>
          <p><?= nl2br($e($p)) ?></p>
        <?php endforeach; ?>
      </div>

      <div class="kc-teks kc-3">
        <h2><?= $e($c['terimakasih_judul'] ?? 'Terima kasih') ?></h2>
        <p><?= nl2br($e($c['terimakasih'] ?? '')) ?></p>
        <p class="kc-ttd">dari, <?= $e($c['dari']) ?> <span class="kc-hati">♥</span></p>
      </div>
    </div>
  </div>
  <div class="aksi"><button class="tombol" type="button" data-lanjut>Selanjutnya</button></div>
</section>

<!-- HALAMAN 8: surat -->
<section class="halaman" id="h-surat">
  <div class="isi" id="surat" data-teks="<?= $e($surat) ?>">
    <h2>Ada surat buat kamu</h2>
    <button id="amplop" type="button" aria-label="Buka amplop">✉️<span>klik untuk buka</span></button>
    <div id="kertas" hidden><p id="teks-surat"></p></div>
  </div>
  <div class="aksi" id="lanjut-surat" hidden><button class="tombol" type="button" data-lanjut>selanjutnya</button></div>
</section>

<!-- HALAMAN 9: penutup -->
<section class="halaman" id="h-akhir">
  <div class="isi tengah">
    <span class="loncat">
      <img src="foto/sinchanloncat.png" alt="Sinchan loncat" draggable="false">
    </span>
    <h2 class="tamat">yeayy selesaiii!!</h2>
    <p class="pesan-akhir">sampai ketemu di 16 desember di tahun-tahun berikutnya cipap. semoga aku punya banyak cara untuk mengucapkan selamat ulang tahun ke kamu.</p>
    <p class="ttd-akhir">dadah cipap 🌷<br><small class="dari-ttd">dari <?= $e($c['dari']) ?></small></p>
  </div>
  <div class="aksi"><button class="tombol" type="button" data-ulang>ulang lagi dongg</button></div>
</section>
<script src="script.js?v=<?= filemtime(__DIR__ . '/script.js') ?>"></script>
</body>
</html>