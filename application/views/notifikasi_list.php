<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 glass-panel">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1 fw-bold text-primary"><i class="fas fa-bell me-2"></i>Pemberitahuan Sistem</h4>
                        <p class="text-muted mb-0">Riwayat notifikasi dan pembaruan status tugas akhir Anda.</p>
                    </div>
                    <?php if($notifikasi_count > 0): ?>
                        <a href="<?= base_url('notification/mark_all_read') ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-check-double me-1"></i> Tandai Semua Dibaca
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <?php if(empty($semua_notifikasi)): ?>
                <div class="text-center py-5">
                    <img src="<?= base_url('assets/img/empty.svg') ?>" alt="No Data" class="img-fluid mb-3 opacity-50" style="max-height: 150px;">
                    <h5 class="text-muted">Belum ada pemberitahuan.</h5>
                </div>
            <?php else: ?>
                <div class="timeline-container">
                    <?php foreach($semua_notifikasi as $notif): 
                        // Tentukan icon dan warna berdasarkan tipe
                        $icon = 'fa-info-circle';
                        $color = 'primary';
                        if($notif->tipe == 'success') { $icon = 'fa-check-circle'; $color = 'success'; }
                        elseif($notif->tipe == 'warning') { $icon = 'fa-exclamation-triangle'; $color = 'warning'; }
                        elseif($notif->tipe == 'danger') { $icon = 'fa-times-circle'; $color = 'danger'; }
                    ?>
                        <div class="card shadow-sm mb-3 border-0 border-start border-4 border-<?= $color ?> <?= $notif->is_read ? 'bg-light opacity-75' : 'bg-white' ?>">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex">
                                    <!-- Avatar / Icon Section -->
                                    <div class="me-4 d-none d-sm-block">
                                        <div class="avatar bg-<?= $color ?> bg-opacity-10 text-<?= $color ?> rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas <?= $icon ?> fa-lg"></i>
                                        </div>
                                    </div>
                                    
                                    <!-- Content Section -->
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="mb-0 fw-bold <?= $notif->is_read ? 'text-secondary' : 'text-dark' ?>">
                                                <?= $notif->judul ?>
                                                <?php if(!$notif->is_read): ?>
                                                    <span class="badge bg-danger ms-2" style="font-size: 0.65em;">Baru</span>
                                                <?php endif; ?>
                                            </h6>
                                            <small class="text-muted"><i class="far fa-clock me-1"></i><?= date('d M Y, H:i', strtotime($notif->created_at)) ?></small>
                                        </div>
                                        <p class="mb-2 text-secondary" style="font-size: 0.95rem;">
                                            <?= $notif->pesan ?>
                                        </p>
                                        <?php if(!empty($notif->link)): ?>
                                            <a href="<?= base_url($notif->link) ?>" class="btn btn-sm btn-<?= $color ?> mt-2 px-3 rounded-pill">
                                                Lihat Detail <i class="fas fa-arrow-right ms-1" style="font-size: 0.8em;"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Animasi halus buat notifikasi baru */
.timeline-container .card {
    transition: all 0.2s ease-in-out;
}
.timeline-container .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
}
</style>
