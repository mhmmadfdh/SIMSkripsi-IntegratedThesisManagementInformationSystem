<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">Profil Saya</h1>
            <p class="text-muted">Kelola data pribadi dan informasi akademik Anda.</p>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Profil -->
        <div class="col-md-4">
            <div class="card-glass text-center p-4 mb-4">
                <div class="position-relative d-inline-block mb-3">
                    <div class="avatar-placeholder mx-auto shadow-lg" style="width: 120px; height: 120px; font-size: 3rem; border-radius: 20px; border: 3px solid var(--accent-color);">
                        <?= strtoupper(substr($mhs->nama, 0, 1)); ?>
                    </div>
                </div>
                <h4 class="mb-1"><?= $mhs->nama; ?></h4>
                <p class="text-accent mb-3"><?= $mhs->nim; ?></p>
                <div class="badge bg-glass text-accent mb-3"><?= $mhs->prodi; ?></div>
                
                <div class="d-flex justify-content-center gap-2 border-top border-secondary pt-3 mt-2">
                    <div class="text-center px-3">
                        <small class="d-block text-muted small">Angkatan</small>
                        <strong><?= $mhs->angkatan; ?></strong>
                    </div>
                    <div class="vr text-secondary opacity-25"></div>
                    <div class="text-center px-3">
                        <small class="d-block text-muted small">Semester</small>
                        <strong><?= $mhs->semester; ?></strong>
                    </div>
                </div>
            </div>

            <div class="card-glass p-4">
                <h6 class="text-accent mb-3"><i class="fas fa-shield-alt me-2"></i>Keamanan Akun</h6>
                <p class="text-muted small">Terakhir login: <span class="text-dark"><?= isset($user['last_login']) ? date('d M Y H:i', strtotime($user['last_login'])) : '-'; ?></span></p>
                <a href="<?= base_url('mahasiswa/pengaturan'); ?>" class="btn btn-glass btn-sm w-100 mt-2">
                    <i class="fas fa-key me-2"></i> Ganti Password
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-8">
            <div class="card-glass overflow-hidden">
                <div class="card-header border-bottom border-secondary py-3">
                    <h5 class="m-0"><i class="fas fa-user-edit text-accent me-2"></i>Ubah Data Pribadi</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('mahasiswa/profil/update'); ?>" method="POST">
                        <div class="row g-4">
                            <!-- Readonly Data -->
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nomor Induk Mahasiswa (NIM)</label>
                                <input type="text" class="form-control bg-light" value="<?= $mhs->nim; ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Program Studi</label>
                                <input type="text" class="form-control bg-light" value="<?= $mhs->prodi; ?>" readonly>
                            </div>

                            <!-- Editable Data -->
                            <div class="col-md-12">
                                <hr class="my-2 opacity-10">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= $mhs->nama; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Email Aktif</label>
                                <input type="email" name="email" class="form-control" value="<?= $mhs->email; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nomor WhatsApp/HP</label>
                                <input type="text" name="no_hp" class="form-control" value="<?= $mhs->no_hp; ?>" placeholder="08xxxxxxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Semester Saat Ini</label>
                                <select name="semester" class="form-select">
                                    <?php for($i=1; $i<=14; $i++): ?>
                                        <option value="<?= $i; ?>" <?= $mhs->semester == $i ? 'selected' : ''; ?>>Semester <?= $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small text-muted">Alamat Domisili</label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"><?= $mhs->alamat; ?></textarea>
                            </div>

                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-accent btn-lg px-5 shadow-sm">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
