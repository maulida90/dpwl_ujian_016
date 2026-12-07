
<?php

require_once __DIR__ . '/model/Penyewa_M016.php';

$model = new Penyewa_M016();

$user = 'uji016_20261207021601';

if ($model->hapus($user)) {
  echo "Proses penghapusan berhasil dijalankan.";
} else {
  echo "Proses penghapusan gagal.";
}
