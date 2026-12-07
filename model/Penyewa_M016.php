
<?php

require_once __DIR__ . '/../core/Model.php';

class Penyewa_M016 extends Model
{

  public function datapenyewa()
  {
    $sql = "SELECT
                user_plg016,
                Nik016,
                nm_lngkp016,
                no_hp016,
                almt_lngkp016,
                ft_ktp,
                ft_sim_a
            FROM penyewa
            ORDER BY nm_lngkp016 ASC";

    $result = $this->db->query($sql);

    return $result->fetch_all(MYSQLI_ASSOC);
  }

  public function cekUsername($user)
  {
    $sql = $this->db->prepare(
      "SELECT user_plg016
         FROM penyewa
         WHERE user_plg016 = ?"
    );

    $sql->bind_param("s", $user);
    $sql->execute();

    $hasil = $sql->get_result()->num_rows > 0;

    $sql->close();

    return $hasil;
  }

  public function simpan($data)
  {
    $passwordHash = password_hash(
      $data['Sandi016'],
      PASSWORD_DEFAULT
    );

    $user = $data['user_plg016'];
    $nik = $data['Nik016'];
    $nama = $data['nm_lngkp016'];
    $noHp = $data['no_hp016'];
    $alamat = $data['almt_lngkp016'];
    $fotoKtp = $data['ft_ktp'] ?? null;
    $fotoSim = $data['ft_sim_a'] ?? null;

    $sql = $this->db->prepare(
      "INSERT INTO penyewa (
            user_plg016,
            Sandi016,
            Nik016,
            nm_lngkp016,
            no_hp016,
            almt_lngkp016,
            ft_ktp,
            ft_sim_a
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $sql->bind_param(
      "ssssssss",
      $user,
      $passwordHash,
      $nik,
      $nama,
      $noHp,
      $alamat,
      $fotoKtp,
      $fotoSim
    );

    return $sql->execute();
  }


  public function detailpenyewa($user)
  {
    $sql = $this->db->prepare(
      "SELECT
            user_plg016,
            Sandi016,
            Nik016,
            nm_lngkp016,
            no_hp016,
            almt_lngkp016,
            ft_ktp,
            ft_sim_a
        FROM penyewa
        WHERE user_plg016 = ?"
    );

    $sql->bind_param("s", $user);
    $sql->execute();

    return $sql->get_result()->fetch_assoc();
  }


  public function ubah($data)
  {
    $user = $data['user_plg016'];
    $nik = $data['Nik016'];
    $nama = $data['nm_lngkp016'];
    $noHp = $data['no_hp016'];
    $alamat = $data['almt_lngkp016'];
    $fotoKtp = $data['ft_ktp'] ?? null;
    $fotoSim = $data['ft_sim_a'] ?? null;

    if (!empty($data['Sandi016'])) {
      $passwordHash = password_hash(
        $data['Sandi016'],
        PASSWORD_DEFAULT
      );

      $sql = $this->db->prepare(
        "UPDATE penyewa SET
                Sandi016 = ?,
                Nik016 = ?,
                nm_lngkp016 = ?,
                no_hp016 = ?,
                almt_lngkp016 = ?,
                ft_ktp = ?,
                ft_sim_a = ?
            WHERE user_plg016 = ?"
      );

      $sql->bind_param(
        "ssssssss",
        $passwordHash,
        $nik,
        $nama,
        $noHp,
        $alamat,
        $fotoKtp,
        $fotoSim,
        $user
      );
    } else {
      $sql = $this->db->prepare(
        "UPDATE penyewa SET
                Nik016 = ?,
                nm_lngkp016 = ?,
                no_hp016 = ?,
                almt_lngkp016 = ?,
                ft_ktp = ?,
                ft_sim_a = ?
            WHERE user_plg016 = ?"
      );

      $sql->bind_param(
        "sssssss",
        $nik,
        $nama,
        $noHp,
        $alamat,
        $fotoKtp,
        $fotoSim,
        $user
      );
    }

    return $sql->execute();
  }


  public function hapus($user)
  {
    $sql = $this->db->prepare(
      "DELETE FROM penyewa
        WHERE user_plg016 = ?"
    );

    $sql->bind_param("s", $user);

    $hasil = $sql->execute();

    $sql->close();

    return $hasil;
  }
}
