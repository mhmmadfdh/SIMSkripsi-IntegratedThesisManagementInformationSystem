<div class="page-header">
    <div>
        <a href="<?= base_url('dosen/ujian'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Penilaian <?= str_replace('_', ' ', ucwords($pendaftaran->jenis)); ?></h1>
        <p class="page-subtitle">Berikan nilai angka dan detail revisi untuk mahasiswa bimbingan/ujian ini.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Profil Mahasiswa & Ujian -->
    <div class="col-lg-4">
        <div class="card-glass position-sticky" style="top:2rem;">
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-placeholder-lg mx-auto mb-3" style="width:80px;height:80px;border-radius:20px;font-size:2rem;">
                        <?= strtoupper(substr($pendaftaran->mhs_nama, 0, 1)); ?>
                    </div>
                    <h5 class="text-dark mb-0 fw-bold"><?= $pendaftaran->mhs_nama; ?></h5>
                    <p class="text-muted"><?= $pendaftaran->nim; ?></p>
                </div>
                
                <h6 class="text-accent border-bottom border-secondary pb-2 mb-3"><i class="fas fa-info-circle me-1"></i> Detail Ujian</h6>
                <table class="table table-borderless text-dark" style="font-size:0.85rem;">
                    <tr>
                        <td class="px-0 pt-0 text-muted w-50">Jenis Ujian</td>
                        <td class="px-0 pt-0"><strong class="text-dark"><?= str_replace('_', ' ', strtoupper($pendaftaran->jenis)); ?></strong></td>
                    </tr>
                    <tr>
                        <td class="px-0 pt-0 text-muted">Tanggal Ujian</td>
                        <td class="px-0 pt-0 text-dark"><?= date('d M Y, H:i', strtotime($pendaftaran->tanggal . ' ' . $pendaftaran->waktu_mulai)); ?></td>
                    </tr>
                    <tr>
                        <td class="px-0 pt-0 text-muted">Ruangan</td>
                        <td class="px-0 pt-0 text-dark"><?= $pendaftaran->ruangan; ?></td>
                    </tr>
                </table>
                <div class="mt-2 mb-4">
                    <label class="text-muted d-block text-uppercase mb-1" style="font-size:0.7rem;">Judul Skripsi</label>
                    <div class="text-dark fw-medium" style="font-size:0.85rem; line-height:1.5;"><?= character_limiter($pendaftaran->judul, 100); ?></div>
                </div>

                <div class="d-grid gap-2 text-center">
                    <?php if($pendaftaran->file_draft): ?>
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_draft); ?>" target="_blank" class="btn btn-outline-info rounded-pill py-2 w-100 mb-2">
                            <i class="fas fa-file-pdf me-2"></i>Buka File Draft Mhs
                        </a>
                    <?php endif; ?>
                    <?php if(isset($pendaftaran->file_revisi_seminar) && $pendaftaran->file_revisi_seminar): ?>
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_revisi_seminar); ?>" target="_blank" class="btn btn-info rounded-pill py-2 w-100 mb-2">
                            <i class="fas fa-file-pdf me-2"></i>Buka File Revisi Pasca-Ujian
                        </a>
                    <?php endif; ?>
                    <?php if(isset($pendaftaran->file_final_a4) && $pendaftaran->file_final_a4): ?>
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_final_a4); ?>" target="_blank" class="btn btn-success rounded-pill py-2 w-100">
                            <i class="fas fa-file-signature me-2"></i>Buka Draft Final Skripsi (A4)
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Form Input Nilai -->
    <div class="col-lg-8">
        <div class="card-glass border-primary">
            <div class="card-header border-bottom border-secondary text-primary fw-bold">
                <i class="fas fa-edit me-2"></i>Form Input Nilai & Berita Acara
            </div>
            <div class="card-body p-4">
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success bg-success bg-opacity-10 text-success py-2 mb-4">
                        <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('dosen/ujian/simpan_nilai/'.$pendaftaran->id); ?>" method="post">
                    
                    <div class="alert alert-info py-2" style="font-size:0.85rem;">
                        <i class="fas fa-info-circle me-1"></i> Penilaian angka diinput secara terpusat oleh Admin Prodi. Anda cukup memberikan catatan revisi dan validasi ACC revisi di halaman ini.
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Catatan dan Lembar Revisi Dosen Penguji <span class="text-danger">*</span></label>
                        <textarea name="catatan_revisi" class="form-control bg-white text-dark font-monospace p-3 border-secondary" rows="8" placeholder="- Revisi Bab 2 landasan teori&#10;- Tambahkan referensi jurnal internasional&#10;- Perbaiki format penulisan Dapus..." required><?= $nilai_saya ? htmlspecialchars($nilai_saya->catatan_revisi) : ''; ?></textarea>
                        <small class="text-warning mt-2 d-block fw-medium"><i class="fas fa-info-circle me-1"></i>Catatan ini akan langsung masuk ke log riwayat revisi mahasiswa setelah disimpan.</small>
                    </div>

                    <?php if(isset($pendaftaran->file_revisi_seminar) && $pendaftaran->file_revisi_seminar): ?>
                    <div class="mb-4 p-3 border border-success border-opacity-50 bg-success bg-opacity-10 rounded">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="acc_revisi" name="acc_revisi" value="1" <?= ($nilai_saya && isset($nilai_saya->acc_revisi) && $nilai_saya->acc_revisi == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label text-success fw-bold ms-2" for="acc_revisi" style="cursor:pointer;">
                                ACC / Tanda Tangani Bahwa Revisi Telah Diperbaiki
                            </label>
                            <small class="d-block text-white-50 mt-1 ms-2">Centang jika mahasiswa telah merevisi sesuai arahan Anda.</small>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="text-end pt-3 border-top border-secondary mt-4">
                        <button type="submit" class="btn btn-primary px-4 fw-bold" onclick="return confirm('Apakah Anda yakin akan menyimpan nilai ini?')">
                            <i class="fas fa-save me-2"></i>Simpan Nilai & Catatan
                        </button>
                    </div>

                </form>

                <?php if($pendaftaran->jenis == 'seminar_proposal' && $pendaftaran->file_revisi_seminar): ?>
                    <?php 
                        $dosen_id = $this->session->userdata('dosen_id');
                        $prop_acc_col = null;
                        if($pendaftaran->penguji1_id == $dosen_id) $prop_acc_col = 'acc_proposal_p1';
                        elseif($pendaftaran->penguji2_id == $dosen_id) $prop_acc_col = 'acc_proposal_p2';
                        
                        $is_prop_acc = ($prop_acc_col && $pendaftaran->$prop_acc_col);
                    ?>
                    <div class="mt-5 p-4 border border-info border-opacity-50 bg-info bg-opacity-10 rounded shadow-sm">
                        <h5 class="text-info fw-bold mb-3"><i class="fas fa-check-double me-2"></i>Stage 2.5: ACC Perbaikan Proposal</h5>
                        <p class="text-dark small mb-4">Mahasiswa telah mengunggah file revisi proposal. Silakan tinjau file tersebut, kemudian berikan tanda tangan digital (ACC) di bawah ini sebagai bukti perbaikan telah disetujui (Syarat Cetak SK Pembimbing).</p>
                        
                        <?php if($is_prop_acc): ?>
                            <div class="alert alert-info d-flex align-items-center mb-0">
                                <i class="fas fa-check-circle fs-3 me-3"></i>
                                <div>
                                    <strong>Anda telah memberikan ACC Perbaikan Proposal.</strong><br>
                                    <small>Tertanda secara digital pada: <?= date('d M Y, H:i', strtotime($pendaftaran->$prop_acc_col)); ?></small>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted small italic">Menunggu tanda tangan Anda...</span>
                                <a href="<?= base_url('dosen/ujian/acc_proposal/'.$pendaftaran->id); ?>" class="btn btn-info btn-lg px-4" onclick="return confirm('Berikan ACC untuk perbaikan proposal mahasiswa ini?')">
                                    <i class="fas fa-signature me-2"></i>Berikan ACC Perbaikan
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if($pendaftaran->jenis == 'skripsi' && $pendaftaran->file_final_a4): ?>
                    <?php 
                        $dosen_id = $this->session->userdata('dosen_id');
                        $my_acc_col = null;
                        if($pendaftaran->penguji1_id == $dosen_id) $my_acc_col = 'acc_munaqosyah_p1';
                        elseif($pendaftaran->penguji2_id == $dosen_id) $my_acc_col = 'acc_munaqosyah_p2';
                        elseif($pendaftaran->penguji3_id == $dosen_id) $my_acc_col = 'acc_munaqosyah_p3';
                        elseif(isset($pendaftaran->penguji4_id) && $pendaftaran->penguji4_id == $dosen_id) $my_acc_col = 'acc_munaqosyah_p4';
                        
                        $is_already_acc = ($my_acc_col && $pendaftaran->$my_acc_col);
                    ?>
                    <div class="mt-5 p-4 border border-success border-opacity-50 bg-success bg-opacity-10 rounded shadow-sm">
                        <h5 class="text-success fw-bold mb-3"><i class="fas fa-file-signature me-2"></i>Step 8: Digital Sign-off (A4 Version)</h5>
                        <p class="text-dark small mb-4">Mahasiswa telah mengunggah draft final versi A4. Silakan tinjau file tersebut, kemudian berikan tanda tangan digital (ACC) di bawah ini sebelum mahasiswa diperbolehkan mencetak skripsi.</p>
                        
                        <?php if($is_already_acc): ?>
                            <div class="alert alert-success d-flex align-items-center mb-0">
                                <i class="fas fa-check-circle fs-3 me-3"></i>
                                <div>
                                    <strong>Anda telah memberikan ACC Munaqosyah.</strong><br>
                                    <small>Tertanda secara digital pada: <?= date('d M Y, H:i', strtotime($pendaftaran->$my_acc_col)); ?></small>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted small italic">Menunggu tanda tangan Anda...</span>
                                <a href="<?= base_url('dosen/ujian/acc_munaqosyah/'.$pendaftaran->id); ?>" class="btn btn-success btn-lg px-4" onclick="return confirm('Berikan tanda tangan digital (ACC) untuk draft final skripsi mahasiswa ini?')">
                                    <i class="fas fa-signature me-2"></i>Berikan ACC Munaqosyah
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if($pendaftaran->jenis == 'skripsi' && isset($pendaftaran->file_skripsi_cetak) && $pendaftaran->file_skripsi_cetak): ?>
                    <?php 
                        $dosen_id = $this->session->userdata('dosen_id');
                        $my_cetak_col = null;
                        if($pendaftaran->penguji1_id == $dosen_id) $my_cetak_col = 'acc_cetak_p1';
                        elseif($pendaftaran->penguji2_id == $dosen_id) $my_cetak_col = 'acc_cetak_p2';
                        elseif($pendaftaran->penguji3_id == $dosen_id) $my_cetak_col = 'acc_cetak_p3';
                        elseif(isset($pendaftaran->penguji4_id) && $pendaftaran->penguji4_id == $dosen_id) $my_cetak_col = 'acc_cetak_p4';
                        
                        $is_cetak_acc = ($my_cetak_col && $pendaftaran->$my_cetak_col);
                    ?>
                    <div class="mt-4 p-4 border border-info border-opacity-50 bg-info bg-opacity-10 rounded shadow-sm">
                        <h5 class="text-info fw-bold mb-3"><i class="fas fa-stamp me-2"></i>Step 10: ACC Skripsi Cetak</h5>
                        <p class="text-dark small mb-4">Mahasiswa telah mengunggah scan skripsi cetak. Silakan periksa file tersebut, kemudian berikan ACC (Pengesahan) akhir.</p>
                        
                        <a href="<?= base_url('uploads/'.$pendaftaran->file_skripsi_cetak); ?>" target="_blank" class="btn btn-outline-info rounded-pill mb-4 px-4">
                            <i class="fas fa-file-pdf me-2"></i>Lihat Skripsi Cetak
                        </a>

                        <?php if($is_cetak_acc): ?>
                            <div class="alert alert-info d-flex align-items-center mb-0">
                                <i class="fas fa-check-circle fs-3 me-3"></i>
                                <div>
                                    <strong>Anda telah memberikan ACC Skripsi Cetak.</strong><br>
                                    <small>Tertanda secara digital pada: <?= date('d M Y, H:i', strtotime($pendaftaran->$my_cetak_col)); ?></small>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-between border-top border-info border-opacity-25 pt-3">
                                <span class="text-muted small italic">Menunggu tanda tangan Anda...</span>
                                <a href="<?= base_url('dosen/ujian/acc_skripsi_cetak/'.$pendaftaran->id); ?>" class="btn btn-info btn-lg px-4" onclick="return confirm('Berikan ACC digital untuk Skripsi Cetak mahasiswa ini?')">
                                    <i class="fas fa-signature me-2"></i>Berikan ACC Cetak
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
