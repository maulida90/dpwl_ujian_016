<?php require __DIR__ . '/layout/header.php'; ?>

<?php require __DIR__ . '/layout/sidebar.php'; ?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <h1>Edit Penyewa</h1>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card card-primary">

        <div class="card-header">
          <h3 class="card-title">Form Edit Penyewa</h3>
        </div>

        <form action="<?= base_url('?url=penyewa_C016/update') ?>"
          method="POST"
          enctype="multipart/form-data">

          <div class="card-body">

            <div class="form-group">
              <label>Username</label>
              <input type="text"
                name="user_plg016"
                class="form-control"
                value="<?= htmlspecialchars($datapenyewa['user_plg016'], ENT_QUOTES, 'UTF-8') ?>"
                maxlength="50"
                readonly>
            </div>

            <div class="form-group">
              <label>Password</label>
              <input type="password"
                name="Sandi016"
                class="form-control"
                maxlength="225"
                autocomplete="new-password">
              <small class="form-text text-muted">
                Kosongkan jika password tidak ingin diubah.
              </small>
            </div>

            <div class="form-group">
              <label>NIK</label>
              <input type="text"
                name="Nik016"
                class="form-control"
                value="<?= htmlspecialchars($datapenyewa['Nik016'], ENT_QUOTES, 'UTF-8') ?>"
                maxlength="20"
                required>
            </div>

            <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text"
                name="nm_lngkp016"
                class="form-control"
                value="<?= htmlspecialchars($datapenyewa['nm_lngkp016'], ENT_QUOTES, 'UTF-8') ?>"
                maxlength="100"
                required>
            </div>

            <div class="form-group">
              <label>Nomor HP</label>
              <input type="text"
                name="no_hp016"
                class="form-control"
                value="<?= htmlspecialchars($datapenyewa['no_hp016'], ENT_QUOTES, 'UTF-8') ?>"
                maxlength="20"
                required>
            </div>

            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="almt_lngkp016"
                class="form-control"
                maxlength="20"
                rows="3"
                required><?= htmlspecialchars($datapenyewa['almt_lngkp016'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="form-group">
              <label>Foto KTP Saat Ini</label>
              <div class="mb-2">
                <?php if (!empty($datapenyewa['ft_ktp'])): ?>
                  <a href="<?= htmlspecialchars(
                              base_url('uploads/penyewa/' . $datapenyewa['ft_ktp']),
                              ENT_QUOTES,
                              'UTF-8'
                            ) ?>" target="_blank" rel="noopener noreferrer">
                    <img
                      src="<?= htmlspecialchars(
                              base_url('uploads/penyewa/' . $datapenyewa['ft_ktp']),
                              ENT_QUOTES,
                              'UTF-8'
                            ) ?>"
                      alt="Foto KTP"
                      width="140"
                      height="100"
                      style="object-fit: cover; border-radius: 4px;">
                  </a>
                <?php else: ?>
                  <span class="text-muted">Foto belum tersedia.</span>
                <?php endif; ?>
              </div>

              <label>Ganti Foto KTP</label>
              <input type="file"
                name="ft_ktp"
                class="form-control-file"
                accept=".jpg,.jpeg,.png,.webp">
              <small class="form-text text-muted">
                Kosongkan jika tidak ingin mengganti foto.
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
              </small>
            </div>

            <div class="form-group">
              <label>Foto SIM A Saat Ini</label>
              <div class="mb-2">
                <?php if (!empty($datapenyewa['ft_sim_a'])): ?>
                  <a href="<?= htmlspecialchars(
                              base_url('uploads/penyewa/' . $datapenyewa['ft_sim_a']),
                              ENT_QUOTES,
                              'UTF-8'
                            ) ?>" target="_blank" rel="noopener noreferrer">
                    <img
                      src="<?= htmlspecialchars(
                              base_url('uploads/penyewa/' . $datapenyewa['ft_sim_a']),
                              ENT_QUOTES,
                              'UTF-8'
                            ) ?>"
                      alt="Foto SIM A"
                      width="140"
                      height="100"
                      style="object-fit: cover; border-radius: 4px;">
                  </a>
                <?php else: ?>
                  <span class="text-muted">Foto belum tersedia.</span>
                <?php endif; ?>
              </div>

              <label>Ganti Foto SIM A</label>
              <input type="file"
                name="ft_sim_a"
                class="form-control-file"
                accept=".jpg,.jpeg,.png,.webp">
              <small class="form-text text-muted">
                Kosongkan jika tidak ingin mengganti foto.
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
              </small>
            </div>

          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save"></i>
              Simpan Perubahan
            </button>

            <a href="<?= base_url('?url=penyewa_C016/index') ?>"
              class="btn btn-secondary">
              Kembali
            </a>
          </div>

        </form>

      </div>

    </div>
  </section>

</div>
<!-- /.content-wrapper -->

<?php require __DIR__ . '/layout/footer.php'; ?>