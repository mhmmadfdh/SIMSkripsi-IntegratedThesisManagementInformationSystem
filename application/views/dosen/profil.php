<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">Profil Saya</h1>
            <p class="text-muted">Kelola data pribadi, keahlian, dan publikasi jurnal Anda.</p>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Profil -->
        <div class="col-md-4">
            <div class="card-glass text-center p-4 mb-4">
                <div class="position-relative d-inline-block mb-3">
                    <div class="avatar-placeholder mx-auto shadow-lg" style="width: 120px; height: 120px; font-size: 3rem; border-radius: 20px; border: 3px solid var(--accent-color);">
                        <?= strtoupper(substr($dsn->nama, 0, 1)); ?>
                    </div>
                </div>
                <h4 class="mb-1"><?= $dsn->nama; ?></h4>
                <p class="text-accent mb-3"><?= $dsn->nidn; ?></p>
                <div class="badge bg-glass text-accent mb-3"><?= $dsn->jabatan_fungsional; ?></div>
                <div class="d-flex justify-content-center gap-2">
                    <div class="text-center px-3">
                        <small class="d-block text-muted">Bimbingan</small>
                        <strong><?= $dsn->jumlah_bimbingan_aktif; ?>/<?= $dsn->kuota_bimbingan; ?></strong>
                    </div>
                </div>
            </div>

            <!-- Card Info -->
            <div class="card-glass p-4">
                <h6 class="text-accent mb-2"><i class="fas fa-info-circle me-2"></i>Informasi Akun</h6>
                <p class="text-muted small mb-0">Pastikan data Anda selalu mutakhir untuk memudahkan koordinasi dengan program studi dan mahasiswa.</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-8">
            <div class="card-glass p-0 overflow-hidden">
                <div class="card-header border-bottom border-secondary py-3">
                    <h5 class="m-0"><i class="fas fa-id-card text-accent me-2"></i>Detail Data Pribadi</h5>
                </div>

                <div class="tab-content p-4" id="profilTabContent">
                    <!-- Tab Data Pribadi -->
                    <div class="tab-pane fade show active" id="bio" role="tabpanel">
                        <form action="<?= base_url('dosen/profil/update'); ?>" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">NIDN</label>
                                    <input type="text" class="form-control" value="<?= $dsn->nidn; ?>" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="<?= $dsn->nama; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= $dsn->email; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">No. HP</label>
                                    <input type="text" name="no_hp" class="form-control" value="<?= $dsn->no_hp; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Program Studi</label>
                                    <input type="text" name="prodi" class="form-control" value="<?= $dsn->prodi; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Fakultas</label>
                                    <input type="text" name="fakultas" class="form-control" value="<?= $dsn->fakultas; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control" value="<?= $dsn->jabatan_fungsional; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Pangkat/Golongan</label>
                                    <input type="text" name="pangkat" class="form-control" value="<?= $dsn->pangkat; ?>">
                                </div>
                                <div class="col-12 mt-4 text-end">
                                    <button type="submit" class="btn btn-accent btn-lg px-5">Simpan Perubahan</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


