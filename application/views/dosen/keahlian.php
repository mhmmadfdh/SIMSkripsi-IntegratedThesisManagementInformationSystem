<div class="page-header">
    <div>
        <h1 class="page-title">Bidang Keahlian & Jurnal</h1>
        <p class="page-subtitle">Kelola kata kunci keahlian dan publikasi jurnal Anda untuk sistem rekomendasi dosen.</p>
    </div>
</div>

<div class="row">
    <!-- Bidang Keahlian -->
    <div class="col-md-4">
        <div class="card-glass p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0"><i class="fas fa-tags text-accent me-2"></i>Kata Kunci Keahlian</h5>
                <button class="btn btn-accent btn-icon-sm" data-bs-toggle="modal" data-bs-target="#modalKeahlian">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            
            <p class="text-muted small mb-3">Kata kunci ini digunakan mahasiswa saat mencari calon pembimbing yang sesuai topik skripsi mereka.</p>
            
            <div class="d-flex flex-wrap gap-2">
                <?php if (!empty($keahlian)): ?>
                    <?php foreach ($keahlian as $k): ?>
                        <div class="badge bg-glass border border-accent border-opacity-25 text-accent d-flex align-items-center gap-2 py-2 px-3">
                            <i class="fas fa-hashtag small opacity-50"></i>
                            <?= $k->keyword; ?>
                            <a href="<?= base_url('dosen/keahlian/hapus_keahlian/' . $k->id); ?>" class="text-danger hover-scale" onclick="return confirm('Hapus keahlian ini?')">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 w-100">
                        <i class="fas fa-quote-left text-muted opacity-25 mb-2 fs-3"></i>
                        <p class="text-muted small italic">Belum ada data keahlian. Tambahkan kata kunci seperti "AI", "Web Search", dll.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-glass p-4">
            <h6 class="text-accent mb-2"><i class="fas fa-info-circle me-2"></i>Tips Rekomendasi</h6>
            <p class="text-muted small mb-0">Semakin spesifik kata kunci dan judul jurnal yang Anda masukkan, semakin akurat sistem merekomendasikan Anda kepada mahasiswa dengan topik yang relevan.</p>
        </div>
    </div>

    <!-- Jurnal & Penelitian -->
    <div class="col-md-8">
        <div class="card-glass">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-book-open text-warning me-2"></i>Riwayat Publikasi Jurnal & Penelitian</span>
                <button class="btn btn-warning btn-sm text-dark" data-bs-toggle="modal" data-bs-target="#modalJurnal">
                    <i class="fas fa-plus me-1"></i> Tambah Jurnal
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-light table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 80px;">Tahun</th>
                                <th>Judul Artikel & Media Publikasi</th>
                                <th class="text-end" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($jurnal)): ?>
                                <?php foreach ($jurnal as $j): ?>
                                    <tr>
                                        <td><span class="badge bg-glass border text-accent"><?= $j->tahun; ?></span></td>
                                        <td>
                                            <div class="fw-bold text-dark mb-1"><?= $j->judul; ?></div>
                                            <div class="text-muted small mb-1"><i class="fas fa-journal-whills me-1"></i> <?= $j->nama_jurnal; ?></div>
                                            <?php if($j->keywords): ?>
                                                <div class="mt-1">
                                                    <?php foreach(explode(',', $j->keywords) as $k): ?>
                                                        <span class="badge bg-light text-muted border-0 fw-normal italic small" style="font-size: 0.7rem;">#<?= trim($k); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-1">
                                                <?php if(!empty($j->url)): ?>
                                                    <a href="<?= $j->url; ?>" target="_blank" class="btn btn-glass btn-sm" data-bs-toggle="tooltip" title="Lihat Publikasi">
                                                        <i class="fas fa-external-link-alt text-accent"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="<?= base_url('dosen/keahlian/hapus_jurnal/' . $j->id); ?>" class="btn btn-glass btn-sm" onclick="return confirm('Hapus data jurnal ini?')" data-bs-toggle="tooltip" title="Hapus">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5">
                                        <i class="fas fa-folder-open text-muted mb-3 fs-1 opacity-25"></i>
                                        <p class="text-muted">Belum ada data publikasi jurnal yang terdaftar.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Keahlian -->
<div class="modal fade" id="modalKeahlian" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass">
            <form action="<?= base_url('dosen/keahlian/tambah_keahlian'); ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bidang Keahlian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kata Kunci Keahlian</label>
                        <input type="text" name="keyword" class="form-control" placeholder="Contoh: Web Development, AI, Machine Learning" required autofocus>
                        <div class="form-text">Masukkan satu per satu (misal: AI, lalu simpan).</div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-glass" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent px-4">Simpan Keahlian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Jurnal -->
<div class="modal fade" id="modalJurnal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content card-glass">
            <form action="<?= base_url('dosen/keahlian/tambah_jurnal'); ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Publikasi Jurnal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Judul Penelitian/Artikel <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" placeholder="Masukkan judul lengkap artikel ilmiah Anda" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Media Publikasi / Jurnal</label>
                            <input type="text" name="nama_jurnal" class="form-control" placeholder="Misal: Jurnal Teknik Informatika (JTI)">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" name="tahun" class="form-control" value="<?= date('Y'); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ISSN (Opsional)</label>
                            <input type="text" name="issn" class="form-control" placeholder="0000-0000">
                        </div>
                        <div class="col-12">
                            <label class="form-label">URL Publikasi (Link Scholar/DOI)</label>
                            <input type="url" name="url" class="form-control" placeholder="https://scholar.google.com/citations?user=...">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Kata Kunci Jurnal <span class="text-danger">*</span></label>
                            <input type="text" name="keywords" class="form-control" placeholder="Contoh: Machine Learning, NLP, Sentiment Analysis" required>
                            <div class="form-text">Pisahkan dengan koma.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Abstrak Jurnal</label>
                            <textarea name="abstrak" class="form-control" rows="4" placeholder="Masukkan abstrak singkat jurnal atau penelitian Anda..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-glass" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent px-4">Simpan Data Jurnal</button>
                </div>
            </form>
        </div>
    </div>
</div>
