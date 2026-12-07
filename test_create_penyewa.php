
<?php

require_once __DIR__ . '/model/Penyewa_M016.php';

$model = new Penyewa_M016();

$data = [
  'user_plg016' => 'uji016_' . date('YmdHis'),
  'Sandi016' => 'UjiPassword016',
  'Nik016' => '1901000000000016',
  'nm_lngkp016' => 'Pengujian Penyewa',
  'no_hp016' => '081234567016',
  'almt_lngkp016' => 'Pangkalpinang',
  'ft_ktp' => null,
  'ft_sim_a' => null
];

if ($model->simpan($data)) {
  echo "Data penyewa berhasil disimpan.<br>";
  echo "Username: " . htmlspecialchars($data['user_plg016']);
} else {
  echo "Data penyewa gagal disimpan.";
}
