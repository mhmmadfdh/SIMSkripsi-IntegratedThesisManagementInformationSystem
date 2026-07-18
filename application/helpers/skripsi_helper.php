<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Format waktu yang telah berlalu
 */
if (!function_exists('time_elapsed')) {
    function time_elapsed($datetime) {
        $now = new DateTime();
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);
        
        if ($diff->y > 0) return $diff->y . ' tahun lalu';
        if ($diff->m > 0) return $diff->m . ' bulan lalu';
        if ($diff->d > 0) return $diff->d . ' hari lalu';
        if ($diff->h > 0) return $diff->h . ' jam lalu';
        if ($diff->i > 0) return $diff->i . ' menit lalu';
        return 'Baru saja';
    }
}

/**
 * Format tanggal Indonesia
 */
if (!function_exists('tgl_indo')) {
    function tgl_indo($tanggal) {
        if (!$tanggal || $tanggal == '0000-00-00 00:00:00' || $tanggal == '0000-00-00') {
            return '-';
        }
        $time = strtotime($tanggal);
        if (!$time) return '-';
        
        // Cek jika tahun adalah 1970 (indikasi database error/empty)
        if (date('Y', $time) == '1970') return '-';
        
        $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $t = explode('-', date('Y-m-d', $time));
        return $t[2] . ' ' . $bulan[(int)$t[1]] . ' ' . $t[0];
    }
}

/**
 * Limit karakter string
 */
if (!function_exists('character_limiter')) {
    function character_limiter($str, $n = 100, $end_char = '...') {
        if (strlen($str) < $n) return $str;
        return substr($str, 0, $n) . $end_char;
    }
}

/**
 * Status badge HTML
 */
if (!function_exists('status_badge')) {
    function status_badge($status) {
        $map = [
            'menunggu'     => ['label' => 'Menunggu', 'class' => 'badge-menunggu'],
            'disetujui'    => ['label' => 'Disetujui', 'class' => 'badge-disetujui'],
            'ditolak'      => ['label' => 'Ditolak', 'class' => 'badge-ditolak'],
            'revisi'       => ['label' => 'Revisi', 'class' => 'badge-revisi'],
            'selesai'      => ['label' => 'Selesai', 'class' => 'badge-selesai'],
            'draft'        => ['label' => 'Draft', 'class' => 'badge-menunggu'],
            'diajukan'     => ['label' => 'Diajukan', 'class' => 'badge-menunggu'],
            'diverifikasi' => ['label' => 'Diverifikasi', 'class' => 'badge-disetujui'],
            'direvisi'     => ['label' => 'Direvisi', 'class' => 'badge-revisi'],
            'lancar'       => ['label' => 'Lancar', 'class' => 'badge-lancar'],
            'terlambat'    => ['label' => 'Terlambat', 'class' => 'badge-terlambat'],
            'terjadwal'    => ['label' => 'Terjadwal', 'class' => 'badge-menunggu'],
            'berlangsung'  => ['label' => 'Berlangsung', 'class' => 'badge-revisi'],
            'ditunda'      => ['label' => 'Ditunda', 'class' => 'badge-menunggu'],
            'dibatalkan'   => ['label' => 'Dibatalkan', 'class' => 'badge-ditolak'],
            'distribusi'   => ['label' => 'Distribusi ke PA', 'class' => 'badge-distribusi'],
            'proses'       => ['label' => 'Proses Koreksi', 'class' => 'badge-proses'],
            'diproses_pa'  => ['label' => 'Diproses PA', 'class' => 'badge-proses'],
        ];
        
        $cfg = isset($map[$status]) ? $map[$status] : ['label' => ucfirst($status), 'class' => 'badge-menunggu'];
        return '<span class="badge-status ' . $cfg['class'] . '">' . $cfg['label'] . '</span>';
    }
}

/**
 * Status skripsi label
 */
if (!function_exists('status_skripsi_label')) {
    function status_skripsi_label($status) {
        $labels = [
            'belum_mengajukan' => 'Belum Mengajukan',
            'pengajuan_judul'  => 'Pengajuan Judul',
            'judul_disetujui'  => 'Judul Disetujui',
            'bimbingan'        => 'Bimbingan',
            'seminar_proposal' => 'Seminar Proposal',
            'revisi_proposal'  => 'Revisi Proposal',
            'ujian_skripsi'    => 'Ujian Skripsi',
            'ujian_komprehensif' => 'Ujian Komprehensif',
            'selesai'          => 'Selesai',
        ];
        return isset($labels[$status]) ? $labels[$status] : ucfirst(str_replace('_', ' ', $status));
    }
}

/**
 * Status skripsi badge HTML
 */
if (!function_exists('status_skripsi_badge')) {
    function status_skripsi_badge($status) {
        $map = [
            'belum_mengajukan' => ['label' => 'Belum Mengajukan', 'class' => 'badge-menunggu'],
            'pengajuan_judul'  => ['label' => 'Pengajuan Judul', 'class' => 'badge-menunggu'],
            'judul_disetujui'  => ['label' => 'Judul Disetujui', 'class' => 'badge-disetujui'],
            'bimbingan'        => ['label' => 'Bimbingan', 'class' => 'badge-lancar'],
            'seminar_proposal' => ['label' => 'Seminar Proposal', 'class' => 'badge-revisi'],
            'revisi_proposal'  => ['label' => 'Revisi Proposal', 'class' => 'badge-revisi'],
            'ujian_skripsi'    => ['label' => 'Ujian Skripsi', 'class' => 'badge-terlambat'],
            'ujian_komprehensif' => ['label' => 'Ujian Komprehensif', 'class' => 'badge-terlambat'],
            'selesai'          => ['label' => 'Selesai', 'class' => 'badge-selesai'],
        ];
        
        $cfg = isset($map[$status]) ? $map[$status] : ['label' => ucfirst(str_replace('_', ' ', $status)), 'class' => 'badge-menunggu'];
        return '<span class="badge-status ' . $cfg['class'] . '">' . $cfg['label'] . '</span>';
    }
}
