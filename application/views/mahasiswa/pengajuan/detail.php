<div class="page-header">
    <div>
        <a href="<?= base_url('mahasiswa/pengajuan'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Progres Pengajuan Judul</h1>
        <p class="page-subtitle">Batch Pengajuan Ke-<?= $pengajuan->pengajuan_ke; ?> | Diajukan pada <?= tgl_indo($pengajuan->created_at); ?></p>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Detail Judul -->
    <div class="col-lg-7">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary">
                <span class="fs-6 fw-bold"><i class="fas fa-book-open text-accent me-2"></i>Draft 3 Pilihan Judul</span>
                <?= status_badge($pengajuan->status_final); ?>
            </div>
            <div class="card-body">
                <!-- Judul 1 -->
                <div class="mb-4 p-3 rounded bg-glass border <?= $pengajuan->judul_final == 1 ? 'border-success' : 'border-secondary border-opacity-25'; ?>">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 1 (Utama) <?= $pengajuan->judul_final == 1 ? '<span class="badge bg-success ms-1">DITERIMA</span>' : ''; ?></h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul; ?></p>
                    <small class="text-muted d-block mb-2">Latar Belakang: <?= nl2br(htmlspecialchars($pengajuan->deskripsi)); ?></small>
                    <small class="text-muted d-block mt-2"><strong>Bidang:</strong> <?= $pengajuan->bidang_penelitian ?: '-'; ?></small>
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <?php if(!empty($keywords)): foreach($keywords as $kw): if($kw->judul_ke == 1): ?>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1"><i class="fas fa-hashtag text-accent me-1"></i><?= $kw->keyword; ?></span>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>

                <!-- Judul 2 -->
                <div class="mb-4 p-3 rounded bg-glass border <?= $pengajuan->judul_final == 2 ? 'border-success' : 'border-secondary border-opacity-25'; ?>">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 2 <?= $pengajuan->judul_final == 2 ? '<span class="badge bg-success ms-1">DITERIMA</span>' : ''; ?></h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul2; ?></p>
                    <small class="text-muted d-block mb-2">Latar Belakang: <?= nl2br(htmlspecialchars($pengajuan->deskripsi2)); ?></small>
                    <small class="text-muted d-block mt-2"><strong>Bidang:</strong> <?= $pengajuan->bidang_penelitian2 ?: '-'; ?></small>
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <?php if(!empty($keywords)): foreach($keywords as $kw): if($kw->judul_ke == 2): ?>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1"><i class="fas fa-hashtag text-accent me-1"></i><?= $kw->keyword; ?></span>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>

                <!-- Judul 3 -->
                <div class="mb-4 p-3 rounded bg-glass border <?= $pengajuan->judul_final == 3 ? 'border-success' : 'border-secondary border-opacity-25'; ?>">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 3 <?= $pengajuan->judul_final == 3 ? '<span class="badge bg-success ms-1">DITERIMA</span>' : ''; ?></h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul3; ?></p>
                    <small class="text-muted d-block mb-2">Latar Belakang: <?= nl2br(htmlspecialchars($pengajuan->deskripsi3)); ?></small>
                    <small class="text-muted d-block mt-2"><strong>Bidang:</strong> <?= $pengajuan->bidang_penelitian3 ?: '-'; ?></small>
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <?php if(!empty($keywords)): foreach($keywords as $kw): if($kw->judul_ke == 3): ?>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1"><i class="fas fa-hashtag text-accent me-1"></i><?= $kw->keyword; ?></span>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Tracking Alur -->
    <div class="col-lg-5">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary text-dark fw-bold">
                <i class="fas fa-stream text-accent me-2"></i>Tracking Status Alur
            </div>
            <div class="card-body">
                
                <!-- Alur 1: Submit & Distribusi -->
                <div class="d-flex align-items-start mb-4 position-relative">
                    <div class="me-3 mt-1">
                        <div class="bg-success bg-opacity-25 text-success rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="mb-1 text-dark">Pendaftaran & Distribusi</h6>
                        <div class="text-muted" style="font-size:0.8rem;">Judul telah diterima oleh Program Studi.</div>
                        <small class="text-muted">Diajukan: <?= tgl_indo($pengajuan->created_at); ?></small>
                    </div>
                </div>

                <!-- Connect line -->
                <div class="ms-3 mb-2 ps-1" style="height:20px; border-left: 2px dashed rgba(0,0,0,0.1);"></div>

                <!-- Alur 2: Koreksi PA -->
                <div class="d-flex align-items-start mb-4 position-relative">
                    <div class="position-absolute end-0 top-0">
                        <?= status_badge($pengajuan->status_pa); ?>
                    </div>
                    <div class="me-3 mt-1">
                        <?php 
                        $pa_color = $pengajuan->status_pa == 'selesai' ? 'success' : ($pengajuan->status_pa == 'proses' ? 'warning' : 'secondary');
                        $pa_icon = $pengajuan->status_pa == 'selesai' ? 'check' : ($pengajuan->status_pa == 'proses' ? 'spinner fa-spin' : 'clock');
                        ?>
                        <div class="bg-<?= $pa_color; ?> bg-opacity-25 text-<?= $pa_color; ?> rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                            <i class="fas fa-<?= $pa_icon; ?>"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="mb-1 text-dark">Koreksi Penasehat Akademik (PA)</h6>
                        <div class="text-muted" style="font-size:0.8rem;">Review oleh: <?= $pengajuan->pa_nama ?: 'Penasehat Akademik'; ?></div>
                        
                        <?php if($pengajuan->status_pa == 'selesai' && $pengajuan->catatan_pa): ?>
                            <div class="bg-secondary bg-opacity-10 p-2 rounded mt-2 text-dark" style="font-size:0.8rem; border:1px solid rgba(0,0,0,0.05);">
                                <strong class="text-accent">Catatan PA:</strong><br>
                                <?= nl2br($pengajuan->catatan_pa); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Connect line -->
                <div class="ms-3 mb-2 ps-1" style="height:20px; border-left: 2px dashed rgba(0,0,0,0.1);"></div>

                <!-- Alur 3: Keputusan Final Prodi -->
                <div class="d-flex align-items-start position-relative">
                    <div class="position-absolute end-0 top-0">
                        <?= status_badge($pengajuan->status_admin); ?>
                    </div>
                    <div class="me-3 mt-1">
                        <?php 
                        $final_color = 'secondary';
                        $final_icon  = 'clock';
                        if ($pengajuan->status_admin == 'disetujui') {
                            $final_color = 'success'; $final_icon = 'check-double';
                        } elseif (in_array($pengajuan->status_admin, ['ditolak', 'revisi'])) {
                            $final_color = 'danger'; $final_icon = 'times';
                        } elseif (in_array($pengajuan->status_admin, ['distribusi', 'diproses_pa'])) {
                            $final_color = 'info'; $final_icon = 'spinner fa-spin';
                        }
                        ?>
                        <div class="bg-<?= $final_color; ?> bg-opacity-25 text-<?= $final_color; ?> rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                            <i class="fas fa-<?= $final_icon; ?>"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="mb-1 text-dark">Keputusan Final Prodi</h6>
                        <div class="text-muted" style="font-size:0.8rem;">Penetapan 1 Judul & Pembimbing</div>
                        
                        <?php if($pengajuan->status_admin != 'menunggu' && $pengajuan->status_admin != 'distribusi' && $pengajuan->status_admin != 'diproses_pa'): ?>
                            <div class="bg-secondary bg-opacity-10 p-2 rounded mt-2 text-dark" style="font-size:0.8rem; border:1px solid rgba(0,0,0,0.05);">
                                <strong>Catatan Admin:</strong><br>
                                <?= $pengajuan->catatan_admin ?: '-'; ?>
                                
                                <?php if($pengajuan->rekomendasi_perbaikan): ?>
                                    <div class="mt-2 pt-2 border-top border-secondary text-danger">
                                        <strong>Rekomendasi / Revisi:</strong><br>
                                        <?= nl2br($pengajuan->rekomendasi_perbaikan); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Box Hasil Final -->
        <?php if($pengajuan->status_final == 'disetujui'): ?>
            <div class="alert alert-success bg-success bg-opacity-10 border-success border-opacity-25">
                <h6 class="alert-heading fw-bold mb-3"><i class="fas fa-check-circle me-2"></i>HASIL AKHIR: DISETUJUI</h6>
                <div class="mb-3">
                    <small class="text-muted d-block">Judul Final yang Diterima:</small>
                    <div class="fw-bold text-dark fs-6">
                        <?php 
                        if($pengajuan->judul_final == 1) echo $pengajuan->judul;
                        elseif($pengajuan->judul_final == 2) echo $pengajuan->judul2;
                        elseif($pengajuan->judul_final == 3) echo $pengajuan->judul3;
                        ?>
                    </div>
                </div>
                <div class="mb-4">
                    <small class="text-muted d-block">Dosen Pembimbing Utama:</small>
                    <div class="fw-bold text-dark"><?= $pengajuan->dosbing1_nama ?: '-'; ?></div>
                </div>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('mahasiswa/bimbingan'); ?>" class="btn btn-success btn-sm">Mulai Bimbingan</a>
                    <a href="<?= base_url('mahasiswa/proposal/checklist'); ?>" class="btn btn-outline-success btn-sm">Lihat Syarat Administratif</a>
                </div>
            </div>
        <?php elseif($pengajuan->status_final == 'revisi' || $pengajuan->status_final == 'ditolak'): ?>
            <div class="alert alert-danger alert-glass">
                <h6 class="alert-heading fw-bold mb-2"><i class="fas fa-exclamation-triangle me-2"></i>Status: <?= strtoupper($pengajuan->status_final); ?></h6>
                <p style="font-size:0.85rem;">Silahkan pelajari catatan PA dan Admin di atas. Segera lakukan perbaikan dan ajukan kembali.</p>
                <a href="<?= base_url('mahasiswa/pengajuan/create'); ?>" class="btn btn-sm btn-danger w-100">Ajukan Batch Baru</a>
            </div>
        <?php endif; ?>
    </div>
</div>
