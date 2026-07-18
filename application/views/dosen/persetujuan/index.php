<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Persetujuan Dekan</h1>
        <p class="page-subtitle">ACC digital untuk Surat Pengantar, Draft A4 Munaqosyah, dan Skripsi Cetak.</p>
    </div>
</div>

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

<!-- Tabs Navigation -->
<ul class="nav nav-pills mb-4 gap-2 flex-wrap" id="dekanTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active btn-glass px-4 py-2" id="tab-pengantar" data-bs-toggle="pill" data-bs-target="#pengantar" type="button" role="tab">
            <i class="fas fa-envelope-open-text me-2"></i>Surat Pengantar
            <?php $pending_surat = 0; foreach($mhs_list as $m) if($m->status_pengantar_penelitian == 'menunggu_dekan') $pending_surat++; ?>
            <?php if($pending_surat > 0): ?><span class="badge bg-danger ms-1"><?= $pending_surat; ?></span><?php endif; ?>
        </button>
    </li>
</ul>

<div class="tab-content" id="dekanTabsContent">

    <!-- TAB 1: Surat Pengantar Penelitian -->
    <div class="tab-pane fade show active" id="pengantar" role="tabpanel">
        <div class="card-glass">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-light table-hover table-glass align-middle datatable w-100">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Dokumen Pengajuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($mhs_list)): foreach($mhs_list as $m): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= $m->nama; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><?= $m->nim; ?></div>
                                        <div class="text-muted mt-1" style="font-size:0.75rem;">
                                            <i class="fas fa-chalkboard-teacher me-1"></i><?= $m->dosbing1_nama; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <?php if($m->file_proposal_ttd_pembimbing): ?>
                                                <a href="<?= base_url('uploads/'.$m->file_proposal_ttd_pembimbing); ?>" target="_blank" class="badge bg-info text-decoration-none text-start">
                                                    <i class="fas fa-file-pdf me-1"></i> Proposal TTD
                                                </a>
                                            <?php endif; ?>
                                            <?php if($m->file_blanko_bimbingan): ?>
                                                <a href="<?= base_url('uploads/'.$m->file_blanko_bimbingan); ?>" target="_blank" class="badge bg-info text-decoration-none text-start">
                                                    <i class="fas fa-file-pdf me-1"></i> Blanko Bimbingan
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($m->status_pengantar_penelitian == 'menunggu_dekan'): ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Menunggu ACC</span>
                                        <?php elseif(in_array($m->status_pengantar_penelitian, ['menunggu_penerbitan', 'selesai'])): ?>
                                            <span class="badge bg-success"><i class="fas fa-check-double me-1"></i>Telah Anda ACC</span>
                                            <div class="text-accent mt-1" style="font-size:0.75rem;">Pada: <?= date('d/m/Y H:i', strtotime($m->acc_dekan_at)); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($m->status_pengantar_penelitian == 'menunggu_dekan'): ?>
                                            <div class="d-flex gap-2">
                                                <a href="<?= base_url('dosen/persetujuan/acc_surat/'.$m->id); ?>" class="btn btn-success btn-sm" onclick="return confirm('Berikan ACC digital untuk surat pengantar ini?')">
                                                    <i class="fas fa-check-circle me-1"></i>ACC
                                                </a>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="document.getElementById('formTolakSurat<?= $m->id; ?>').classList.toggle('d-none')">
                                                    <i class="fas fa-times-circle me-1"></i>Tolak
                                                </button>
                                            </div>
                                            <form id="formTolakSurat<?= $m->id; ?>" action="<?= base_url('dosen/persetujuan/tolak_surat/'.$m->id); ?>" method="post" class="mt-2 p-2 border border-danger border-opacity-50 rounded bg-danger bg-opacity-10 d-none">
                                                <textarea name="catatan" class="form-control form-control-sm bg-dark border-secondary text-white mb-2" rows="2" placeholder="Alasan penolakan..." required></textarea>
                                                <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Yakin tolak?')">Kirim Catatan</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small"><i class="fas fa-lock me-1"></i>Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
