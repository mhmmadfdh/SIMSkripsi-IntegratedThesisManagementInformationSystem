<?php
$is_edit = isset($mhs);
?>
<div class="page-header">
    <div>
        <a href="<?= base_url('admin/mahasiswa'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title"><?= $is_edit ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru'; ?></h1>
        <p class="page-subtitle"><?= $is_edit ? 'Perbarui informasi mahasiswa' : 'Tambahkan data mahasiswa beserta akun loginnya'; ?></p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-glass">
            <div class="card-body">
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger alert-glass mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i> Ada kesalahan pada form:
                        <ul class="mb-0 mt-1 pl-3">
                            <?= validation_errors('<li>', '</li>'); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-glass mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= $is_edit ? base_url('admin/mahasiswa/edit/'.$mhs->id) : base_url('admin/mahasiswa/create'); ?>" method="post" class="needs-validation" novalidate>
                    <div class="row">
                        <!-- Data Akademik -->
                        <div class="col-12 mb-4">
                            <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-graduation-cap me-2"></i>Data Akademik</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">NIM <span class="text-danger">*</span></label>
                                    <input type="text" name="nim" class="form-control form-control-dark" value="<?= set_value('nim', $is_edit ? $mhs->nim : ''); ?>" required <?= $is_edit ? 'readonly' : ''; ?>>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control form-control-dark" value="<?= set_value('nama', $is_edit ? $mhs->nama : ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Fakultas <span class="text-danger">*</span></label>
                                    <input type="text" name="fakultas" class="form-control form-control-dark" value="<?= set_value('fakultas', $is_edit ? $mhs->fakultas : 'Fakultas Ilmu Komputer'); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Program Studi <span class="text-danger">*</span></label>
                                    <select name="prodi" class="form-select form-select-dark" required>
                                        <option value="">Pilih Prodi</option>
                                        <option value="Teknik Informatika" <?= set_select('prodi', 'Teknik Informatika', $is_edit && $mhs->prodi == 'Teknik Informatika'); ?>>Teknik Informatika</option>
                                        <option value="Sistem Informasi" <?= set_select('prodi', 'Sistem Informasi', $is_edit && $mhs->prodi == 'Sistem Informasi'); ?>>Sistem Informasi</option>
                                        <option value="Manajemen Informatika" <?= set_select('prodi', 'Manajemen Informatika', $is_edit && $mhs->prodi == 'Manajemen Informatika'); ?>>Manajemen Informatika</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Angkatan <span class="text-danger">*</span></label>
                                    <input type="number" name="angkatan" class="form-control form-control-dark" value="<?= set_value('angkatan', $is_edit ? $mhs->angkatan : date('Y')); ?>" required min="2010" max="2100">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Semester Saat Ini <span class="text-danger">*</span></label>
                                    <input type="number" name="semester" class="form-control form-control-dark" value="<?= set_value('semester', $is_edit ? $mhs->semester : 7); ?>" required min="1" max="14">
                                </div>
                                <?php if($is_edit): ?>
                                <div class="col-md-12">
                                    <label class="form-label form-label-dark">Status Skripsi <span class="text-danger">*</span></label>
                                    <select name="status_skripsi" class="form-select form-select-dark" required>
                                        <?php 
                                        $statuses = [
                                            'belum_mengajukan'  => 'Belum Mengajukan',
                                            'pengajuan_judul'   => 'Pengajuan Judul',
                                            'judul_disetujui'   => 'Judul Disetujui',
                                            'bimbingan'         => 'Bimbingan',
                                            'seminar_proposal'  => 'Seminar Proposal',
                                            'revisi_proposal'   => 'Revisi Proposal',
                                            'ujian_skripsi'     => 'Ujian Skripsi',
                                            'ujian_komprehensif' => 'Ujian Komprehensif',
                                            'selesai'           => 'Selesai',
                                        ];
                                        foreach($statuses as $val => $label): ?>
                                            <option value="<?= $val; ?>" <?= set_select('status_skripsi', $val, $mhs->status_skripsi == $val); ?>><?= $label; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted" style="font-size:0.75rem;">Status biasanya berubah otomatis, gunakan ini untuk perubahan manual.</small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Data Pembimbing (Jika ada) -->
                        <div class="col-12 mb-4">
                            <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-users me-2"></i>Dosen Pembimbing</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Pembimbing 1</label>
                                    <select name="dosbing1" class="form-select form-select-dark">
                                        <option value="">-- Belum ada / Pilih --</option>
                                        <?php foreach($dosen_list as $ds): ?>
                                            <option value="<?= $ds->id; ?>" <?= set_select('dosbing1', $ds->id, $is_edit && $mhs->dosen_pembimbing1_id == $ds->id); ?>><?= $ds->nama; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                    <label class="form-label form-label-dark">Pembimbing 2</label>
                                    <select name="dosbing2" class="form-select form-select-dark">
                                        <option value="">-- Belum ada / Pilih --</option>
                                        <?php foreach($dosen_list as $ds): ?>
                                            <option value="<?= $ds->id; ?>" <?= set_select('dosbing2', $ds->id, $is_edit && $mhs->dosen_pembimbing2_id == $ds->id); ?>><?= $ds->nama; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label form-label-dark">Penasehat Akademik (PA) <span class="text-danger">*</span></label>
                                    <select name="dosen_pa" class="form-select form-select-dark" required>
                                        <option value="">-- Pilih Penasehat Akademik --</option>
                                        <?php foreach($dosen_list as $ds): ?>
                                            <option value="<?= $ds->id; ?>" <?= set_select('dosen_pa', $ds->id, $is_edit && $mhs->dosen_pa_id == $ds->id); ?>><?= $ds->nama; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted" style="font-size:0.75rem;">PA diperlukan untuk alur pengajuan judul skripsi mahasiswa.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Data Akun & Kontak -->
                        <div class="col-12 mb-4">
                            <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-user-circle me-2"></i>Akun & Kontak</h6>
                            <div class="row g-3">
                                <?php if(!$is_edit): ?>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control form-control-dark" value="<?= set_value('username'); ?>" required>
                                    <small class="text-muted">Untuk login sistem. NIM disarankan.</small>
                                </div>
                                <?php else: ?>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control form-control-dark" value="<?= set_value('username', $mhs->username); ?>" required>
                                </div>
                                <?php endif; ?>

                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control form-control-dark" value="<?= set_value('email', $is_edit ? $mhs->user_email : ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label form-label-dark">No. HP / WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" name="no_hp" class="form-control form-control-dark" value="<?= set_value('no_hp', $is_edit ? $mhs->no_hp : ''); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label form-label-dark">Alamat</label>
                                    <textarea name="alamat" rows="2" class="form-control form-control-dark"><?= set_value('alamat', $is_edit ? $mhs->alamat : ''); ?></textarea>
                                </div>

                                <?php if($is_edit): ?>
                                <div class="col-12 mt-3">
                                    <label class="form-label-dark">Ganti Password (Opsional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-glass-light border-end-0"><i class="fas fa-key text-muted"></i></span>
                                        <input type="password" name="password" id="new_password" class="form-control-dark border-start-0" placeholder="Isi untuk mengganti password">
                                        <button type="button" class="btn btn-glass border-start-0" onclick="togglePassword('new_password')">
                                            <i class="fas fa-eye" id="toggle-icon-new_password"></i>
                                        </button>
                                    </div>
                                </div>
                                <?php else: ?>
                                <div class="col-12">
                                    <label class="form-label-dark">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-glass-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input type="password" name="password" id="password" class="form-control-dark border-start-0" placeholder="Biarkan kosong untuk 'password123'">
                                        <button type="button" class="btn btn-glass border-start-0" onclick="togglePassword('password')">
                                            <i class="fas fa-eye" id="toggle-icon-password"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.7rem;">Gunakan password yang kuat untuk keamanan.</small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-12 text-end mt-2">
                            <hr class="border-secondary mb-3">
                            <button type="reset" class="btn btn-glass me-2">Reset</button>
                            <button type="submit" class="btn btn-accent px-4"><i class="fas fa-save me-2"></i>Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById('toggle-icon-' + id);
    if (el.type === 'password') {
        el.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        el.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
