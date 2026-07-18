<div class="page-header">
    <div>
        <h1 class="page-title">Riwayat Pengajuan Judul</h1>
        <p class="page-subtitle">Pantau status pengajuan judul skripsi Anda di sini.</p>
    </div>
    <div>
        <a href="<?= base_url('mahasiswa/pengajuan/create'); ?>" class="btn btn-accent">
            <i class="fas fa-plus me-2"></i>Ajukan Judul Baru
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
            <table class="table table-dark-custom datatable w-100">
                <thead>
                    <tr>
                        <th>Pengajuan Ke-</th>
                        <th>Topik / Judul Final</th>
                        <th>Penasehat Akademik</th>
                        <th>Status Proses</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pengajuan_list as $p): ?>
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-circle px-2 py-1 fs-6"><?= $p->pengajuan_ke; ?></span>
                            </td>
                            <td>
                                <div class="fw-bold mb-1" style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= $p->judul; ?>">
                                    <?php if($p->judul_final == 1): ?>
                                        <span class="badge bg-success me-1">ACC</span> <?= character_limiter($p->judul, 40); ?>
                                    <?php elseif($p->judul_final == 2): ?>
                                        <span class="badge bg-success me-1">ACC</span> <?= character_limiter($p->judul2, 40); ?>
                                    <?php elseif($p->judul_final == 3): ?>
                                        <span class="badge bg-success me-1">ACC</span> <?= character_limiter($p->judul3, 40); ?>
                                    <?php else: ?>
                                        <?= character_limiter($p->judul, 40); ?> <span class="badge bg-glass-light ms-1" style="font-size:0.6rem;">(+2 Judul Lain)</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted" style="font-size:0.75rem;"><i class="far fa-clock me-1"></i><?= tgl_indo($p->created_at); ?></div>
                            </td>
                            <td>
                                <div style="font-size:0.85rem;">
                                    <?= $p->pa_nama ?: 'Belum ada PA'; ?>
                                </div>
                            </td>
                            <td>
                                <!-- Status Combined -->
                                <?= status_badge($p->status_final); ?>
                                <small class="d-block text-muted mt-1" style="font-size:0.65rem;">
                                    PA: <?= ucfirst($p->status_pa); ?> | Prodi: <?= ($p->status_admin == 'menunggu' ? 'Menunggu Distribusi' : ($p->status_admin == 'distribusi' ? 'Sudah Distribusi' : ucfirst($p->status_admin))); ?>
                                </small>
                            </td>
                            <td>
                                <a href="<?= base_url('mahasiswa/pengajuan/detail/'.$p->id); ?>" class="btn btn-glass btn-sm">
                                    <i class="fas fa-eye me-1"></i> Detail & Hasil
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
