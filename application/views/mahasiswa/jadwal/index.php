<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">Cari Jadwal Dosen</h1>
            <p class="text-muted">Temukan waktu yang tepat untuk berkonsultasi dengan dosen pembimbing.</p>
        </div>
    </div>

    <!-- Filter/Search (Simple) -->
    <div class="card-glass p-3 mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="filterDosen" class="form-control border-0 bg-transparent" placeholder="Cari nama dosen atau lokasi...">
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="<?= base_url('mahasiswa/jadwal/riwayat'); ?>" class="btn btn-glass btn-sm">
                    <i class="fas fa-history me-2"></i> Jadwal Saya
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4" id="jadwalContainer">
        <?php if (empty($jadwal_tersedia)): ?>
            <div class="col-12 text-center py-5">
                <div class="card-glass p-5">
                    <i class="fas fa-calendar-day fa-4x text-muted mb-3 opacity-25"></i>
                    <h4>Belum Ada Jadwal Aktif</h4>
                    <p class="text-muted">Dosen belum mengunggah ketersediaan waktu untuk saat ini.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($jadwal_tersedia as $j): ?>
                <?php $is_full = ($j->terisi >= $j->kuota); ?>
                <div class="col-md-6 col-lg-4 jadwal-card" data-nama="<?= strtolower($j->nama_dosen); ?>" data-lokasi="<?= strtolower($j->lokasi); ?>">
                    <div class="card-glass h-100 overflow-hidden hover-up">
                        <div class="card-header border-bottom border-secondary bg-light py-3">
                            <h6 class="m-0 fw-bold"><?= $j->nama_dosen; ?></h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-soft-accent me-3">
                                    <i class="fas fa-calendar-day text-accent"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold"><?= date('d M Y', strtotime($j->tanggal)); ?></h5>
                                    <small class="text-muted"><?= substr($j->jam_mulai, 0, 5); ?> - <?= substr($j->jam_selesai, 0, 5); ?></small>
                                </div>
                            </div>
                            
                            <hr class="opacity-10 my-3">
                            
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Lokasi:</small>
                                <span class="fw-medium"><i class="fas fa-map-marker-alt text-danger me-1"></i> <?= $j->lokasi; ?></span>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Ketersediaan Slot:</small>
                                <div class="progress progress-sm mb-1">
                                    <div class="progress-bar <?= $is_full ? 'bg-secondary' : 'bg-gradient-accent'; ?>" style="width: <?= ($j->terisi / $j->kuota) * 100; ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span><?= $j->terisi; ?> Terisi</span>
                                    <span><?= $j->kuota; ?> Max</span>
                                </div>
                            </div>

                            <?php if ($j->catatan): ?>
                                <div class="alert alert-info bg-soft-info border-0 py-2 px-3 small italic mb-3">
                                    <i class="fas fa-info-circle me-1"></i> <?= $j->catatan; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Small list of registered students -->
                            <div class="mb-4">
                                <small class="text-muted d-block mb-2">Mahasiswa Terdaftar:</small>
                                <div class="avatar-group">
                                    <?php if (empty($j->pendaftar)): ?>
                                        <small class="text-muted italic">Belum ada pendaftar</small>
                                    <?php else: ?>
                                        <?php foreach (array_slice($j->pendaftar, 0, 4) as $p): ?>
                                            <div class="avatar-sm d-inline-block" title="<?= $p->nama; ?>">
                                                <div class="avatar-placeholder-xs"><?= substr($p->nama, 0, 1); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (count($j->pendaftar) > 4): ?>
                                            <small class="ms-1">+<?= count($j->pendaftar) - 4; ?></small>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button class="btn <?= $is_full ? 'btn-secondary disabled' : 'btn-accent'; ?> w-100 shadow-sm" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalBooking-<?= $j->id; ?>"
                                    <?= $is_full ? 'disabled' : ''; ?>>
                                <i class="fas fa-check-circle me-2"></i> <?= $is_full ? 'Kuota Penuh' : 'Pesan Jadwal'; ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal Booking -->
                <div class="modal fade" id="modalBooking-<?= $j->id; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="<?= base_url('mahasiswa/jadwal/booking'); ?>" method="POST">
                            <input type="hidden" name="jadwal_id" value="<?= $j->id; ?>">
                            <div class="modal-content card-glass">
                                <div class="modal-header border-bottom border-light">
                                    <h5 class="modal-title">Konfirmasi Booking Jadwal</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="text-center mb-4">
                                        <h6 class="text-muted mb-1">Dosen yang ditemui:</h6>
                                        <h4 class="fw-bold text-accent"><?= $j->nama_dosen; ?></h4>
                                        <hr class="w-25 mx-auto opacity-10">
                                        <p class="mb-0 fw-medium"><?= date('l, d F Y', strtotime($j->tanggal)); ?></p>
                                        <p class="text-muted"><?= substr($j->jam_mulai, 0, 5); ?> - <?= substr($j->jam_selesai, 0, 5); ?></p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Apa keperluan Anda bertemu?</label>
                                        <textarea name="keperluan" class="form-control" rows="3" placeholder="Contoh: Bimbingan revisi bab 2 atau konsultasi judul..." required></textarea>
                                        <div class="form-text small italic text-danger mt-2">
                                            *Pastikan Anda datang tepat waktu sesuai jadwal.
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top border-light">
                                    <button type="button" class="btn btn-glass" data-bs-dismiss="modal">Gak Jadi</button>
                                    <button type="submit" class="btn btn-accent px-4 shadow-sm">Ya, Pesan Sekarang</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('filterDosen').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.jadwal-card');
    
    cards.forEach(card => {
        const nama = card.getAttribute('data-nama');
        const lokasi = card.getAttribute('data-lokasi');
        if (nama.includes(term) || lokasi.includes(term)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>
