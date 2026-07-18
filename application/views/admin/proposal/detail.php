<div class="page-header">
    <div>
        <a href="<?= base_url('admin/proposal'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Verifikasi Proposal Skripsi</h1>
        <p class="page-subtitle"><?= $proposal->nama; ?> (<?= $proposal->nim; ?>)</p>
    </div>
</div>

<?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-glass">
        <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Dokumen Proposal -->
    <div class="col-lg-5">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary">
                <i class="fas fa-file-pdf text-accent me-2"></i> File Proposal Utama
            </div>
            <div class="card-body">
                <h6 class="text-light fw-bold mb-3"><?= $proposal->judul; ?></h6>
                
                <?php if($proposal->file_proposal): ?>
                    <a href="<?= base_url('uploads/'.$proposal->file_proposal); ?>" target="_blank" class="btn btn-outline-info w-100 mb-3">
                        <i class="fas fa-download me-2"></i> Download / Lihat Proposal (PDF/DOC)
                    </a>
                <?php else: ?>
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="fas fa-exclamation-triangle me-1"></i> Mahasiswa belum mengupload file proposal.
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/proposal/final_decision'); ?>" method="post" class="mt-4 border-top border-secondary pt-3">
                    <input type="hidden" name="proposal_id" value="<?= $proposal->id; ?>">
                    
                    <h6 class="text-accent mb-3">Keputusan Akhir Verifikasi</h6>
                    
                    <div class="mb-3">
                        <label class="form-label text-light">Status Approval</label>
                        <select name="status" class="form-select form-select-dark" required>
                            <option value="disetujui" <?= ($proposal->status == 'disetujui')?'selected':''; ?>>Disetujui (Lolos Verifikasi)</option>
                            <option value="direvisi" <?= ($proposal->status == 'direvisi')?'selected':''; ?>>Dikembalikan untuk Revisi Administrasi</option>
                            <option value="ditolak" <?= ($proposal->status == 'ditolak')?'selected':''; ?>>Ditolak</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light">Catatan (Opsional)</label>
                        <textarea name="catatan_admin" class="form-control form-control-dark" rows="3" placeholder="Sampaikan catatan jika ada dokumen yang kurang lengkap atau alasan revisi..."><?= $proposal->catatan_admin; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-accent w-100">
                        <i class="fas fa-save me-1"></i> Simpan Keputusan
                    </button>
                    <small class="text-muted d-block text-center mt-2">Keputusan ini akan memberitahu mahasiswa terkait.</small>
                </form>
            </div>
        </div>
    </div>

    <!-- Verifikasi Checklist -->
    <div class="col-lg-7">
        <div class="card-glass">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span><i class="fas fa-tasks text-warning me-2"></i> Verifikasi Persyaratan Administrasi</span>
                <span class="badge bg-secondary"><?= count($checklist); ?> Syarat</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush bg-transparent">
                    <?php if(empty($checklist)): ?>
                        <div class="p-4 text-center text-muted">Mahasiswa belum membuka form checklist.</div>
                    <?php endif; ?>

                    <?php foreach($checklist as $chk): ?>
                        <div class="list-group-item bg-transparent text-light border-secondary p-3">
                            <form action="<?= base_url('admin/proposal/update_checklist'); ?>" method="post">
                                <input type="hidden" name="checklist_id" value="<?= $chk->id; ?>">
                                <input type="hidden" name="mahasiswa_id" value="<?= $proposal->mahasiswa_id; ?>">
                                <input type="hidden" name="proposal_id" value="<?= $proposal->id; ?>">
                                
                                <div class="row align-items-center">
                                    <div class="col-md-5">
                                        <div class="fw-bold fs-6"><i class="fas <?= $chk->is_completed ? 'fa-check text-success' : 'fa-clock text-warning'; ?> me-2"></i> <?= $chk->item; ?></div>
                                        <div class="mt-2">
                                            <?php if($chk->file_bukti): ?>
                                                <a href="<?= base_url('uploads/'.$chk->file_bukti); ?>" target="_blank" class="badge bg-primary text-decoration-none p-1 px-2"><i class="fas fa-file me-1"></i> Buka Bukti</a>
                                            <?php else: ?>
                                                <span class="badge border border-warning text-warning p-1 px-2"><i class="fas fa-times me-1"></i> Belum Upload</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 border-start border-secondary ps-3">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <select name="status" class="form-select form-select-sm form-select-dark w-50">
                                                <option value="0" <?= !$chk->is_completed ? 'selected' : ''; ?>>Pending / Revisi</option>
                                                <option value="1" <?= $chk->is_completed ? 'selected' : ''; ?>>VALID</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-success w-50">Update Status</button>
                                        </div>
                                        <input type="text" name="keterangan" class="form-control form-control-sm form-control-dark" placeholder="Catatan/Alasan jika tidak valid..." value="<?= $chk->keterangan; ?>">
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
