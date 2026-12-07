<?php require __DIR__ . '/layout/header.php'; ?>

<?php require __DIR__ . '/layout/sidebar.php'; ?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Penyewa</h1>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card">

        <div class="card-header">
          <h3 class="card-title">Daftar Penyewa</h3>

          <div class="card-tools">
            <a href="<?= base_url('?url=penyewa_C016/tambah') ?>"
              class="btn btn-primary btn-sm">
              <i class="fas fa-plus"></i>
              Tambah Penyewa
            </a>
          </div>
        </div>

        <div class="card-body table-responsive">

          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No.</th>
                <th>Username</th>
                <th>NIK</th>
                <th>Nama Lengkap</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Foto KTP</th>
                <th>Foto SIM A</th>
                <th>Aksi</th>
              </tr>
            </thead>

            <tbody>

              <?php if (!empty($datapenyewa)): ?>

                <?php $no = 1; ?>

                <?php foreach ($datapenyewa as $row): ?>

                  <tr>
                    <td><?= $no++ ?></td>

                    <td>
                      <?= htmlspecialchars($row['user_plg016'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                      <?= htmlspecialchars($row['Nik016'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                      <?= htmlspecialchars($row['nm_lngkp016'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                      <?= htmlspecialchars($row['no_hp016'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                      <?= htmlspecialchars($row['almt_lngkp016'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td class="text-center">
                      <?php if (!empty($row['ft_ktp'])): ?>
                        <a href="<?= htmlspecialchars(
                                    base_url('uploads/penyewa/' . $row['ft_ktp']),
                                    ENT_QUOTES,
                                    'UTF-8'
                                  ) ?>" target="_blank" rel="noopener noreferrer">
                          <img
                            src="<?= htmlspecialchars(
                                    base_url('uploads/penyewa/' . $row['ft_ktp']),
                                    ENT_QUOTES,
                                    'UTF-8'
                                  ) ?>"
                            alt="Foto KTP"
                            width="70"
                            height="50"
                            style="object-fit: cover; border-radius: 4px;">
                        </a>
                      <?php else: ?>
                        -
                      <?php endif; ?>
                    </td>

                    <td class="text-center">
                      <?php if (!empty($row['ft_sim_a'])): ?>
                        <a href="<?= htmlspecialchars(
                                    base_url('uploads/penyewa/' . $row['ft_sim_a']),
                                    ENT_QUOTES,
                                    'UTF-8'
                                  ) ?>" target="_blank" rel="noopener noreferrer">
                          <img
                            src="<?= htmlspecialchars(
                                    base_url('uploads/penyewa/' . $row['ft_sim_a']),
                                    ENT_QUOTES,
                                    'UTF-8'
                                  ) ?>"
                            alt="Foto SIM A"
                            width="70"
                            height="50"
                            style="object-fit: cover; border-radius: 4px;">
                        </a>
                      <?php else: ?>
                        -
                      <?php endif; ?>
                    </td>

                    <td>
                      <a href="<?= base_url('?url=penyewa_C016/ubah/' . urlencode($row['user_plg016'])) ?>"
                        class="btn btn-warning btn-xs">
                        <i class="fas fa-edit"></i>
                      </a>


                      <form action="<?= base_url('?url=penyewa_C016/hapus') ?>"
                        method="POST"
                        style="display: inline;"
                        onsubmit="return confirm('Yakin ingin menghapus data penyewa ini?')">

                        <input type="hidden"
                          name="user_plg016"
                          value="<?= htmlspecialchars($row['user_plg016'], ENT_QUOTES, 'UTF-8') ?>">

                        <button type="submit" class="btn btn-danger btn-xs">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>

                    </td>
                  </tr>

                <?php endforeach; ?>

              <?php else: ?>

                <tr>
                  <td colspan="9" class="text-center">
                    Belum ada data penyewa.
                  </td>
                </tr>

              <?php endif; ?>

            </tbody>
          </table>

        </div>
      </div>

    </div>
  </section>

</div>
<!-- /.content-wrapper -->

<?php require __DIR__ . '/layout/footer.php'; ?>