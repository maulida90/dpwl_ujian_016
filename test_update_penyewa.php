
<?php

require_once __DIR__ . '/model/Penyewa_M016.php';

$model = new Penyewa_M016();

$data = [
  'user_plg016' => 'uji016_20261207021601',
  'Sandi016' => '',
  'Nik016' => '1901000000000016',
  'nm_lngkp016' => 'Pengujian Penyewa Update',
  'no_hp016' => '081234567890',
  'almt_lngkp016' => 'Pangkalpinang',
  'ft_ktp' => null,
  'ft_sim_a' => null
];

if ($model->ubah($data)) {
  echo "Proses update berhasil dijalankan.";
} else {
  echo "Proses update gagal.";
}
