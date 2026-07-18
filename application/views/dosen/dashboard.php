<!-- Dashboard Dosen -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Dosen</h1>
        <p class="page-subtitle">Selamat datang, <?= $user['nama']; ?>!</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-4 col-md-6">
        <div class="stat-card stat-blue">
            <div class="stat-icon blue"><i class="fas fa-users"></i></div>
            <div class="stat-value animate-number" data-target="<?= $total_bimbingan; ?>"><?= $total_bimbingan; ?></div>
            <div class="stat-label">Mahasiswa Bimbingan</div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card stat-yellow">
            <div class="stat-icon yellow"><i class="fas fa-file-alt"></i></div>
            <div class="stat-value animate-number" data-target="<?= $pengajuan_pending; ?>"><?= $pengajuan_pending; ?></div>
            <div class="stat-label">Pengajuan Judul Pending</div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card stat-red">
            <div class="stat-icon red"><i class="fas fa-clipboard-check"></i></div>
            <div class="stat-value animate-number" data-target="<?= $pendaftaran_pending; ?>"><?= $pendaftaran_pending; ?></div>
            <div class="stat-label">Pendaftaran Ujian Pending</div>
        </div>
    </div>
</div>

<!-- Mahasiswa Bimbingan & Jadwal -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-user-graduate me-2"></i>Mahasiswa Bimbingan</span>
                <a href="<?= base_url('dosen/bimbingan'); ?>" class="btn btn-glass btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Status Skripsi</th>
                                <th>Angkatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($mahasiswa_list)): ?>
                                <?php foreach ($mahasiswa_list as $mhs): ?>
                                    <tr>
                                        <td><code><?= $mhs->nim; ?></code></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-placeholder" style="width:30px;height:30px;font-size:0.65rem;border-radius:8px;">
                                                    <?= strtoupper(substr($mhs->nama, 0, 1)); ?>
                                                </div>
                                                <?= $mhs->nama; ?>
                                            </div>
                                        </td>
                                        <td><?= status_badge(str_replace('_', '', $mhs->status_skripsi)); ?></td>
                                        <td><?= $mhs->angkatan; ?></td>
                                        <td>
                                            <a href="<?= base_url('dosen/bimbingan/detail_mhs/' . $mhs->id); ?>" class="btn btn-glass btn-sm" data-bs-toggle="tooltip" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada mahasiswa bimbingan</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-calendar-alt me-2"></i>Jadwal Mendatang</span>
            </div>
            <div class="card-body">
                <?php if (!empty($timeline_events)): ?>
                    <?php foreach ($timeline_events as $event): ?>
                        <div class="activity-item">
                            <div class="activity-dot <?= $event->color; ?>"></div>
                            <div>
                                <div class="activity-text fw-bold"><?= $event->nama; ?></div>
                                <small class="text-muted">
                                    <i class="fas fa-<?= $event->icon; ?> me-1 opacity-50"></i>
                                    <?= ucwords(str_replace('_', ' ', $event->jenis)); ?> — 
                                    <?= tgl_indo($event->tanggal); ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-check"></i>
                        <p>Tidak ada jadwal mendatang</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-chart-line me-2 text-accent"></i>Prediksi Kelulusan (Mhs Bimbingan)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Mulai Skripsi</th>
                                <th>Progres</th>
                                <th>Estimasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($prediksi_list)): ?>
                                <?php foreach ($prediksi_list as $p): ?>
                                    <tr>
                                        <td>
                                            <strong><?= $p->nama; ?></strong><br>
                                            <small class="text-muted"><?= $p->nim; ?></small>
                                        </td>
                                        <td><?= $p->tanggal_respon_admin ? tgl_indo(date('Y-m-d', strtotime($p->tanggal_respon_admin))) : '-'; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar bg-accent" style="width: <?= $p->progres_persen; ?>%"></div>
                                                </div>
                                                <small><?= $p->progres_persen; ?>%</small>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-<?= $p->warna; ?>"><?= $p->prediksi; ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted small italic">Data belum tersedia.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Kapasitas Bimbingan -->
        <?php 
            $d_info = $this->db->get_where('dosen', ['id' => $this->session->userdata('dosen_id')])->row();
            $jumlah_aktif = isset($total_bimbingan) ? $total_bimbingan : 0;
            $percent_load = ($d_info->kuota_bimbingan > 0) ? ($jumlah_aktif / $d_info->kuota_bimbingan) * 100 : 0;
            $load_color = $percent_load > 90 ? 'danger' : ($percent_load > 70 ? 'warning' : 'success');
        ?>
        <div class="card-glass mb-3">
            <div class="card-header">
                <span><i class="fas fa-tasks me-2"></i>Kapasitas Bimbingan Saya</span>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-end mb-2">
                    <h3 class="m-0"><?= $jumlah_aktif; ?> <small class="text-muted" style="font-size: 1rem;">/ <?= $d_info->kuota_bimbingan; ?></small></h3>
                    <span class="badge bg-<?= $load_color; ?>"><?= round($percent_load); ?>% Penuh</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-<?= $load_color; ?> progress-bar-striped progress-bar-animated" style="width: <?= $percent_load; ?>%"></div>
                </div>
                <p class="small text-muted mt-3 mb-0">
                    <i class="fas fa-info-circle me-1"></i> 
                    <?= $percent_load > 90 ? 'Kapasitas bimbingan Anda hampir penuh.' : 'Anda masih memiliki kuota untuk bimbingan baru.'; ?>
                </p>
            </div>
        </div>

        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-bolt me-2"></i>Aksi Cepat</span>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= base_url('dosen/pengajuan'); ?>" class="btn btn-glass btn-sm text-start">
                        <i class="fas fa-file-alt me-2 text-accent"></i> Review Pengajuan Judul
                    </a>
                    <a href="<?= base_url('dosen/ujian'); ?>" class="btn btn-glass btn-sm text-start">
                        <i class="fas fa-clipboard-check me-2 text-accent"></i> Validasi Pendaftaran
                    </a>
                    <a href="<?= base_url('dosen/ujian'); ?>" class="btn btn-glass btn-sm text-start">
                        <i class="fas fa-star me-2 text-accent"></i> Input Penilaian
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
