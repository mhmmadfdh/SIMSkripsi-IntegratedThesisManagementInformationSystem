<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="page-title">Profil Administrator</h1>
            <p class="text-muted">Kelola akun administrator sistem SIMSKRIP.</p>
        </div>
    </div>

    <div class="row">
        <!-- Profile info -->
        <div class="col-md-4">
            <div class="card-glass text-center p-4 mb-4">
                <div class="user-avatar-lg mx-auto mb-3 shadow-sm" style="width: 120px; height: 120px; font-size: 3rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--gradient-accent); color: white;">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h4 class="mb-1"><?= $user['nama'] ?? 'Admin'; ?></h4>
                <div class="badge bg-glass text-accent mb-3">SUPER ADMIN</div>
                
                <div class="text-start mt-3 border-top border-secondary pt-3">
                    <div class="mb-2">
                        <small class="text-muted d-block">Username</small>
                        <span class="text-dark fw-medium"><?= $user_data->username; ?></span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Terakhir Login</small>
                        <span class="text-dark fw-medium small"><?= $user_data->last_login ? date('d M Y, H:i', strtotime($user_data->last_login)) : '-'; ?></span>
                    </div>
                </div>
            </div>

            <div class="card-glass p-4">
                <h6 class="text-accent mb-3"><i class="fas fa-cog me-2"></i>Aksi Cepat</h6>
                <a href="<?= base_url('admin/log'); ?>" class="btn btn-glass btn-sm w-100 mb-2 text-start">
                    <i class="fas fa-history me-2"></i> Lihat Log Aktivitas
                </a>
                <a href="<?= base_url('admin/pengaturan'); ?>" class="btn btn-glass btn-sm w-100 text-start">
                    <i class="fas fa-key me-2"></i> Ganti Password
                </a>
            </div>
        </div>

        <!-- Update Form -->
        <div class="col-md-8">
            <div class="card-glass overflow-hidden">
                <div class="card-header border-bottom border-secondary py-3">
                    <h5 class="m-0"><i class="fas fa-edit text-accent me-2"></i>Informasi Kontak Akun</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('admin/profil/update'); ?>" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Username Akun</label>
                                <input type="text" name="username" class="form-control" value="<?= $user_data->username; ?>" required>
                                <div class="form-text small italic">Username digunakan untuk login.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Role Akses</label>
                                <input type="text" class="form-control bg-light" value="Administrator (Full Access)" readonly>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small text-muted">Email Korespondensi</label>
                                <input type="email" name="email" class="form-control" value="<?= $user_data->email; ?>" required placeholder="admin@example.com">
                            </div>

                            <div class="col-12 mt-4">
                                <div class="alert alert-info bg-glass border-0 small">
                                    <i class="fas fa-info-circle me-2 text-accent"></i> 
                                    Perubahan email akan digunakan untuk pengiriman notifikasi sistem dan pemulihan akun jika diperlukan.
                                </div>
                            </div>

                            <div class="col-12 mt-2 text-end">
                                <button type="submit" class="btn btn-accent btn-lg px-5 shadow-sm">
                                    <i class="fas fa-save me-2"></i> Perbarui Profil Admin
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
