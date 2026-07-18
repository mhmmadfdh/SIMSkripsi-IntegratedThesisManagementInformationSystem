<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Proposal & Syarat Skripsi</h1>
            <p class="page-subtitle">Upload dokumen proposal Anda dan lengkapi checklist persyaratan untuk verifikasi admin.</p>
        </div>
    </div>
</div>

<?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-glass">
        <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-glass">
        <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Proposal Upload Section -->
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span><i class="fas fa-file-pdf text-accent me-2"></i> Upload Proposal Skripsi</span>
                <?php if($proposal && $proposal->status == 'disetujui'): ?>
                    <span class="badge bg-success">Disetujui</span>
                <?php elseif($proposal && $proposal->status == 'diajukan'): ?>
                    <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if(!$pengajuan): ?>
                    <div class="alert alert-warning alert-glass mb-0">
                        <i class="fas fa-lock me-2"></i> Anda harus memiliki **Judul Skripsi yang disetujui** terlebih dahulu sebelum dapat mengupload Proposal.
                    </div>
                <?php else: ?>
                    <form action="<?= base_url('mahasiswa/proposal/upload'); ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="pengajuan_id" value="<?= $pengajuan->id; ?>">
                        <div class="mb-3">
                            <label class="form-label form-label-dark">Judul Disetujui</label>
                            <input type="text" name="judul" class="form-control form-control-dark font-monospace text-success border-success" value="<?= $pengajuan->judul; ?>" readonly>
                        </div>
                        
                        <?php if($proposal && $proposal->file_proposal): ?>
                            <div class="mb-3 p-3 border border-secondary rounded">
                                <label class="form-label text-muted d-block mb-1">File Tersimpan:</label>
                                <a href="<?= base_url('uploads/'.$proposal->file_proposal); ?>" target="_blank" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye me-1"></i> Lihat Dokumen Saat Ini
                                </a>
                                <small class="text-muted ms-2">(Diperbarui: <?= date('d M Y', strtotime($proposal->tanggal_upload)); ?>)</small>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label form-label-dark"><?= ($proposal && $proposal->file_proposal) ? 'Update' : 'Upload'; ?> File Proposal (PDF/DOC) <span class="text-danger">*</span></label>
                            <input type="file" name="file_proposal" class="form-control form-control-dark" accept=".pdf,.doc,.docx" <?= ($proposal && $proposal->file_proposal) ? '' : 'required'; ?>>
                            <small class="text-muted">Maksimal 5MB.</small>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-accent"><i class="fas fa-upload me-1"></i> Simpan Proposal</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Checklist Requirements Section -->
    <div class="col-lg-4">
        <div class="card-glass">
            <div class="card-header border-bottom border-secondary">
                <i class="fas fa-list-check text-warning me-2"></i> Checklist Administrasi
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush bg-transparent">
                    <?php 
                    $completed = 0;
                    foreach($checklist as $chk): 
                        if($chk->is_completed) $completed++;
                    ?>
                        <div class="list-group-item bg-transparent text-light border-secondary p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="fw-bold"><i class="fas <?= $chk->is_completed ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2"></i> <?= $chk->item; ?></div>
                                </div>
                                <?php if($chk->is_completed): ?>
                                    <span class="badge bg-success">Tervalidasi</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Pending</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if(!$chk->is_completed): ?>
                                <?php if($chk->file_bukti): ?>
                                    <div class="mb-2">
                                        <small class="text-info"><i class="fas fa-file me-1"></i> File terupload, menunggu validasi admin.</small>
                                        <div class="mt-1">
                                            <a href="<?= base_url('uploads/'.$chk->file_bukti); ?>" target="_blank" class="badge bg-primary text-decoration-none">Lihat Bukti</a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <form action="<?= base_url('mahasiswa/proposal/upload_bukti_syarat'); ?>" method="post" enctype="multipart/form-data" class="mt-2 text-end">
                                        <input type="hidden" name="checklist_id" value="<?= $chk->id; ?>">
                                        <div class="input-group input-group-sm">
                                            <input type="file" name="file_bukti" class="form-control form-control-dark" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <button class="btn btn-outline-accent" type="submit">Upload Bukti</button>
                                        </div>
                                        <small class="text-muted text-start d-block mt-1">Upload PDF/Image</small>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php if($chk->keterangan): ?>
                                <div class="mt-2 p-2 bg-dark rounded border border-danger">
                                    <small class="text-danger"><i class="fas fa-info-circle me-1"></i> <b>Catatan Admin:</b> <?= $chk->keterangan; ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="card-footer border-secondary text-center">
                <?php $percent = (count($checklist) > 0) ? round(($completed / count($checklist)) * 100) : 0; ?>
                <span class="text-muted small">Progres Berkas: </span>
                <div class="progress progress-sm mt-1 mb-1">
                    <div class="progress-bar <?= $percent == 100 ? 'bg-success' : 'bg-warning'; ?>" style="width: <?= $percent; ?>%"></div>
                </div>
                <span class="fw-bold <?= $percent == 100 ? 'text-success' : 'text-warning'; ?>"><?= $percent; ?>% Lengkap</span>
            </div>
        </div>
    </div>
</div>
