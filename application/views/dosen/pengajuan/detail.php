<div class="page-header">
    <div>
        <a href="<?= base_url('dosen/pengajuan'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Koreksi Judul (Tim Korektor)</h1>
        <p class="page-subtitle">Berikan masukan dan koreksi untuk 3 pilihan judul yang ditugaskan kepada Anda.</p>
    </div>
    <div>
        <?= status_badge($pengajuan->status_korektor); ?>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Info Judul -->
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span class="fs-6 fw-bold"><i class="fas fa-book-open text-accent me-2"></i>Batch Pengajuan Judul</span>
                <span class="badge bg-glass-light text-accent">Status Korektor: <?= ucfirst($pengajuan->status_korektor); ?></span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4 p-3 bg-secondary bg-opacity-10 rounded border border-secondary border-opacity-25">
                    <div class="avatar-placeholder-lg me-3" style="width:50px;height:50px;border-radius:12px;font-size:1.2rem;">
                        <?= strtoupper(substr($pengajuan->mhs_nama, 0, 1)); ?>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 text-dark"><?= $pengajuan->mhs_nama; ?></h6>
                        <p class="text-muted mb-0" style="font-size:0.8rem;"><i class="fas fa-id-card me-1"></i><?= $pengajuan->nim; ?> | <i class="fas fa-tag mx-1"></i> Bidang: <?= $pengajuan->bidang_penelitian; ?></p>
                    </div>
                    <div>
                        <?php if($pengajuan->file_proposal_mini): ?>
                            <a href="<?= base_url('assets/uploads/proposal/'.$pengajuan->file_proposal_mini); ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-file-pdf me-1"></i> Buka Proposal Mini</a>
                        <?php else: ?>
                            <span class="badge bg-danger">Proposal Kosong</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pilihan 1 -->
                <div class="mb-4 p-3 rounded bg-glass border border-secondary border-opacity-25">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 1 (Utama)</h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul; ?></p>
                    <div class="text-muted" style="font-size:0.9rem; line-height:1.6;">
                        <strong>Latar Belakang:</strong><br>
                        <?= nl2br(htmlspecialchars($pengajuan->deskripsi)); ?>
                    </div>
                </div>

                <!-- Pilihan 2 -->
                <div class="mb-4 p-3 rounded bg-glass border border-secondary border-opacity-25">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 2</h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul2; ?></p>
                    <div class="text-muted" style="font-size:0.9rem; line-height:1.6;">
                        <strong>Latar Belakang:</strong><br>
                        <?= nl2br(htmlspecialchars($pengajuan->deskripsi2)); ?>
                    </div>
                </div>

                <!-- Pilihan 3 -->
                <div class="mb-4 p-3 rounded bg-glass border border-secondary border-opacity-25">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 3</h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul3; ?></p>
                    <div class="text-muted" style="font-size:0.9rem; line-height:1.6;">
                        <strong>Latar Belakang:</strong><br>
                        <?= nl2br(htmlspecialchars($pengajuan->deskripsi3)); ?>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <?php if(!empty($keywords)): foreach($keywords as $kw): ?>
                        <span class="badge bg-secondary bg-opacity-10 border border-secondary text-secondary px-2 py-1"><i class="fas fa-hashtag text-accent me-1"></i><?= $kw->keyword; ?></span>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Koreksi Korektor -->
    <div class="col-lg-4">
        <?php if($pengajuan->status_korektor != 'selesai'): ?>
        <div class="card-glass border-warning" style="box-shadow: 0 0 20px rgba(245, 158, 11, 0.1);">
            <div class="card-header border-bottom border-secondary">
                <span class="fs-6 fw-bold"><i class="fas fa-pencil-alt text-warning me-2"></i>Form Koreksi Tim Korektor</span>
            </div>
            <div class="card-body">
                <form action="<?= base_url('dosen/pengajuan/koreksi/'.$pengajuan->id); ?>" method="post">
                    <div class="mb-4">
                        <label class="form-label form-label-dark">Catatan Koreksi / Masukan</label>
                        <p class="text-muted" style="font-size:0.75rem;">Berikan masukan kepada mahasiswa dan Program Studi terkait kelayakan, judul yang paling direkomendasikan, atau perbaikan teknis lainnya.</p>
                        <textarea name="catatan_pa" class="form-control" rows="10" placeholder="Tuliskan hasil koreksi Anda di sini..." required></textarea>
                    </div>

                    <button class="btn btn-warning w-100 py-2 fs-6 fw-bold text-dark" onclick="return confirm('Kirim hasil koreksi ke Program Studi?')">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Hasil Koreksi
                    </button>
                    <small class="text-muted d-block text-center mt-2" style="font-size:0.75rem;">Hasil koreksi ini akan menjadi dasar keputusan Program Studi.</small>
                </form>
            </div>
        </div>
        <?php else: ?>
        <div class="card-glass border-success" style="box-shadow: 0 0 20px rgba(16, 185, 129, 0.1);">
            <div class="card-header border-bottom border-success text-success fw-bold">
                <i class="fas fa-clipboard-check me-2"></i>Koreksi Anda
            </div>
            <div class="card-body">
                <div class="mb-3 text-center">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-4 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i>Koreksi Selesai</span>
                </div>

                <div class="mb-3">
                    <label class="text-muted" style="font-size:0.75rem;">Catatan Koreksi:</label>
                    <div class="text-dark bg-secondary bg-opacity-10 p-3 rounded mt-1 border border-secondary border-opacity-25" style="font-size:0.85rem; line-height:1.6;">
                        <?= $pengajuan->catatan_korektor ? nl2br($pengajuan->catatan_korektor) : '<i>Selesai tanpa catatan tambahan.</i>'; ?>
                    </div>
                </div>
                
                <div class="text-center border-top border-secondary pt-2 mt-3">
                    <small class="text-muted">Dikirim pada: <?= tgl_indo($pengajuan->updated_at); ?></small>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Info Status Akhir -->
        <div class="card-glass mt-4">
            <div class="card-header border-bottom border-secondary">
                <span class="fs-6 fw-bold"><i class="fas fa-info-circle text-accent me-2"></i>Status Final Prodi</span>
            </div>
            <div class="card-body text-center py-4">
                <?= status_badge($pengajuan->status_admin); ?>
                <p class="text-muted mt-2 mb-0" style="font-size:0.8rem;">
                    <?php if($pengajuan->status_admin == 'menunggu'): ?>
                        Menunggu keputusan final dari Program Studi.
                    <?php elseif($pengajuan->status_admin == 'distribusi'): ?>
                        Sedang dalam proses koreksi.
                    <?php else: ?>
                        Keputusan final telah ditetapkan.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>
