<div class="page-header">
    <div>
        <h1 class="page-title">Penasehat Akademik (PA)</h1>
        <p class="page-subtitle">Koreksi dan berikan masukan untuk 3 pilihan judul mahasiswa bimbingan PA Anda.</p>
    </div>
</div>

<div class="card-glass">
    <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
        <ul class="nav nav-pills custom-pills" id="pengajuanDosenTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active btn btn-glass rounded-pill px-4 me-2 bg-warning bg-opacity-10 text-warning border-warning" id="pa-pending-tab" data-bs-toggle="tab" data-bs-target="#pa-pending" type="button" role="tab">
                    <i class="fas fa-clock me-2"></i>Antrean Koreksi PA
                    <?php if(count($pending_pa) > 0): ?>
                        <span class="badge bg-warning text-dark ms-2 rounded-circle"><?= count($pending_pa); ?></span>
                    <?php endif; ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link btn btn-glass rounded-pill px-4 me-2" id="pa-all-tab" data-bs-toggle="tab" data-bs-target="#pa-all" type="button" role="tab">
                    <i class="fas fa-history me-2"></i>Semua Bimbingan PA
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
            <!-- Tab Antrean PA -->
            <div class="tab-pane fade show active" id="pa-pending" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-light table-hover table-glass align-middle datatable w-100">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Judul Utama (Pilihan 1)</th>
                                <th>Tanggal Distribusi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pending_pa as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-accent"><?= $p->mhs_nama; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">NIM: <?= $p->nim; ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold mb-1" style="max-width:350px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= $p->judul; ?>">
                                            <?= $p->judul; ?>
                                        </div>
                                        <div class="text-muted" style="font-size:0.75rem;"><span class="badge bg-glass-light">+2 Judul Lainnya dalam Batch</span></div>
                                    </td>
                                    <td><?= tgl_indo($p->updated_at); ?></td>
                                    <td>
                                        <a href="<?= base_url('dosen/pengajuan/detail/'.$p->id); ?>" class="btn btn-warning btn-sm text-dark fw-bold">
                                            <i class="fas fa-edit me-1"></i> Koreksi Judul
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Semua PA -->
            <div class="tab-pane fade" id="pa-all" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-light table-hover table-glass align-middle datatable w-100">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Judul Utama / Final</th>
                                <th>Status Koreksi</th>
                                <th>Status Prodi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_pa as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-accent"><?= $p->mhs_nama; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><?= $p->nim; ?></div>
                                    </td>
                                    <td>
                                        <div style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                            <?php 
                                            if($p->judul_final == 1) echo $p->judul;
                                            elseif($p->judul_final == 2) echo $p->judul2;
                                            elseif($p->judul_final == 3) echo $p->judul3;
                                            else echo $p->judul;
                                            ?>
                                        </div>
                                    </td>
                                    <td><?= status_badge($p->status_pa); ?></td>
                                    <td><?= status_badge($p->status_admin); ?></td>
                                    <td>
                                        <a href="<?= base_url('dosen/pengajuan/detail/'.$p->id); ?>" class="btn btn-glass btn-sm">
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
