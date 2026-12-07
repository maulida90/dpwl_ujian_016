
<?php

require_once __DIR__ . '/../model/Penyewa_M016.php';

class Penyewa_C016
{
  public function index()
  {
    $model = new Penyewa_M016();

    $datapenyewa = $model->datapenyewa();

    require __DIR__ . '/../view/penyewaview016.php';
  }

  public function tambah()
  {
    require __DIR__ . '/../view/create_penyewaview016.php';
  }

  public function ubah($user)
  {
    $model = new Penyewa_M016();

    $datapenyewa = $model->detailpenyewa($user);

    if (!$datapenyewa) {
      http_response_code(404);
      exit('Data penyewa tidak ditemukan.');
    }

    require __DIR__ . '/../view/edit_penyewaview016.php';
  }


  public function update()
  {
    require_once __DIR__ . '/../config/config.php';

    // Pastikan request menggunakan POST.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      http_response_code(405);
      exit('Metode request tidak diizinkan.');
    }

    // Ambil data formulir.
    $data = [
      'user_plg016' => trim($_POST['user_plg016'] ?? ''),
      'Sandi016' => $_POST['Sandi016'] ?? '',
      'Nik016' => trim($_POST['Nik016'] ?? ''),
      'nm_lngkp016' => trim($_POST['nm_lngkp016'] ?? ''),
      'no_hp016' => trim($_POST['no_hp016'] ?? ''),
      'almt_lngkp016' => trim($_POST['almt_lngkp016'] ?? '')
    ];

    // Validasi field wajib selain password.
    $fieldWajib = [
      'user_plg016',
      'Nik016',
      'nm_lngkp016',
      'no_hp016',
      'almt_lngkp016'
    ];

    foreach ($fieldWajib as $field) {
      if ($data[$field] === '') {
        http_response_code(400);
        exit("Field {$field} wajib diisi.");
      }
    }

    // Validasi panjang data.
    $batas = [
      'user_plg016' => 50,
      'Sandi016' => 225,
      'Nik016' => 20,
      'nm_lngkp016' => 100,
      'no_hp016' => 20,
      'almt_lngkp016' => 20
    ];

    foreach ($batas as $field => $maksimal) {
      if (strlen($data[$field]) > $maksimal) {
        http_response_code(400);
        exit("Field {$field} melebihi batas {$maksimal} karakter.");
      }
    }

    $model = new Penyewa_M016();

    // Ambil data lama berdasarkan username.
    $dataLama = $model->detailpenyewa($data['user_plg016']);

    if (!$dataLama) {
      http_response_code(404);
      exit('Data penyewa tidak ditemukan.');
    }

    // Pertahankan nama foto lama jika tidak ada penggantian.
    $data['ft_ktp'] = $dataLama['ft_ktp'];
    $data['ft_sim_a'] = $dataLama['ft_sim_a'];

    $jenisFile = [
      'ft_ktp' => 'Foto KTP',
      'ft_sim_a' => 'Foto SIM A'
    ];

    $tipeDiizinkan = [
      'image/jpeg' => 'jpg',
      'image/png' => 'png',
      'image/webp' => 'webp'
    ];

    $folderUpload = __DIR__ . '/../uploads/penyewa/';

    if (!is_dir($folderUpload) || !is_writable($folderUpload)) {
      http_response_code(500);
      exit('Folder upload tidak tersedia atau tidak dapat ditulis.');
    }

    $fileBaru = [];
    $fileBerhasil = [];

    try {
      // Validasi file yang dipilih pengguna.
      foreach ($jenisFile as $field => $label) {
        if (
          !isset($_FILES[$field]) ||
          $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE
        ) {
          continue;
        }

        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
          throw new Exception("Upload {$label} gagal.");
        }

        if ($_FILES[$field]['size'] > 5 * 1024 * 1024) {
          throw new Exception("Ukuran {$label} maksimal 5 MB.");
        }

        if (!is_uploaded_file($_FILES[$field]['tmp_name'])) {
          throw new Exception("File {$label} tidak valid.");
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES[$field]['tmp_name']);
        finfo_close($finfo);

        if (!isset($tipeDiizinkan[$mime])) {
          throw new Exception(
            "Format {$label} harus JPG, JPEG, PNG, atau WEBP."
          );
        }

        $namaFile = bin2hex(random_bytes(16))
          . '.' . $tipeDiizinkan[$mime];

        $fileBaru[$field] = $namaFile;
      }

      // Pindahkan file baru jika ada.
      foreach ($fileBaru as $field => $namaFile) {
        $tujuan = $folderUpload . $namaFile;

        if (!move_uploaded_file($_FILES[$field]['tmp_name'], $tujuan)) {
          throw new Exception('Gagal menyimpan file foto.');
        }

        $fileBerhasil[] = $tujuan;
        $data[$field] = $namaFile;
      }

      // Perbarui data penyewa.
      $hasil = $model->ubah($data);

      if (!$hasil) {
        throw new Exception('Pembaruan database gagal.');
      }

      // Hapus foto lama hanya setelah database berhasil diperbarui.
      foreach ($fileBaru as $field => $namaFile) {
        $fotoLama = $dataLama[$field];

        if (
          !empty($fotoLama) &&
          $fotoLama !== $namaFile &&
          is_file($folderUpload . $fotoLama)
        ) {
          unlink($folderUpload . $fotoLama);
        }
      }
    } catch (Throwable $e) {
      // Hapus file baru jika proses Update gagal.
      foreach ($fileBerhasil as $file) {
        if (is_file($file)) {
          unlink($file);
        }
      }

      error_log($e->getMessage());

      http_response_code(500);
      exit('Data penyewa gagal diperbarui. Periksa kembali data Anda.');
    }

    // Kembali ke halaman daftar penyewa.
    header('Location: ' . BASE_URL . '?url=penyewa_C016/index');
    exit;
  }


  public function hapus()
  {
    require_once __DIR__ . '/../config/config.php';

    // Penghapusan hanya boleh melalui POST.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      http_response_code(405);
      exit('Metode request tidak diizinkan.');
    }

    $user = trim($_POST['user_plg016'] ?? '');

    if ($user === '') {
      http_response_code(400);
      exit('Username penyewa tidak valid.');
    }

    $model = new Penyewa_M016();

    // Ambil data dan nama foto sebelum menghapus database.
    $dataLama = $model->detailpenyewa($user);

    if (!$dataLama) {
      http_response_code(404);
      exit('Data penyewa tidak ditemukan.');
    }

    // Hapus data dari database.
    try {
      $hasil = $model->hapus($user);

      if (!$hasil) {
        throw new Exception('Penghapusan data penyewa gagal.');
      }
    } catch (Throwable $e) {
      error_log($e->getMessage());

      http_response_code(500);
      exit('Data penyewa gagal dihapus.');
    }

    // Hapus foto setelah data database berhasil dihapus.
    $folderUpload = __DIR__ . '/../uploads/penyewa/';

    $daftarFoto = [
      $dataLama['ft_ktp'],
      $dataLama['ft_sim_a']
    ];

    foreach ($daftarFoto as $foto) {
      if (
        !empty($foto) &&
        is_file($folderUpload . $foto)
      ) {
        if (!unlink($folderUpload . $foto)) {
          error_log('Gagal menghapus file foto: ' . $foto);
        }
      }
    }

    header('Location: ' . BASE_URL . '?url=penyewa_C016/index');
    exit;
  }

  public function simpan()
  {
    require_once __DIR__ . '/../config/config.php';

    // Pastikan request menggunakan POST.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      http_response_code(405);
      exit('Metode request tidak diizinkan.');
    }

    /* echo '<pre>';
    print_r($_POST);
    print_r($_FILES);
    echo '</pre>';
    exit;
    */

    // Ambil dan validasi data form.
    $data = [
      'user_plg016' => trim($_POST['user_plg016'] ?? ''),
      'Sandi016' => $_POST['Sandi016'] ?? '',
      'Nik016' => trim($_POST['Nik016'] ?? ''),
      'nm_lngkp016' => trim($_POST['nm_lngkp016'] ?? ''),
      'no_hp016' => trim($_POST['no_hp016'] ?? ''),
      'almt_lngkp016' => trim($_POST['almt_lngkp016'] ?? '')
    ];

    foreach ($data as $field => $value) {
      if ($value === '') {
        http_response_code(400);
        exit('Semua field wajib diisi.');
      }
    }

    // Validasi panjang data sesuai struktur database.
    $batas = [
      'user_plg016' => 50,
      'Sandi016' => 225,
      'Nik016' => 20,
      'nm_lngkp016' => 100,
      'no_hp016' => 20,
      'almt_lngkp016' => 20
    ];

    foreach ($batas as $field => $maksimal) {
      if (strlen($data[$field]) > $maksimal) {
        http_response_code(400);
        exit("Field {$field} melebihi batas {$maksimal} karakter.");
      }
    }

    // Periksa apakah username sudah digunakan.
    $model = new Penyewa_M016();

    if ($model->cekUsername($data['user_plg016'])) {
      http_response_code(400);
      exit('Username sudah digunakan. Silakan gunakan username lain.');
    }

    // Validasi kedua file upload sebelum memindahkan file.
    $jenisFile = [
      'ft_ktp' => 'Foto KTP',
      'ft_sim_a' => 'Foto SIM A'
    ];

    $tipeDiizinkan = [
      'image/jpeg' => 'jpg',
      'image/png' => 'png',
      'image/webp' => 'webp'
    ];

    $fileValid = [];

    foreach ($jenisFile as $field => $label) {
      if (
        !isset($_FILES[$field]) ||
        $_FILES[$field]['error'] !== UPLOAD_ERR_OK
      ) {
        http_response_code(400);
        exit("Upload {$label} gagal atau belum dipilih.");
      }

      if ($_FILES[$field]['size'] > 5 * 1024 * 1024) {
        http_response_code(400);
        exit("Ukuran {$label} maksimal 5 MB.");
      }

      if (!is_uploaded_file($_FILES[$field]['tmp_name'])) {
        http_response_code(400);
        exit("File {$label} tidak valid.");
      }

      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime = finfo_file($finfo, $_FILES[$field]['tmp_name']);
      finfo_close($finfo);

      if (!isset($tipeDiizinkan[$mime])) {
        http_response_code(400);
        exit("Format {$label} harus JPG, JPEG, PNG, atau WEBP.");
      }

      $fileValid[$field] = bin2hex(random_bytes(16))
        . '.' . $tipeDiizinkan[$mime];
    }

    // Lokasi penyimpanan foto.
    $folderUpload = __DIR__ . '/../uploads/penyewa/';

    if (!is_dir($folderUpload) || !is_writable($folderUpload)) {
      http_response_code(500);
      exit('Folder upload tidak tersedia atau tidak dapat ditulis.');
    }

    // Pindahkan kedua foto ke folder upload.
    $fileBerhasil = [];

    foreach ($fileValid as $field => $namaFile) {
      $tujuan = $folderUpload . $namaFile;

      if (!move_uploaded_file($_FILES[$field]['tmp_name'], $tujuan)) {
        foreach ($fileBerhasil as $file) {
          if (is_file($file)) {
            unlink($file);
          }
        }

        http_response_code(500);
        exit('Gagal menyimpan file foto.');
      }

      $fileBerhasil[] = $tujuan;
    }

    // Masukkan nama file ke data yang dikirim ke Model.
    $data['ft_ktp'] = $fileValid['ft_ktp'];
    $data['ft_sim_a'] = $fileValid['ft_sim_a'];

    try {
      //$model = new Penyewa_M016();

      $hasil = $model->simpan($data);

      if (!$hasil) {
        throw new Exception('Penyimpanan database gagal.');
      }
    } catch (Throwable $e) {
      // Hapus foto jika penyimpanan database gagal.
      foreach ($fileBerhasil as $file) {
        if (is_file($file)) {
          unlink($file);
        }
      }

      error_log($e->getMessage());

      http_response_code(500);
      exit('Data penyewa gagal disimpan. Periksa kembali data Anda.');
    }

    // Kembali ke halaman daftar penyewa.
    header('Location: ' . BASE_URL . '?url=penyewa_C016/index');
    exit;
  }
}
