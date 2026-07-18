<?php
$is_edit = isset($dsn);
?>
<div class="page-header">
    <div>
        <a href="<?= base_url('admin/dosen'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title"><?= $is_edit ? 'Edit Data Dosen' : 'Tambah Dosen Baru'; ?></h1>
        <p class="page-subtitle"><?= $is_edit ? 'Perbarui informasi profil dan keahlian dosen' : 'Tambahkan data master dosen'; ?></p>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card-glass mb-4">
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

                <form action="<?= $is_edit ? base_url('admin/dosen/edit/'.$dsn->id) : base_url('admin/dosen/create'); ?>" method="post" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <!-- Profil -->
                        <div class="col-12">
                            <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-user-tie me-2"></i>Profil Dosen</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">NIDN <span class="text-danger">*</span></label>
                            <input type="text" name="nidn" class="form-control form-control-dark" value="<?= set_value('nidn', $is_edit ? $dsn->nidn : ''); ?>" required <?= $is_edit ? 'readonly' : ''; ?>>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control form-control-dark" value="<?= set_value('nama', $is_edit ? $dsn->nama : ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Jabatan Fungsional</label>
                            <select name="jabatan" class="form-select form-select-dark">
                                <option value="">Pilih Jabatan</option>
                                <option value="Asisten Ahli" <?= set_select('jabatan', 'Asisten Ahli', $is_edit && $dsn->jabatan_fungsional == 'Asisten Ahli'); ?>>Asisten Ahli</option>
                                <option value="Lektor" <?= set_select('jabatan', 'Lektor', $is_edit && $dsn->jabatan_fungsional == 'Lektor'); ?>>Lektor</option>
                                <option value="Lektor Kepala" <?= set_select('jabatan', 'Lektor Kepala', $is_edit && $dsn->jabatan_fungsional == 'Lektor Kepala'); ?>>Lektor Kepala</option>
                                <option value="Guru Besar" <?= set_select('jabatan', 'Guru Besar', $is_edit && $dsn->jabatan_fungsional == 'Guru Besar'); ?>>Guru Besar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Jabatan Struktural</label>
                            <?php 
                                $jab_struktural = $is_edit ? $dsn->jabatan_struktural : 'Dosen Biasa';
                                $jab_options = [
                                    'Dosen Biasa' => 'Dosen Biasa',
                                    'Rektor' => 'Rektor',
                                    'Wakil Rektor' => 'Wakil Rektor',
                                    'Dekan' => 'Dekan',
                                    'Wakil Dekan' => 'Wakil Dekan',
                                    'Ketua Jurusan' => 'Ketua Jurusan / Departemen',
                                    'Ketua Program Studi' => 'Ketua Program Studi (Kaprodi)',
                                    'Kepala Laboratorium' => 'Kepala Laboratorium / Lembaga',
                                ];
                            ?>
                            <select name="jabatan_struktural" class="form-select form-select-dark">
                                <?php foreach($jab_options as $val => $label): ?>
                                    <option value="<?= $val; ?>" <?= set_select('jabatan_struktural', $val, $jab_struktural == $val); ?>><?= $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Pangkat / Golongan</label>
                            <input type="text" name="pangkat" class="form-control form-control-dark" value="<?= set_value('pangkat', $is_edit ? $dsn->pangkat : ''); ?>" placeholder="Misal: III/b">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Program Studi</label>
                            <input type="text" name="prodi" class="form-control form-control-dark" value="<?= set_value('prodi', $is_edit ? $dsn->prodi : 'Teknik Informatika'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Fakultas</label>
                            <input type="text" name="fakultas" class="form-control form-control-dark" value="<?= set_value('fakultas', $is_edit ? $dsn->fakultas : 'Fakultas Ilmu Komputer'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Kuota Bimbingan Skripsi</label>
                            <input type="number" name="kuota" class="form-control form-control-dark" value="<?= set_value('kuota', $is_edit ? $dsn->kuota_bimbingan : 10); ?>" min="1" max="50">
                        </div>

                        <!-- Kontak & Akun -->
                        <div class="col-12 mt-4">
                            <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-user-circle me-2"></i>Akun System & Kontak</h6>
                        </div>
                        <?php if(!$is_edit): ?>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control form-control-dark" value="<?= set_value('username'); ?>" required>
                        </div>
                        <?php else: ?>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control form-control-dark" value="<?= set_value('username', $dsn->username); ?>" required>
                        </div>
                        <?php endif; ?>

                        <div class="col-md-6">
                            <label class="form-label form-label-dark">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-dark" value="<?= set_value('email', $is_edit ? $dsn->user_email : ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-dark">No. HP / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="no_hp" class="form-control form-control-dark" value="<?= set_value('no_hp', $is_edit ? $dsn->no_hp : ''); ?>" required>
                        </div>

                        <?php if($is_edit): ?>
                        <div class="col-md-6 mt-3">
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
                        <div class="col-md-6">
                            <label class="form-label-dark">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-glass-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control-dark border-start-0" placeholder="Biarkan kosong untuk 'password123'">
                                <button type="button" class="btn btn-glass border-start-0" onclick="togglePassword('password')">
                                    <i class="fas fa-eye" id="toggle-icon-password"></i>
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-accent px-4"><i class="fas fa-save me-2"></i>Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Panel Keahlian & Jurnal (Hanya saat edit) -->
    <?php if($is_edit): ?>
    <div class="col-lg-5">
        <!-- Bidang Keahlian -->
        <div class="card-glass mb-4">
            <div class="card-header">
                <span><i class="fas fa-tags me-2"></i>Bidang Keahlian</span>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/dosen/add_keahlian/'.$dsn->id); ?>" method="post" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control form-control-dark" placeholder="Masukkan keyword (misal: Machine Learning)" required>
                        <button class="btn btn-accent" type="submit"><i class="fas fa-plus"></i></button>
                    </div>
                </form>

                <div class="d-flex flex-wrap gap-2">
                    <?php if(!empty($keahlian)): foreach($keahlian as $k): ?>
                        <div class="badge bg-secondary border border-secondary p-2 d-flex align-items-center gap-2">
                            <?= $k->keyword; ?>
                            <a href="<?= base_url('admin/dosen/delete_keahlian/'.$dsn->id.'/'.$k->id); ?>" class="text-danger" onclick="return confirm('Hapus keyword ini?')"><i class="fas fa-times"></i></a>
                        </div>
                    <?php endforeach; else: ?>
                        <p class="text-muted mb-0 mx-auto py-2"><small>Belum ada bidang keahlian</small></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Jurnal / Publikasi -->
        <div class="card-glass">
            <div class="card-header">
                <span><i class="fas fa-book me-2"></i>Publikasi Jurnal Terbaru</span>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/dosen/add_jurnal/'.$dsn->id); ?>" method="post" class="mb-3">
                    <p class="text-muted" style="font-size:0.8rem;margin-bottom:0.4rem;">Untuk meningkatkan akurasi sistem rekomendasi Dosen Pembimbing</p>
                    <div class="input-group mb-2">
                        <input type="text" name="judul" class="form-control form-control-dark" placeholder="Judul Artikel / Publikasi" required>
                    </div>
                    <div class="input-group">
                        <input type="number" name="tahun" class="form-control form-control-dark" placeholder="Tahun" value="<?= date('Y'); ?>" required>
                        <input type="url" name="url" class="form-control form-control-dark" placeholder="Link URL Jurnal (opsional)">
                        <button class="btn btn-accent" type="submit"><i class="fas fa-plus"></i></button>
                    </div>
                </form>

                <div class="list-group list-group-flush rounded border border-secondary mt-3">
                    <?php if(!empty($jurnal)): foreach($jurnal as $j): ?>
                        <div class="list-group-item bg-transparent text-dark border-secondary p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1" style="font-size:0.85rem;"><?= $j->judul; ?></h6>
                                    <div class="d-flex gap-2 text-muted" style="font-size:0.75rem;">
                                        <span><i class="far fa-calendar-alt me-1"></i><?= $j->tahun; ?></span>
                                        <?php if($j->url): ?>
                                        <span><a href="<?= $j->url; ?>" target="_blank" class="text-info"><i class="fas fa-link me-1"></i>Lihat Link</a></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a href="<?= base_url('admin/dosen/delete_jurnal/'.$dsn->id.'/'.$j->id); ?>" class="text-danger" onclick="return confirm('Hapus jurnal ini?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="text-center py-3 text-muted"><small>Belum ada publikasi jurnal</small></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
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
