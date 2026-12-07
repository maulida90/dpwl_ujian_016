
<?php

require_once __DIR__ . '/model/Penyewa_M016.php';

$model = new Penyewa_M016();

$user = 'uji016_20261207021601';

$penyewa = $model->detailpenyewa($user);

if ($penyewa) {
  echo "Data penyewa berhasil ditemukan.<br>";
  echo "Username: " . htmlspecialchars($penyewa['user_plg016']) . "<br>";
  echo "Nama: " . htmlspecialchars($penyewa['nm_lngkp016']) . "<br>";
  echo "NIK: " . htmlspecialchars($penyewa['Nik016']);
} else {
  echo "Data penyewa tidak ditemukan.";
}
