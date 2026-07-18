<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Dashboard Analitik Program Studi</h1>
            <p class="page-subtitle">Analisis mendalam terhadap beban kerja dosen dan estimasi kelulusan mahasiswa.</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Prediksi Kelulusan -->
    <div class="col-lg-8 mb-4">
        <div class="card-glass">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-line text-accent me-2"></i> Prediksi & Progres Kelulusan</span>
                <span class="badge bg-dark border border-secondary"><?= count($prediksi); ?> Mahasiswa Aktif Skripsi</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover table-glass align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Durasi Skripsi</th>
                                <th>Progres</th>
                                <th>Estimasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($prediksi as $p): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= $p->nama; ?></div>
                                    <small class="text-muted"><?= $p->nim; ?></small>
                                </td>
                                <td>
                                    <div class="small"><?= $p->lama_berjalan; ?></div>
                                    <small class="text-muted" style="font-size: 0.7rem;">dari Tgl ACC Judul</small>
                                </td>
                                <td style="width: 30%">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress progress-sm flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-accent" style="width: <?= $p->progres_persen; ?>%"></div>
                                        </div>
                                        <small><?= $p->progres_persen; ?>%</small>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.7rem;"><?= str_replace('_', ' ', strtoupper($p->status_skripsi)); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $p->warna; ?> w-100"><?= $p->prediksi; ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Monitoring Beban Dosen -->
    <div class="col-lg-4 mb-4">
        <div class="card-glass">
            <div class="card-header border-bottom border-secondary">
                <i class="fas fa-users-cog text-warning me-2"></i> Monitoring Beban Dosen
            </div>
            <div class="card-body">
                <?php foreach($beban_dosen as $b): 
                    $percent = ($b->kuota_bimbingan > 0) ? ($b->jumlah_bimbingan / $b->kuota_bimbingan) * 100 : 0;
                    $color = 'bg-success';
                    if($percent > 70) $color = 'bg-warning';
                    if($percent >= 100) $color = 'bg-danger';
                ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-light fw-bold"><?= $b->nama; ?></small>
                            <small class="text-muted"><?= $b->jumlah_bimbingan; ?> / <?= $b->kuota_bimbingan; ?></small>
                        </div>
                        <div class="progress progress-sm" style="height: 8px;">
                            <div class="progress-bar <?= $color; ?>" style="width: <?= $percent; ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="card-footer border-secondary">
                <div class="d-flex gap-2 small text-muted justify-content-center">
                    <span><i class="fas fa-circle text-success me-1"></i> Luang</span>
                    <span><i class="fas fa-circle text-warning me-1"></i> Hampir Penuh</span>
                    <span><i class="fas fa-circle text-danger me-1"></i> Overload</span>
                </div>
            </div>
        </div>

        <div class="card-glass mt-4">
            <div class="card-header border-bottom border-secondary">
                <i class="fas fa-pie-chart text-info me-2"></i> Distribusi Status
            </div>
            <div class="card-body p-2">
                <ul class="list-group list-group-flush bg-transparent">
                    <?php foreach($status_dist as $s): ?>
                        <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between py-2 small">
                            <span><?= str_replace('_', ' ', ucfirst($s->status_skripsi)); ?></span>
                            <span class="badge bg-dark border border-secondary"><?= $s->jumlah; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
