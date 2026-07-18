<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Manajemen dan Monitoring Skripsi Terpadu">
    <title><?= isset($title) ? $title : 'SIMSKRIP'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/style.css?v=' . time()); ?>" rel="stylesheet">
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg fixed-top glass-navbar">
    <div class="container-fluid">
        <!-- Sidebar Toggle -->
        <button class="btn btn-link sidebar-toggle me-2" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url($user['role'] . '/dashboard'); ?>">
            <div class="brand-icon me-2">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <span class="brand-text">SIM<span class="text-accent">SKRIP</span></span>
        </a>

        <!-- Right Side -->
        <div class="navbar-right d-flex align-items-center ms-auto">
            <div class="semester-badge d-none d-md-flex">
                <i class="fas fa-calendar-alt me-1"></i>
                <span>Genap 2025/2026</span>
            </div>

            <!-- Real-time Clock -->
            <div class="clock-badge d-none d-lg-flex ms-2" id="realtimeClock">
                <i class="far fa-clock me-1 text-accent"></i>
                <span>Memuat waktu...</span>
            </div>

            <!-- Notifications -->
            <div class="dropdown notification-dropdown">
                <button class="btn btn-link position-relative" data-bs-toggle="dropdown">
                    <i class="fas fa-bell"></i>
                    <?php if (isset($notifikasi_count) && $notifikasi_count > 0): ?>
                        <span class="notification-badge"><?= $notifikasi_count > 99 ? '99+' : $notifikasi_count; ?></span>
                    <?php endif; ?>
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-menu animate__fadeIn">
                    <div class="notification-header">
                        <h6><i class="fas fa-bell me-1"></i> Notifikasi</h6>
                        <?php if (isset($notifikasi_count) && $notifikasi_count > 0): ?>
                            <span class="badge bg-accent"><?= $notifikasi_count; ?> baru</span>
                        <?php endif; ?>
                    </div>
                    <div class="notification-body">
                        <?php if (isset($notifikasi_list) && !empty($notifikasi_list)): ?>
                            <?php foreach ($notifikasi_list as $notif): ?>
                                <a href="<?= $notif->link ? base_url($notif->link) : '#'; ?>" class="notification-item <?= $notif->is_read ? 'read' : 'unread'; ?>">
                                    <div class="notif-icon bg-<?= $notif->tipe; ?>">
                                        <i class="fas fa-<?= $notif->tipe == 'success' ? 'check' : ($notif->tipe == 'warning' ? 'exclamation' : ($notif->tipe == 'danger' ? 'times' : 'info')); ?>"></i>
                                    </div>
                                    <div class="notif-content">
                                        <p class="notif-title"><?= $notif->judul; ?></p>
                                        <p class="notif-text"><?= character_limiter($notif->pesan, 50); ?></p>
                                        <small class="notif-time"><i class="far fa-clock me-1"></i><?= time_elapsed($notif->created_at); ?></small>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="notification-empty">
                                <i class="fas fa-bell-slash"></i>
                                <p>Belum ada notifikasi</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <a href="<?= base_url('notification') ?>" class="notification-footer">
                        Lihat Semua Pemberitahuan <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- User Profile -->
            <div class="dropdown user-dropdown">
                <button class="btn btn-link d-flex align-items-center" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <?php if (isset($user['foto']) && $user['foto']): ?>
                            <img src="<?= base_url('uploads/foto/' . $user['foto']); ?>" alt="avatar">
                        <?php else: ?>
                            <div class="avatar-placeholder">
                                <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                        <span class="status-dot online"></span>
                    </div>
                    <div class="user-info d-none d-md-block ms-2">
                        <span class="user-name"><?= $user['nama'] ?? 'User'; ?></span>
                        <span class="user-role"><?= ucfirst($user['role'] ?? 'guest'); ?></span>
                    </div>
                    <i class="fas fa-chevron-down ms-2 d-none d-md-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end user-menu animate__fadeIn">
                    <div class="user-menu-header">
                        <div class="user-avatar-lg">
                            <?php if (isset($user['foto']) && $user['foto']): ?>
                                <img src="<?= base_url('uploads/foto/' . $user['foto']); ?>" alt="avatar">
                            <?php else: ?>
                                <div class="avatar-placeholder-lg">
                                    <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h6><?= $user['nama'] ?? 'User'; ?></h6>
                        <small class="text-muted"><?= ucfirst($user['role'] ?? ''); ?></small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= base_url($user['role'] . '/profil'); ?>">
                        <i class="fas fa-user me-2"></i> Profil Saya
                    </a>
                    <a class="dropdown-item" href="<?= base_url($user['role'] . '/pengaturan'); ?>">
                        <i class="fas fa-cog me-2"></i> Pengaturan
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="<?= base_url('auth/logout'); ?>" onclick="return confirm('Yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content Wrapper -->
<div class="main-wrapper">
