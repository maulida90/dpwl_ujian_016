<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Mahasiswa</title>
</head>

<body>
  <h2>Daftar Mahasiswa</h2>

  <?php
  $i = 1;

  foreach ($datamhs as $mhs) {
    echo $i++ . '. ' .
      htmlspecialchars($mhs['nama']) . ' - ' .
      htmlspecialchars($mhs['nim']) . '<br>';
  }
  ?>
</body>

</html>