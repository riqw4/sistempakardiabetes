<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Pakar Diagnosis Diabetes - Admin Panel">
    <meta name="author" content="Tim Pengembang">

    <title><?= $title ?? 'Admin - Sistem Pakar Diabetes' ?></title>

    <!-- Custom fonts for this template-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Bootstrap 4 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
    .sidebar-dark .nav-item .nav-link {
        color: rgba(255, 255, 255, 0.8);
    }

    .sidebar-dark .nav-item .nav-link:hover {
        color: #fff;
    }

    .sidebar-dark .nav-item.active .nav-link {
        color: #fff;
        font-weight: 600;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }

    .sidebar-dark #sidebarToggle {
        background-color: rgba(255, 255, 255, 0.2);
    }

    .sidebar-dark #sidebarToggle:hover {
        background-color: rgba(255, 255, 255, 0.3);
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        padding: 3px 7px;
        border-radius: 50%;
        background: #e74a3b;
        color: white;
        font-size: 0.7rem;
    }

    .search-form {
        position: relative;
    }

    .search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        display: none;
        z-index: 1000;
        max-height: 300px;
        overflow-y: auto;
    }

    .search-result-item {
        padding: 10px 15px;
        border-bottom: 1px solid #e3e6f0;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .search-result-item:hover {
        background-color: #f8f9fc;
    }

    .search-result-item:last-child {
        border-bottom: none;
    }

    /* Fixed Layout */
    html,
    body {
        height: 100%;
        overflow-x: hidden;
    }

    #wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar Styles */
    #sidebar-wrapper {
        min-height: 100vh;
        width: 250px;
        margin-left: -250px;
        transition: margin 0.25s ease-out;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        overflow-y: auto;
    }

    #sidebar-wrapper .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
    }

    #wrapper.toggled #sidebar-wrapper {
        margin-left: 0;
    }

    /* Main Content Styles */
    #content-wrapper {
        min-width: 0;
        width: 100%;
        margin-left: 250px;
        transition: margin 0.25s ease-out;
        position: relative;
    }

    #wrapper.toggled #content-wrapper {
        margin-left: 0;
    }

    /* Topbar Fixed */
    .topbar {
        position: fixed;
        top: 0;
        right: 0;
        left: 0;
        z-index: 999;
        margin-left: 250px;
        height: 4.375rem;
        transition: margin 0.25s ease-out;
    }

    /* Main Content Area */
    .main-content {
        min-height: calc(100vh - 140px);
        padding: 20px;
        margin-top: 4.375rem;
        overflow-y: auto;
    }

    /* Footer */
    .sticky-footer {
        position: relative;
        bottom: 0;
        width: 100%;
    }

    /* Sidebar Scroll */
    .sidebar {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
    }

    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background-color: rgba(255, 255, 255, 0.5);
    }

    /* Content Scroll */
    .main-content {
        scrollbar-width: thin;
        scrollbar-color: #c1c1c1 transparent;
    }

    .main-content::-webkit-scrollbar {
        width: 8px;
    }

    .main-content::-webkit-scrollbar-track {
        background: #f8f9fc;
    }

    .main-content::-webkit-scrollbar-thumb {
        background-color: #c1c1c1;
        border-radius: 4px;
    }

    .main-content::-webkit-scrollbar-thumb:hover {
        background-color: #a8a8a8;
    }

    /* Responsive */
    @media (max-width: 768px) {
        #sidebar-wrapper {
            margin-left: -250px;
            z-index: 1001;
        }

        #content-wrapper {
            margin-left: 0;
        }

        .topbar {
            margin-left: 0;
        }

        #wrapper.toggled #sidebar-wrapper {
            margin-left: 0;
        }

        #wrapper.toggled #content-wrapper {
            margin-left: 0;
        }

        #wrapper.toggled .topbar {
            margin-left: 0;
        }

        .sidebar {
            margin-top: 0;
        }

        .main-content {
            margin-top: 4.375rem;
        }
    }

    /* Ensure proper spacing for alerts */
    .alert {
        margin-top: 1rem;
        margin-bottom: 1rem;
    }

    /* Logout Form Style */
    #logoutForm {
        display: inline;
    }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar Wrapper -->
        <div id="sidebar-wrapper">
            <!-- Sidebar -->
            <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

                <!-- Sidebar - Brand -->
                <a class="sidebar-brand d-flex align-items-center justify-content-center"
                    href="<?= base_url('/admin/dashboard') ?>">
                    <div class="sidebar-brand-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="sidebar-brand-text mx-3">Sistem Pakar Diabetes</div>
                </a>

                <!-- Divider -->
                <hr class="sidebar-divider my-0">

                <!-- Nav Item - Dashboard -->
                <li class="nav-item <?= ($sidebarActive ?? '') === 'dashboard' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/admin/dashboard') ?>">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Divider -->
                <hr class="sidebar-divider">

                <!-- Heading -->
                <div class="sidebar-heading">
                    Data Master
                </div>

                <!-- Nav Item - Gejala -->
                <li class="nav-item <?= ($sidebarActive ?? '') === 'gejala' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/admin/gejala') ?>">
                        <i class="fas fa-fw fa-list-alt"></i>
                        <span>Gejala</span>
                        <span class="badge badge-primary badge-counter ml-2"><?= $total_gejala ?? 0 ?></span>
                    </a>
                </li>

                <!-- Nav Item - Penyakit -->
                <li class="nav-item <?= ($sidebarActive ?? '') === 'penyakit' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/admin/penyakit') ?>">
                        <i class="fas fa-fw fa-disease"></i>
                        <span>Penyakit</span>
                        <span class="badge badge-success badge-counter ml-2"><?= $total_penyakit ?? 0 ?></span>
                    </a>
                </li>

                <!-- Nav Item - Basis Pengetahuan -->
                <li class="nav-item <?= ($sidebarActive ?? '') === 'basis_pengetahuan' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/admin/basis-pengetahuan') ?>">
                        <i class="fas fa-fw fa-brain"></i>
                        <span>Basis Pengetahuan</span>
                    </a>
                </li>

                <!-- Divider -->
                <hr class="sidebar-divider">

                <!-- Heading -->
                <div class="sidebar-heading">
                    Manajemen
                </div>

                <!-- Nav Item - Users -->
                <li class="nav-item <?= ($sidebarActive ?? '') === 'users' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/admin/users') ?>">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Admin</span>
                        <span class="badge badge-info badge-counter ml-2"><?= $total_users ?? 0 ?></span>
                    </a>
                </li>

                <!-- Nav Item - Riwayat -->
                <li class="nav-item <?= ($sidebarActive ?? '') === 'riwayat' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/admin/riwayat') ?>">
                        <i class="fas fa-fw fa-history"></i>
                        <span>Riwayat Diagnosis</span>
                        <span class="badge badge-warning badge-counter ml-2"><?= $total_diagnosis ?? 0 ?></span>
                    </a>
                </li>

                <!-- Divider -->
                <hr class="sidebar-divider">

                <!-- Heading -->
                <div class="sidebar-heading">
                    Lainnya
                </div>

                <!-- Nav Item - Profile -->
                <li class="nav-item <?= ($sidebarActive ?? '') === 'profile' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/admin/profile') ?>">
                        <i class="fas fa-fw fa-users-cog"></i>
                        <span>Tim Pengembang</span>
                    </a>
                </li>

                <!-- Divider -->
                <hr class="sidebar-divider d-none d-md-block">



            </ul>
            <!-- End of Sidebar -->
        </div>
        <!-- End of Sidebar Wrapper -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search search-form">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Cari data..."
                                aria-label="Search" aria-describedby="basic-addon2" id="globalSearch">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                        <div class="search-results" id="searchResults"></div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Cari data..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter" id="notificationCounter">
                                    <?php
                                    $notificationCount = 0;
                                    $todayDiagnosis = $total_diagnosis_hari_ini ?? 0;
                                    $totalGejala = $total_gejala ?? 0;
                                    $totalDiagnosis = $total_diagnosis ?? 0;
                                    
                                    if ($todayDiagnosis > 0) $notificationCount++;
                                    if ($totalGejala < 5) $notificationCount++;
                                    if ($totalDiagnosis > 10) $notificationCount++;
                                    
                                    echo $notificationCount > 0 ? $notificationCount . '+' : '0';
                                    ?>
                                </span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header bg-primary text-white">
                                    <i class="fas fa-bell me-2"></i>Notifikasi Sistem
                                </h6>

                                <?php if (($total_diagnosis_hari_ini ?? 0) > 0): ?>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="<?= base_url('/admin/riwayat') ?>">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-stethoscope text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500"><?= date('d F Y') ?></div>
                                        <span class="font-weight-bold">Ada <?= $total_diagnosis_hari_ini ?? 0 ?>
                                            diagnosis hari ini</span>
                                    </div>
                                </a>
                                <?php endif; ?>

                                <?php if (($total_gejala ?? 0) < 5): ?>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="<?= base_url('/admin/gejala') ?>">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500"><?= date('d F Y') ?></div>
                                        Data gejala kurang dari 5, tambahkan lebih banyak
                                    </div>
                                </a>
                                <?php endif; ?>

                                <?php if (($total_diagnosis ?? 0) > 10): ?>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="<?= base_url('/admin/riwayat') ?>">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-chart-line text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500"><?= date('d F Y') ?></div>
                                        Total diagnosis telah mencapai <?= $total_diagnosis ?? 0 ?> data
                                    </div>
                                </a>
                                <?php endif; ?>

                                <?php if ($notificationCount == 0): ?>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-info">
                                            <i class="fas fa-check text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500"><?= date('d F Y') ?></div>
                                        Tidak ada notifikasi baru
                                    </div>
                                </a>
                                <?php endif; ?>

                                <a class="dropdown-item text-center small text-gray-500"
                                    href="<?= base_url('/admin/riwayat') ?>">
                                    <i class="fas fa-arrow-right me-1"></i>Lihat Semua Notifikasi
                                </a>
                            </div>
                        </li>
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?= session()->get('nama') ?? 'Administrator' ?>
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama') ?? 'Admin') ?>&background=667eea&color=fff&size=32">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="<?= base_url('/admin/profile') ?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="<?= base_url('/') ?>" target="_blank">
                                    <i class="fas fa-home fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Frontend Site
                                </a>
                                <div class="dropdown-divider"></div>
                                <!-- Logout Form -->
                                <form id="logoutForm" method="post" action="<?= base_url('/admin/logout') ?>"
                                    style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item"
                                        style="border: none; background: none; width: 100%; text-align: left;">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid main-content">