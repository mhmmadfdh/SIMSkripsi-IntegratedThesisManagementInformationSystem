<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen & Jadwal Ujian</h1>
        <p class="page-subtitle">Kelola pendaftaran ujian, set ruang, waktu, dan penunjukan dosen penguji.</p>
    </div>
    <div class="mt-3 mt-md-0 d-flex gap-2">
        <a href="<?= base_url('admin/ujian/layanan_dokumen'); ?>" class="btn btn-glass">
            <i class="fas fa-folder-open me-1 text-accent"></i> Layanan Dokumen
        </a>
        <button type="button" class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#modalTambahUjian">
            <i class="fas fa-plus me-1"></i> Tambah Pendaftaran Manual
        </button>
    </div>
</div>

<div class="card-glass">
    <div class="card-body">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 py-2 mb-4">
                <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-dark-custom datatable w-100">
                <thead>
                    <tr>
                        <th>Tgl Daftar</th>
                        <th>Mahasiswa & NIM</th>
                        <th>Jenis Ujian</th>
                        <th>Status Dosen</th>
                        <th>Status Admin/Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pendaftaran_list as $p): ?>
                        <tr>
                            <td><span style="font-size:0.8rem;"><?= date('d/m/Y', strtotime($p->created_at)); ?></span></td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    <?= $p->mhs_nama; ?>
                                    <?php if($p->status_dosen == 'disetujui' && !$p->file_draft): ?>
                                        <span class="badge bg-soft-info text-info border-0 ms-1" style="font-size:0.65rem;">MANUAL</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted" style="font-size:0.75rem;"><?= $p->nim; ?></div>
                            </td>
                            <td>
                                <span class="badge bg-dark border border-secondary text-primary px-3 py-1">
                                    <?= str_replace('_', ' ', strtoupper($p->jenis)); ?>
                                </span>
                            </td>
                            <td><?= status_badge($p->status_dosen); ?></td>
                            <td>
                                <?php if($p->status_admin == 'dijadwalkan'): ?>
                                    <div class="bg-success bg-opacity-25 text-success border border-success rounded px-2 py-1 text-center mt-1" style="font-size:0.75rem;">
                                        <i class="fas fa-calendar-check me-1"></i> <?= date('d M Y, H:i', strtotime($p->tgl_ujian . ' ' . $p->waktu_mulai)); ?>
                                    </div>
                                <?php elseif($p->status_admin == 'menunggu' && $p->status_dosen == 'disetujui'): ?>
                                    <span class="badge-status badge-lancar"><i class="fas fa-play-circle me-1"></i>Siap Dijadwalkan</span>
                                <?php else: ?>
                                    <?= status_badge($p->status_admin); ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if($p->status_admin == 'dijadwalkan'): ?>
                                        <a href="<?= base_url('admin/laporan/berita_acara/'.$p->id); ?>" target="_blank" class="btn btn-glass btn-sm" data-bs-toggle="tooltip" title="Cetak Berita Acara">
                                            <i class="fas fa-print text-warning"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if($p->jenis == 'ujian_skripsi' && $p->status_admin == 'menunggu'): ?>
                                        <a href="<?= base_url('admin/ujian/acc_pendaftaran/'.$p->id); ?>" class="btn btn-success btn-sm" onclick="return confirm('ACC pendaftaran draft ini dan izinkan mahasiswa unggah 15 syarat?')">
                                            <i class="fas fa-check me-1"></i> ACC
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url('admin/ujian/detail/'.$p->id); ?>" class="btn btn-accent btn-sm">
                                            <i class="fas fa-cog me-1"></i> Kelola
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Manual -->
<div class="modal fade" id="modalTambahUjian" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-dark bg-glass shadow-lg">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-dark"><i class="fas fa-plus-circle text-accent me-2"></i>Tambah Pendaftaran Manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/ujian/tambah_pendaftaran'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body text-start">
                    <div class="alert alert-warning py-2 px-3 mb-4" style="font-size:0.85rem;">
                        <i class="fas fa-info-circle me-1"></i> Mode ini digunakan jika mahasiswa tidak mendaftar sendiri via sistem (pendaftaran offline). Persetujuan Dosen Pembimbing akan dilewati (Bypass ACC).
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Cari Mahasiswa</label>
                        <select name="mahasiswa_id" class="form-select bg-light text-dark border-secondary select2-modal" style="width:100%;" required>
                            <option value="">-- Pilih Mahasiswa --</option>
                            <?php foreach($mhs_list as $m): ?>
                                <option value="<?= $m->id; ?>"><?= $m->nim; ?> - <?= $m->nama; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Jenis Ujian/Seminar</label>
                        <select name="jenis_ujian" class="form-select bg-light text-dark border-secondary" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="seminar_proposal">Seminar Proposal</option>
                            <option value="komprehensif">Ujian Komprehensif</option>
                            <option value="skripsi">Sidang Skripsi Akhir</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Bukti ACC Pembimbing (Opsional)</label>
                        <input type="file" name="file_bukti" class="form-control bg-light text-dark border-secondary" accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text small opacity-50">Upload foto lembar persetujuan atau bukti chat. Max 2MB (PDF/JPG/PNG).</div>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent"><i class="fas fa-save me-1"></i> Daftarkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if(typeof $ !== 'undefined' && $.fn.select2) {
            $('.select2-modal').select2({
                dropdownParent: $('#modalTambahUjian'),
                theme: 'bootstrap-5'
            });
        }
    });
</script>
