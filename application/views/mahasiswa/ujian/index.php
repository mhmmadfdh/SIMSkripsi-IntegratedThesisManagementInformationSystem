<div class="page-header">
    <div>
        <h1 class="page-title">Pendaftaran & Jadwal Ujian</h1>
        <p class="page-subtitle">Daftar seminar proposal, ujian komprehensif, dan sidang skripsi.</p>
    </div>
</div>

<?php if(!$judul_aktif): ?>
    <div class="alert alert-warning alert-glass">
        <i class="fas fa-exclamation-triangle me-2 text-warning" style="font-size:1.5rem; vertical-align:middle;"></i>
        Anda belum memiliki judul skripsi yang disetujui, sehingga belum bisa mendaftar ujian.
    </div>
<?php else: ?>
    <div class="row g-4">
        <!-- Kolom Kiri: Form Pendaftaran -->
        <div class="col-lg-4">
            <div class="card-glass position-sticky" style="top:2rem;">
                <div class="card-header border-bottom border-secondary">
                    <span class="fs-6 fw-bold"><i class="fas fa-file-signature text-accent me-2"></i>Form Pendaftaran Baru</span>
                </div>
                <div class="card-body">
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success bg-success bg-opacity-10 text-success py-2 mb-3" style="font-size:0.85rem;">
                            <?= $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-10 text-danger py-2 mb-3" style="font-size:0.85rem;">
                            <?= $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('mahasiswa/ujian/daftar'); ?>" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label form-label-dark">Jenis Seminar / Ujian <span class="text-danger">*</span></label>
                            <select name="jenis_ujian" id="jenis_ujian_select" class="form-select form-select-dark" required>
                                <option value="">-- Pilih Ujian --</option>
                                <option value="ujian_komprehensif">Ujian Komprehensif</option>
                                <option value="ujian_skripsi" <?= !$mhs->acc_skripsi_at ? 'disabled' : ''; ?>>Sidang Skripsi Akhir <?= !$mhs->acc_skripsi_at ? '(Belum ACC Pembimbing)' : ''; ?></option>
                            </select>
                            <?php if(!$mhs->acc_skripsi_at): ?>
                                <small class="text-warning" style="font-size:0.7rem;"><i class="fas fa-info-circle me-1"></i> Sidang skripsi hanya terbuka jika sudah di-ACC pembimbing di menu Bimbingan.</small>
                            <?php endif; ?>
                        </div>


                        <!-- Info: 15 syarat diisi setelah daftar -->
                        <div id="info_skripsi" style="display:none;" class="alert alert-info bg-primary bg-opacity-10 text-primary border-primary border-opacity-25 py-2 mb-3" style="font-size:0.8rem;">
                            <i class="fas fa-info-circle me-1"></i> <strong>Sidang Skripsi:</strong> Daftar dulu dengan upload draft. Kemudian unggah 15 syarat Munaqosyah di langkah berikutnya.
                        </div>


                        <div class="mb-3">
                            <label class="form-label form-label-dark">Upload Draft Dokumen (PDF) <span class="text-danger">*</span></label>
                            <input type="file" name="file_draft" class="form-control form-control-dark" accept=".pdf" required>
                            <small class="text-muted" style="font-size:0.75rem;">Proposal / Full Draft Skripsi sesuai ujian yang dipilih. Max 10MB.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-dark">Surat Persetujuan Pembimbing / Syarat (PDF/IMG)</label>
                            <input type="file" name="file_persetujuan" class="form-control form-control-dark" accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted" style="font-size:0.75rem;">Scan lembar persetujuan yang ditandatangani. (Jika disyaratkan kampus)</small>
                        </div>

                        <button type="submit" class="btn btn-accent w-100" onclick="return confirm('Pastikan file draft yang diupload sudah final. Lanjutkan pendaftaran?')">
                            <i class="fas fa-paper-plane me-2"></i>Daftar Ujian
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Histori & Jadwal -->
        <div class="col-lg-8">
            <div class="card-glass">
                <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                    <span class="fs-6 fw-bold"><i class="fas fa-calendar-alt text-accent me-2"></i>Status Pendaftaran & Jadwal</span>
                </div>
                <div class="card-body p-4">
                    <?php if(empty($ujian_list)): ?>
                        <div class="empty-state">
                            <i class="fas fa-id-card-alt text-muted mb-3" style="font-size:3rem; opacity:0.3;"></i>
                            <h6>Belum ada riwayat pendaftaran ujian.</h6>
                        </div>
                    <?php else: ?>
                        <?php foreach($ujian_list as $u): ?>
                            <div class="bg-glass-light p-4 rounded mb-4 border border-secondary border-opacity-25 position-relative">
                                
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="text-accent fw-bold mb-1">
                                            <?= 
                                                $u->jenis == 'seminar_proposal' ? 'Seminar Proposal' : 
                                                ($u->jenis == 'ujian_komprehensif' ? 'Ujian Komprehensif' : 'Sidang Skripsi'); 
                                            ?>
                                        </h5>
                                        <small class="text-muted"><i class="far fa-clock me-1"></i>Didaftarkan pada: <?= tgl_indo($u->created_at); ?></small>
                                    </div>
                                    <div class="text-end">
                                        <?php if(isset($u->nilai_official) && $u->nilai_official > 0): ?>
                                            <div class="mb-2">
                                                <span style="font-size:0.7rem;" class="text-muted text-uppercase d-block mb-1">Nilai Akhir</span>
                                                <div class="badge bg-success py-2 px-3 fs-6">
                                                    <i class="fas fa-star me-1 text-warning"></i> <?= $u->nilai_official; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="mb-1">
                                            <span style="font-size:0.7rem;" class="text-muted text-uppercase d-block mb-1">Status Dosen P.</span>
                                            <?= status_badge($u->status_dosen); ?>
                                        </div>
                                        <div>
                                            <span style="font-size:0.7rem;" class="text-muted text-uppercase d-block mb-1">Status Kaprodi/Jadwal</span>
                                            <?= status_badge($u->status_admin); ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Upload 15 Syarat Munaqosyah -->
                                <?php if($u->jenis == 'ujian_skripsi'): ?>
                                    <?php if($u->status_admin == 'menunggu'): ?>
                                        <div class="mt-4 pt-3 border-top border-primary border-opacity-50">
                                            <div class="alert alert-warning py-2 mb-0" style="font-size:0.85rem;">
                                                <i class="fas fa-clock me-1"></i> <strong>Menunggu ACC Prodi:</strong> Pendaftaran draft skripsi Anda sedang diverifikasi. Setelah di-ACC, form unggah 15 syarat Munaqosyah akan muncul di sini.
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="mt-4 pt-3 border-top border-primary border-opacity-50">
                                            <h6 class="text-primary mb-3"><i class="fas fa-file-upload me-2"></i>Langkah 2: Lengkapi 15 Syarat Munaqosyah</h6>
                                            <?php if(isset($u->is_syarat_valid) && $u->is_syarat_valid == 1): ?>
                                                <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-3 mb-3 text-center rounded">
                                                    <div class="mb-2"><i class="fas fa-check-circle fa-3x"></i></div>
                                                    <strong>15 Syarat Telah Divalidasi!</strong><br>
                                                    <span style="font-size:0.85rem;">Semua berkas syarat munaqosyah Anda telah lengkap dan divalidasi (di-ACC) oleh Prodi. Pendaftaran Anda kini siap dijadwalkan.</span>
                                                </div>
                                            <?php else: ?>
                                                <div class="alert alert-info bg-info bg-opacity-10 text-info border-info border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                                    <i class="fas fa-info-circle me-1"></i> Pendaftaran telah di-ACC. Silakan unggah 15 syarat dokumen munaqosyah di bawah ini agar pendaftaran Anda dapat dijadwalkan oleh Prodi.
                                                </div>
                                                <form action="<?= base_url('mahasiswa/ujian/upload_syarat/'.$u->id); ?>" method="post" enctype="multipart/form-data" class="bg-dark bg-opacity-25 p-3 rounded border border-secondary">
                                                    <?php 
                                                    $syarat_list = [
                                                        'kartu_bimbingan' => '1. Kartu bimbingan (Ttd 2 pembimbing & Kaprodi)',
                                                        'pengantar_pembimbing' => '2. Pengantar dari pembimbing',
                                                        'bukti_spp' => '3. Asli Bukti bayar SPP (Smt 1-Akhir)',
                                                        'khs_krs' => '4. Asli KHS & KRS (Smt 1-Akhir)',
                                                        'kartu_kendali_seminar' => '5. Kartu kendali seminar (Ttd Kaprodi)',
                                                        'foto_ktm' => '6. Foto KTM',
                                                        'ktp_kk' => '7. Fotokopi KTP & KK',
                                                        'cek_plagiasi' => '8. Cek Plagiasi (Ttd Pejabat)',
                                                        'pratranskrip' => '9. Asli Pratranskrip akademik',
                                                        'skek' => '10. SKEK (Ttd Pejabat)',
                                                        'nilai_komprehensif' => '11. Asli Nilai Ujian Komprehensif',
                                                        'toefl_toafl' => '12. Sertifikat TOEFL & TOAFL',
                                                        'surat_pernyataan' => '13. Surat pernyataan skripsi (Meterai 10.000)',
                                                        'bukti_siakad' => '14. Bukti mendaftar munaqosyah di SIAKAD',
                                                        'pas_foto' => '15. Pas Foto studio almamater merah 3x4'
                                                    ];
                                                    foreach($syarat_list as $name => $label): 
                                                    ?>
                                                        <div class="mb-3">
                                                            <label class="text-muted small d-block mb-1"><?= $label ?> <span class="text-danger">*</span></label>
                                                            <input type="file" name="syarat_<?= $name ?>" class="form-control form-control-sm form-control-dark" accept=".pdf,.jpg,.jpeg,.png" required>
                                                        </div>
                                                    <?php endforeach; ?>
                                                    <button type="submit" class="btn btn-primary mt-2"><i class="fas fa-upload me-2"></i>Unggah 15 Syarat</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>


                                <?php if($u->status_admin == 'dijadwalkan' || $u->status_admin == 'selesai'): ?>
                                    <div class="bg-primary bg-opacity-10 border border-primary p-3 rounded mt-3 row g-0 pb-0">
                                        <h6 class="text-primary mb-3 col-12"><i class="fas fa-calendar-check me-2"></i>Jadwal Pelaksanaan</h6>
                                        
                                        <?php if($u->tgl_ujian): ?>
                                        <div class="col-md-5 mb-3">
                                            <label class="text-muted d-block text-uppercase" style="font-size:0.7rem;">Waktu pelaksanaan</label>
                                            <div class="fw-bold text-white fs-5 mt-1"><?= date('d M Y, H:i', strtotime($u->tgl_ujian . ' ' . $u->waktu_mulai)); ?> WIB</div>
                                        </div>
                                        <div class="col-md-7 mb-3">
                                            <label class="text-muted d-block text-uppercase" style="font-size:0.7rem;">Ruangan / Tempat</label>
                                            <div class="fw-bold text-white fs-5 mt-1"><i class="fas fa-door-open me-2 text-primary"></i><?= $u->ruangan; ?></div>
                                        </div>
                                        <?php endif; ?>

                                        <div class="col-12 mt-2 pt-3 border-top border-primary border-opacity-25 pb-3">
                                            <label class="text-muted d-block text-uppercase mb-2" style="font-size:0.7rem;">Tim Penguji</label>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <?php if($u->p1_nama): ?><span class="badge bg-dark border border-secondary text-white-50 p-2"><span class="text-primary me-1">1:</span> <?= $u->p1_nama; ?></span><?php endif; ?>
                                                <?php if($u->p2_nama): ?><span class="badge bg-dark border border-secondary text-white-50 p-2"><span class="text-primary me-1">2:</span> <?= $u->p2_nama; ?></span><?php endif; ?>
                                                <?php if($u->p3_nama): ?><span class="badge bg-dark border border-secondary text-white-50 p-2"><span class="text-primary me-1">3:</span> <?= $u->p3_nama; ?></span><?php endif; ?>
                                                <?php if(isset($u->p4_nama) && $u->p4_nama): ?><span class="badge bg-dark border border-secondary text-white-50 p-2"><span class="text-primary me-1">4:</span> <?= $u->p4_nama; ?></span><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Bagian Revisi Seminar Jika Telah Dijadwalkan/Selesai -->
                                    <div class="mt-4 pt-3 border-top border-secondary">
                                        <h6 class="text-white mb-3"><i class="fas fa-edit text-accent me-2"></i>Revisi Pasca Seminar/Ujian</h6>
                                        <?php if($u->file_revisi_seminar): ?>
                                            <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-0" style="font-size:0.85rem;">
                                                <i class="fas fa-check-circle me-1"></i> File Revisi Anda telah diserahkan (Menunggu ACC Penguji).
                                                <a href="<?= base_url('uploads/'.$u->file_revisi_seminar); ?>" class="badge bg-success ms-2 text-white text-decoration-none" target="_blank">Lihat File</a>
                                                
                                                <form action="<?= base_url('mahasiswa/ujian/upload_revisi/'.$u->id); ?>" method="post" enctype="multipart/form-data" class="mt-3">
                                                    <div class="input-group input-group-sm">
                                                        <input type="file" name="file_revisi_seminar" class="form-control form-control-dark" accept=".pdf" required>
                                                        <button class="btn btn-outline-accent" type="submit">Update Revisi Baru</button>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-warning bg-warning bg-opacity-10 text-warning border-warning border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                                <i class="fas fa-info-circle me-1"></i> Setelah pelaksanaan ujian selesai, silakan unggah PDF revisi Anda di sini untuk divalidasi (ACC) oleh Dosen Penguji.
                                            </div>
                                            <form action="<?= base_url('mahasiswa/ujian/upload_revisi/'.$u->id); ?>" method="post" enctype="multipart/form-data">
                                                <div class="input-group input-group-sm">
                                                    <input type="file" name="file_revisi_seminar" class="form-control form-control-dark" accept=".pdf" required>
                                                    <button class="btn btn-accent" type="submit"><i class="fas fa-upload me-1"></i> Unggah Revisi</button>
                                                </div>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if($u->jenis == 'seminar_proposal' && ($u->status_admin == 'dijadwalkan' || $u->status_admin == 'selesai')): ?>
                                    <?php 
                                    // Jika status sudah 'selesai' (admin sudah input nilai), langsung buka tanpa perlu ACC dosen
                                    $acc_terpenuhi = ($u->status_admin == 'selesai') || ($u->acc_proposal_p1 && $u->acc_proposal_p2);
                                    ?>
                                    <?php if($acc_terpenuhi): ?>
                                    <!-- Step 7: Upload Proposal Final -->
                                    <div class="mt-4 pt-3 border-top border-success border-opacity-50">
                                        <h6 class="text-success mb-3"><i class="fas fa-file-upload me-2"></i>Langkah 7: Upload Bukti Revisi & BA Seminar</h6>
                                        <div class="alert alert-info bg-info bg-opacity-10 text-info border-info border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                            <i class="fas fa-check-double me-1"></i> Ujian telah selesai dan dinilai. 
                                            Silakan unggah <strong>proposal yang sudah ditandatangani penyeminar (penguji) beserta Berita Acara Seminar</strong> (gabung jadi 1 PDF) agar Program Studi dapat memproses SK Pembimbing.
                                        </div>
                                        <?php if(isset($mhs->catatan_dokumen) && $mhs->catatan_dokumen && empty($u->file_proposal_final)): ?>
                                            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-50 text-danger py-2 mb-3" style="font-size:0.85rem;">
                                                <strong><i class="fas fa-exclamation-triangle me-1"></i>Berkas Seminar Dikembalikan oleh Prodi:</strong><br>
                                                <?= nl2br($mhs->catatan_dokumen); ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if(isset($u->file_proposal_final) && $u->file_proposal_final): ?>
                                            <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-0" style="font-size:0.85rem;">
                                                <i class="fas fa-check-circle me-1"></i> Bukti revisi dan Berita Acara berhasil diunggah. Menunggu Program Studi memproses SK Pembimbing.
                                                <a href="<?= base_url('uploads/'.$u->file_proposal_final); ?>" class="badge bg-success ms-2 text-white text-decoration-none" target="_blank">Lihat File</a>
                                            </div>
                                            <form action="<?= base_url('mahasiswa/ujian/upload_proposal_final/'.$u->id); ?>" method="post" enctype="multipart/form-data" class="mt-2">
                                                <div class="input-group input-group-sm">
                                                    <input type="file" name="file_proposal_final" class="form-control form-control-dark" accept=".pdf" required>
                                                    <button class="btn btn-outline-success" type="submit">Update File</button>
                                                </div>
                                            </form>
                                        <?php else: ?>
                                            <form action="<?= base_url('mahasiswa/ujian/upload_proposal_final/'.$u->id); ?>" method="post" enctype="multipart/form-data">
                                                <div class="input-group input-group-sm">
                                                    <input type="file" name="file_proposal_final" class="form-control form-control-dark" accept=".pdf" required>
                                                    <button class="btn btn-success" type="submit"><i class="fas fa-upload me-1"></i> Unggah Berkas</button>
                                                </div>
                                                <small class="text-muted mt-1 d-block" style="font-size:0.75rem;">Upload PDF proposal revisi (ACC Penyeminar) dan Berita Acara. Max 10MB.</small>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <?php else: ?>
                                    <!-- Belum ACC oleh penguji -->
                                    <div class="mt-4 pt-3 border-top border-warning border-opacity-50">
                                        <h6 class="text-warning mb-3"><i class="fas fa-hourglass-half me-2"></i>Langkah 7: Upload Bukti Revisi & BA Seminar</h6>
                                        <div class="alert alert-warning bg-warning bg-opacity-10 text-warning border-warning border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                            <i class="fas fa-clock me-1"></i> Menunggu kedua penguji meng-ACC revisi proposal Anda. Setelah di-ACC, form upload Berita Acara Seminar akan aktif.
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if($u->status_dosen == 'ditolak'): ?>
                                    <div class="alert alert-danger alert-glass mt-3 py-2 mb-0" style="font-size:0.85rem;">
                                        <i class="fas fa-times me-1"></i> Pendaftaran ditolak dosen. Silahkan perbaiki syarat/draft dan daftar ulang.
                                    </div>
                                <?php endif; ?>

                                <!-- Bagian Draft Final A4 & Skripsi Cetak -->
                                <?php if($u->status_admin == 'selesai' && $u->jenis == 'ujian_skripsi'): ?>
                                    <div class="mt-4 pt-3 border-top border-primary border-opacity-50">
                                        <h6 class="text-primary mb-3"><i class="fas fa-file-signature me-2"></i>Step 7: Upload Revisi Draft A4 (Tanda Tangan Offline)</h6>
                                        
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <div class="alert alert-info bg-primary bg-opacity-10 text-primary border-primary border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                                    <i class="fas fa-info-circle me-1"></i> Silakan unggah draft revisi skripsi A4 Anda ke Admin Prodi. Setelah itu, Admin akan mengembalikan draft A4 yang sudah ditandatangani.
                                                </div>
                                                <?php if($u->file_final_a4): ?>
                                                    <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                                        <i class="fas fa-check-circle me-1"></i> Draft Revisi A4 telah diunggah. Menunggu balasan Admin.
                                                        <a href="<?= base_url('uploads/'.$u->file_final_a4); ?>" class="badge bg-success ms-2 text-white text-decoration-none" target="_blank">Lihat File A4</a>
                                                    </div>
                                                    <form action="<?= base_url('mahasiswa/ujian/upload_final_a4/'.$u->id); ?>" method="post" enctype="multipart/form-data">
                                                        <div class="input-group input-group-sm">
                                                            <input type="file" name="file_final_a4" class="form-control form-control-dark" accept=".pdf" required>
                                                            <button class="btn btn-outline-primary" type="submit">Update File A4</button>
                                                        </div>
                                                    </form>
                                                <?php else: ?>
                                                    <form action="<?= base_url('mahasiswa/ujian/upload_final_a4/'.$u->id); ?>" method="post" enctype="multipart/form-data">
                                                        <div class="input-group input-group-sm mb-3">
                                                            <input type="file" name="file_final_a4" class="form-control form-control-dark" accept=".pdf" required>
                                                            <button class="btn btn-primary" type="submit"><i class="fas fa-upload me-1"></i> Kirim ke Admin</button>
                                                        </div>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <?php if(isset($u->file_final_a4_signed) && $u->file_final_a4_signed): ?>
                                    <div class="mt-4 pt-3 border-top border-success border-opacity-50">
                                        <h6 class="text-success mb-3"><i class="fas fa-download me-2"></i>Step 8: Draft A4 Telah Ditandatangani Admin</h6>
                                        <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                            <i class="fas fa-check-double me-1"></i> Admin telah mengunggah kembali file A4 Anda yang sudah ditandatangani.
                                            <a href="<?= base_url('uploads/'.$u->file_final_a4_signed); ?>" class="badge bg-success ms-2 text-white text-decoration-none" target="_blank"><i class="fas fa-download me-1"></i>Download Draft Signed</a>
                                        </div>
                                        <p class="text-muted small"><strong>Langkah selanjutnya:</strong> Cetak file tersebut, lalu minta tanda tangan basah (offline) kepada seluruh dosen penguji.</p>
                                    </div>
                                    <?php endif; ?>

                                    <?php if(isset($u->file_final_a4_signed) && $u->file_final_a4_signed): ?>
                                    <div class="mt-4 pt-3 border-top border-warning border-opacity-50">
                                        <h6 class="text-warning mb-3"><i class="fas fa-print me-2"></i>Step 9: Upload Skripsi Cetak (Bertanda Tangan Lengkap)</h6>
                                        <div class="alert alert-warning bg-warning bg-opacity-10 text-warning border-warning border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                            <i class="fas fa-info-circle me-1"></i> Setelah mencetak dan mendapatkan tanda tangan basah dari semua penguji, *scan* hasilnya dan unggah di sini sebagai bukti final.
                                        </div>
                                        
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <?php if(isset($u->file_skripsi_cetak) && $u->file_skripsi_cetak): ?>
                                                    <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-3" style="font-size:0.85rem;">
                                                        <i class="fas fa-check-circle me-1"></i> Skripsi cetak telah diunggah. Menunggu verifikasi akhir Admin.
                                                        <a href="<?= base_url('uploads/'.$u->file_skripsi_cetak); ?>" class="badge bg-success ms-2 text-white text-decoration-none" target="_blank">Lihat File Cetak</a>
                                                    </div>
                                                <?php else: ?>
                                                    <form action="<?= base_url('mahasiswa/ujian/upload_skripsi_cetak/'.$u->id); ?>" method="post" enctype="multipart/form-data">
                                                        <div class="input-group input-group-sm">
                                                            <input type="file" name="file_skripsi_cetak" class="form-control form-control-dark" accept=".pdf" required>
                                                            <button class="btn btn-warning" type="submit"><i class="fas fa-upload me-1"></i> Unggah Scan Cetak</button>
                                                        </div>
                                                        <small class="text-muted mt-1 d-block" style="font-size:0.75rem;">Upload scan PDF skripsi lengkap. Max 10MB.</small>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <?php if(isset($u->is_cetak_valid) && $u->is_cetak_valid): ?>
                                            <div class="alert alert-success py-2 mt-4 mb-0" style="font-size:0.85rem;">
                                                <i class="fas fa-trophy me-1 text-warning"></i> <strong>STEP 10 (SELESAI):</strong> Selamat! Seluruh proses pengesahan skripsi telah dinyatakan VALID oleh Prodi.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<script>
    document.getElementById('jenis_ujian_select').addEventListener('change', function() {
        const infoSkripsi = document.getElementById('info_skripsi');
        if (this.value === 'ujian_skripsi') {
            infoSkripsi.style.display = 'block';
        } else {
            infoSkripsi.style.display = 'none';
        }
    });
</script>
<?php endif; ?>
