<div class="page-header">
    <div>
        <h1 class="page-title">Data Mahasiswa</h1>
        <p class="page-subtitle">Kelola data mahasiswa, angkatan, dan status skripsi.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-glass" data-bs-toggle="modal" data-bs-target="#modalImport">
            <i class="fas fa-file-import me-2"></i>Import CSV
        </button>
        <a href="<?= base_url('admin/mahasiswa/create'); ?>" class="btn btn-accent">
            <i class="fas fa-plus me-2"></i>Tambah Mahasiswa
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
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Prodi / Angkatan</th>
                        <th>Dosen Pembimbing</th>
                        <th>Status Skripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($mahasiswa_list)): foreach($mahasiswa_list as $mhs): ?>
                        <tr>
                            <td><code><?= $mhs->nim; ?></code></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-placeholder" style="width:32px;height:32px;font-size:0.7rem;border-radius:8px;">
                                        <?= strtoupper(substr($mhs->nama, 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= $mhs->nama; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><i class="fas fa-envelope me-1"></i><?= $mhs->email; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?= $mhs->prodi; ?></div>
                                <div class="text-muted" style="font-size:0.75rem;">Angkt. <?= $mhs->angkatan; ?></div>
                            </td>
                            <td>
                                <?php if($mhs->dosbing1_nama): ?>
                                    <div style="font-size:0.8rem;"><span class="text-muted">1:</span> <?= $mhs->dosbing1_nama; ?></div>
                                    <?php if($mhs->dosbing2_nama): ?>
                                        <div style="font-size:0.8rem;"><span class="text-muted">2:</span> <?= $mhs->dosbing2_nama; ?></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted fst-italic" style="font-size:0.8rem;">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= status_skripsi_badge($mhs->status_skripsi); ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?= base_url('admin/mahasiswa/edit/'.$mhs->id); ?>" class="btn btn-glass btn-sm" data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit text-info"></i>
                                    </a>
                                    <a href="<?= base_url('admin/mahasiswa/delete/'.$mhs->id); ?>" class="btn btn-glass btn-sm btn-delete" data-bs-toggle="tooltip" title="Hapus">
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
        <div class="modal-content modal-content-dark">
            <div class="modal-header">
                <h5 class="modal-title text-light"><i class="fas fa-file-import me-2"></i>Import Data Mahasiswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/mahasiswa/import'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <p class="text-muted small mb-4">Pastikan file CSV Anda memiliki kolom sesuai urutan: <br> <b>NIM, Nama, Email, Prodi, Fakultas, Angkatan, Semester, No HP, Alamat, Password</b></p>
                    <div class="mb-3">
                        <label class="form-label text-light">Pilih File CSV</label>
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
