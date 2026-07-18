<div class="page-header">
    <div>
        <h1 class="page-title">Validasi & Jadwal Menguji</h1>
        <p class="page-subtitle">Validasi pendaftaran ujian dari mahasiswa bimbingan dan lihat jadwal menguji Anda.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Validasi Pendaftaran Anak Bimbingan -->
    <div class="col-12">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span class="fs-6 fw-bold"><i class="fas fa-clipboard-check text-accent me-2"></i>Validasi Pendaftaran Ujian (Sebagai Pembimbing)</span>
                <?php if(count($validasi_list) > 0): ?>
                    <span class="badge bg-warning text-dark px-2 rounded-pill"><?= count($validasi_list); ?> Menunggu</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-4">
                        <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-light table-hover table-glass w-100">
                        <thead>
                            <tr>
                                <th>Mahasiswa & NIM</th>
                                <th>Judul / Topik Skripsi</th>
                                <th>Jenis Ujian</th>
                                <th>File Draft</th>
                                <th>Aksi Validasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($validasi_list)): foreach($validasi_list as $v): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= $v->mhs_nama; ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><?= $v->nim; ?></div>
                                    </td>
                                    <td>
                                        <div style="max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= $v->judul; ?>">
                                            <?= $v->judul; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="badge bg-primary bg-opacity-25 border border-primary text-primary px-3 py-1">
                                            <?= str_replace('_', ' ', strtoupper($v->jenis)); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($v->file_draft): ?>
                                            <a href="<?= base_url('uploads/'.$v->file_draft); ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill py-1"><i class="fas fa-file-pdf me-1"></i> Lihat Draft</a>
                                        <?php else: ?>
                                            <small class="text-muted fst-italic">Tanpa draft</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="<?= base_url('dosen/ujian/approve/'.$v->id); ?>" method="post" class="d-flex gap-2">
                                            <button type="submit" name="status" value="disetujui" class="btn btn-success btn-sm" onclick="return confirm('ACC mahasiswa ini untuk lanjut ke Kaprodi/Admin?')"><i class="fas fa-check me-1"></i> ACC</button>
                                            <button type="submit" name="status" value="ditolak" class="btn btn-danger btn-sm" onclick="return confirm('Tolak pendaftaran ini?')"><i class="fas fa-times me-1"></i> Tolak</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="5" class="text-center text-muted fst-italic py-4">Tidak ada pendaftaran yang perlu divalidasi saat ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Menguji / Seminar (Sebagai Penguji/Pembimbing) -->
    <div class="col-12">
        <div class="card-glass">
            <div class="card-header border-bottom border-secondary mt-2">
                <span class="fs-6 fw-bold"><i class="fas fa-calendar-alt text-primary me-2"></i>Agenda Menguji / Seminar Terjadwal</span>
            </div>
            <div class="card-body p-4">
                <?php if(empty($jadwal_menguji)): ?>
                    <div class="empty-state text-center py-4">
                        <i class="far fa-calendar-times text-muted mb-3" style="font-size:3rem; opacity:0.3;"></i>
                        <h6>Belum ada jadwal menguji / seminar.</h6>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach($jadwal_menguji as $j): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card-glass p-3 h-100 position-relative" style="border-top: 4px solid var(--accent) !important;">
                                    <!-- Jenis Ujian Badge -->
                                    <div class="position-absolute" style="top:-12px; right:15px;">
                                        <span class="badge bg-accent px-3 py-1 text-white shadow-sm"><?= str_replace('_', ' ', strtoupper($j->jenis)); ?></span>
                                    </div>
                                    
                                    <div class="d-flex mb-3 mt-2">
                                        <div class="bg-light p-2 rounded text-center me-3 border border-secondary" style="min-width:60px;">
                                            <div class="text-primary fw-bold fs-4 lh-1"><?= date('d', strtotime($j->jadwal_ujian)); ?></div>
                                            <div class="text-muted text-uppercase" style="font-size:0.65rem;"><?= date('M Y', strtotime($j->jadwal_ujian)); ?></div>
                                        </div>
                                        <div>
                                            <h6 class="mb-1"><i class="far fa-clock me-1 text-muted"></i> <?= date('H:i', strtotime($j->jadwal_ujian)); ?> WIB</h6>
                                            <div class="text-muted" style="font-size:0.8rem;"><i class="fas fa-door-open me-1"></i> Ruang: <?= $j->ruangan; ?></div>
                                        </div>
                                    </div>

                                    <hr class="border-secondary my-2">

                                    <div class="mb-2">
                                        <span class="text-muted d-block text-uppercase" style="font-size:0.65rem;">Mahasiswa</span>
                                        <span class="fw-semibold d-block" style="font-size:0.9rem;"><?= $j->mhs_nama; ?> (<?= $j->nim; ?>)</span>
                                    </div>
                                    <div class="mb-3">
                                        <span class="text-muted d-block text-uppercase" style="font-size:0.65rem;">Judul Skripsi</span>
                                        <span class="text-muted lh-sm d-block" style="font-size:0.8rem;"><?= character_limiter($j->judul, 70); ?></span>
                                    </div>

                                    <!-- Tombol Aksi (Misal mau download berkas / langsung input nilai nanti) -->
                                    <div class="mt-auto d-grid gap-2">
                                        <?php if($j->file_draft): ?>
                                        <a href="<?= base_url('uploads/'.$j->file_draft); ?>" target="_blank" class="btn btn-glass btn-sm border-secondary">
                                            <i class="fas fa-file-pdf me-1 text-danger"></i> Download Draft Mhs
                                        </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('dosen/ujian/penilaian/'.$j->id); ?>" class="btn btn-info bg-opacity-10 text-info border-info border-opacity-50 py-2">
                                            <i class="fas fa-folder-open me-1"></i> Buka Detail / Validasi Revisi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
