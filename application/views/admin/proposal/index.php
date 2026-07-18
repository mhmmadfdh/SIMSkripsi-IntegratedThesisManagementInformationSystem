<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Manajemen Berkas & Proposal</h1>
            <p class="page-subtitle">Pusat verifikasi dokumen persyaratan skripsi dan proposal penelitian mahasiswa.</p>
        </div>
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
            <table class="table table-light table-hover table-glass align-middle">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Judul Proposal</th>
                        <th>Tanggal Upload</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($proposals)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada proposal yang masuk</td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php foreach($proposals as $prop): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= $prop->nim; ?></span></td>
                        <td><?= $prop->nama; ?></td>
                        <td>
                            <div class="text-truncate" style="max-width: 300px;" title="<?= $prop->judul; ?>">
                                <?= $prop->judul; ?>
                            </div>
                        </td>
                        <td><?= date('d M Y', strtotime($prop->tanggal_upload)); ?></td>
                        <td>
                            <?php 
                                $badge = 'bg-secondary';
                                if($prop->status == 'diajukan') $badge = 'bg-warning text-dark';
                                if($prop->status == 'diverifikasi') $badge = 'bg-success';
                                if($prop->status == 'disetujui') $badge = 'bg-primary';
                                if($prop->status == 'ditolak') $badge = 'bg-danger';
                                if($prop->status == 'direvisi') $badge = 'bg-info text-dark';
                            ?>
                            <span class="badge <?= $badge; ?>"><?= strtoupper($prop->status); ?></span>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/proposal/verifikasi/'.$prop->id); ?>" class="btn btn-sm btn-outline-accent">
                                <i class="fas fa-search me-1"></i> Periksa
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
