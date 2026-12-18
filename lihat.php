<?php
session_start();
$PASSWORD = 'dapadigidaw'; // ganti, jangan pakai yang gampang ditebak

if (isset($_POST['pw'])) {
  if (hash_equals($PASSWORD, (string)$_POST['pw'])) $_SESSION['ok'] = true;
}
if (isset($_GET['keluar'])) { session_destroy(); header('Location: lihat.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Jawaban</title>
<style>
  body{font-family:sans-serif;max-width:640px;margin:2rem auto;padding:0 1rem;background:#fff5f8;color:#4a3a45}
  .kartu{background:#fff;border-radius:14px;padding:1rem 1.2rem;margin-bottom:1rem;box-shadow:0 3px 0 rgba(0,0,0,.08)}
  small{color:#999} b{color:#D9577A} input,button{padding:.6rem;font-size:1rem}
</style></head><body>
<?php if (empty($_SESSION['ok'])): ?>
  <h2>Masuk</h2>
  <form method="post"><input type="password" name="pw" placeholder="Password" autofocus> <button>Masuk</button></form>
<?php else:
  $f = __DIR__ . '/jawaban.txt';
  $isi = file_exists($f) ? trim(file_get_contents($f)) : '';
  echo '<h2>Jawaban cipap</h2><p><a href="?keluar=1">keluar</a></p>';
  if ($isi === '') {
    echo '<p>Belum ada jawaban.</p>';
  } else {
    $blok = array_reverse(array_filter(explode("----------", $isi)));
    foreach ($blok as $b) {
      echo '<div class="kartu">' . nl2br(htmlspecialchars(trim($b), ENT_QUOTES, 'UTF-8')) . '</div>';
    }
  }
endif; ?>
</body></html>