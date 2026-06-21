<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion"
    id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="<?= base_url('dashboard'); ?>">

        <div class="sidebar-brand-icon">
            <i class="fas fa-hospital"></i>
        </div>

        <div class="sidebar-brand-text mx-2">
            RUMAH SAKIT NDAYUSENA MAJU ABADI
        </div>

    </a>

    <hr class="sidebar-divider">

    <li class="nav-item active">
        <a class="nav-link"
           href="<?= base_url('dashboard'); ?>">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Master Data
    </div>

    <li class="nav-item">
        <a class="nav-link"
           href="<?= base_url('dokter'); ?>">
            <i class="fas fa-user-md"></i>
            <span>Data Dokter</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
           href="<?= base_url('pasien'); ?>">
            <i class="fas fa-procedures"></i>
            <span>Data Pasien</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
           href="<?= base_url('obat'); ?>">
            <i class="fas fa-pills"></i>
            <span>Data Obat</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Transaksi
    </div>

    <li class="nav-item">
        <a class="nav-link"
           href="<?= base_url('pendaftaran'); ?>">
            <i class="fas fa-notes-medical"></i>
            <span>Pendaftaran</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
           href="<?= base_url('rekam_medis'); ?>">
            <i class="fas fa-file-medical"></i>
            <span>Rekam Medis</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Laporan
    </div>

    <li class="nav-item">
        <a class="nav-link"
           href="<?= base_url('laporan'); ?>">
            <i class="fas fa-chart-bar"></i>
            <span>Laporan</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0"
                id="sidebarToggle"></button>
    </div>

</ul>