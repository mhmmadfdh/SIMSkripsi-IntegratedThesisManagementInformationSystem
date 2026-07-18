<div class="page-header">
    <div>
        <h1 class="page-title">Pusat Laporan & Ekspor Data</h1>
        <p class="page-subtitle">Pilih jenis data yang ingin Anda cetak sebagai laporan atau ekspor dalam format spreadsheet.</p>
    </div>
</div>

<div class="row">
    <!-- Laporan Mahasiswa -->
    <div class="col-md-6 mb-4">
        <div class="card-glass h-100">
            <div class="card-header border-bottom border-secondary">
                <i class="fas fa-user-graduate text-accent me-2"></i> Laporan Data Mahasiswa
            </div>
            <div class="card-body">
                <p class="text-muted small">Mencetak seluruh daftar mahasiswa aktif beserta status kelulusan dan angkatannya.</p>
                <form action="<?= base_url('admin/laporan/generate_mahasiswa'); ?>" method="post" target="_blank">
                    <div class="mb-3">
                        <label class="form-label">Format Output</label>
                        <select name="format" class="form-select">
                            <option value="print">Tampilan Cetak (Print/PDF)</option>
                            <option value="excel">Format Spreadsheet (.CSV)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-accent w-100">
                        <i class="fas fa-file-export me-1"></i> Generate Laporan Mahasiswa
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Laporan Arsip Skripsi -->
    <div class="col-md-6 mb-4">
        <div class="card-glass h-100">
            <div class="card-header border-bottom border-secondary">
                <i class="fas fa-archive text-warning me-2"></i> Laporan Arsip Skripsi
            </div>
            <div class="card-body">
                <p class="text-muted small">Rekapitulasi judul skripsi dan data lulusan berdasarkan filter tahun lulus.</p>
                <form action="<?= base_url('admin/laporan/generate_skripsi'); ?>" method="post" target="_blank">
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label">Format Output</label>
                            <select name="format" class="form-select">
                                <option value="print">Tampilan Cetak (Print/PDF)</option>
                                <option value="excel">Format Spreadsheet (.CSV)</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun" class="form-control" placeholder="Semua">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 text-dark">
                        <i class="fas fa-file-pdf me-1"></i> Generate Laporan Skripsi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Fitur Segera Hadir -->
    <div class="col-12 mt-4">
        <div class="card-glass border-secondary">
            <div class="card-body py-3 d-flex align-items-center">
                <i class="fas fa-code text-muted me-3 fs-3"></i>
                <div class="text-muted small">
                    <b>Coming Soon:</b> Fitur <i>Auto-Generate</i> Berita Acara Sidang dan Surat Keterangan Selesai Skripsi otomatis dalam format .DOCX secara massal sedang dalam pengembangan.
                </div>
            </div>
        </div>
    </div>
</div>
