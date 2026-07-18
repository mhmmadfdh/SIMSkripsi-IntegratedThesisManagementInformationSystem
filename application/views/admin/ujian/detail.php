<div class="page-header">
    <div>
        <a href="<?= base_url('admin/ujian'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Penjadwalan & Penunjukan Penguji</h1>
        <p class="page-subtitle">Atur ruang, tanggal, dan dosen penguji untuk ujian/seminar mahasiswa ini.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Info Pendaftar -->
    <div class="col-lg-5">
        <div class="card-glass position-sticky" style="top:2rem;">
            <div class="card-header border-bottom border-secondary text-dark fw-bold">
                <i class="fas fa-user-graduate text-accent me-2"></i>Data Pendaftar
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <span class="badge bg-primary px-3 py-2 fs-6 mb-3 rounded-pill text-uppercase"><?= str_replace('_', ' ', $pendaftaran->jenis); ?></span>
                    <h5 class="text-dark mb-0"><?= $pendaftaran->mhs_nama; ?></h5>
                    <p class="text-muted"><?= $pendaftaran->nim; ?></p>
                </div>

                <div class="mb-3">
                    <label class="text-muted d-block text-uppercase mb-1" style="font-size:0.7rem;">Judul Skripsi</label>
                    <div class="text-dark fw-medium" style="font-size:0.85rem; line-height:1.5;"><?= $pendaftaran->judul; ?></div>
                </div>

                <div class="mb-3 border-top border-secondary pt-3">
                    <label class="text-muted d-block text-uppercase mb-2" style="font-size:0.7rem;">Validasi Dosen P.</label>
                    <div class="d-flex align-items-center mb-1">
                        <div class="me-3">Status: <?= status_badge($pendaftaran->status_dosen); ?></div>
                    </div>
                    <?php if($pendaftaran->status_dosen == 'menunggu'): ?>
                        <small class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i> Pendaftaran belum di-ACC oleh dosen pembimbing. Disarankan menunggu/mengonfirmasi dosen pembimbing sebelum menjadwalkan.</small>
                    <?php endif; ?>
                </div>

                <div class="mb-3 border-top border-secondary pt-3 d-grid gap-2">
                    <label class="text-muted d-block text-uppercase mb-2" style="font-size:0.7rem;">File Berkas Pendaftaran</label>
                    <?php if($pendaftaran->file_draft): ?>
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_draft); ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill"><i class="fas fa-file-pdf me-1"></i> Draft Proposal/Skripsi</a>
                    <?php else: ?>
                        <span class="text-muted fst-italic ms-2"><small>Tidak ada draft</small></span>
                    <?php endif; ?>
                    
                    <?php if($pendaftaran->file_persetujuan): ?>
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_persetujuan); ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill mt-2"><i class="fas fa-file-signature me-1"></i> Lembar Persetujuan/Syarat</a>
                    <?php endif; ?>

                    <?php if($pendaftaran->jenis == 'ujian_skripsi'): ?>
                        <div class="mt-4 p-3 bg-light bg-opacity-50 rounded border border-secondary border-opacity-25">
                            <label class="text-primary d-block text-uppercase mb-3 fw-bold" style="font-size:0.75rem;"><i class="fas fa-clipboard-check me-2"></i>15 Syarat Munaqosyah</label>
                            
                            <?php if(!empty($berkas_syarat)): ?>
                                <ul class="list-unstyled mb-0" style="font-size:0.8rem;">
                                    <?php foreach($berkas_syarat as $idx => $berkas): ?>
                                        <li class="mb-2 d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25 pb-2">
                                            <span class="text-muted fw-medium"><?= $berkas->nama_syarat; ?></span>
                                            <?= $berkas->file_path ? '<a href="'.base_url('uploads/'.$berkas->file_path).'" target="_blank" class="badge bg-info text-decoration-none px-3 py-2"><i class="fas fa-search me-1"></i>Lihat Berkas</a>' : '<span class="badge bg-danger">Belum</span>'; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                
                                <!-- Tombol Validasi Syarat -->
                                <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                                    <?php if(isset($pendaftaran->is_syarat_valid) && $pendaftaran->is_syarat_valid): ?>
                                        <div class="alert alert-success py-2 mb-0" style="font-size:0.85rem;">
                                            <i class="fas fa-check-double me-1"></i> <strong>Syarat telah divalidasi oleh Prodi.</strong> Penjadwalan diperbolehkan.
                                        </div>
                                    <?php else: ?>
                                        <a href="<?= base_url('admin/ujian/validasi_syarat/'.$pendaftaran->id); ?>" class="btn btn-primary w-100" onclick="return confirm('Pastikan Anda sudah memeriksa seluruh 15 berkas syarat. Validasi syarat Munaqosyah?')">
                                            <i class="fas fa-clipboard-check me-1"></i> Validasi Semua Syarat Munaqosyah
                                        </a>
                                        <small class="text-danger d-block mt-2"><i class="fas fa-lock me-1"></i>Penjadwalan terkunci hingga syarat divalidasi.</small>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning py-2 mb-0" style="font-size:0.8rem;">
                                    <i class="fas fa-info-circle me-1"></i> Berkas Munaqosyah belum diunggah atau tidak ditemukan.
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Form Penjadwalan -->
    <div class="col-lg-7">
        <div class="card-glass" style="<?= $pendaftaran->status_admin == 'dijadwalkan' ? 'border-color: rgba(16, 185, 129, 0.4); box-shadow: 0 0 20px rgba(16,185,129,0.1);' : 'border-color: rgba(99, 102, 241, 0.4);' ?>">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span class="fs-6 fw-bold"><i class="fas fa-calendar-alt text-primary me-2"></i>Form Penjadwalan</span>
                <?php if($pendaftaran->status_admin == 'dijadwalkan'): ?>
                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Telah Terjadwal</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-4">
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/ujian/jadwalkan/'.$pendaftaran->id); ?>" method="post">
                    <div class="row g-3">
                        <div class="col-12 mt-2">
                            <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-clock me-2"></i>Waktu & Tempat</h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-bold">Tanggal & Waktu Ujian <span class="text-danger">*</span></label>
                            <?php 
                                $val_jadwal = date('Y-m-d\TH:i');
                                if($pendaftaran->tanggal && $pendaftaran->waktu_mulai) {
                                    $val_jadwal = date('Y-m-d\TH:i', strtotime($pendaftaran->tanggal . ' ' . $pendaftaran->waktu_mulai));
                                }
                            ?>
                            <input type="datetime-local" name="jadwal_ujian" class="form-control bg-light text-dark border-secondary" value="<?= $val_jadwal; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-bold">Ruangan / Tempat <span class="text-danger">*</span></label>
                            <input type="text" name="ruangan" class="form-control bg-light text-dark border-secondary" placeholder="Contoh: R. Sidang 01 / Zoom Meeting" value="<?= $pendaftaran->ruangan; ?>" required>
                        </div>

                        <div class="col-12 mt-4">
                            <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-users me-2"></i>Penunjukan Dosen Penguji</h6>
                            <p class="text-muted" style="font-size:0.8rem;">Dosen pembimbing 1 (jika ada) disarankan menjadi penguji 1 (khusus seminar).</p>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-dark fw-bold">Dosen Penguji 1 (Ketua / Pembimbing)</label>
                            <select name="penguji1_id" class="form-select bg-light text-dark border-secondary select2">
                                <option value="">-- Pilih Dosen Penguji 1 --</option>
                                <?php foreach($dosen_list as $d): ?>
                                    <!-- Default pilih dosen pembimbing mhs jika pertama kali dijadwalkan -->
                                    <?php $selected1 = ($pendaftaran->penguji1_id == $d->id) || (!$pendaftaran->penguji1_id && $pendaftaran->dosen_pembimbing1_id == $d->id) ? 'selected' : ''; ?>
                                    <option value="<?= $d->id; ?>" <?= $selected1; ?>>
                                        <?= $d->nama; ?> <?= ($pendaftaran->dosen_pembimbing1_id == $d->id) ? '(Pembimbing)' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-dark fw-bold">Dosen Penguji 2</label>
                            <select name="penguji2_id" class="form-select bg-light text-dark border-secondary select2" required>
                                <option value="">-- Pilih Dosen Penguji 2 --</option>
                                <?php foreach($dosen_list as $d): ?>
                                    <option value="<?= $d->id; ?>" <?= ($pendaftaran->penguji2_id == $d->id) ? 'selected' : ''; ?>><?= $d->nama; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12" id="slot_penguji3">
                            <label class="form-label text-dark fw-bold">Dosen Penguji 3</label>
                            <select name="penguji3_id" class="form-select bg-light text-dark border-secondary select2">
                                <option value="">-- Pilih Dosen Penguji 3 --</option>
                                <?php foreach($dosen_list as $d): ?>
                                    <option value="<?= $d->id; ?>" <?= ($pendaftaran->penguji3_id == $d->id) ? 'selected' : ''; ?>><?= $d->nama; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12" id="slot_penguji4">
                            <label class="form-label text-dark fw-bold">Dosen Penguji 4</label>
                            <select name="penguji4_id" class="form-select bg-light text-dark border-secondary select2">
                                <option value="">-- Pilih Dosen Penguji 4 --</option>
                                <?php foreach($dosen_list as $d): ?>
                                    <option value="<?= $d->id; ?>" <?= (isset($pendaftaran->penguji4_id) && $pendaftaran->penguji4_id == $d->id) ? 'selected' : ''; ?>><?= $d->nama; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 text-end mt-4 pt-3 border-top border-secondary">
                            <?php 
                                $syarat_terkunci = ($pendaftaran->jenis == 'ujian_skripsi' && (!isset($pendaftaran->is_syarat_valid) || !$pendaftaran->is_syarat_valid));
                            ?>
                            <button type="submit" class="btn btn-accent px-4 fw-bold <?= $syarat_terkunci ? 'disabled' : ''; ?>" <?= $syarat_terkunci ? 'disabled' : ''; ?> onclick="return confirm('Simpan dan publikasikan jadwal ke dosen terkait serta mahasiswa?')">
                                <i class="fas fa-save me-2"></i>Simpan & Publikasikan Jadwal
                            </button>
                            <?php if($syarat_terkunci): ?>
                                <div class="text-danger small mt-2"><i class="fas fa-lock me-1"></i>Validasi syarat Munaqosyah terlebih dahulu di panel kiri.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if($pendaftaran->status_admin == 'dijadwalkan' && $pendaftaran->jenis == 'seminar_proposal'): ?>
<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="card-glass border-success border-opacity-50" style="box-shadow: 0 0 20px rgba(16,185,129,0.1);">
            <div class="card-header text-success fw-bold"><i class="fas fa-check-double me-2"></i>Validasi Akhir (Penerimaan Hardcopy 3 Rangkap)</div>
            <div class="card-body">
                <?php 
                    $acc1 = $pendaftaran->acc_proposal_p1;
                    $acc2 = $pendaftaran->acc_proposal_p2;
                    $all_acc = ($acc1 && $acc2);
                ?>
                <div class="mb-3 d-flex gap-3">
                    <div class="p-2 border rounded <?= $acc1 ? 'border-success bg-success bg-opacity-10' : 'border-secondary'; ?> flex-grow-1">
                        <small class="text-muted d-block">Sign-off Penguji 1:</small>
                        <span class="<?= $acc1 ? 'text-success fw-bold' : 'text-danger'; ?>">
                            <?= $acc1 ? '<i class="fas fa-check-circle me-1"></i>Signed ('.date('d/m/y', strtotime($acc1)).')' : '<i class="fas fa-clock me-1"></i>Belum ACC'; ?>
                        </span>
                    </div>
                    <div class="p-2 border rounded <?= $acc2 ? 'border-success bg-success bg-opacity-10' : 'border-secondary'; ?> flex-grow-1">
                        <small class="text-muted d-block">Sign-off Penguji 2:</small>
                        <span class="<?= $acc2 ? 'text-success fw-bold' : 'text-danger'; ?>">
                            <?= $acc2 ? '<i class="fas fa-check-circle me-1"></i>Signed ('.date('d/m/y', strtotime($acc2)).')' : '<i class="fas fa-clock me-1"></i>Belum ACC'; ?>
                        </span>
                    </div>
                </div>

                <form action="<?= base_url('admin/ujian/terbitkan_sk/'.$pendaftaran->id); ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold small">Upload Scan SK Pembimbing (PDF)</label>
                        <input type="file" name="file_sk" class="form-control bg-light text-dark border-secondary form-control-sm" accept=".pdf" <?= !$all_acc ? 'disabled' : 'required'; ?>>
                    </div>
                    <button type="submit" class="btn btn-success <?= !$all_acc ? 'disabled' : ''; ?>" <?= !$all_acc ? 'disabled' : ''; ?> onclick="return confirm('Proses ini akan mengubah status mahasiswa ke Bimbingan. Lanjutkan?')">
                        <i class="fas fa-file-signature me-2"></i>Validasi Proposal & Terbitkan SK
                    </button>
                    <?php if(!$all_acc): ?>
                        <div class="mt-2 text-danger small italic"><i class="fas fa-info-circle me-1"></i>Menunggu ACC perbaikan dari kedua tim penguji seminar untuk menerbitkan SK.</div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if(in_array($pendaftaran->status_admin, ['dijadwalkan','selesai']) && in_array($pendaftaran->jenis, ['ujian_skripsi','ujian_komprehensif','seminar_proposal'])): ?>
<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="card-glass border-primary border-opacity-50" style="box-shadow: 0 0 20px rgba(99,102,241,0.1);">
            <div class="card-header text-primary fw-bold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-star me-2"></i>Input Nilai Per Penguji (Oleh Admin/Staff)</span>
                <?php if($pendaftaran->nilai_official): ?>
                    <span class="badge bg-success fs-6 px-3 py-2 rounded-pill">Rata-rata: <?= $pendaftaran->nilai_official; ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <p style="font-size:0.85rem;" class="text-dark mb-4">Masukkan nilai dari masing-masing Dosen Penguji berdasarkan Berita Acara (BA) hasil sidang. Sistem akan menghitung rata-rata secara otomatis.</p>
                
                <form action="<?= base_url('admin/ujian/simpan_nilai_official/'.$pendaftaran->id); ?>" method="post">
                    <div class="row g-3">
                        <?php if(!empty($penguji_data)): ?>
                            <?php foreach($penguji_data as $idx => $pj): ?>
                                <div class="col-md-6">
                                    <div class="p-3 rounded border <?= $pj->nilai_angka ? 'border-success bg-success bg-opacity-10' : 'border-secondary bg-light bg-opacity-50'; ?>">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge <?= $pj->nilai_angka ? 'bg-success' : 'bg-secondary'; ?> me-2 rounded-circle" style="width:28px;height:28px;line-height:28px;text-align:center;font-size:0.8rem;"><?= $idx; ?></span>
                                            <div>
                                                <div class="fw-bold text-dark" style="font-size:0.9rem;"><?= $pj->nama; ?></div>
                                                <small class="text-muted">Penguji <?= $idx; ?><?= $idx == 1 ? ' (Ketua)' : ''; ?></small>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label text-dark fw-bold small mb-1">Nilai Angka (0 - 100)</label>
                                            <input type="number" step="0.01" min="0" max="100" name="nilai_penguji_<?= $idx; ?>" 
                                                class="form-control bg-white text-dark border-secondary fw-bold text-center nilai-input" 
                                                style="font-size:1.5rem; height:50px;" 
                                                value="<?= $pj->nilai_angka; ?>" placeholder="0" required>
                                        </div>
                                        <div>
                                            <label class="form-label text-muted small mb-1">Catatan Revisi (Opsional)</label>
                                            <textarea name="catatan_penguji_<?= $idx; ?>" class="form-control bg-white text-dark border-secondary" rows="2" style="font-size:0.8rem;" placeholder="Catatan dari penguji <?= $idx; ?>..."><?= $pj->catatan_revisi && $pj->catatan_revisi != '-' ? htmlspecialchars($pj->catatan_revisi) : ''; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-warning py-2 mb-0" style="font-size:0.85rem;">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Belum ada dosen penguji yang ditunjuk. Silakan simpan jadwal dan penguji terlebih dahulu.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if(!empty($penguji_data)): ?>
                        <!-- Preview Rata-Rata -->
                        <div class="mt-4 p-3 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded text-center">
                            <small class="text-primary text-uppercase fw-bold d-block mb-1">Rata-Rata Nilai (Otomatis)</small>
                            <span id="preview-rata-rata" class="fw-bold text-primary" style="font-size:2.5rem;">
                                <?= $pendaftaran->nilai_official ? $pendaftaran->nilai_official : '—'; ?>
                            </span>
                        </div>

                        <div class="text-end pt-3 mt-3 border-top border-secondary">
                            <button type="submit" class="btn btn-primary px-4 fw-bold" onclick="return confirm('Simpan nilai per-penguji dan hitung rata-rata? Status ujian akan diubah menjadi SELESAI.')">
                                <i class="fas fa-save me-2"></i>Simpan Nilai & Selesaikan Ujian
                            </button>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Panel Pasca Ujian (Pengesahan Offline) -->
<?php if($pendaftaran->status_admin == 'selesai' && $pendaftaran->jenis == 'ujian_skripsi' && $pendaftaran->file_final_a4): ?>
<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="card-glass border-warning border-opacity-50" style="box-shadow: 0 0 20px rgba(245,158,11,0.1);">
            <div class="card-header text-warning fw-bold"><i class="fas fa-file-signature me-2"></i>Verifikasi Pasca Ujian (Pengesahan)</div>
            <div class="card-body">
                
                <!-- Step 7/8: File A4 TTD Admin -->
                <div class="mb-4 pb-3 border-bottom border-secondary">
                    <h6 class="text-dark fw-bold mb-2">1. Draft A4 (Revisi Mahasiswa)</h6>
                    <p class="text-muted small mb-3">Mahasiswa telah mengirimkan draft revisi (tanpa TTD). Unduh, bubuhkan tanda tangan Prodi/Dekan (offline/online), lalu unggah kembali agar mahasiswa bisa mencetaknya.</p>
                    
                    <div class="d-flex align-items-center mb-3">
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_final_a4); ?>" target="_blank" class="btn btn-outline-primary btn-sm me-3">
                            <i class="fas fa-download me-1"></i> Download Draft Mahasiswa
                        </a>
                        <?php if(isset($pendaftaran->file_final_a4_signed) && $pendaftaran->file_final_a4_signed): ?>
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> File TTD telah dikembalikan ke Mahasiswa</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Menunggu balasan Prodi</span>
                        <?php endif; ?>
                    </div>

                    <form action="<?= base_url('admin/ujian/upload_a4_signed/'.$pendaftaran->id); ?>" method="post" enctype="multipart/form-data">
                        <label class="form-label text-dark fw-bold small">Unggah Balasan (Draft A4 Bertanda Tangan)</label>
                        <div class="input-group input-group-sm">
                            <input type="file" name="file_final_a4_signed" class="form-control bg-light text-dark border-secondary" accept=".pdf" required>
                            <button class="btn btn-warning text-dark fw-bold" type="submit"><i class="fas fa-upload me-1"></i> Kirim ke Mahasiswa</button>
                        </div>
                    </form>
                </div>

                <!-- Step 9/10: Skripsi Cetak -->
                <?php if(isset($pendaftaran->file_skripsi_cetak) && $pendaftaran->file_skripsi_cetak): ?>
                <div>
                    <h6 class="text-dark fw-bold mb-2">2. Verifikasi Skripsi Cetak (Final)</h6>
                    <p class="text-muted small mb-3">Mahasiswa telah mengunggah scan skripsi yang sudah dicetak dan ditandatangani basah secara lengkap.</p>
                    
                    <div class="d-flex align-items-center mb-3">
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_skripsi_cetak); ?>" target="_blank" class="btn btn-outline-success btn-sm me-3">
                            <i class="fas fa-search me-1"></i> Cek Scan Skripsi Cetak
                        </a>
                        <?php if(isset($pendaftaran->is_cetak_valid) && $pendaftaran->is_cetak_valid): ?>
                            <span class="badge bg-success px-3 py-2 fs-6"><i class="fas fa-trophy me-1 text-warning"></i> SKRIPSI SELESAI & VALID</span>
                        <?php else: ?>
                            <span class="badge bg-danger"><i class="fas fa-exclamation-circle me-1"></i> Belum Divalidasi</span>
                        <?php endif; ?>
                    </div>

                    <?php if(!isset($pendaftaran->is_cetak_valid) || !$pendaftaran->is_cetak_valid): ?>
                    <form action="<?= base_url('admin/ujian/validasi_cetak_final/'.$pendaftaran->id); ?>" method="post">
                        <button type="submit" class="btn btn-success fw-bold w-100" onclick="return confirm('Apakah Anda yakin skripsi cetak ini sudah lengkap tandatangannya? Status mahasiswa akan menjadi LULUS SKRIPSI.')">
                            <i class="fas fa-check-double me-2"></i>Validasi Cetak (Tandai Selesai)
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.nilai-input');
    const preview = document.getElementById('preview-rata-rata');
    
    function updateAverage() {
        let total = 0, count = 0;
        inputs.forEach(function(inp) {
            const val = parseFloat(inp.value);
            if(!isNaN(val) && val >= 0) {
                total += val;
                count++;
            }
        });
        if(count > 0) {
            preview.textContent = (total / count).toFixed(2);
        } else {
            preview.textContent = '—';
        }
    }
    
    inputs.forEach(function(inp) {
        inp.addEventListener('input', updateAverage);
    });
});
</script>
<?php endif; ?>

<!-- Tambahkan push select2 script di footer agar lebih mudah pencarian dosen jika banyak -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const jenis = "<?= $pendaftaran->jenis; ?>";
        const slot3 = document.getElementById('slot_penguji3');
        const slot4 = document.getElementById('slot_penguji4');

        if (jenis === 'seminar_proposal') {
            slot3.style.display = 'none';
            slot4.style.display = 'none';
        } else if (jenis === 'skripsi') {
            slot3.style.display = 'block';
            slot4.style.display = 'block';
        }
    });
</script>
