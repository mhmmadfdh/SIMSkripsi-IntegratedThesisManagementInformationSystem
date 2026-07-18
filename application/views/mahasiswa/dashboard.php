<!-- Dashboard Mahasiswa -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang, <?= $user['nama']; ?>! Pantau progres skripsimu di sini.</p>
    </div>
</div>

<!-- Progres & Status -->
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card-glass">
            <div class="card-body text-center py-4">
                <!-- Progress Circle -->
                <div class="progress-circle mx-auto mb-3">
                    <svg width="120" height="120" viewBox="0 0 120 120">
                        <circle class="circle-bg" cx="60" cy="60" r="52"></circle>
                        <circle class="circle-progress" cx="60" cy="60" r="52"
                                stroke-dasharray="<?= 2 * 3.14 * 52; ?>"
                                stroke-dashoffset="<?= 2 * 3.14 * 52 * (1 - $progres_persen / 100); ?>"></circle>
                    </svg>
                    <div class="circle-text">
                        <span class="circle-value"><?= $progres_persen; ?>%</span>
                        <span class="circle-label">Progres</span>
                    </div>
                </div>
                <h6 class="mb-1">Status Skripsi</h6>
                <p class="text-accent mb-2"><?= isset($mhs) ? status_skripsi_label($mhs->status_skripsi) : 'Belum Mengajukan'; ?></p>
                
                <div class="badge bg-glass <?= strpos($status_progres, 'Lancar') !== false ? 'text-success' : 'text-warning'; ?> mb-3">
                    <i class="fas fa-running me-1"></i> <?= $status_progres; ?>
                </div>

                <?php if (isset($mhs->dosbing1_nama) && $mhs->dosbing1_nama): ?>
                    <div class="border-top pt-3 mt-3" style="border-color: var(--border)!important;">
                        <small class="text-muted d-block mb-2">Dosen Pembimbing</small>
                        <div class="d-flex align-items-center gap-2 justify-content-center mb-1">
                            <div class="avatar-placeholder" style="width:24px;height:24px;font-size:0.55rem;border-radius:6px;">
                                <?= strtoupper(substr($mhs->dosbing1_nama, 0, 1)); ?>
                            </div>
                            <small><?= $mhs->dosbing1_nama; ?></small>
                        </div>
                        <?php if ($mhs->dosbing2_nama): ?>
                            <div class="d-flex align-items-center gap-2 justify-content-center">
                                <div class="avatar-placeholder" style="width:24px;height:24px;font-size:0.55rem;border-radius:6px;">
                                    <?= strtoupper(substr($mhs->dosbing2_nama, 0, 1)); ?>
                                </div>
                                <small><?= $mhs->dosbing2_nama; ?></small>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Stat Cards -->
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="stat-card stat-blue">
                    <div class="stat-icon blue"><i class="fas fa-comments"></i></div>
                    <div class="stat-value"><?= $total_bimbingan; ?></div>
                    <div class="stat-label">Total Bimbingan</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card stat-yellow">
                    <div class="stat-icon yellow"><i class="fas fa-file-alt"></i></div>
                    <div class="stat-value"><?= isset($pengajuan) ? $pengajuan->pengajuan_ke : 0; ?></div>
                    <div class="stat-label">Pengajuan Judul</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card stat-green">
                    <div class="stat-icon green"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-value"><?= count($jadwal_list); ?></div>
                    <div class="stat-label">Jadwal Mendatang</div>
                </div>
            </div>
        </div>

        <!-- Pengajuan Judul Status -->
        <?php if (isset($pengajuan) && $pengajuan): ?>
            <div class="card-glass">
                <div class="card-header">
                    <span><i class="fas fa-file-alt me-2"></i>Pengajuan Judul Terbaru</span>
                    <?= status_badge($pengajuan->status_final); ?>
                </div>
                <div class="card-body">
                    <h6 class="mb-2"><?= $pengajuan->judul; ?></h6>
                    <p class="text-muted mb-2" style="font-size:0.82rem;"><?= character_limiter($pengajuan->deskripsi, 150); ?></p>
                    
                    <!-- Approval Progress -->
                    <div class="d-flex gap-3 mt-3">
                        <div class="text-center flex-fill">
                            <div class="avatar-placeholder mx-auto mb-1" style="width:36px;height:36px;font-size:0.8rem;border-radius:10px;
                                background: <?= $pengajuan->status_pa == 'selesai' ? 'linear-gradient(135deg, #10b981, #34d399)' : ($pengajuan->status_pa == 'proses' ? 'linear-gradient(135deg, #3b82f6, #60a5fa)' : 'linear-gradient(135deg, #f59e0b, #fbbf24)'); ?>">
                                <i class="fas fa-<?= $pengajuan->status_pa == 'selesai' ? 'check' : ($pengajuan->status_pa == 'proses' ? 'edit' : 'clock'); ?>"></i>
                            </div>
                            <small class="text-muted d-block">Dosen PA</small>
                            <small class="<?= $pengajuan->status_pa == 'selesai' ? 'text-success' : ($pengajuan->status_pa == 'proses' ? 'text-primary' : 'text-warning'); ?>"><?= ucfirst($pengajuan->status_pa); ?></small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="avatar-placeholder mx-auto mb-1" style="width:36px;height:36px;font-size:0.8rem;border-radius:10px;
                                background: <?= $pengajuan->status_admin == 'disetujui' ? 'linear-gradient(135deg, #10b981, #34d399)' : ($pengajuan->status_admin == 'ditolak' ? 'linear-gradient(135deg, #ef4444, #f87171)' : 'linear-gradient(135deg, #f59e0b, #fbbf24)'); ?>">
                                <i class="fas fa-<?= $pengajuan->status_admin == 'disetujui' ? 'check' : ($pengajuan->status_admin == 'ditolak' ? 'times' : 'clock'); ?>"></i>
                            </div>
                            <small class="text-muted d-block">Admin</small>
                            <small class="<?= $pengajuan->status_admin == 'disetujui' ? 'text-success' : 'text-warning'; ?>"><?= ucfirst($pengajuan->status_admin); ?></small>
                        </div>
                    </div>

                    <?php if ($pengajuan->rekomendasi_perbaikan): ?>
                        <div class="alert alert-warning mt-3 mb-0" style="background: rgba(245, 158, 11, 0.1); border: 1px dashed var(--accent-color);">
                            <small class="d-block fw-bold"><i class="fas fa-lightbulb me-1"></i> Rekomendasi Perbaikan:</small>
                            <small class="italic"><?= $pengajuan->rekomendasi_perbaikan; ?></small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="card-glass">
                <div class="card-body text-center py-4">
                    <i class="fas fa-file-circle-plus text-accent mb-2" style="font-size:2.5rem;display:block;"></i>
                    <h6>Belum ada pengajuan judul</h6>
                    <p class="text-muted mb-3" style="font-size:0.85rem;">Mulai perjalanan skripsimu dengan mengajukan judul</p>
                    <a href="<?= base_url('mahasiswa/pengajuan/create'); ?>" class="btn btn-accent">
                        <i class="fas fa-plus me-1"></i> Ajukan Judul
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Bimbingan & Jadwal -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-comments me-2"></i>Bimbingan Terakhir</span>
                <a href="<?= base_url('mahasiswa/bimbingan'); ?>" class="btn btn-glass btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body">
                <?php if (!empty($bimbingan_terakhir)): ?>
                    <div class="timeline">
                        <?php foreach ($bimbingan_terakhir as $idx => $bim): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot <?= $idx == 0 ? 'current' : 'completed'; ?>"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="timeline-title"><?= $bim->topik ?? 'Bimbingan'; ?></span>
                                        <span class="timeline-date"><?= tgl_indo($bim->tanggal); ?></span>
                                    </div>
                                    <p class="mb-1 text-muted" style="font-size:0.82rem;">
                                        <i class="fas fa-user-tie me-1"></i> <?= $bim->dosen_nama; ?>
                                    </p>
                                    <?php if ($bim->catatan_dosen): ?>
                                        <small class="text-muted"><?= character_limiter($bim->catatan_dosen, 100); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-comments"></i>
                        <h5>Belum ada bimbingan</h5>
                        <p>Catatan bimbingan akan muncul di sini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <!-- Jadwal -->
        <div class="card-glass mb-3">
            <div class="card-header">
                <span><i class="fas fa-calendar-alt me-2"></i>Jadwal Mendatang</span>
            </div>
            <div class="card-body">
                <?php if (!empty($timeline_events)): ?>
                    <?php foreach ($timeline_events as $event): ?>
                        <div class="activity-item">
                            <div class="activity-dot bg-<?= $event->color; ?>"></div>
                            <div>
                                <div class="activity-text fw-bold"><?= $event->nama; ?></div>
                                <small class="text-muted">
                                    <i class="far fa-calendar me-1"></i><?= tgl_indo($event->tanggal); ?>
                                    <i class="far fa-clock ms-2 me-1"></i><?= date('H:i', strtotime($event->waktu)); ?>
                                    <i class="fas fa-map-marker-alt ms-2 me-1"></i><?= $event->detail; ?>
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

        <!-- Dokumen Saya -->
        <div class="card-glass border-accent border-opacity-25 mt-3">
            <div class="card-header border-bottom border-secondary">
                <span><i class="fas fa-folder-open me-2 text-accent"></i>Dokumen Saya</span>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush bg-transparent">
                    <?php if(isset($mhs->file_sk) && $mhs->file_sk): ?>
                        <div class="list-group-item bg-transparent border-secondary border-opacity-25 px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-dark mb-0" style="font-size:0.9rem; font-weight:700;">SK Pembimbing Bimbingan</h6>
                                <small class="text-muted">Diterbitkan oleh Prodi</small>
                            </div>
                            <a href="<?= base_url('uploads/'.$mhs->file_sk); ?>" target="_blank" class="btn btn-sm btn-outline-accent rounded-pill px-3">
                                <i class="fas fa-download me-1"></i>Unduh
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($mhs->file_surat_penelitian) && $mhs->file_surat_penelitian): ?>
                        <div class="list-group-item bg-transparent border-secondary border-opacity-25 px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-dark mb-0" style="font-size:0.9rem; font-weight:700;">Surat Pengantar Penelitian</h6>
                                <small class="text-muted">Berlaku untuk instansi terkait</small>
                            </div>
                            <a href="<?= base_url('uploads/'.$mhs->file_surat_penelitian); ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                <i class="fas fa-download me-1"></i>Unduh
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(!isset($mhs->file_sk) && !isset($mhs->file_surat_penelitian)): ?>
                        <div class="text-center py-2">
                            <small class="text-muted italic">Belum ada dokumen yang diterbitkan.</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card-glass mt-3">
            <div class="card-header">
                <span><i class="fas fa-bolt me-2"></i>Aksi Cepat</span>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= base_url('mahasiswa/pengajuan/create'); ?>" class="btn btn-glass btn-sm text-start">
                        <i class="fas fa-plus-circle me-2 text-accent"></i> Ajukan Judul Skripsi
                    </a>
                    <a href="<?= base_url('mahasiswa/bimbingan'); ?>" class="btn btn-glass btn-sm text-start">
                        <i class="fas fa-upload me-2 text-accent"></i> Upload Revisi
                    </a>
                    <a href="<?= base_url('mahasiswa/ujian'); ?>" class="btn btn-glass btn-sm text-start">
                        <i class="fas fa-clipboard-list me-2 text-accent"></i> Daftar Seminar/Ujian
                    </a>
                    <a href="<?= base_url('mahasiswa/proposal'); ?>" class="btn btn-glass btn-sm text-start">
                        <i class="fas fa-tasks me-2 text-accent"></i> Checklist Syarat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
