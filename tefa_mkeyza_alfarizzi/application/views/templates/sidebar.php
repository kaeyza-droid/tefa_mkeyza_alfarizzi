<!-- Page Wrapper -->
<div id="wrapper">

  <!-- Sidebar -->
  <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url(); ?>">
      <div class="sidebar-brand-icon rotate-n-15">
        <i class="fas fa-home"></i>
      </div>
      <div class="sidebar-brand-text mx-3">Tefa <sup>DKV</sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
      <a class="nav-link" href="<?= base_url(); ?>home/index">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Data Master
    </div>


    <!-- Nav User -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>user">
        <i class="fas fa-fw fa-table"></i>
        <span>Data User</span></a>
    </li>

    <!-- Nav Kategori -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>master">
        <i class="fas fa-fw fa-table"></i>
        <span>Data Master Produk</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <div class="sidebar-heading">
      Data Transaksi
    </div>

    <!-- Nav Barang -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>transaksi">
        <i class="fas fa-fw fa-table"></i>
        <span>Data Transaksi</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Laporan
    </div>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>laporan">
        <i class="fas fa-fw fa-folder-open"></i>
        <span>Laporan</span></a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>about">
        <i class="fas fa-fw fa-folder-open"></i>
        <span>About Me</span></a>
    </li>

    <!-- Heading -->
    <div class="sidebar-heading">
      Akses
    </div>
    <li class="nav-item">
      <a class="nav-link" href="<?= base_url(); ?>login/logout">
        <i class="fas fa-fw fa-lock"></i>
        <span>LogOut</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

  </ul>
  <!-- End of Sidebar -->