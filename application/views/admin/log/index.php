<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Audit Trail & Log Aktivitas</h1>
            <p class="page-subtitle">Pantau seluruh riwayat aktivitas pengguna dalam sistem secara real-time.</p>
        </div>
        <a href="<?= base_url('admin/log/clear'); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin membersihkan semua log? Tindakan ini tidak dapat dibatalkan.')">
            <i class="fas fa-trash-alt me-1"></i> Bersihkan Log
        </a>
    </div>
</div>

<div class="card-glass">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-light table-hover table-glass align-middle datatable">
                <thead>
                    <tr>
                        <th style="width: 15%">Waktu</th>
                        <th style="width: 15%">Pengguna</th>
                        <th style="width: 15%">Aktivitas</th>
                        <th>Deskripsi</th>
                        <th style="width: 10%">Modul</th>
                        <th style="width: 15%">IP Address</th>
                    </tr>
                </thead>
                <tbody>

                    
                    <?php foreach($logs as $l): ?>
                    <tr>
                        <td class="small text-muted"><?= date('d M Y, H:i:s', strtotime($l->created_at)); ?></td>
                        <td>
                            <div class="fw-bold"><?= $l->username ?: 'Sistem'; ?></div>
                            <span class="badge bg-secondary" style="font-size: 0.65rem;"><?= strtoupper($l->role ?: 'System'); ?></span>
                        </td>
                        <td>
                            <span class="badge border border-accent text-accent"><?= $l->aktivitas; ?></span>
                        </td>
                        <td class="small"><?= $l->deskripsi; ?></td>
                        <td><span class="text-info"><?= $l->modul; ?></span></td>
                        <td class="small text-muted font-monospace"><?= $l->ip_address; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
