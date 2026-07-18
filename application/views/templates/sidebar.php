<?php
$role = isset($user['role']) ? $user['role'] : 'mahasiswa';

// Menu items per role
$menus = [
    'mahasiswa' => [
        ['label' => 'Dashboard', 'icon' => 'fas fa-home', 'url' => 'mahasiswa/dashboard'],
        ['label' => 'Pengajuan Judul', 'icon' => 'fas fa-file-alt', 'url' => 'mahasiswa/pengajuan', 'children' => [
            ['label' => 'Histori Pengajuan', 'url' => 'mahasiswa/pengajuan'],
            ['label' => 'Buat Pengajuan Baru', 'url' => 'mahasiswa/pengajuan/create'],
        ]],
        ['label' => 'Proposal & Syarat', 'icon' => 'fas fa-book', 'url' => 'mahasiswa/proposal'],
        ['label' => 'Bimbingan Skripsi', 'icon' => 'fas fa-comments', 'url' => 'mahasiswa/bimbingan'],
        ['label' => 'Pendaftaran & Ujian', 'icon' => 'fas fa-clipboard-list', 'url' => 'mahasiswa/ujian'],
        ['label' => 'Temu Dosen', 'icon' => 'fas fa-calendar-alt', 'url' => 'mahasiswa/jadwal']
    ],
    'dosen' => [
        ['label' => 'Dashboard', 'icon' => 'fas fa-home', 'url' => 'dosen/dashboard'],
        ['label' => 'Validasi Pengajuan', 'icon' => 'fas fa-file-alt', 'url' => 'dosen/pengajuan'],
        ['label' => 'Mahasiswa Bimbingan', 'icon' => 'fas fa-users', 'url' => 'dosen/bimbingan'],
        ['label' => 'Validasi & Jadwal Ujian', 'icon' => 'fas fa-clipboard-check', 'url' => 'dosen/ujian'],
        ['label' => 'Jadwal Temu', 'icon' => 'fas fa-calendar-check', 'url' => 'dosen/jadwal'],
        ['label' => 'Keahlian & Jurnal', 'icon' => 'fas fa-tags', 'url' => 'dosen/keahlian'],
        ['label' => 'Profil Saya', 'icon' => 'fas fa-user-circle', 'url' => 'dosen/profil']
    ],
    'admin' => [
        ['label' => 'Dashboard', 'icon' => 'fas fa-home', 'url' => 'admin/dashboard'],
        ['label' => 'Data Mahasiswa', 'icon' => 'fas fa-user-graduate', 'url' => 'admin/mahasiswa'],
        ['label' => 'Data Dosen', 'icon' => 'fas fa-chalkboard-teacher', 'url' => 'admin/dosen'],
        ['label' => 'Persetujuan Judul', 'icon' => 'fas fa-file-alt', 'url' => 'admin/pengajuan'],
        ['label' => 'Verifikasi Proposal', 'icon' => 'fas fa-file-medical', 'url' => 'admin/proposal'],
        ['label' => 'Manajemen Ujian', 'icon' => 'fas fa-calendar-alt', 'url' => 'admin/ujian'],
        ['label' => 'Layanan Dokumen', 'icon' => 'fas fa-folder-open', 'url' => 'admin/ujian/layanan_dokumen'],
        ['label' => 'Analitik Sistem', 'icon' => 'fas fa-chart-line', 'url' => 'admin/analitik'],
        ['label' => 'Laporan Terpadu', 'icon' => 'fas fa-file-export', 'url' => 'admin/laporan'],
        ['label' => 'Arsip Skripsi', 'icon' => 'fas fa-archive', 'url' => 'admin/arsip'],
        ['label' => 'Log Aktivitas', 'icon' => 'fas fa-history', 'url' => 'admin/log']
    ]
];

$current_menus = isset($menus[$role]) ? $menus[$role] : [];

if ($role == 'dosen') {
    $jabatan = $this->session->userdata('jabatan_struktural');
    if ($jabatan == 'Dekan' || $jabatan == 'Wakil Dekan') {
        array_splice($current_menus, 1, 0, [
            ['label' => 'Persetujuan Surat', 'icon' => 'fas fa-stamp', 'url' => 'dosen/persetujuan']
        ]);
    }
}

$current_url = uri_string();
?>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-inner">
        <!-- Role Badge -->
        <div class="sidebar-role-badge">
            <?php
            $role_icons = ['mahasiswa' => 'fa-user-graduate', 'dosen' => 'fa-chalkboard-teacher', 'admin' => 'fa-user-shield'];
            $role_colors = ['mahasiswa' => 'from-blue', 'dosen' => 'from-emerald', 'admin' => 'from-purple'];
            ?>
            <div class="role-icon <?= $role_colors[$role] ?? 'from-blue'; ?>">
                <i class="fas <?= $role_icons[$role] ?? 'fa-user'; ?>"></i>
            </div>
            <span class="role-label"><?= ucfirst($role); ?> Panel</span>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <?php foreach ($current_menus as $menu): ?>
                    <?php 
                    $has_children = isset($menu['children']) && !empty($menu['children']);
                    $is_active = ($current_url == $menu['url']);
                    $is_parent_active = false;
                    if ($has_children) {
                        foreach ($menu['children'] as $child) {
                            if ($current_url == $child['url'] || strpos($current_url, $child['url']) === 0) {
                                $is_parent_active = true;
                                break;
                            }
                        }
                    }
                    if (!$is_active && strpos($current_url, $menu['url']) === 0 && $menu['url'] !== $role . '/dashboard') {
                        $is_active = true;
                    }
                    ?>
                    <li class="nav-item <?= $has_children ? 'has-submenu' : ''; ?> <?= ($is_active || $is_parent_active) ? 'active' : ''; ?>">
                        <?php if ($has_children): ?>
                            <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(this)">
                                <i class="<?= $menu['icon']; ?>"></i>
                                <span><?= $menu['label']; ?></span>
                                <i class="fas fa-chevron-right submenu-arrow"></i>
                            </a>
                            <ul class="submenu <?= $is_parent_active ? 'show' : ''; ?>">
                                <?php foreach ($menu['children'] as $child): ?>
                                    <li>
                                        <a href="<?= base_url($child['url']); ?>" class="<?= ($current_url == $child['url']) ? 'active' : ''; ?>">
                                            <i class="fas fa-circle-dot"></i>
                                            <span><?= $child['label']; ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <a href="<?= base_url($menu['url']); ?>" class="nav-link">
                                <i class="<?= $menu['icon']; ?>"></i>
                                <span><?= $menu['label']; ?></span>
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <!-- Sidebar Footer -->
        <?php if ($role == 'mahasiswa'): ?>
        <div class="sidebar-footer">
            <div class="storage-info">
                <div class="d-flex justify-content-between mb-1">
                    <small>Progres Skripsi</small>
                    <small class="text-accent"><?= isset($progres_persen) ? $progres_persen : 0; ?>%</small>
                </div>
                <div class="progress progress-sm">
                    <div class="progress-bar bg-gradient-accent" style="width: <?= isset($progres_persen) ? $progres_persen : 0; ?>%"></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</aside>

<!-- Content Area -->
<main class="content-area" id="contentArea">
    <div class="content-inner">
