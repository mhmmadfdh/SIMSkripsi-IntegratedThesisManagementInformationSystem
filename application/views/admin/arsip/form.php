<div class="page-header">
    <div>
        <a href="<?= base_url('admin/arsip'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Tambah Arsip Skripsi</h1>
        <p class="page-subtitle">Masukkan data skripsi mahasiswa yang telah lulus ke dalam repositori digital.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-body">
                <form action="<?= base_url('admin/arsip/store'); ?>" method="post" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label form-label-dark">Pilih Mahasiswa <span class="text-danger">*</span></label>
                            <select name="mahasiswa_id" class="form-select form-select-dark select2" required>
                                <option value="">-- Cari Nama/NIM Mahasiswa --</option>
                                <?php foreach($mahasiswa as $m): ?>
                                    <option value="<?= $m->id; ?>"><?= $m->nim; ?> - <?= $m->nama; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label form-label-dark">Judul Skripsi <span class="text-danger">*</span></label>
                            <textarea name="judul" class="form-control form-control-dark" rows="3" required placeholder="Masukkan judul lengkap skripsi..."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label form-label-dark">Abstrak (Singkat)</label>
                            <textarea name="abstrak" class="form-control form-control-dark" rows="5" placeholder="Salin abstrak skripsi di sini..."></textarea>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label form-label-dark">Kata Kunci (Keywords)</label>
                            <input type="text" name="kata_kunci" class="form-control form-control-dark" placeholder="Gunakan koma, misal: PHP, CodeIgniter, Web Service">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-dark">Tahun Lulus <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_lulus" class="form-control form-control-dark" value="<?= date('Y'); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Dosen Pembimbing 1 <span class="text-danger">*</span></label>
                            <input type="text" name="dosen_pembimbing1" class="form-control form-control-dark" required placeholder="Nama lengkap & gelar">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Dosen Pembimbing 2</label>
                            <input type="text" name="dosen_pembimbing2" class="form-control form-control-dark" placeholder="Nama lengkap & gelar (jika ada)">
                        </div>

                        <div class="col-md-6 border-top border-secondary pt-3 mt-4">
                            <label class="form-label form-label-dark"><i class="fas fa-file-pdf me-1"></i> File Skripsi (Lengkap/Final)</label>
                            <input type="file" name="file_skripsi" class="form-control form-control-dark" accept=".pdf" required>
                            <small class="text-muted">Format PDF, Maks 10MB.</small>
                        </div>

                        <div class="col-md-6 border-top border-secondary pt-3 mt-4">
                            <label class="form-label form-label-dark"><i class="fas fa-newspaper me-1"></i> File Jurnal / Artikel (Opsional)</label>
                            <input type="file" name="file_jurnal" class="form-control form-control-dark" accept=".pdf">
                            <small class="text-muted">Format PDF, Maks 5MB.</small>
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <button type="submit" class="btn btn-accent px-5">
                                <i class="fas fa-save me-1"></i> Simpan ke Arsip
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-glass border-info">
            <div class="card-header border-bottom border-info text-info">
                <i class="fas fa-info-circle me-1"></i> Informasi Arsip
            </div>
            <div class="card-body">
                <ul class="text-muted small ps-3 mb-0" style="line-height: 1.6;">
                    <li>Data arsip skripsi digunakan untuk kebutuhan akreditasi prodi dan referensi mahasiswa angkatan bawah.</li>
                    <li>Pastikan file skripsi adalah versi **FINAL** yang sudah tervalidasi tim penguji.</li>
                    <li>Tahun lulus akan menentukan pengelompokan pada laporan tahunan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
