<div class="page-header">
    <div>
        <h1 class="page-title">Data Dosen</h1>
        <p class="page-subtitle">Kelola data dosen, kuota bimbingan, dan riwayat akademik.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-glass" data-bs-toggle="modal" data-bs-target="#modalImport">
            <i class="fas fa-file-import me-2"></i>Import CSV
        </button>
        <a href="<?= base_url('admin/dosen/create'); ?>" class="btn btn-accent">
            <i class="fas fa-plus me-2"></i>Tambah Dosen
        </a>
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
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Jabatan Fungsional</th>
                        <th>Jabatan Struktural</th>
                        <th>Kuota Bimbingan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($dosen_list)): foreach($dosen_list as $ds): ?>
                        <tr>
                            <td><code><?= $ds->nidn; ?></code></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-placeholder" style="width:32px;height:32px;font-size:0.7rem;border-radius:8px;">
                                        <?= strtoupper(substr($ds->nama, 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            <?= $ds->nama; ?>
                                            <?php if($ds->is_kaprodi): ?>
                                                <span class="badge bg-danger ms-1" style="font-size:0.6rem;">Kaprodi</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted" style="font-size:0.75rem;"><i class="fas fa-envelope me-1"></i><?= $ds->email; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?= $ds->jabatan_fungsional ?: '-'; ?></div>
                                <div class="text-muted" style="font-size:0.75rem;"><?= $ds->pangkat ?: '-'; ?></div>
                            </td>
                            <td>
                                <?php 
                                    $jab_s = isset($ds->jabatan_struktural) ? $ds->jabatan_struktural : 'Dosen Biasa';
                                    $jab_colors = [
                                        'Rektor' => 'danger', 'Wakil Rektor' => 'danger',
                                        'Dekan' => 'warning', 'Wakil Dekan' => 'warning',
                                        'Ketua Jurusan' => 'info',
                                        'Ketua Program Studi' => 'primary',
                                        'Kepala Laboratorium' => 'success',
                                    ];
                                    $jab_color = isset($jab_colors[$jab_s]) ? $jab_colors[$jab_s] : 'secondary';
                                ?>
                                <span class="badge bg-<?= $jab_color; ?> bg-opacity-25 text-<?= $jab_color; ?> border border-<?= $jab_color; ?>"><?= $jab_s; ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary"><?= $ds->kuota_bimbingan; ?> Mahasiswa</span>
                                </div>
                            </td>
                            <td>
                                <?php if($ds->is_active): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?= base_url('admin/dosen/edit/'.$ds->id); ?>" class="btn btn-glass btn-sm" data-bs-toggle="tooltip" title="Edit Profil & Keahlian">
                                        <i class="fas fa-edit text-info"></i>
                                    </a>
                                    <a href="<?= base_url('admin/dosen/delete/'.$ds->id); ?>" class="btn btn-glass btn-sm btn-delete" data-bs-toggle="tooltip" title="Hapus">
                                        <i class="fas fa-trash text-danger"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-import me-2"></i>Import Data Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/dosen/import'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <p class="text-muted small mb-4">Pastikan file CSV Anda memiliki kolom sesuai urutan: <br> <b>NIDN, Nama, Email, Fakultas, Prodi, Jabatan, Golongan, No WA, Password</b></p>
                    <div class="mb-3">
                        <label class="form-label">Pilih File CSV</label>
                        <input type="file" name="file_csv" class="form-control form-control-dark" accept=".csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-glass" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
