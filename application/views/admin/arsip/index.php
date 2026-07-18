<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Arsip Skripsi Digital</h1>
            <p class="page-subtitle">Repositori digital karya ilmiah mahasiswa Prodi Sistem Informasi.</p>
        </div>
        <a href="<?= base_url('admin/arsip/create'); ?>" class="btn btn-accent">
            <i class="fas fa-plus me-1"></i> Tambah Arsip Baru
        </a>
    </div>
</div>

<?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-glass">
        <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="card-glass">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-dark table-hover table-glass align-middle datatable">
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Penulis</th>
                        <th style="width: 40%">Judul</th>
                        <th>Pembimbing</th>
                        <th>Dokumen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    
                    <?php foreach($arsip as $a): ?>
                    <tr>
                        <td class="fw-bold text-accent"><?= $a->tahun_lulus; ?></td>
                        <td>
                            <div class="fw-bold"><?= $a->nama; ?></div>
                            <small class="text-muted"><?= $a->nim; ?></small>
                        </td>
                        <td>
                            <div class="mb-1" title="<?= $a->judul; ?>"><?= $a->judul; ?></div>
                            <?php if($a->kata_kunci): ?>
                            <div>
                                <?php 
                                    $tags = explode(',', $a->kata_kunci);
                                    foreach($tags as $tag): 
                                ?>
                                    <span class="badge bg-dark border border-secondary text-muted rounded-pill px-2 me-1"><?= trim($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div>1: <small><?= $a->dosen_pembimbing1; ?></small></div>
                            <?php if($a->dosen_pembimbing2): ?>
                            <div>2: <small><?= $a->dosen_pembimbing2; ?></small></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($a->file_skripsi): ?>
                                <a href="<?= base_url('uploads/'.$a->file_skripsi); ?>" target="_blank" class="badge bg-primary rounded px-2 p-1 mb-1 d-block text-decoration-none">
                                    <i class="fas fa-file-pdf me-1"></i> Skripsi
                                </a>
                            <?php endif; ?>
                            <?php if($a->file_jurnal): ?>
                                <a href="<?= base_url('uploads/'.$a->file_jurnal); ?>" target="_blank" class="badge bg-success rounded px-2 p-1 d-block text-decoration-none">
                                    <i class="fas fa-newspaper me-1"></i> Jurnal
                                </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/arsip/hapus/'.$a->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus dokumen arsip ini? File PDF juga akan terhapus.')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
