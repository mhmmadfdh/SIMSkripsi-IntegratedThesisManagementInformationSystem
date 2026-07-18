<div class="page-header">
    <div>
        <h1 class="page-title">Bimbingan Skripsi</h1>
        <p class="page-subtitle">Ajukan catatan dan dokumentasikan riwayat bimbingan Anda.</p>
    </div>
    <?php if(isset($status_progres)): ?>
        <div>
            <?php 
                $bg_color = 'bg-success';
                if(strpos($status_progres, 'Peringatan') !== false) $bg_color = 'bg-warning';
                if(strpos($status_progres, 'Terlambat') !== false) $bg_color = 'bg-danger';
            ?>
            <span class="badge <?= $bg_color; ?> px-3 py-2" style="font-size:0.85rem;">
                <i class="fas fa-chart-line me-1"></i> Progres: <?= $status_progres; ?>
            </span>
        </div>
    <?php endif; ?>
</div>

<?php if(!$judul_aktif): ?>
    <div class="alert alert-warning alert-glass">
        <i class="fas fa-exclamation-triangle me-2 text-warning" style="font-size:1.5rem; vertical-align:middle;"></i>
        Anda belum memiliki judul skripsi yang disetujui (ACC Final) oleh Kaprodi/Admin. Fitur bimbingan belum dapat digunakan.
    </div>
<?php else: ?>
    <div class="row g-4">
        <!-- Kolom Kiri: Form Input Bimbingan -->
        <div class="col-lg-4">
            <!-- Card 1: Log Konsultasi -->
            <div class="card-glass mb-4">
                <div class="card-header border-bottom border-secondary">
                    <span class="fs-6 fw-bold"><i class="fas fa-comment-dots text-accent me-2"></i>Catat Log Konsultasi</span>
                </div>
                <div class="card-body">
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success bg-success bg-opacity-10 text-success py-2 mb-3" style="font-size:0.85rem;">
                            <?= $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-10 text-danger py-2 mb-3" style="font-size:0.85rem;">
                            <?= $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('mahasiswa/bimbingan/ajukan'); ?>" method="post">
                        <input type="hidden" name="form_type" value="log">
                        <div class="mb-3">
                            <label class="form-label form-label-dark">Pembimbing <small class="text-muted">(Otomatis)</small></label>
                            <input type="text" class="form-control form-control-dark font-monospace text-muted" value="<?= $dosen1->nama; ?>" readonly disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-dark">Media Bimbingan</label>
                            <select name="tipe" class="form-select form-select-dark">
                                <option value="tatap_muka">Tatap Muka (Offline)</option>
                                <option value="online">Online / WhatsApp</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-dark">Materi / Bab Berjalan <span class="text-danger">*</span></label>
                            <select name="bab" class="form-select form-select-dark" required>
                                <option value="">-- Pilih Materi --</option>
                                <option value="BAB I Pendahuluan">BAB I Pendahuluan</option>
                                <option value="BAB II Tinjauan Pustaka">BAB II Tinjauan Pustaka</option>
                                <option value="BAB III Metode">BAB III Metode & Analisis</option>
                                <option value="BAB IV Implementasi & Hasil">BAB IV Implementasi & Hasil</option>
                                <option value="BAB V Kesimpulan">BAB V Kesimpulan</option>
                                <option value="Aplikasi / Program">Demo / Aplikasi / Program</option>
                                <option value="Lainnya">Draft Jurnal / Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-dark">Saran / Catatan Dosen <span class="text-danger">*</span></label>
                            <textarea name="catatan_mahasiswa" class="form-control form-control-dark" rows="3" placeholder="Tuliskan poin-poin saran/pembahasan saat bimbingan tadi..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-accent btn-sm w-100"><i class="fas fa-check-circle me-2"></i>Simpan Log Bimbingan</button>
                    </form>
                </div>
            </div>

            <!-- Card 2: Unggah Revisi -->
            <div class="card-glass position-sticky" style="top: 2rem;">
                <div class="card-header border-bottom border-secondary">
                    <span class="fs-6 fw-bold"><i class="fas fa-file-upload text-info me-2"></i>Unggah Draft / Revisi</span>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('mahasiswa/bimbingan/ajukan'); ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="form_type" value="revisi">
                        <div class="mb-3">
                            <label class="form-label form-label-dark">Bab Terkait</label>
                            <select name="bab" class="form-select form-select-dark" required>
                                <option value="">-- Pilih Bab --</option>
                                <option value="BAB I Pendahuluan">BAB I Pendahuluan</option>
                                <option value="BAB II Tinjauan Pustaka">BAB II Tinjauan Pustaka</option>
                                <option value="BAB III Metode">BAB III Metode & Analisis</option>
                                <option value="BAB IV Implementasi & Hasil">BAB IV Implementasi & Hasil</option>
                                <option value="BAB V Kesimpulan">BAB V Kesimpulan</option>
                                <option value="FULL DRAFT SKRIPSI">FULL DRAFT SKRIPSI</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-dark">Catatan Perubahan <span class="text-danger">*</span></label>
                            <textarea name="catatan_mahasiswa" class="form-control form-control-dark" rows="3" placeholder="Deskripsikan perubahan yang Anda lakukan pada file ini..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-dark">File Dokumen (PDF) <span class="text-danger">*</span></label>
                            <input type="file" name="file_revisi" class="form-control form-control-dark" accept=".pdf" required>
                            <div class="mt-2 text-muted" style="font-size:0.75rem;">
                                <i class="fas fa-info-circle me-1"></i> Format PDF. Max 5MB.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-info btn-sm w-100 text-white"><i class="fas fa-upload me-2"></i>Kirim Berkas Revisi</button>
                    </form>
                </div>
            </div>

            <!-- Card 3: Status ACC Proposal Pembimbing & Upload Proposal Final -->
            <div class="card-glass mt-4">
                <div class="card-header border-bottom border-secondary">
                    <span class="fs-6 fw-bold"><i class="fas fa-signature text-success me-2"></i>Tanda Tangan Pembimbing</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:0.85rem;">
                            <span class="text-muted">Pembimbing 1:</span>
                            <?= (isset($mhs->acc_proposal_dosbing1_at) && $mhs->acc_proposal_dosbing1_at) 
                                ? '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Signed ' . date('d/m/y', strtotime($mhs->acc_proposal_dosbing1_at)) . '</span>' 
                                : '<span class="badge bg-secondary">Menunggu</span>'; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" style="font-size:0.85rem;">
                            <span class="text-muted">Pembimbing 2:</span>
                            <?= (isset($mhs->acc_proposal_dosbing2_at) && $mhs->acc_proposal_dosbing2_at) 
                                ? '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Signed ' . date('d/m/y', strtotime($mhs->acc_proposal_dosbing2_at)) . '</span>' 
                                : '<span class="badge bg-secondary">Menunggu</span>'; ?>
                        </div>
                    </div>

                    <?php if(isset($mhs->acc_proposal_dosbing1_at) && $mhs->acc_proposal_dosbing1_at && isset($mhs->acc_proposal_dosbing2_at) && $mhs->acc_proposal_dosbing2_at): ?>
                        <div class="alert alert-success bg-success bg-opacity-10 text-success py-2 mb-3" style="font-size:0.85rem;">
                            <i class="fas fa-check-double me-1"></i> Kedua pembimbing telah menandatangani proposal Anda!
                        </div>
                        
                        <?php if(isset($mhs->status_pengantar_penelitian) && $mhs->status_pengantar_penelitian != 'belum_mengajukan' && $mhs->status_pengantar_penelitian != 'ditolak'): ?>
                            <div class="alert alert-info bg-info bg-opacity-10 text-info py-3 mb-2" style="font-size:0.85rem;">
                                <strong><i class="fas fa-info-circle me-1"></i>Status Pengajuan Surat Pengantar:</strong>
                                <div class="d-flex flex-column gap-2 mt-2">
                                    <div class="d-flex align-items-center gap-2 <?= $mhs->status_pengantar_penelitian == 'menunggu_prodi' ? 'text-dark fw-bold' : 'text-success' ?>">
                                        <i class="fas <?= $mhs->status_pengantar_penelitian == 'menunggu_prodi' ? 'fa-spinner fa-spin' : 'fa-check-circle' ?>"></i>
                                        <span>1. Verifikasi Prodi</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 <?= in_array($mhs->status_pengantar_penelitian, ['menunggu_dekan']) ? 'text-dark fw-bold' : (in_array($mhs->status_pengantar_penelitian, ['menunggu_penerbitan', 'selesai']) ? 'text-success' : 'text-muted') ?>">
                                        <i class="fas <?= $mhs->status_pengantar_penelitian == 'menunggu_dekan' ? 'fa-spinner fa-spin' : (in_array($mhs->status_pengantar_penelitian, ['menunggu_penerbitan', 'selesai']) ? 'fa-check-circle' : 'fa-circle') ?>"></i>
                                        <span>2. Persetujuan Dekan / Wakil Dekan</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 <?= $mhs->status_pengantar_penelitian == 'menunggu_penerbitan' ? 'text-dark fw-bold' : ($mhs->status_pengantar_penelitian == 'selesai' ? 'text-success' : 'text-muted') ?>">
                                        <i class="fas <?= $mhs->status_pengantar_penelitian == 'menunggu_penerbitan' ? 'fa-spinner fa-spin' : ($mhs->status_pengantar_penelitian == 'selesai' ? 'fa-check-circle' : 'fa-circle') ?>"></i>
                                        <span>3. Penerbitan Surat oleh Prodi</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex gap-2">
                                    <a href="<?= base_url('uploads/'.$mhs->file_proposal_ttd_pembimbing); ?>" class="btn btn-sm btn-outline-info" target="_blank"><i class="fas fa-file-pdf me-1"></i>Proposal</a>
                                    <a href="<?= base_url('uploads/'.$mhs->file_blanko_bimbingan); ?>" class="btn btn-sm btn-outline-info" target="_blank"><i class="fas fa-file-pdf me-1"></i>Blanko</a>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($mhs->catatan_dokumen) && $mhs->catatan_dokumen && $mhs->status_pengantar_penelitian == 'ditolak'): ?>
                            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-50 text-danger py-2 mb-3" style="font-size:0.85rem;">
                                <strong><i class="fas fa-exclamation-triangle me-1"></i>Pengajuan Dikembalikan:</strong><br>
                                <?= nl2br($mhs->catatan_dokumen); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(!isset($mhs->status_pengantar_penelitian) || in_array($mhs->status_pengantar_penelitian, ['belum_mengajukan', 'ditolak'])): ?>
                        <form action="<?= base_url('mahasiswa/bimbingan/upload_proposal_ttd'); ?>" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label form-label-dark" style="font-size:0.85rem;">1. Upload Proposal (Sudah Ditandatangani Pembimbing)</label>
                                <input type="file" name="file_proposal_ttd" class="form-control form-control-dark form-control-sm" accept=".pdf" required>
                                <small class="text-muted d-block mt-1" style="font-size:0.75rem;">PDF proposal yang sudah ditandatangani kedua pembimbing.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label form-label-dark" style="font-size:0.85rem;">2. Upload Blanko Bimbingan (Diketahui Kaprodi)</label>
                                <input type="file" name="file_blanko_bimbingan" class="form-control form-control-dark form-control-sm" accept=".pdf" required>
                                <small class="text-muted d-block mt-1" style="font-size:0.75rem;">PDF blanko bimbingan yang sudah ditandatangan pembimbing dan kaprodi.</small>
                            </div>
                            <button class="btn btn-success btn-sm w-100" type="submit"><i class="fas fa-paper-plane me-1"></i>Ajukan Surat Pengantar Penelitian</button>
                        </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-muted" style="font-size:0.8rem;">
                            <i class="fas fa-info-circle me-1"></i>Lakukan bimbingan proposal dengan kedua pembimbing. Setelah proposal dikoreksi dan disetujui, pembimbing akan memberikan tanda tangan digital (ACC).
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: History Bimbingan Timeline -->
        <div class="col-lg-8">
            <div class="card-glass">
                <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                    <span class="fs-6 fw-bold"><i class="fas fa-history text-accent me-2"></i>Histori & Evaluasi Bimbingan</span>
                    <span class="badge bg-dark border border-secondary text-white"><?= count($bimbingan_list); ?> Catatan</span>
                </div>
                <div class="card-body p-4">
                    <?php if(empty($bimbingan_list)): ?>
                        <div class="empty-state">
                            <i class="fas fa-folder-open text-muted mb-3" style="font-size:3rem; opacity:0.3;"></i>
                            <h6>Belum ada riwayat bimbingan.</h6>
                            <p class="text-muted" style="font-size:0.85rem;">Input progres dan ajukan revisi Anda pada form di sebelah kiri.</p>
                        </div>
                    <?php else: ?>
                        <div class="timeline-container">
                            <?php 
                                $total_data = count($bimbingan_list);
                                foreach($bimbingan_list as $index => $b): 
                                    $version = $total_data - $index;
                            ?>
                                <div class="timeline-item mb-5 position-relative ps-4" style="border-left: 2px solid rgba(99, 102, 241, 0.2);">
                                    <!-- Marker -->
                                    <?php
                                        $marker_class = 'bg-secondary';
                                        if($b->status == 'divalidasi') $marker_class = 'bg-success';
                                        if($b->status == 'revisi') $marker_class = 'bg-warning text-dark';
                                    ?>
                                    <div class="position-absolute rounded-circle <?= $marker_class; ?> d-flex align-items-center justify-content-center" style="width:24px; height:24px; left:-13px; top:0;">
                                        <?php if($b->status == 'divalidasi'): ?>
                                            <i class="fas fa-check" style="font-size:0.6rem;"></i>
                                        <?php elseif($b->status == 'revisi'): ?>
                                            <i class="fas fa-pencil-alt" style="font-size:0.6rem;"></i>
                                        <?php else: ?>
                                            <i class="fas fa-clock" style="font-size:0.6rem;"></i>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Content -->
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-0 text-dark">
                                                <span class="badge bg-accent me-2" style="font-size: 0.65rem;">v<?= $version; ?></span>
                                                <?= $b->bab; ?>
                                            </h6>
                                            <small class="text-accent"><?= tgl_indo($b->created_at); ?></small>
                                        </div>
                                        <div>
                                            <span class="badge bg-dark border border-secondary text-light"><i class="fas fa-<?= $b->tipe == 'online' ? 'globe' : 'users'; ?> me-1"></i><?= $b->tipe == 'online' ? 'Online' : 'Tatap Muka'; ?></span>
                                            <?= status_badge($b->status); ?>
                                        </div>
                                    </div>

                                    <!-- Deskripsi Mhs -->
                                    <div class="bg-light bg-opacity-50 p-3 rounded mb-3 border border-secondary text-dark" style="font-size:0.9rem;">
                                        <div class="mb-1 text-dark fw-bold"><i class="fas fa-user-graduate me-2"></i><strong>Laporan / Catatan Mahasiswa:</strong></div>
                                        <?= nl2br($b->catatan_mahasiswa); ?>
                                        
                                        <?php if($b->file_revisi): ?>
                                            <div class="mt-3">
                                                <a href="<?= base_url('uploads/'.$b->file_revisi); ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill py-1 px-3">
                                                    <i class="fas fa-file-pdf me-1"></i>Lihat File Dokumen
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Feedback Dosen -->
                                    <?php if($b->catatan_dosen || $b->status != 'menunggu_validasi'): ?>
                                    <div class="bg-primary bg-opacity-10 p-3 rounded border border-primary border-opacity-25" style="border-left: 4px solid var(--bs-primary) !important;">
                                        <div class="mb-1 text-dark fw-bold"><i class="fas fa-chalkboard-teacher me-2"></i><strong>Feedback Dosen (<?= $b->dosen_nama; ?>):</strong></div>
                                        <div class="text-dark" style="font-size:0.9rem;">
                                            <?= $b->catatan_dosen ? nl2br($b->catatan_dosen) : '<i>Di-ACC tanpa catatan tambahan.</i>'; ?>
                                        </div>
                                        
                                        <!-- Next schedule jika ada -->
                                        <?php if($b->next_schedule): ?>
                                            <div class="mt-3 pt-2 border-top border-primary border-opacity-25 text-dark" style="font-size:0.8rem;">
                                                <i class="far fa-calendar-alt me-1 text-primary"></i><strong>Jadwal Bimbingan Selanjutnya:</strong> <?= tgl_indo($b->next_schedule); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
