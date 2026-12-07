<?php require __DIR__ . '/layout/header.php'; ?>

<?php require __DIR__ . '/layout/sidebar.php'; ?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <h1>Tambah Penyewa</h1>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card card-primary">

        <div class="card-header">
          <h3 class="card-title">Form Tambah Penyewa</h3>
        </div>

        <form action="<?= base_url('?url=penyewa_C016/simpan') ?>"
          method="POST"
          enctype="multipart/form-data">

          <div class="card-body">

            <div class="form-group">
              <label>Username</label>
              <input type="text"
                name="user_plg016"
                class="form-control"
                maxlength="50"
                required>
            </div>

            <div class="form-group">
              <label>Password</label>
              <input type="password"
                name="Sandi016"
                class="form-control"
                maxlength="225"
                required>
            </div>

            <div class="form-group">
              <label>NIK</label>
              <input type="text"
                name="Nik016"
                class="form-control"
                maxlength="20"
                required>
            </div>

            <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text"
                name="nm_lngkp016"
                class="form-control"
                maxlength="100"
                required>
            </div>

            <div class="form-group">
              <label>Nomor HP</label>
              <input type="text"
                name="no_hp016"
                class="form-control"
                maxlength="20"
                required>
            </div>

            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="almt_lngkp016"
                class="form-control"
                maxlength="20"
                rows="3"
                required></textarea>
            </div>

            <div class="form-group">
              <label>Foto KTP</label>
              <input type="file"
                name="ft_ktp"
                class="form-control-file"
                accept=".jpg,.jpeg,.png,.webp"
                required>
              <small class="form-text text-muted">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
              </small>
            </div>

            <div class="form-group">
              <label>Foto SIM A</label>
              <input type="file"
                name="ft_sim_a"
                class="form-control-file"
                accept=".jpg,.jpeg,.png,.webp"
                required>
              <small class="form-text text-muted">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
              </small>
            </div>

          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save"></i>
              Simpan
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