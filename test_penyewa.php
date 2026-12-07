
<?php

require_once __DIR__ . '/model/Penyewa_M016.php';

$model = new Penyewa_M016();

$datapenyewa = $model->datapenyewa();

echo "Query data penyewa berhasil.<br>";
echo "Jumlah data: " . count($datapenyewa);
