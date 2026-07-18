<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    // ====== STATISTIK ADMIN ======
    public function count_mahasiswa() {
        return $this->db->count_all('mahasiswa');
    }

    public function count_dosen() {
        return $this->db->count_all('dosen');
    }

    public function count_pengajuan_pending() {
        return $this->db->where('status_final', 'menunggu')->count_all_results('pengajuan_judul');
    }

    public function count_pengajuan_disetujui() {
        return $this->db->where('status_final', 'disetujui')->count_all_results('pengajuan_judul');
    }

    public function count_pendaftaran_pending() {
        return $this->db->where('status_final', 'menunggu')->count_all_results('pendaftaran_ujian');
    }

    public function count_skripsi_selesai() {
        return $this->db->where('status_skripsi', 'selesai')->count_all_results('mahasiswa');
    }

    public function get_status_distribution() {
        return $this->db->select('status_skripsi, COUNT(*) as jumlah')
                        ->group_by('status_skripsi')
                        ->get('mahasiswa')
                        ->result();
    }

    public function get_recent_activities($limit = 10) {
        return $this->db->select('log_aktivitas.*, users.username, users.role')
                        ->join('users', 'users.id = log_aktivitas.user_id', 'left')
                        ->order_by('log_aktivitas.created_at', 'DESC')
                        ->limit($limit)
                        ->get('log_aktivitas')
                        ->result();
    }

    public function get_monthly_stats($year = null) {
        if (!$year) $year = date('Y');
        return $this->db->select("MONTH(created_at) as bulan, COUNT(*) as jumlah")
                        ->where("YEAR(created_at)", $year)
                        ->group_by("MONTH(created_at)")
                        ->order_by("bulan", "ASC")
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function get_beban_dosen() {
        return $this->db->select('dosen.id, dosen.nama, dosen.kuota_bimbingan, COUNT(mahasiswa.id) as jumlah_bimbingan')
                        ->from('dosen')
                        ->join('mahasiswa', 'mahasiswa.dosen_pembimbing1_id = dosen.id OR mahasiswa.dosen_pembimbing2_id = dosen.id', 'left')
                        ->group_by('dosen.id')
                        ->get()
                        ->result();
    }

    public function get_prediksi_kelulusan($dosen_id = null) {
        $this->db->select('mahasiswa.nim, mahasiswa.nama, mahasiswa.status_skripsi, pengajuan_judul.tanggal_respon_admin');
        $this->db->from('mahasiswa');
        $this->db->join('pengajuan_judul', 'pengajuan_judul.mahasiswa_id = mahasiswa.id AND pengajuan_judul.status_final = "disetujui"', 'left');
        $this->db->where_in('mahasiswa.status_skripsi', ['judul_disetujui', 'bimbingan', 'proposal_disetujui', 'sidang_skripsi']);
        
        if ($dosen_id) {
            $this->db->group_start()
                     ->where('mahasiswa.dosen_pembimbing1_id', $dosen_id)
                     ->or_where('mahasiswa.dosen_pembimbing2_id', $dosen_id)
                     ->group_end();
        }

        $query = $this->db->get()->result();

        foreach ($query as &$q) {
            $progres = $this->get_progres_mahasiswa_by_nim($q->nim);
            $q->progres_persen = $progres;
            
            if ($q->tanggal_respon_admin) {
                $start = new DateTime($q->tanggal_respon_admin);
                $now = new DateTime();
                $diff = $start->diff($now);
                $months = ($diff->y * 12) + $diff->m;
                
                if ($months > 6 && $progres < 80) {
                    $q->prediksi = 'Terlambat';
                    $q->warna = 'danger';
                } elseif ($months > 4 && $progres < 50) {
                    $q->prediksi = 'Peringatan';
                    $q->warna = 'warning';
                } else {
                    $q->prediksi = 'Lancar';
                    $q->warna = 'success';
                }
                $q->lama_berjalan = $months . ' Bulan';
            } else {
                $q->prediksi = 'Baru';
                $q->warna = 'info';
                $q->lama_berjalan = '-';
            }
        }
        return $query;
    }

    private function get_progres_mahasiswa_by_nim($nim) {
        $status_order = [
            'belum_mengajukan' => 0,
            'pengajuan_judul'  => 12,
            'judul_disetujui'  => 25,
            'bimbingan'        => 45,
            'proposal_disetujui' => 65,
            'sidang_skripsi'   => 85,
            'selesai'          => 100
        ];
        $mhs = $this->db->select('status_skripsi')->where('nim', $nim)->get('mahasiswa')->row();
        return ($mhs && isset($status_order[$mhs->status_skripsi])) ? $status_order[$mhs->status_skripsi] : 0;
    }

    // ====== STATISTIK DOSEN ======
    public function count_mahasiswa_bimbingan($dosen_id) {
        return $this->db->group_start()
                        ->where('dosen_pembimbing1_id', $dosen_id)
                        ->or_where('dosen_pembimbing2_id', $dosen_id)
                        ->group_end()
                        ->count_all_results('mahasiswa');
    }

    public function get_mahasiswa_bimbingan($dosen_id) {
        return $this->db->select('mahasiswa.*, users.username')
                        ->join('users', 'users.id = mahasiswa.user_id')
                        ->group_start()
                            ->where('dosen_pembimbing1_id', $dosen_id)
                            ->or_where('dosen_pembimbing2_id', $dosen_id)
                        ->group_end()
                        ->get('mahasiswa')
                        ->result();
    }

    public function count_pengajuan_pending_dosen($dosen_id) {
        return $this->db->where('status_dosen', 'menunggu')
                        ->group_start()
                            ->where('dosen_pembimbing1_id', $dosen_id)
                            ->or_where('dosen_pembimbing2_id', $dosen_id)
                        ->group_end()
                        ->count_all_results('pengajuan_judul');
    }

    public function count_pendaftaran_pending_dosen($dosen_id) {
        return $this->db->select('pendaftaran_ujian.*')
                        ->join('mahasiswa', 'mahasiswa.id = pendaftaran_ujian.mahasiswa_id')
                        ->where('pendaftaran_ujian.status_dosen', 'menunggu')
                        ->group_start()
                            ->where('mahasiswa.dosen_pembimbing1_id', $dosen_id)
                            ->or_where('mahasiswa.dosen_pembimbing2_id', $dosen_id)
                        ->group_end()
                        ->count_all_results('pendaftaran_ujian');
    }

    public function get_jadwal_dosen($dosen_id, $limit = 5) {
        return $this->db->select('jadwal_ujian.*, mahasiswa.nama as nama_mahasiswa, mahasiswa.nim')
                        ->join('dosen_penguji', 'dosen_penguji.jadwal_id = jadwal_ujian.id')
                        ->join('mahasiswa', 'mahasiswa.id = jadwal_ujian.mahasiswa_id')
                        ->where('dosen_penguji.dosen_id', $dosen_id)
                        ->where('jadwal_ujian.status', 'terjadwal')
                        ->order_by('jadwal_ujian.tanggal', 'ASC')
                        ->limit($limit)
                        ->get('jadwal_ujian')
                        ->result();
    }

    public function get_appointments_dosen($dosen_id, $limit = 5) {
        $this->db->select('booking_jadwal.*, mahasiswa.nama as nama_mahasiswa, jadwal_dosen.tanggal, jadwal_dosen.jam_mulai, jadwal_dosen.jam_selesai, jadwal_dosen.lokasi');
        $this->db->from('booking_jadwal');
        $this->db->join('jadwal_dosen', 'jadwal_dosen.id = booking_jadwal.jadwal_id');
        $this->db->join('mahasiswa', 'mahasiswa.id = booking_jadwal.mahasiswa_id');
        $this->db->where('jadwal_dosen.dosen_id', $dosen_id);
        $this->db->where('booking_jadwal.status', 'booking');
        $this->db->where('jadwal_dosen.tanggal >=', date('Y-m-d'));
        $this->db->order_by('jadwal_dosen.tanggal', 'ASC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    // ====== STATISTIK MAHASISWA ======
    public function get_mahasiswa_data($mahasiswa_id) {
        return $this->db->select('mahasiswa.*, d1.nama as dosbing1_nama, d2.nama as dosbing2_nama')
                        ->join('dosen d1', 'd1.id = mahasiswa.dosen_pembimbing1_id', 'left')
                        ->join('dosen d2', 'd2.id = mahasiswa.dosen_pembimbing2_id', 'left')
                        ->where('mahasiswa.id', $mahasiswa_id)
                        ->get('mahasiswa')
                        ->row();
    }

    public function get_pengajuan_terbaru($mahasiswa_id) {
        return $this->db->where('mahasiswa_id', $mahasiswa_id)
                        ->order_by('created_at', 'DESC')
                        ->limit(1)
                        ->get('pengajuan_judul')
                        ->row();
    }

    public function count_bimbingan($mahasiswa_id) {
        return $this->db->where('mahasiswa_id', $mahasiswa_id)->count_all_results('bimbingan');
    }

    public function get_bimbingan_terakhir($mahasiswa_id) {
        return $this->db->select('bimbingan.*, dosen.nama as dosen_nama')
                        ->join('dosen', 'dosen.id = bimbingan.dosen_id')
                        ->where('bimbingan.mahasiswa_id', $mahasiswa_id)
                        ->order_by('bimbingan.created_at', 'DESC')
                        ->limit(5)
                        ->get('bimbingan')
                        ->result();
    }

    public function get_jadwal_mahasiswa($mahasiswa_id, $limit = 5) {
        return $this->db->where('mahasiswa_id', $mahasiswa_id)
                        ->where('status', 'terjadwal')
                        ->order_by('tanggal', 'ASC')
                        ->limit($limit)
                        ->get('jadwal_ujian')
                        ->result();
    }

    public function get_appointments_mahasiswa($mahasiswa_id, $limit = 5) {
        $this->db->select('booking_jadwal.*, dosen.nama as nama_dosen, jadwal_dosen.tanggal, jadwal_dosen.jam_mulai, jadwal_dosen.jam_selesai, jadwal_dosen.lokasi');
        $this->db->from('booking_jadwal');
        $this->db->join('jadwal_dosen', 'jadwal_dosen.id = booking_jadwal.jadwal_id');
        $this->db->join('dosen', 'dosen.id = jadwal_dosen.dosen_id');
        $this->db->where('booking_jadwal.mahasiswa_id', $mahasiswa_id);
        $this->db->where('booking_jadwal.status', 'booking');
        $this->db->where('jadwal_dosen.tanggal >=', date('Y-m-d'));
        $this->db->order_by('jadwal_dosen.tanggal', 'ASC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_progres_mahasiswa($mahasiswa_id) {
        $status_order = [
            'belum_mengajukan' => 0,
            'pengajuan_judul'  => 12,
            'judul_disetujui'  => 25,
            'bimbingan'        => 40,
            'seminar_proposal' => 55,
            'revisi_proposal'  => 65,
            'ujian_skripsi'    => 80,
            'ujian_komprehensif' => 90,
            'selesai'          => 100
        ];

        $mhs = $this->db->select('status_skripsi')->where('id', $mahasiswa_id)->get('mahasiswa')->row();
        if (!$mhs) return 0;
        return isset($status_order[$mhs->status_skripsi]) ? $status_order[$mhs->status_skripsi] : 0;
    }
}
