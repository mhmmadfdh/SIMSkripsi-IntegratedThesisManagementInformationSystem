<div class="page-header">
    <div>
        <h1 class="page-title">Monitoring Bimbingan</h1>
        <p class="page-subtitle">Pantau progres dan kelola sesi bimbingan mahasiswa Anda.</p>
    </div>
</div>

<div class="card-glass">
    <div class="card-body">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-4">
                <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-dark-custom datatable w-100">
                <thead>
                    <tr>
                        <th>NIM & Mahasiswa</th>
                        <th>Topik / Judul</th>
                        <th>Jumlah Sesi</th>
                        <th>Bimbingan Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($mhs_list as $m): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold text-accent"><?= $m->nama; ?></div>
                                <div class="text-muted mt-1" style="font-size:0.75rem;"><i class="fas fa-id-card me-1"></i><?= $m->nim; ?></div>
                            </td>
                            <td>
                                <div style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= $m->judul; ?>">
                                    <?= character_limiter($m->judul, 50); ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-circle px-2 py-1 fs-6"><?= $m->total_bimbingan; ?></span>
                            </td>
                            <td>
                                <?php if($m->bimbingan_terakhir): ?>
                                    <?= tgl_indo($m->bimbingan_terakhir); ?>
                                <?php else: ?>
                                    <span class="text-muted fst-italic" style="font-size:0.8rem;">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('dosen/bimbingan/detail_mhs/'.$m->mhs_id); ?>" class="btn btn-accent btn-sm">
                                    <i class="fas fa-eye me-1"></i> Lihat Histori & Validasi
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
