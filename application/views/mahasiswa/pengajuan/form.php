<div class="page-header">
    <div>
        <a href="<?= base_url('mahasiswa/pengajuan'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Form Pengajuan Judul Skripsi</h1>
        <p class="page-subtitle">Ajukan <strong>3 pilihan judul</strong> sekaligus. Program Studi akan mengevaluasi melalui Penasehat Akademik Anda.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-body">
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger alert-glass mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i> Ada kesalahan form:
                        <ul class="mb-0 mt-1 pl-3 text-start text-danger">
                            <?= validation_errors('<li>', '</li>'); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-glass mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('mahasiswa/pengajuan/create'); ?>" method="post" id="formPengajuan" enctype="multipart/form-data">



                    <!-- Judul 1 -->
                    <div class="p-3 mb-4 rounded border" style="border-color: var(--accent) !important; background: rgba(99,102,241,0.03);">
                        <h6 class="fw-bold mb-3" style="color: var(--accent);"><i class="fas fa-star me-2"></i>Pilihan Judul 1 (Utama) <span class="text-danger">*</span></h6>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label"><i class="fas fa-flask text-accent me-1"></i> Bidang Penelitian</label>
                                <input type="text" name="bidang" class="form-control" value="<?= set_value('bidang'); ?>" placeholder="Contoh: Rekayasa Perangkat Lunak" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-tags text-accent me-1"></i> Keywords <small class="text-muted">(pisahkan dgn koma)</small></label>
                                <input type="text" name="keywords" class="form-control" value="<?= set_value('keywords'); ?>" placeholder="Contoh: web, sistem informasi" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul Skripsi</label>
                            <input type="text" name="judul" class="form-control" value="<?= set_value('judul'); ?>" placeholder="Masukkan judul utama skripsi Anda..." required minlength="10">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Latar Belakang / Deskripsi Masalah</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan secara singkat latar belakang, rumusan masalah, dan tujuan penelitian..." required><?= set_value('deskripsi'); ?></textarea>
                        </div>
                    </div>

                    <!-- Judul 2 -->
                    <div class="p-3 mb-4 rounded border border-secondary" style="background: rgba(0,0,0,0.01);">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fas fa-filter me-2"></i>Pilihan Judul 2 <span class="text-danger">*</span></h6>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label"><i class="fas fa-flask text-secondary me-1"></i> Bidang Penelitian</label>
                                <input type="text" name="bidang2" class="form-control" value="<?= set_value('bidang2'); ?>" placeholder="Contoh: Kecerdasan Buatan" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-tags text-secondary me-1"></i> Keywords <small class="text-muted">(pisahkan dgn koma)</small></label>
                                <input type="text" name="keywords2" class="form-control" value="<?= set_value('keywords2'); ?>" placeholder="Contoh: machine learning, SVM" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul Skripsi</label>
                            <input type="text" name="judul2" class="form-control" value="<?= set_value('judul2'); ?>" placeholder="Masukkan judul alternatif kedua..." required minlength="10">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Latar Belakang / Deskripsi Masalah</label>
                            <textarea name="deskripsi2" class="form-control" rows="4" placeholder="Jelaskan secara singkat latar belakang judul kedua..." required><?= set_value('deskripsi2'); ?></textarea>
                        </div>
                    </div>

                    <!-- Judul 3 -->
                    <div class="p-3 mb-4 rounded border border-secondary" style="background: rgba(0,0,0,0.01);">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fas fa-filter me-2"></i>Pilihan Judul 3 <span class="text-danger">*</span></h6>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label"><i class="fas fa-flask text-secondary me-1"></i> Bidang Penelitian</label>
                                <input type="text" name="bidang3" class="form-control" value="<?= set_value('bidang3'); ?>" placeholder="Contoh: Keamanan Siber" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-tags text-secondary me-1"></i> Keywords <small class="text-muted">(pisahkan dgn koma)</small></label>
                                <input type="text" name="keywords3" class="form-control" value="<?= set_value('keywords3'); ?>" placeholder="Contoh: kriptografi, aes" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul Skripsi</label>
                            <input type="text" name="judul3" class="form-control" value="<?= set_value('judul3'); ?>" placeholder="Masukkan judul alternatif ketiga..." required minlength="10">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Latar Belakang / Deskripsi Masalah</label>
                            <textarea name="deskripsi3" class="form-control" rows="4" placeholder="Jelaskan secara singkat latar belakang judul ketiga..." required><?= set_value('deskripsi3'); ?></textarea>
                        </div>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded border border-warning">
                        <h6 class="fw-bold mb-2"><i class="fas fa-file-pdf text-danger me-2"></i>Upload Proposal Mini <span class="text-danger">*</span></h6>
                        <p class="text-muted small mb-2">Upload ringkasan proposal/draft untuk ketiga judul di atas dalam 1 file (Format: PDF/DOCX, Maks 5MB).</p>
                        <input type="file" name="file_proposal_mini" class="form-control" accept=".pdf,.doc,.docx" required>
                    </div>

                    <hr class="my-4">

                    <button type="submit" class="btn btn-accent w-100 py-3 fs-5 fw-bold" onclick="return confirm('Ajukan 3 pilihan judul ini ke Program Studi?')">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan 3 Judul Sekarang
                    </button>
                    <small class="text-muted d-block text-center mt-2">Judul akan dievaluasi oleh Penasehat Akademik (PA) Anda sebelum keputusan final Prodi.</small>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Panduan Card -->
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary">
                <i class="fas fa-lightbulb text-warning me-2"></i> Panduan Pengajuan
            </div>
            <div class="card-body">
                <div class="alert py-2 border-info text-info mb-3" style="font-size:0.8rem;">
                    <i class="fas fa-info-circle me-1"></i> <b>Sistem Batch 3 Judul</b><br>
                    Anda wajib mengajukan <strong>3 pilihan judul</strong> sekaligus. Prodi akan memilih 1 judul terbaik setelah dikoreksi oleh PA.
                </div>
                <h6 class="fw-bold mb-2" style="font-size:0.85rem;">Alur Proses:</h6>
                <ol class="text-muted ps-3 mb-3" style="font-size:0.82rem; line-height:1.8;">
                    <li>Anda mengajukan <strong>3 judul</strong></li>
                    <li>Prodi mendistribusikan ke <strong>PA</strong></li>
                    <li>PA memberikan koreksi/masukan</li>
                    <li>Prodi memilih <strong>1 judul final</strong> dan menetapkan dosen pembimbing</li>
                </ol>
                <h6 class="fw-bold mb-2" style="font-size:0.85rem;">Tips Judul yang Baik:</h6>
                <ul class="text-muted ps-3 mb-0" style="font-size:0.82rem; line-height:1.8;">
                    <li>Cantumkan variabel / metode yang jelas</li>
                    <li>Sertakan studi kasus jika ada</li>
                    <li>Keywords harus spesifik dan relevan</li>
                    <li>Perbedaan antar 3 judul harus signifikan</li>
                </ul>
            </div>
        </div>
    </div>
</div>
