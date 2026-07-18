<div class="page-header">
    <div>
        <a href="<?= base_url('dosen/bimbingan'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Histori Bimbingan Mahasiswa</h1>
        <p class="page-subtitle">Berikan feedback, revisi, dan jadwalkan pertemuan selanjutnya.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Profil Card -->
    <div class="col-lg-4">
        <div class="card-glass position-sticky" style="top:2rem;">
            <div class="card-body text-center p-4">
                <div class="avatar-placeholder-lg mx-auto mb-3" style="width:80px;height:80px;border-radius:20px;font-size:2rem;">
                    <?= strtoupper(substr($mhs->nama, 0, 1)); ?>
                </div>
                <h5 class="fw-bold mb-1 text-dark"><?= $mhs->nama; ?></h5>
                <p class="text-muted mb-3"><?= $mhs->nim; ?></p>
                
                <span class="badge bg-glass border border-secondary px-3 py-2 d-block mb-4">
                    Progres: 
                    <?php 
                        $text_color = 'text-success';
                        if(strpos($status_progres, 'Peringatan') !== false) $text_color = 'text-warning';
                        if(strpos($status_progres, 'Terlambat') !== false) $text_color = 'text-danger';
                    ?>
                    <span class="<?= $text_color; ?>"><?= $status_progres; ?></span>
                </span>

                <div class="text-start mb-4">
                    <label class="text-muted text-uppercase d-block mb-1" style="font-size:0.65rem;letter-spacing:1px;">Judul Skripsi</label>
                    <div class="fw-medium text-dark" style="font-size:0.85rem;line-height:1.5;">
                        <?= $judul_aktif->judul; ?>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center bg-glass-light p-2 rounded border border-secondary border-opacity-25 mb-4">
                    <span class="text-muted" style="font-size:0.8rem;">Kontak:</span>
                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $mhs->no_hp)); ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-1">
                        <i class="fab fa-whatsapp me-1"></i> WhatsApp
                    </a>
                </div>

                <!-- Action ACC -->
                <div class="border-top border-secondary border-opacity-25 pt-4">
                    <h6 class="text-dark small mb-3 text-start fw-bold"><i class="fas fa-check-circle me-2 text-success"></i>Persetujuan Tahapan</h6>
                    <div class="d-grid gap-2">
                        <?php 
                            $dosen_id = $this->session->userdata('dosen_id');
                            $is_dosbing1 = ($mhs->dosen_pembimbing1_id == $dosen_id);
                            $is_dosbing2 = ($mhs->dosen_pembimbing2_id == $dosen_id);
                            $my_acc_done = ($is_dosbing1 && $mhs->acc_proposal_dosbing1_at) || ($is_dosbing2 && $mhs->acc_proposal_dosbing2_at);
                        ?>
                        
                        <!-- Status ACC Proposal dari kedua Pembimbing -->
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:0.8rem;">
                                <span class="text-muted">Pembimbing 1:</span>
                                <?= $mhs->acc_proposal_dosbing1_at 
                                    ? '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Signed ' . date('d/m', strtotime($mhs->acc_proposal_dosbing1_at)) . '</span>' 
                                    : '<span class="badge bg-secondary">Menunggu</span>'; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="font-size:0.8rem;">
                                <span class="text-muted">Pembimbing 2:</span>
                                <?= $mhs->acc_proposal_dosbing2_at 
                                    ? '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Signed ' . date('d/m', strtotime($mhs->acc_proposal_dosbing2_at)) . '</span>' 
                                    : '<span class="badge bg-secondary">Menunggu</span>'; ?>
                            </div>
                        </div>
                        
                        <?php if(!$my_acc_done): ?>
                            <a href="<?= base_url('dosen/bimbingan/acc_proposal/'.$mhs->id); ?>" class="btn btn-accent btn-sm w-100" onclick="return confirm('Berikan tanda tangan digital (ACC Proposal)? Artinya proposal mahasiswa ini telah Anda koreksi dan disetujui.')">
                                <i class="fas fa-file-signature me-1"></i>Tanda Tangani Proposal
                            </a>
                        <?php else: ?>
                            <div class="badge bg-success bg-opacity-10 text-success p-2 small border border-success border-opacity-25 w-100">
                                <i class="fas fa-check me-1"></i>Anda sudah menandatangani proposal
                            </div>
                        <?php endif; ?>
                        
                        <?php if($mhs->acc_proposal_dosbing1_at && $mhs->acc_proposal_dosbing2_at): ?>
                            <div class="alert alert-success py-1 px-2 mt-2 mb-0" style="font-size:0.75rem;">
                                <i class="fas fa-check-double me-1"></i>Kedua pembimbing telah menandatangani. Mahasiswa bisa mengumpulkan proposal ke Prodi.
                            </div>
                        <?php endif; ?>

                        <?php if(empty($mhs->acc_skripsi_at)): ?>
                            <a href="<?= base_url('dosen/bimbingan/acc_skripsi/'.$mhs->id); ?>" class="btn btn-outline-success btn-sm" onclick="return confirm('Berikan ACC Ujian Skripsi (Munaqosya)?')">
                                <i class="fas fa-graduation-cap me-1"></i>ACC Ujian Skripsi
                            </a>
                        <?php else: ?>
                            <div class="badge bg-success bg-opacity-10 text-success p-2 small border border-success border-opacity-25">
                                <i class="fas fa-check-double me-1"></i>Skripsi di-ACC: <?= date('d/m/y', strtotime($mhs->acc_skripsi_at)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline & Evaluasi -->
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span class="fs-6 fw-bold text-dark"><i class="fas fa-list-ul text-accent me-2"></i>Daftar Laporan Bimbingan</span>
            </div>
            <div class="card-body p-4">
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-4">
                        <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if(empty($bimbingan_list)): ?>
                    <div class="empty-state">
                        <i class="fas fa-comments text-muted mb-3" style="font-size:3rem; opacity:0.3;"></i>
                        <h6>Belum ada riwayat bimbingan.</h6>
                    </div>
                <?php else: ?>
                    <div class="accordion custom-accordion" id="accordionBimbingan">
                        <?php foreach($bimbingan_list as $key => $b): ?>
                            <div class="accordion-item bg-transparent border-secondary mb-3 rounded" style="border: 1px solid rgba(0,0,0,0.1);">
                                <h2 class="accordion-header" id="heading<?= $b->id; ?>">
                                    <button class="accordion-button <?= $key !== 0 ? 'collapsed' : ''; ?> bg-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $b->id; ?>" style="color: #1e293b !important;">
                                        <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                            <div>
                                                <div class="fw-bold fs-6 mb-1 text-dark" style="color: #1e293b !important;"><?= $b->bab; ?></div>
                                                <div class="text-muted" style="font-size:0.75rem;"><i class="far fa-calendar-alt me-1 text-accent"></i><?= tgl_indo($b->created_at); ?></div>
                                            </div>
                                            <div>
                                                <?= status_badge($b->status); ?>
                                            </div>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse<?= $b->id; ?>" class="accordion-collapse collapse <?= $key === 0 ? 'show' : ''; ?>" data-bs-parent="#accordionBimbingan">
                                    <div class="accordion-body text-dark border-top border-secondary">
                                        <!-- Catatan Mahasiswa -->
                                        <div class="mb-4">
                                            <div class="badge bg-secondary mb-2">Laporan Mahasiswa (<?= $b->tipe == 'online' ? 'Online' : 'Offline'; ?>)</div>
                                            <div class="bg-light p-3 rounded text-dark" style="font-size:0.9rem; border: 1px solid rgba(0,0,0,0.05);">
                                                <?= nl2br($b->catatan_mahasiswa); ?>
                                                <?php if($b->file_revisi): ?>
                                                    <div class="mt-3">
                                                        <a href="<?= base_url('uploads/'.$b->file_revisi); ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill py-1 px-3">
                                                            <i class="fas fa-file-pdf me-1"></i>Buka File Lampiran Draft/Revisi
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <!-- Form Validasi / Display Output -->
                                        <div class="rounded border p-3 <?= $b->status == 'menunggu_validasi' ? 'border-primary bg-primary bg-opacity-10' : 'border-secondary bg-light' ?>">
                                            <h6 class="text-<?= $b->status == 'menunggu_validasi' ? 'primary' : 'accent' ?> mb-3 fw-bold">
                                                <i class="fas fa-edit me-2"></i>Evaluasi & Feedback Anda
                                            </h6>
                                            
                                            <?php if($b->status == 'menunggu_validasi'): ?>
                                                <form action="<?= base_url('dosen/bimbingan/validasi/'.$b->id); ?>" method="post">
                                                    <div class="mb-3">
                                                        <label class="form-label text-dark" style="font-size:0.8rem; font-weight:600;">Keputusan Bimbingan <span class="text-danger">*</span></label>
                                                        <select name="status" class="form-select bg-white text-dark border-secondary form-select-sm" required>
                                                            <option value="">-- Pilih --</option>
                                                            <option value="divalidasi">ACC / Lanjutkan Bab Berikutnya</option>
                                                            <option value="revisi">Revisi (Masih perlu perbaikan)</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-dark" style="font-size:0.8rem; font-weight:600;">Catatan Revisi / Arahan <span class="text-danger">*</span></label>
                                                        <textarea name="catatan_dosen" class="form-control bg-white text-dark border-secondary" rows="3" placeholder="Tulis masukan perbaikan secara detail..." required></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-dark" style="font-size:0.8rem; font-weight:600;">Jadwalkan Bimbingan Selanjutnya (Opsional)</label>
                                                        <input type="date" name="next_schedule" class="form-control bg-white text-dark border-secondary form-control-sm">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Kirim Evaluasi <i class="fas fa-paper-plane ms-1"></i></button>
                                                </form>
                                            <?php else: ?>
                                                <div class="bg-white p-3 rounded border border-secondary border-opacity-50 text-dark" style="font-size:0.9rem;">
                                                    <div><?= nl2br($b->catatan_dosen); ?></div>
                                                    <?php if($b->next_schedule): ?>
                                                        <div class="mt-3 pt-2 border-top border-secondary text-primary fw-bold" style="font-size:0.8rem;">
                                                            <i class="far fa-calendar-alt me-1"></i>Jadwal Selanjutnya: <?= tgl_indo($b->next_schedule); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <small class="text-muted d-block mt-2 fw-medium">Divalidasi pada: <?= tgl_indo($b->updated_at); ?></small>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.custom-accordion .accordion-button:not(.collapsed) {
    background-color: rgba(79, 70, 229, 0.1) !important;
    color: #4f46e5 !important;
    box-shadow: none;
}
.custom-accordion .accordion-button::after { filter: grayscale(1) invert(0); }
</style>
