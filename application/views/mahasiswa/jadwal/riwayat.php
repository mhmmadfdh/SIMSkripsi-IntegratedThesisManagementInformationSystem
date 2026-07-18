<div class="container-fluid p-0">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="page-title">Jadwal Temu Saya</h1>
            <p class="text-muted">Pantau daftar janji temu yang telah Anda pesan dengan dosen.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="<?= base_url('mahasiswa/jadwal'); ?>" class="btn btn-accent shadow-sm">
                <i class="fas fa-plus me-2"></i> Pesan Jadwal Baru
            </a>
        </div>
    </div>

    <div class="row g-4">
        <?php if (empty($booking)): ?>
            <div class="col-12 text-center py-5">
                <div class="card-glass p-5">
                    <i class="fas fa-calendar-times fa-4x text-muted mb-3 opacity-25"></i>
                    <h4>Belum Ada Riwayat Janji Temu</h4>
                    <p class="text-muted">Anda belum melakukan pemesanan jadwal pertemuan dengan dosen manapun.</p>
                    <a href="<?= base_url('mahasiswa/jadwal'); ?>" class="btn btn-outline-accent mt-3 px-4">Cari Jadwal Dosen Sekarang</a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($booking as $b): ?>
                <?php 
                $is_past = (strtotime($b->tanggal) < strtotime(date('Y-m-d')));
                $is_cancelled = ($b->status == 'batal');
                ?>
                <div class="col-lg-6">
                    <div class="card-glass p-4 h-100 position-relative animate__animated animate__fadeInUp">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3">
                                    <div class="avatar-placeholder-sm bg-gradient-accent"><?= substr($b->nama_dosen, 0, 1); ?></div>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold"><?= $b->nama_dosen; ?></h5>
                                    <small class="text-accent fw-medium">Dosen Pembimbing / Penguji</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <?php if ($b->status == 'booking' && !$is_past): ?>
                                    <span class="badge bg-soft-primary text-primary">Terjadwal</span>
                                <?php elseif ($b->status == 'batal'): ?>
                                    <span class="badge bg-soft-danger text-danger">Dibatalkan</span>
                                <?php else: ?>
                                    <span class="badge bg-soft-secondary text-secondary font-weight-normal">Selesai / Terlewat</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row g-3 bg-light rounded-3 p-3 mb-3 mx-0">
                            <div class="col-6">
                                <small class="text-muted d-block small mb-1"><i class="far fa-calendar-alt me-1"></i> Tanggal</small>
                                <span class="fw-bold"><?= date('d M Y', strtotime($b->tanggal)); ?></span>
                            </div>
                            <div class="col-6 border-start border-secondary opacity-75 ps-3">
                                <small class="text-muted d-block small mb-1"><i class="far fa-clock me-1"></i> Waktu</small>
                                <span class="fw-bold"><?= substr($b->jam_mulai, 0, 5); ?> - <?= substr($b->jam_selesai, 0, 5); ?></span>
                            </div>
                            <div class="col-12 mt-2 pt-2 border-top border-secondary opacity-75">
                                <small class="text-muted d-block small mb-1"><i class="fas fa-map-marker-alt me-1"></i> Lokasi</small>
                                <span class="fw-medium text-dark"><?= $b->lokasi; ?></span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Keperluan Pertemuan:</small>
                            <div class="p-3 bg-white rounded-3 small italic border-start border-3 border-accent">
                                "<?= $b->keperluan; ?>"
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted italic">Dipesan pada: <?= date('d/m/Y H:i', strtotime($b->created_at)); ?></small>
                            <?php if ($b->status == 'booking' && !$is_past): ?>
                                <a href="<?= base_url('mahasiswa/jadwal/batal/' . $b->id); ?>" 
                                   class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                   onclick="return confirm('Apakah Anda yakin ingin membatalkan janji temu ini?')">
                                    <i class="fas fa-times me-1"></i> Batalkan
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
