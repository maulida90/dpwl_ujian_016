<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

  <!-- Brand Logo -->
  <a href="<?= base_url() ?>" class="brand-link">
    <span class="brand-text font-weight-light ml-3">
      DPWL UJIAN 016
    </span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column"
        data-widget="treeview"
        role="menu"
        data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="<?= base_url() ?>"
            class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Data Penyewa -->
        <li class="nav-item">
          <a href="<?= base_url('?url=penyewa_C016/index') ?>"
            class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>Data Penyewa</p>
          </a>
        </li>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->

  </div>
  <!-- /.sidebar -->

</aside>
<!-- /.main-sidebar -->