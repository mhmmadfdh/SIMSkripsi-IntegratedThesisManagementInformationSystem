<!-- Dashboard Admin -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang, <?= $user['nama']; ?>! Berikut ringkasan sistem.</p>
    </div>
    <div>
        <span class="badge bg-accent"><i class="fas fa-circle me-1" style="font-size:0.5rem"></i> Online</span>
    </div>
</div>

<!-- Automatic Reminders -->
<?php if($pengajuan_pending > 0 || $pendaftaran_pending > 0 || $ujian_hari_ini > 0): ?>
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-glass border border-warning border-opacity-25" style="background: rgba(245, 158, 11, 0.05);">
            <div class="card-body py-3 d-flex align-items-center gap-3">
                <div class="text-warning fs-4"><i class="fas fa-bell"></i></div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 text-warning">Pusat Pengingat Otomatis</h6>
                    <div class="d-flex flex-wrap gap-2" style="font-size: 0.85rem;">
                        <?php if($pengajuan_pending > 0): ?>
                            <a href="<?= base_url('admin/pengajuan'); ?>" class="text-decoration-none text-dark bg-white bg-opacity-50 px-3 py-1 rounded-pill border border-accent border-opacity-25 shadow-sm small">
                                <span class="text-accent fw-bold"><?= $pengajuan_pending; ?></span> Judul butuh persetujuan final
                            </a>
                        <?php endif; ?>
                        <?php if($pendaftaran_pending > 0): ?>
                            <a href="<?= base_url('admin/ujian'); ?>" class="text-decoration-none text-dark bg-white bg-opacity-50 px-3 py-1 rounded-pill border border-accent border-opacity-25 shadow-sm small">
                                <span class="text-accent fw-bold"><?= $pendaftaran_pending; ?></span> Pendaftaran ujian butuh jadwal
                            </a>
                        <?php endif; ?>
                        <?php if($ujian_hari_ini > 0): ?>
                            <span class="text-dark bg-white bg-opacity-50 px-3 py-1 rounded-pill border border-success border-opacity-25 shadow-sm small">
                                <i class="fas fa-clock me-1 text-success"></i> <span class="text-success fw-bold"><?= $ujian_hari_ini; ?></span> Ujian dijadwalkan hari ini
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-blue">
            <div class="stat-icon blue"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-value animate-number" data-target="<?= $total_mahasiswa; ?>"><?= $total_mahasiswa; ?></div>
            <div class="stat-label">Total Mahasiswa</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-green">
            <div class="stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-value animate-number" data-target="<?= $total_dosen; ?>"><?= $total_dosen; ?></div>
            <div class="stat-label">Total Dosen</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-yellow">
            <div class="stat-icon yellow"><i class="fas fa-file-alt"></i></div>
            <div class="stat-value animate-number" data-target="<?= $pengajuan_pending; ?>"><?= $pengajuan_pending; ?></div>
            <div class="stat-label">Pengajuan Pending</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-purple">
            <div class="stat-icon purple"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value animate-number" data-target="<?= $skripsi_selesai; ?>"><?= $skripsi_selesai; ?></div>
            <div class="stat-label">Skripsi Selesai</div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Status Distribution -->
    <div class="col-lg-5">
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-chart-pie me-2"></i>Distribusi Status Skripsi</span>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 280px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- Monthly Stats -->
    <div class="col-lg-7">
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-chart-bar me-2"></i>Pengajuan Judul per Bulan</span>
                <span class="badge bg-accent"><?= date('Y'); ?></span>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 280px;">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Beban Dosen & Recent Activities -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-users me-2"></i>Beban Bimbingan Dosen</span>
                <a href="<?= base_url('admin/dosen'); ?>" class="btn btn-glass btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-light table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Dosen</th>
                                <th class="text-center">Bimbingan</th>
                                <th class="text-center">Kuota</th>
                                <th>Kapasitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($beban_dosen)): ?>
                                <?php foreach ($beban_dosen as $bd): ?>
                                    <?php $persen = $bd->kuota_bimbingan > 0 ? round(($bd->jumlah_bimbingan / $bd->kuota_bimbingan) * 100) : 0; ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-placeholder" style="width:32px;height:32px;font-size:0.7rem;border-radius:8px;"><?= strtoupper(substr($bd->nama, 0, 1)); ?></div>
                                                <span><?= $bd->nama; ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center"><?= $bd->jumlah_bimbingan; ?></td>
                                        <td class="text-center"><?= $bd->kuota_bimbingan; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress progress-sm flex-grow-1">
                                                    <div class="progress-bar <?= $persen >= 90 ? 'bg-danger' : ($persen >= 70 ? 'bg-warning' : 'bg-gradient-accent'); ?>" style="width: <?= $persen; ?>%"></div>
                                                </div>
                                                <small class="text-muted"><?= $persen; ?>%</small>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-history me-2"></i>Aktivitas Terbaru</span>
                <a href="<?= base_url('admin/log'); ?>" class="btn btn-glass btn-sm">Lihat Log</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_activities)): ?>
                    <?php foreach ($recent_activities as $act): ?>
                        <div class="activity-item">
                            <div class="activity-dot <?= $act->aktivitas == 'Login' ? 'green' : ($act->aktivitas == 'Logout' ? 'red' : 'blue'); ?>"></div>
                            <div class="activity-text">
                                <strong><?= $act->username ?? 'System'; ?></strong> — <?= $act->aktivitas; ?>
                                <?php if ($act->deskripsi): ?><br><small class="text-muted"><?= character_limiter($act->deskripsi, 60); ?></small><?php endif; ?>
                            </div>
                            <div class="activity-time"><?= time_elapsed($act->created_at); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada aktivitas</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Distribution Doughnut
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        const statusData = <?= json_encode($status_distribution); ?>;
        const labels = statusData.map(s => s.status_skripsi.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()));
        const values = statusData.map(s => parseInt(s.jumlah));
        const colors = ['#6366f1','#3b82f6','#10b981','#14b8a6','#f59e0b','#ef4444','#8b5cf6','#ec4899','#6b7280'];

        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors.slice(0, values.length),
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#64748b', font: { size: 11 }, padding: 12, usePointStyle: true }
                    }
                }
            }
        });
    }

    // Monthly Stats Bar
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        const monthData = <?= json_encode($monthly_stats); ?>;
        const bulanNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        const monthLabels = bulanNames;
        const monthValues = new Array(12).fill(0);
        monthData.forEach(m => { monthValues[m.bulan - 1] = parseInt(m.jumlah); });

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Pengajuan Judul',
                    data: monthValues,
                    backgroundColor: 'rgba(99, 102, 241, 0.6)',
                    borderColor: '#6366f1',
                    borderWidth: 1,
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { color: '#64748b' } },
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { color: '#64748b', stepSize: 1 } }
                },
                plugins: {
                    legend: { labels: { color: '#9ca3af' } }
                }
            }
        });
    }
});
</script>
