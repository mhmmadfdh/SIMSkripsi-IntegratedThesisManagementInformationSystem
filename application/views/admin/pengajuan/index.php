<div class="page-header">
    <div>
        <h1 class="page-title">Pengajuan Judul Skripsi</h1>
        <p class="page-subtitle">Kelola dan validasi judul skripsi mahasiswa (Final Approval).</p>
    </div>
</div>

<div class="card-glass">
    <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
        <ul class="nav nav-pills custom-pills" id="pengajuanTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active btn btn-glass rounded-pill px-4 me-2 bg-warning bg-opacity-10 text-warning border-warning" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                    <i class="fas fa-clock me-2"></i>Antrean Pengajuan
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link btn btn-glass rounded-pill px-4" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                    <i class="fas fa-list me-2"></i>Semua Data
                </button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 mb-4">
                <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <div class="tab-content" id="pengajuanTabContent">
            <!-- Tab Antrean -->
            <div class="tab-pane fade show active" id="pending" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-light table-hover table-glass align-middle datatable w-100">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Pilihan Judul Utama</th>
                                <th>Penasehat Akademik (PA)</th>
                                <th>Status Alur</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_list as $p): 
                                if($p->status_final != 'menunggu') continue; ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-accent"><?= $p->mhs_nama; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">NIM: <?= $p->nim; ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold mb-1" style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= $p->judul; ?>">
                                            <?= $p->judul; ?>
                                        </div>
                                        <div class="text-muted" style="font-size:0.75rem;"><span class="badge bg-glass-light">+2 Judul Lainnya</span></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= $p->pa_nama ?: 'Belum set PA'; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">Status PA: <?= ucfirst($p->status_pa); ?></div>
                                    </td>
                                    <td>
                                        <?php if($p->status_admin == 'menunggu'): ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-share me-1"></i>Perlu Distribusi</span>
                                        <?php elseif($p->status_admin == 'distribusi' && $p->status_pa == 'proses'): ?>
                                            <span class="badge bg-info text-white"><i class="fas fa-spinner fa-spin me-1"></i>Proses PA</span>
                                        <?php elseif($p->status_pa == 'selesai'): ?>
                                            <span class="badge bg-success text-white"><i class="fas fa-check-double me-1"></i>Siap ACC</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <?php if($p->status_admin == 'menunggu'): ?>
                                                <a href="<?= base_url('admin/pengajuan/distribusi/'.$p->id); ?>" class="btn btn-warning btn-sm text-dark fw-bold">
                                                    <i class="fas fa-paper-plane me-1"></i>Distribusi ke PA
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('admin/pengajuan/detail/'.$p->id); ?>" class="btn btn-accent btn-sm">
                                                <i class="fas fa-search me-1"></i> Review
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Semua -->
            <div class="tab-pane fade" id="all" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-light table-hover table-glass align-middle datatable w-100">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Judul Final/Utama</th>
                                <th>Status PA</th>
                                <th>Keputusan Final</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_list as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-accent"><?= $p->mhs_nama; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><?= $p->nim; ?></div>
                                    </td>
                                    <td>
                                        <div style="max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                            <?php 
                                            if($p->judul_final == 1) echo character_limiter($p->judul, 40);
                                            elseif($p->judul_final == 2) echo character_limiter($p->judul2, 40);
                                            elseif($p->judul_final == 3) echo character_limiter($p->judul3, 40);
                                            else echo character_limiter($p->judul, 40);
                                            ?>
                                        </div>
                                    </td>
                                    <td><?= status_badge($p->status_pa); ?></td>
                                    <td><?= status_badge($p->status_final); ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/pengajuan/detail/'.$p->id); ?>" class="btn btn-glass btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.custom-pills .nav-link { transition: all 0.3s ease; color: var(--text-secondary); border: 1px solid transparent; }
.custom-pills .nav-link:hover:not(.active) { background: rgba(255,255,255,0.05); }
.custom-pills .nav-link.active {
    background: rgba(99, 102, 241, 0.15) !important;
    color: var(--accent-light) !important;
    border-color: var(--accent) !important;
    font-weight: 600;
}
</style>
