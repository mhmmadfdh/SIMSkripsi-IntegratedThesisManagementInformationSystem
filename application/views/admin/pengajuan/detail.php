<div class="page-header">
    <div>
        <a href="<?= base_url('admin/pengajuan'); ?>" class="btn btn-glass btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="page-title">Detail Pengajuan Judul</h1>
        <p class="page-subtitle">Review tahap akhir oleh Admin/Kaprodi untuk penetapan judul dan dosen pembimbing.</p>
    </div>
    <div>
        <?= status_badge($pengajuan->status_admin); ?>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Info Judul -->
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                <span class="fs-6 fw-bold"><i class="fas fa-file-alt text-accent me-2"></i>Informasi Batch Judul (3 Pilihan)</span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar-placeholder-lg me-3" style="width:50px;height:50px;border-radius:12px;font-size:1.2rem;">
                        <?= strtoupper(substr($pengajuan->mhs_nama, 0, 1)); ?>
                    </div>
                    <div>
                        <h5 class="mb-0 text-dark"><?= $pengajuan->mhs_nama; ?></h5>
                        <p class="text-muted mb-0" style="font-size:0.85rem;">NIM: <?= $pengajuan->nim; ?></p>
                    </div>
                </div>

                <hr class="border-secondary my-4">

                <!-- Judul 1 -->
                <div class="mb-4 p-3 rounded bg-glass border <?= $pengajuan->judul_final == 1 ? 'border-success' : 'border-secondary border-opacity-25'; ?>">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 1 (Utama) <?= $pengajuan->judul_final == 1 ? '<span class="badge bg-success ms-1">FINAL</span>' : ''; ?></h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul; ?></p>
                    <small class="text-muted d-block mb-2">Deskripsi: <?= nl2br(htmlspecialchars($pengajuan->deskripsi)); ?></small>
                    <small class="text-muted d-block mt-2"><strong>Bidang:</strong> <?= $pengajuan->bidang_penelitian ?: '-'; ?></small>
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <?php if(!empty($keywords)): foreach($keywords as $kw): if($kw->judul_ke == 1): ?>
                            <span class="badge bg-secondary bg-opacity-10 border border-secondary text-secondary px-2 py-1"><i class="fas fa-hashtag text-accent me-1"></i><?= $kw->keyword; ?></span>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>

                <!-- Judul 2 -->
                <div class="mb-4 p-3 rounded bg-glass border <?= $pengajuan->judul_final == 2 ? 'border-success' : 'border-secondary border-opacity-25'; ?>">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 2 <?= $pengajuan->judul_final == 2 ? '<span class="badge bg-success ms-1">FINAL</span>' : ''; ?></h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul2; ?></p>
                    <small class="text-muted d-block mb-2">Deskripsi: <?= nl2br(htmlspecialchars($pengajuan->deskripsi2)); ?></small>
                    <small class="text-muted d-block mt-2"><strong>Bidang:</strong> <?= $pengajuan->bidang_penelitian2 ?: '-'; ?></small>
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <?php if(!empty($keywords)): foreach($keywords as $kw): if($kw->judul_ke == 2): ?>
                            <span class="badge bg-secondary bg-opacity-10 border border-secondary text-secondary px-2 py-1"><i class="fas fa-hashtag text-accent me-1"></i><?= $kw->keyword; ?></span>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>

                <!-- Judul 3 -->
                <div class="mb-4 p-3 rounded bg-glass border <?= $pengajuan->judul_final == 3 ? 'border-success' : 'border-secondary border-opacity-25'; ?>">
                    <h6 class="text-accent mb-2"><i class="fas fa-filter me-2"></i>Pilihan Judul 3 <?= $pengajuan->judul_final == 3 ? '<span class="badge bg-success ms-1">FINAL</span>' : ''; ?></h6>
                    <p class="text-dark fw-bold mb-2"><?= $pengajuan->judul3; ?></p>
                    <small class="text-muted d-block mb-2">Deskripsi: <?= nl2br(htmlspecialchars($pengajuan->deskripsi3)); ?></small>
                    <small class="text-muted d-block mt-2"><strong>Bidang:</strong> <?= $pengajuan->bidang_penelitian3 ?: '-'; ?></small>
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <?php if(!empty($keywords)): foreach($keywords as $kw): if($kw->judul_ke == 3): ?>
                            <span class="badge bg-secondary bg-opacity-10 border border-secondary text-secondary px-2 py-1"><i class="fas fa-hashtag text-accent me-1"></i><?= $kw->keyword; ?></span>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approval Form (Muncul jika status PA = selesai) -->
        <?php if($pengajuan->status_final == 'menunggu' && $pengajuan->status_pa == 'selesai'): ?>
        <div class="card-glass" style="border-color: rgba(99, 102, 241, 0.5); box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);">
            <div class="card-header border-bottom border-secondary">
                <span class="fs-6 fw-bold"><i class="fas fa-check-double text-accent me-2"></i>Final Approval & Penetapan Dosbing</span>
            </div>
            <div class="card-body">
                    <!-- AI Recommendation Assistant (PIVOT) -->
                    <div class="mb-4 bg-glass border border-accent border-opacity-25 rounded p-3">
                        <h6 class="text-accent fw-bold mb-3"><i class="fas fa-robot me-2"></i>Asisten Rekomendasi Pembimbing (AI)</h6>
                        <p class="text-muted small mb-3">Sistem mencocokkan kata kunci judul mahasiswa dengan bidang keahlian dan riwayat jurnal dosen.</p>
                        
                        <ul class="nav nav-tabs nav-justified border-0 mb-3" id="recommendationTabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active small py-2" data-bs-toggle="tab" data-bs-target="#rec1">Judul 1</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link small py-2" data-bs-toggle="tab" data-bs-target="#rec2">Judul 2</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link small py-2" data-bs-toggle="tab" data-bs-target="#rec3">Judul 3</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="recommendationTabsContent">
                            <?php for($i=1; $i<=3; $i++): $recs = ${"rekomendasi_$i"}; ?>
                            <div class="tab-pane fade <?= $i==1 ? 'show active' : '' ?>" id="rec<?= $i ?>">
                                <?php if(empty($recs)): ?>
                                    <div class="text-center py-2 text-muted small fst-italic">Tidak ada kecocokan dosen yang ditemukan.</div>
                                <?php else: ?>
                                    <?php foreach($recs as $r): ?>
                                    <div class="d-flex align-items-center justify-content-between p-2 mb-2 bg-light bg-opacity-50 rounded border border-secondary border-opacity-10 hover-scale" style="font-size: 0.85rem;">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-placeholder me-2" style="width:30px;height:30px;font-size:0.7rem;">
                                                <?= strtoupper(substr($r['dosen']->nama, 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= $r['dosen']->nama ?></div>
                                                <div class="text-muted" style="font-size: 0.7rem;">Match: <span class="text-success fw-bold"><?= round($r['score'], 1) ?> pts</span> | Kuota: <?= $r['bimbingan_aktif'] ?>/<?= $r['dosen']->kuota_bimbingan ?></div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-accent py-0 px-2" style="font-size: 0.7rem;" onclick="assignDosen(<?= $r['dosen']->id ?>, <?= $i ?>)">
                                            <i class="fas fa-plus me-1"></i>Pilih
                                        </button>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <form action="<?= base_url('admin/pengajuan/approve/'.$pengajuan->id); ?>" method="post" id="formApproval">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label form-label-dark">Judul Yang Disetujui <span class="text-danger">*</span></label>
                                <select name="judul_final" id="judulFinalSelect" class="form-select form-select-dark" required onchange="updateRecTab(this.value)">
                                    <option value="">-- Pilih Judul --</option>
                                    <option value="1" <?= $pengajuan->judul_final == 1 ? 'selected' : '' ?>>Pilihan 1 (Utama)</option>
                                    <option value="2" <?= $pengajuan->judul_final == 2 ? 'selected' : '' ?>>Pilihan 2</option>
                                    <option value="3" <?= $pengajuan->judul_final == 3 ? 'selected' : '' ?>>Pilihan 3</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label form-label-dark">Status Keputusan <span class="text-danger">*</span></label>
                                <select name="status" class="form-select form-select-dark" required onchange="toggleRevisi(this.value)">
                                    <option value="">-- Pilih Keputusan --</option>
                                    <option value="disetujui">Disetujui</option>
                                    <option value="revisi">Revisi (Kembalikan ke Mhs)</option>
                                    <option value="ditolak">Ditolak Total</option>
                                </select>
                            </div>
                        </div>

                        <div id="dosbingSection">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label form-label-dark">Dosen Pembimbing 1 <span class="text-danger">*</span></label>
                                    <select name="dosbing1" id="dosbing1Select" class="form-select form-select-dark" required>
                                        <option value="">-- Pilih Pembimbing 1 --</option>
                                        <?php foreach($dosen_list as $ds): ?>
                                            <option value="<?= $ds->id; ?>"><?= $ds->nama; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label form-label-dark">Dosen Pembimbing 2 (Opsional)</label>
                                    <select name="dosbing2" class="form-select form-select-dark">
                                        <option value="">-- Pilih Pembimbing 2 --</option>
                                        <?php foreach($dosen_list as $ds): ?>
                                            <option value="<?= $ds->id; ?>"><?= $ds->nama; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id="rekomendasiField" style="display:none;" class="mb-3">
                            <label class="form-label form-label-dark">Rekomendasi Perbaikan <span class="text-danger">*</span></label>
                            <textarea name="rekomendasi_perbaikan" class="form-control form-control-dark" rows="3" placeholder="Tuliskan poin-poin perbaikan jika revisi/ditolak..." id="rekomendasiInput"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-dark">Catatan Admin</label>
                            <textarea name="catatan" class="form-control form-control-dark" rows="2" placeholder="Catatan opsional..."></textarea>
                        </div>

                        <button class="btn btn-accent w-100 py-2 fs-6 fw-bold" onclick="return confirm('Simpan keputusan final?')">
                            <i class="fas fa-save me-2"></i>Simpan Keputusan Final
                        </button>
                    </form>
                </div>
            </div>
            
            <script>
            function assignDosen(id, judulIdx) {
                document.getElementById('dosbing1Select').value = id;
                document.getElementById('judulFinalSelect').value = judulIdx;
                
                // Visual feedback
                const btn = event.currentTarget;
                const originalContent = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Terpilih';
                btn.classList.replace('btn-outline-accent', 'btn-success');
                setTimeout(() => {
                    btn.innerHTML = originalContent;
                    btn.classList.replace('btn-success', 'btn-outline-accent');
                }, 1000);
            }

            function updateRecTab(val) {
                if(!val) return;
                const tabTriggerEl = document.querySelector(`#recommendationTabs button[data-bs-target="#rec${val}"]`);
                const tab = new bootstrap.Tab(tabTriggerEl);
                tab.show();
            }

            function toggleRevisi(val) {
                const field = document.getElementById('rekomendasiField');
                const input = document.getElementById('rekomendasiInput');
                const dosbing = document.getElementById('dosbingSection');
                if(val === 'revisi' || val === 'ditolak') {
                    field.style.display = 'block';
                    input.required = true;
                    dosbing.style.opacity = '0.3';
                    dosbing.style.pointerEvents = 'none';
                } else {
                    field.style.display = 'none';
                    input.required = false;
                    dosbing.style.opacity = '1';
                    dosbing.style.pointerEvents = 'auto';
                }
            }
            </script>
        <?php endif; ?>
    </div>

    <!-- Kolom Kanan: Status Bar -->
    <div class="col-lg-4">
        <div class="card-glass mb-4">
            <div class="card-header border-bottom border-secondary">
                <span class="fs-6"><i class="fas fa-user-check text-accent me-2"></i>Review Penasehat Akademik</span>
                <?= status_badge($pengajuan->status_pa); ?>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-placeholder me-3" style="width:40px;height:40px;border-radius:10px;">
                        <?= $pengajuan->pa_nama ? strtoupper(substr($pengajuan->pa_nama, 0, 1)) : '?'; ?>
                    </div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size:0.9rem;"><?= $pengajuan->pa_nama ?: 'Belum Ada PA'; ?></div>
                        <div class="text-muted" style="font-size:0.75rem;">Penasehat Akademik</div>
                    </div>
                </div>

                <?php if($pengajuan->status_pa != 'menunggu'): ?>
                    <div class="bg-secondary bg-opacity-10 p-3 rounded mt-3 border border-secondary border-opacity-25">
                        <span class="text-muted d-block mb-1" style="font-size:0.75rem;">Catatan Koreksi PA:</span>
                        <div class="text-dark" style="font-size:0.85rem;">
                            <?= $pengajuan->catatan_pa ? nl2br($pengajuan->catatan_pa) : '<i class="text-muted">PA telah menyetujui batch judul ini tanpa catatan tambahan.</i>'; ?>
                        </div>
                    </div>
                    <div class="text-end mt-2"><small class="text-muted" style="font-size:0.7rem;"><i class="far fa-clock me-1"></i><?= tgl_indo($pengajuan->tanggal_respon_pa); ?></small></div>
                <?php else: ?>
                    <div class="alert alert-glass border-warning text-warning bg-warning bg-opacity-10 py-2 mt-3" style="font-size:0.8rem;">
                        <i class="fas fa-hourglass-half me-1"></i> <?= $pengajuan->status_admin == 'distribusi' ? 'Dalam proses koreksi PA' : 'Menunggu distribusi prodi ke PA'; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- History/Log Admin -->
        <?php if($pengajuan->status_admin != 'menunggu'): ?>
        <div class="card-glass">
            <div class="card-header border-bottom border-secondary text-dark fw-bold">
                <i class="fas fa-clipboard-check text-accent me-2"></i>Hasil Keputusan Admin
            </div>
            <div class="card-body">
                <div class="mb-3 text-center">
                    <?php 
                    $pill_class = 'border-secondary text-secondary bg-secondary bg-opacity-10';
                    if ($pengajuan->status_admin == 'disetujui') {
                        $pill_class = 'border-success text-success bg-success bg-opacity-10';
                    } elseif (in_array($pengajuan->status_admin, ['ditolak', 'revisi'])) {
                        $pill_class = 'border-danger text-danger bg-danger bg-opacity-10';
                    } elseif (in_array($pengajuan->status_admin, ['distribusi', 'diproses_pa'])) {
                        $pill_class = 'border-info text-info bg-info bg-opacity-10';
                    }
                    ?>
                    <div class="d-inline-block px-4 py-2 border rounded-pill <?= $pill_class; ?> fw-bold fs-6">
                        <?= strtoupper($pengajuan->status_admin); ?>
                    </div>
                </div>

                <?php if($pengajuan->rekomendasi_perbaikan): ?>
                    <div class="mb-3">
                        <label class="text-muted" style="font-size:0.75rem;">Rekomendasi Perbaikan:</label>
                        <div class="text-dark bg-secondary bg-opacity-10 p-2 rounded border border-secondary" style="font-size:0.85rem;"><?= nl2br($pengajuan->rekomendasi_perbaikan); ?></div>
                    </div>
                <?php endif; ?>

                <?php if($pengajuan->catatan_admin): ?>
                    <div class="mb-3">
                        <label class="text-muted" style="font-size:0.75rem;">Catatan Admin:</label>
                        <div class="text-dark" style="font-size:0.85rem;"><?= $pengajuan->catatan_admin; ?></div>
                    </div>
                <?php endif; ?>
                
                <div class="text-center border-top border-secondary pt-2 mt-3">
                    <small class="text-muted">Diproses pada: <?= $pengajuan->tanggal_respon_admin ? tgl_indo($pengajuan->tanggal_respon_admin) : '-'; ?></small>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
