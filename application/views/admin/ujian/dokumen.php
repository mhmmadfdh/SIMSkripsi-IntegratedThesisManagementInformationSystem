<div class="page-header">
    <div>
        <h1 class="page-title">Layanan Dokumen Mahasiswa</h1>
        <p class="page-subtitle">Kelola penerbitan SK Pembimbing dan Surat Pengantar Penelitian.</p>
    </div>
</div>

<div class="card-glass">
    <div class="card-body">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 mb-4">
                <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-glass mb-4">
                <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-light table-hover table-glass align-middle datatable w-100">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Status Skripsi</th>
                        <th>SK Pembimbing</th>
                        <th>Surat Pengantar Penelitian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($mhs_list)): foreach($mhs_list as $m): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark"><?= $m->nama; ?></div>
                                <div class="text-muted" style="font-size:0.75rem;"><?= $m->nim; ?></div>
                            </td>
                            <td>
                                <div><?= status_skripsi_badge($m->status_skripsi); ?></div>
                                <?php if($m->acc_proposal_at && !$m->file_surat_penelitian): ?>
                                    <div class="mt-1"><span class="badge bg-warning text-dark small"><i class="fas fa-exclamation-triangle me-1"></i>Siap Pengantar Penelitian</span></div>
                                <?php elseif($m->acc_skripsi_at): ?>
                                    <div class="mt-1"><span class="badge bg-info text-dark small"><i class="fas fa-graduation-cap me-1"></i>Siap Ujian Skripsi</span></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($m->file_sk): ?>
                                    <a href="<?= base_url('uploads/'.$m->file_sk); ?>" target="_blank" class="badge bg-success text-decoration-none">
                                        <i class="fas fa-file-pdf me-1"></i> Tersedia
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Belum Terbit</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($m->file_surat_penelitian): ?>
                                    <a href="<?= base_url('uploads/'.$m->file_surat_penelitian); ?>" target="_blank" class="badge bg-success text-decoration-none">
                                        <i class="fas fa-file-pdf me-1"></i> Tersedia
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Belum Terbit</span>
                                    <?php if($m->acc_proposal_at): ?>
                                        <div class="text-accent small mt-1 animate-pulse"><i class="fas fa-clock me-1"></i>ACC Dosen: <?= date('d/m', strtotime($m->acc_proposal_at)); ?></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-glass btn-sm" data-bs-toggle="modal" data-bs-target="#modalPublish<?= $m->id; ?>">
                                    <i class="fas fa-upload me-1 text-accent"></i> Terbitkan/Update
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modals dipindahkan ke luar tabel agar tidak menyebabkan kedip-kedip -->
<?php if(!empty($mhs_list)): foreach($mhs_list as $m): ?>
<div class="modal fade" id="modalPublish<?= $m->id; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-dark bg-glass shadow-lg">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-dark">Layanan Dokumen: <?= $m->nama; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Review Dokumen Berkas Seminar (SK Pembimbing) -->
                <div class="mb-4">
                    <h6><i class="fas fa-file-pdf text-info me-2"></i>Review Berkas Seminar & BA (ACC Penyeminar)</h6>
                    <?php if(isset($m->file_proposal_final) && $m->file_proposal_final): ?>
                        <div class="d-flex align-items-center mb-2">
                            <a href="<?= base_url('uploads/'.$m->file_proposal_final); ?>" target="_blank" class="btn btn-sm btn-info text-white me-2">
                                <i class="fas fa-search me-1"></i> Lihat Dokumen
                            </a>
                            <span class="text-success small"><i class="fas fa-check-circle me-1"></i>Sudah Diunggah Mahasiswa</span>
                        </div>
                        
                        <!-- Form Tolak -->
                        <form action="<?= base_url('admin/ujian/tolak_berkas_seminar/'.$m->id_pendaftaran); ?>" method="post" class="mt-2 p-2 border border-danger border-opacity-50 rounded bg-danger bg-opacity-10">
                            <label class="form-label text-danger small fw-bold mb-1"><i class="fas fa-times-circle me-1"></i>Tolak & Kembalikan ke Mahasiswa</label>
                            <textarea name="catatan" class="form-control form-control-sm bg-dark border-secondary text-white mb-2" rows="2" placeholder="Tuliskan alasan penolakan/catatan revisi dokumen..." required></textarea>
                            <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Yakin ingin menolak dan menghapus file ini?')">Kirim Catatan & Kembalikan</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-secondary py-2 small mb-0"><i class="fas fa-info-circle me-1"></i>Mahasiswa belum mengunggah berkas pasca-seminar (atau dikembalikan).</div>
                    <?php endif; ?>
                </div>

                <hr class="border-secondary opacity-25">

                <!-- Form untuk SK -->
                <form action="<?= base_url('admin/ujian/terbitkan_sk_manual/'.$m->id); ?>" method="post" enctype="multipart/form-data" class="mb-4">
                    <h6><i class="fas fa-file-signature text-accent me-2"></i>Update SK Pembimbing</h6>
                    <div class="input-group input-group-sm">
                        <input type="file" name="file_sk" class="form-control bg-dark border-secondary text-white" accept=".pdf" required>
                        <button class="btn btn-accent" type="submit">Upload SK</button>
                    </div>
                </form>

                <hr class="border-secondary opacity-25">

                <!-- Review Dokumen Proposal & Pengantar Penelitian -->
                <div class="mb-4">
                    <h6><i class="fas fa-file-pdf text-info me-2"></i>Review Pengajuan Pengantar Penelitian</h6>
                    <?php if(isset($m->status_pengantar_penelitian) && $m->status_pengantar_penelitian != 'belum_mengajukan' && $m->status_pengantar_penelitian != 'ditolak'): ?>
                        
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <a href="<?= base_url('uploads/'.$m->file_proposal_ttd_pembimbing); ?>" target="_blank" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-search me-1"></i> Lihat Proposal TTD
                            </a>
                            <a href="<?= base_url('uploads/'.$m->file_blanko_bimbingan); ?>" target="_blank" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-search me-1"></i> Lihat Blanko
                            </a>
                        </div>
                        
                        <?php if($m->status_pengantar_penelitian == 'menunggu_prodi'): ?>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('admin/ujian/ajukan_pengantar_ke_dekan/'.$m->id); ?>" class="btn btn-success btn-sm w-50" onclick="return confirm('Apakah dokumen sudah lengkap dan benar? Ajukan ke Dekan untuk persetujuan digital?')">
                                    <i class="fas fa-check-circle me-1"></i>Dokumen Valid, Ajukan ke Dekan
                                </a>
                                <button type="button" class="btn btn-danger btn-sm w-50" onclick="document.getElementById('formTolak<?= $m->id; ?>').classList.toggle('d-none')">
                                    <i class="fas fa-times-circle me-1"></i>Tolak & Kembalikan
                                </button>
                            </div>
                            
                            <!-- Form Tolak -->
                            <form id="formTolak<?= $m->id; ?>" action="<?= base_url('admin/ujian/tolak_dokumen/'.$m->id); ?>" method="post" class="mt-2 p-2 border border-danger border-opacity-50 rounded bg-danger bg-opacity-10 d-none">
                                <label class="form-label text-danger small fw-bold mb-1">Catatan Penolakan</label>
                                <textarea name="catatan" class="form-control form-control-sm bg-dark border-secondary text-white mb-2" rows="2" placeholder="Tuliskan alasan penolakan/catatan revisi dokumen..." required></textarea>
                                <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Yakin ingin menolak dan menghapus file ini?')">Kirim Catatan & Kembalikan</button>
                            </form>
                        <?php elseif($m->status_pengantar_penelitian == 'menunggu_dekan'): ?>
                            <div class="alert alert-warning py-2 small mb-0"><i class="fas fa-spinner fa-spin me-1"></i> Menunggu persetujuan digital dari Dekan.</div>
                        <?php elseif(in_array($m->status_pengantar_penelitian, ['menunggu_penerbitan', 'selesai'])): ?>
                            <div class="alert alert-success py-2 small mb-0"><i class="fas fa-check-double me-1"></i> Telah disetujui Dekan (<?= date('d/m/Y', strtotime($m->acc_dekan_at)) ?>). Siap diterbitkan.</div>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <div class="alert alert-secondary py-2 small mb-0"><i class="fas fa-info-circle me-1"></i>Mahasiswa belum mengajukan syarat dokumen (atau dikembalikan).</div>
                    <?php endif; ?>
                </div>

                <hr class="border-secondary opacity-25">

                <!-- Form untuk Surat Pengantar -->
                <form action="<?= base_url('admin/ujian/terbitkan_pengantar/'.$m->id); ?>" method="post" enctype="multipart/form-data">
                    <h6><i class="fas fa-envelope-open-text text-success me-2"></i>Terbitkan Surat Pengantar Penelitian</h6>
                    <p class="text-muted" style="font-size:0.8rem;">Diterbitkan setelah pengajuan disetujui secara digital oleh Dekan.</p>
                    <div class="input-group input-group-sm">
                        <?php $can_publish = (isset($m->status_pengantar_penelitian) && in_array($m->status_pengantar_penelitian, ['menunggu_penerbitan', 'selesai'])); ?>
                        <input type="file" name="file_pengantar" class="form-control bg-dark border-secondary text-white" accept=".pdf" <?= !$can_publish ? 'disabled' : ''; ?> required>
                        <button class="btn btn-success" type="submit" <?= !$can_publish ? 'disabled' : ''; ?>>Upload Surat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; endif; ?>
