<div class="container-fluid p-0">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="page-title">Manajemen Jadwal Temu</h1>
            <p class="text-muted">Atur ketersediaan waktu Anda untuk bimbingan atau konsultasi mahasiswa.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-accent shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                <i class="fas fa-plus-circle me-2"></i> Tambah Ketersediaan
            </button>
        </div>
    </div>

    <!-- Statistik Singkat -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-glass p-3 d-flex align-items-center">
                <div class="icon-box bg-soft-primary me-3">
                    <i class="fas fa-calendar-check text-primary"></i>
                </div>
                <div>
                    <h6 class="mb-0">Jadwal Aktif</h6>
                    <h3 class="mb-0 fw-bold"><?= count(array_filter($jadwal, function($j){ return $j->status == 'aktif'; })); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-glass p-3 d-flex align-items-center">
                <div class="icon-box bg-soft-success me-3">
                    <i class="fas fa-users text-success"></i>
                </div>
                <div>
                    <h6 class="mb-0">Total Pendaftar</h6>
                    <h3 class="mb-0 fw-bold"><?= array_sum(array_column($jadwal, 'pendaftar_count')); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Jadwal -->
    <div class="card-glass overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Waktu & Lokasi</th>
                        <th>Kuota / Terisi</th>
                        <th>Status</th>
                        <th>Mahasiswa Terdaftar</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jadwal)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-calendar-times opacity-25 fa-3x mb-3 d-block"></i>
                                <p class="text-muted">Belum ada jadwal yang diunggah.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($jadwal as $j): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?= date('d M Y', strtotime($j->tanggal)); ?></div>
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i> <?= substr($j->jam_mulai, 0, 5); ?> - <?= substr($j->jam_selesai, 0, 5); ?>
                                    </small><br>
                                    <small class="text-accent"><i class="fas fa-map-marker-alt me-1"></i> <?= $j->lokasi; ?></small>
                                </td>
                                <td>
                                    <div class="progress progress-sm mb-1" style="width: 100px;">
                                        <div class="progress-bar bg-accent" style="width: <?= ($j->pendaftar_count / $j->kuota) * 100; ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= $j->pendaftar_count; ?> dari <?= $j->kuota; ?> Slot</small>
                                </td>
                                <td>
                                    <?php if ($j->status == 'aktif'): ?>
                                        <span class="badge bg-soft-success text-success">Aktif</span>
                                    <?php elseif ($j->status == 'dibatalkan'): ?>
                                        <span class="badge bg-soft-danger text-danger">Dibatalkan</span>
                                    <?php else: ?>
                                        <span class="badge bg-soft-secondary text-secondary">Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="avatar-group">
                                        <?php if (empty($j->pendaftar)): ?>
                                            <small class="text-muted italic">Belum ada</small>
                                        <?php else: ?>
                                            <?php foreach (array_slice($j->pendaftar, 0, 3) as $p): ?>
                                                <div class="avatar-sm d-inline-block" title="<?= $p->nama; ?>">
                                                    <div class="avatar-placeholder-xs"><?= substr($p->nama, 0, 1); ?></div>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if (count($j->pendaftar) > 3): ?>
                                                <small class="ms-1">+<?= count($j->pendaftar) - 3; ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm">
                                        <button class="btn btn-white btn-sm" title="Lihat Detail Pendaftar" data-bs-toggle="modal" data-bs-target="#modalDetail-<?= $j->id; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if ($j->status == 'aktif'): ?>
                                            <a href="<?= base_url('dosen/jadwal/batal/' . $j->id); ?>" class="btn btn-white btn-sm text-danger" title="Batalkan Jadwal" onclick="return confirm('Apakah Anda yakin ingin membatalkan jadwal ini?')">
                                                <i class="fas fa-times-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</div>

<!-- Modals Detail Pendaftar (Dipindahkan keluar dari table agar tidak merusak layout) -->
<?php if (!empty($jadwal)): ?>
    <?php foreach ($jadwal as $j): ?>
        <div class="modal fade" id="modalDetail-<?= $j->id; ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content card-glass">
                    <div class="modal-header border-bottom border-light">
                        <h5 class="modal-title">Daftar Mahasiswa (<?= date('d M Y', strtotime($j->tanggal)); ?>)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-0">
                        <ul class="list-group list-group-flush">
                            <?php if (empty($j->pendaftar)): ?>
                                <li class="list-group-item text-center py-4 text-muted small italic">Belum ada mahasiswa yang memilih jadwal ini.</li>
                            <?php else: ?>
                                <?php foreach ($j->pendaftar as $p): ?>
                                    <li class="list-group-item d-flex align-items-center py-3">
                                        <div class="avatar-sm me-3">
                                            <div class="avatar-placeholder-sm"><?= substr($p->nama, 0, 1); ?></div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 fw-bold"><?= $p->nama; ?></p>
                                            <small class="text-muted"><?= $p->nim; ?> • <?= $p->prodi; ?></small>
                                            <p class="mb-0 mt-1 small text-dark border-start border-3 border-accent ps-2 italic">"<?= $p->keperluan; ?>"</p>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-muted d-block small"><?= date('H:i', strtotime($p->created_at)); ?></small>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="modalTambahJadwal" tabindex="-1">
    <div class="modal-dialog shadow-lg">
        <form action="<?= base_url('dosen/jadwal/store'); ?>" method="POST">
            <div class="modal-content card-glass border-0">
                <div class="modal-header border-bottom border-secondary py-3">
                    <h5 class="modal-title"><i class="fas fa-calendar-plus text-accent me-2"></i>Tambah Ketersediaan Waktu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small text-muted">Tanggal Pertemuan</label>
                            <input type="date" name="tanggal" class="form-control" required min="<?= date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" required value="09:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" required value="10:00">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small text-muted">Lokasi Pertemuan</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Ruang Dosen 402" value="Ruang Dosen">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Kuota (Orang)</label>
                            <input type="number" name="kuota" class="form-control" value="5" min="1" max="20">
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted">Catatan Tambahan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Bawa draft bab 3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary p-3">
                    <button type="button" class="btn btn-glass px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent px-4 shadow-sm">Siapkan Jadwal</button>
                </div>
            </div>
        </form>
    </div>
</div>
