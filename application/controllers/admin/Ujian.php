<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ujian extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->uri->segment(3) != 'autofix_jenis') {
            $this->check_role('admin');
        }
        $this->load->model('Ujian_model');
        $this->load->model('Dosen_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Auth_model');
    }

    public function index() {
        $data['title'] = 'Manajemen Ujian & Penjadwalan';
        $data['pendaftaran_list'] = $this->Ujian_model->get_pendaftaran_admin();
        
        $this->db->where_in('status_skripsi', ['judul_disetujui', 'bimbingan_skripsi', 'ujian_skripsi']);
        $this->db->order_by('nama', 'ASC');
        $data['mhs_list'] = $this->db->get('mahasiswa')->result();
        
        $this->_render('admin/ujian/index', $data);
    }

    public function layanan_dokumen() {
        $data['title'] = 'Layanan Dokumen Mahasiswa';
        
        // Ambil mahasiswa yang sudah di tahap bimbingan atau ujian
        $this->db->select('m.*, d1.nama as dosbing1_nama, d2.nama as dosbing2_nama, p.file_proposal_final, p.id as id_pendaftaran');
        $this->db->from('mahasiswa m');
        $this->db->join('dosen d1', 'm.dosen_pembimbing1_id = d1.id', 'left');
        $this->db->join('dosen d2', 'm.dosen_pembimbing2_id = d2.id', 'left');
        $this->db->join('pendaftaran_ujian p', 'm.id = p.mahasiswa_id AND p.jenis = "seminar_proposal"', 'left');
        $this->db->where_in('m.status_skripsi', ['bimbingan', 'revisi_proposal', 'ujian_skripsi', 'ujian_komprehensif']);
        $this->db->order_by('m.updated_at', 'DESC');
        $data['mhs_list'] = $this->db->get()->result();
        
        $this->_render('admin/ujian/dokumen', $data);
    }

    public function detail($id) {
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if(!$pendaftaran) {
            $this->session->set_flashdata('error', 'Data ujian tidak ditemukan.');
            redirect('admin/ujian');
        }

        $data['title'] = 'Penjadwalan Ujian';
        $data['pendaftaran'] = $pendaftaran;
        $data['dosen_list'] = $this->Dosen_model->get_all_simple();
        
        // Fetch berkas syarat khusus munaqosyah
        $data['berkas_syarat'] = $this->db->get_where('berkas_syarat_ujian', ['pendaftaran_ujian_id' => $id])->result();

        // Fetch penguji names and existing grades for the grading panel
        $penguji_data = [];
        $penguji_ids = [
            1 => $pendaftaran->penguji1_id,
            2 => $pendaftaran->penguji2_id,
            3 => $pendaftaran->penguji3_id,
            4 => isset($pendaftaran->penguji4_id) ? $pendaftaran->penguji4_id : null
        ];
        
        $this->load->model('Penilaian_model');
        foreach($penguji_ids as $idx => $dsn_id) {
            if($dsn_id) {
                $dosen = $this->db->get_where('dosen', ['id' => $dsn_id])->row();
                $nilai = $this->Penilaian_model->get_nilai_dosen($id, $dsn_id);
                $penguji_data[$idx] = (object)[
                    'dosen_id' => $dsn_id,
                    'nama' => $dosen ? $dosen->nama : 'Dosen #'.$dsn_id,
                    'nilai_angka' => $nilai ? $nilai->nilai_angka : null,
                    'catatan_revisi' => $nilai ? $nilai->catatan_revisi : null
                ];
            }
        }
        $data['penguji_data'] = $penguji_data;

        $this->_render('admin/ujian/detail', $data);
    }

    public function tambah_pendaftaran() {
        if ($this->input->post()) {
            $mhs_id = $this->input->post('mahasiswa_id');
            $jenis = $this->input->post('jenis_ujian');
            
            $file_persetujuan = null;
            if (!empty($_FILES['file_bukti']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'pdf|jpg|jpeg|png';
                $config['max_size']      = 2048;
                $config['file_name']     = 'acc_manual_' . time();
                
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('file_bukti')) {
                    $file_persetujuan = $this->upload->data('file_name');
                }
            }

            $data = [
                'mahasiswa_id' => $mhs_id,
                'jenis' => $jenis,
                'status_dosen' => 'disetujui', // Otomatis disetujui (ACC dosen) jika admin yg input manual
                'status_admin' => 'menunggu',  // Belum dijadwalkan
                'file_persetujuan' => $file_persetujuan,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert('pendaftaran_ujian', $data);
            $this->_log_activity('Pendaftaran Manual', "Mendaftarkan manual ujian $jenis untuk MHS ID: $mhs_id", 'Ujian');
            $this->session->set_flashdata('success', 'Pendaftaran manual berhasil ditambahkan dan langsung di-ACC (Bypass Dosen). Silakan kelola penjadwalannya.');
            
            redirect('admin/ujian');
        }
    }

    public function jadwalkan($id) {
        if($this->input->post()) {
            $jadwal_ujian = $this->input->post('jadwal_ujian'); // format: YYYY-MM-DDTHH:MM
            $tgl = date('Y-m-d', strtotime($jadwal_ujian));
            $jam = date('H:i:s', strtotime($jadwal_ujian));

            // 1. Update status pendaftaran
            $this->Ujian_model->update($id, [
                'status_admin' => 'dijadwalkan',
                'status_final' => 'disetujui',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // 2. Insert atau Update ke tabel jadwal_ujian
            $ujian = $this->Ujian_model->get_pendaftaran_by_id($id);
            $cek_jadwal = $this->db->get_where('jadwal_ujian', ['pendaftaran_id' => $id])->row();
            
            $data_jadwal = [
                'pendaftaran_id' => $id,
                'mahasiswa_id' => $ujian->mahasiswa_id,
                'jenis' => $ujian->jenis,
                'tanggal' => $tgl,
                'waktu_mulai' => $jam,
                'ruangan' => $this->input->post('ruangan'),
                'status' => 'terjadwal'
            ];

            // Update status mahasiswa ke 'ujian_skripsi' jika jenisnya Skripsi
            if ($ujian->jenis == 'skripsi') {
                $this->Mahasiswa_model->set_status($ujian->mahasiswa_id, 'ujian_skripsi');
            }

            if ($cek_jadwal) {
                $this->db->where('id', $cek_jadwal->id)->update('jadwal_ujian', $data_jadwal);
                $jadwal_id = $cek_jadwal->id;
            } else {
                $this->db->insert('jadwal_ujian', $data_jadwal);
                $jadwal_id = $this->db->insert_id();
            }

            // 3. Handle Penguji
            $this->db->delete('dosen_penguji', ['jadwal_id' => $jadwal_id]);
            $penguji_ids = [
                $this->input->post('penguji1_id'),
                $this->input->post('penguji2_id'),
                $this->input->post('penguji3_id'),
                $this->input->post('penguji4_id')
            ];

            foreach ($penguji_ids as $idx => $dsn_id) {
                if ($dsn_id) {
                    $this->db->insert('dosen_penguji', [
                        'jadwal_id' => $jadwal_id,
                        'dosen_id' => $dsn_id,
                        'peran' => ($idx == 0 ? 'ketua' : 'penguji' . $idx)
                    ]);
                    $jadwal_str = tgl_indo($tgl) . ' ' . date('H:i', strtotime($jam));
                    $this->_send_notification($dsn_id, 'dosen', 'Jadwal Menguji', "Anda dijadwalkan menguji mahasiswa {$ujian->mhs_nama} pada $jadwal_str di {$data_jadwal['ruangan']}.", 'dosen/ujian');
                }
            }

            $this->_log_activity('Penjadwalan Ujian', "Mengatur jadwal ujian untuk mahasiswa " . $ujian->mhs_nama, 'Ujian');

            // Notifikasi
            $jadwal_str = tgl_indo($tgl) . ' ' . date('H:i', strtotime($jam));
            $this->_send_notification($ujian->mahasiswa_id, 'mahasiswa', 'Jadwal Ujian', "Ujian Anda dijadwalkan pada $jadwal_str di {$data_jadwal['ruangan']}.", 'mahasiswa/ujian');

            $this->session->set_flashdata('success', 'Jadwal ujian berhasil disimpan.');
            redirect('admin/ujian');
        }
    }

    public function terbitkan_sk($id) {
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if($pendaftaran && $pendaftaran->jenis == 'seminar_proposal') {
            
            $file_sk = null;
            if (!empty($_FILES['file_sk']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'pdf';
                $config['max_size']      = 5120;
                $config['file_name']     = 'sk_pembimbing_' . $pendaftaran->mahasiswa_id . '_' . time();
                
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('file_sk')) {
                    $file_sk = $this->upload->data('file_name');
                }
            }

            // 1. Update status pendaftaran
            $this->Ujian_model->update($id, [
                'status_admin' => 'selesai',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // 2. Update status mahasiswa & simpan file SK
            $this->db->where('id', $pendaftaran->mahasiswa_id)->update('mahasiswa', [
                'status_skripsi' => 'bimbingan', // Status bimbingan skripsi / revisi proposal
                'file_sk' => $file_sk,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // 3. Notifikasi
            $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'SK Pembimbing Terbit', 'Laporan fisik/proposal 3 rangkap Anda telah divalidasi prodi. SK Pembimbing telah terbit.', 'mahasiswa/dashboard');
            
            // Notifikasi ke 2 Pembimbing
            if($pendaftaran->dosen_pembimbing1_id) $this->_send_notification($pendaftaran->dosen_pembimbing1_id, 'dosen', 'SK Pembimbing Mahasiswa', "SK Pembimbing untuk mahasiswa {$pendaftaran->mhs_nama} telah diterbitkan prodi.", 'dosen/dashboard');
            if($pendaftaran->dosen_pembimbing2_id) $this->_send_notification($pendaftaran->dosen_pembimbing2_id, 'dosen', 'SK Pembimbing Mahasiswa', "SK Pembimbing untuk mahasiswa {$pendaftaran->mhs_nama} telah diterbitkan prodi.", 'dosen/dashboard');

            $this->_log_activity('Validasi Akhir', "Menvalidasi fisik proposal dan menerbitkan SK untuk " . $pendaftaran->mhs_nama, 'Ujian');
            $this->session->set_flashdata('success', 'Validasi fisik selesai. SK Pembimbing diterbitkan dan status mahasiswa beralih ke Bimbingan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memvalidasi atau ujian bukan merupakan seminar proposal.');
        }
        redirect('admin/ujian/detail/'.$id);
    }

    public function terbitkan_sk_manual($mahasiswa_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $file_sk = null;
            if (!empty($_FILES['file_sk']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'pdf';
                $config['max_size']      = 5120;
                $config['file_name']     = 'sk_pembimbing_' . $mahasiswa_id . '_' . time();
                
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('file_sk')) {
                    $file_sk = $this->upload->data('file_name');
                }
            }

            if ($file_sk) {
                $this->db->where('id', $mahasiswa_id)->update('mahasiswa', [
                    'file_sk' => $file_sk,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                $this->_send_notification($mahasiswa_id, 'mahasiswa', 'SK Pembimbing Diterbitkan', 'SK Pembimbing Anda telah diterbitkan oleh prodi. Silakan unduh di dashboard.', 'mahasiswa/dashboard');
                
                // Notifikasi ke Dosen Pembimbing 1 & 2
                $mhs = $this->db->get_where('mahasiswa', ['id' => $mahasiswa_id])->row();
                if ($mhs) {
                    if ($mhs->dosen_pembimbing1_id) {
                        $this->_send_notification($mhs->dosen_pembimbing1_id, 'dosen', 'SK Pembimbing Diterbitkan', "SK Pembimbing untuk mahasiswa {$mhs->nama} telah diterbitkan. Silakan mulai proses bimbingan.", 'dosen/bimbingan');
                    }
                    if ($mhs->dosen_pembimbing2_id) {
                        $this->_send_notification($mhs->dosen_pembimbing2_id, 'dosen', 'SK Pembimbing Diterbitkan', "SK Pembimbing untuk mahasiswa {$mhs->nama} telah diterbitkan. Silakan mulai proses bimbingan.", 'dosen/bimbingan');
                    }
                }
                
                $this->session->set_flashdata('success', 'SK Pembimbing berhasil diunggah.');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah SK.');
            }
        }
        redirect('admin/ujian/layanan_dokumen');
    }

    public function terbitkan_pengantar($mahasiswa_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $file_pengantar = null;
            if (!empty($_FILES['file_pengantar']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'pdf';
                $config['max_size']      = 5120;
                $config['file_name']     = 'surat_penelitian_' . $mahasiswa_id . '_' . time();
                
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('file_pengantar')) {
                    $file_pengantar = $this->upload->data('file_name');
                }
            }

            if ($file_pengantar) {
                $this->db->where('id', $mahasiswa_id)->update('mahasiswa', [
                    'file_surat_penelitian' => $file_pengantar,
                    'status_pengantar_penelitian' => 'selesai',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                $this->_send_notification($mahasiswa_id, 'mahasiswa', 'Surat Pengantar Penelitian', 'Surat pengantar penelitian Anda telah diterbitkan prodi. Silakan unduh di dashboard.', 'mahasiswa/dashboard');
                
                // Notifikasi ke Dosen Pembimbing 1 & 2
                $mhs = $this->db->get_where('mahasiswa', ['id' => $mahasiswa_id])->row();
                if ($mhs) {
                    if ($mhs->dosen_pembimbing1_id) {
                        $this->_send_notification($mhs->dosen_pembimbing1_id, 'dosen', 'Surat Pengantar Penelitian', "Surat pengantar penelitian untuk mahasiswa {$mhs->nama} telah diterbitkan prodi.", 'dosen/bimbingan');
                    }
                    if ($mhs->dosen_pembimbing2_id) {
                        $this->_send_notification($mhs->dosen_pembimbing2_id, 'dosen', 'Surat Pengantar Penelitian', "Surat pengantar penelitian untuk mahasiswa {$mhs->nama} telah diterbitkan prodi.", 'dosen/bimbingan');
                    }
                }
                
                $this->session->set_flashdata('success', 'Surat pengantar penelitian berhasil diterbitkan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah surat pengantar.');
            }
        }
        redirect('admin/ujian/layanan_dokumen');
    }

    public function tolak_dokumen($mahasiswa_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $catatan = $this->input->post('catatan');
            
            $this->db->where('id', $mahasiswa_id)->update('mahasiswa', [
                'file_proposal_ttd_pembimbing' => null, // Reset file agar mhs bisa upload lagi
                'file_blanko_bimbingan' => null,
                'status_pengantar_penelitian' => 'ditolak',
                'catatan_dokumen' => $catatan,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $this->_send_notification($mahasiswa_id, 'mahasiswa', 'Pengajuan Pengantar Ditolak', 'Dokumen syarat surat pengantar Anda dikembalikan oleh Prodi dengan catatan. Silakan periksa halaman Bimbingan.', 'mahasiswa/bimbingan');
            
            $this->session->set_flashdata('success', 'Dokumen berhasil ditolak dan catatan telah dikirim ke mahasiswa.');
        }
        redirect('admin/ujian/layanan_dokumen');
    }

    public function ajukan_pengantar_ke_dekan($mahasiswa_id) {
        $this->db->where('id', $mahasiswa_id)->update('mahasiswa', [
            'status_pengantar_penelitian' => 'menunggu_dekan',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $mhs = $this->db->get_where('mahasiswa', ['id' => $mahasiswa_id])->row();
        
        // Kirim Notif ke Dekan (dosen dengan jabatan_struktural = Dekan / Wakil Dekan)
        $dekan_list = $this->db->where_in('jabatan_struktural', ['Dekan', 'Wakil Dekan'])->get('dosen')->result();
        foreach($dekan_list as $dekan) {
            $this->_send_notification($dekan->id, 'dosen', 'Persetujuan Surat Pengantar', "Mahasiswa {$mhs->nama} mengajukan penerbitan surat pengantar penelitian. Menunggu ACC Anda.", 'dosen/persetujuan');
        }

        $this->session->set_flashdata('success', 'Dokumen mahasiswa berhasil diajukan ke Dekan untuk proses persetujuan digital.');
        redirect('admin/ujian/layanan_dokumen');
    }
    public function tolak_berkas_seminar($pendaftaran_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $catatan = $this->input->post('catatan');
            
            $pendaftaran = $this->db->get_where('pendaftaran_ujian', ['id' => $pendaftaran_id])->row();
            
            if ($pendaftaran) {
                $this->db->where('id', $pendaftaran_id)->update('pendaftaran_ujian', [
                    'file_proposal_final' => null, // Reset file agar mhs bisa upload lagi
                ]);
                
                // Simpan catatan ke mahasiswa
                $this->db->where('id', $pendaftaran->mahasiswa_id)->update('mahasiswa', [
                    'catatan_dokumen' => $catatan,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                
                $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'Berkas Seminar Ditolak', 'Berkas revisi/BA Seminar Anda dikembalikan oleh Prodi dengan catatan. Silakan periksa halaman Ujian.', 'mahasiswa/ujian');
                
                $this->session->set_flashdata('success', 'Berkas seminar berhasil ditolak dan catatan telah dikirim ke mahasiswa.');
            }
        }
        redirect('admin/ujian/layanan_dokumen');
    }

    public function validasi_syarat($id) {
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if(!$pendaftaran || $pendaftaran->jenis != 'ujian_skripsi') {
            $this->session->set_flashdata('error', 'Data tidak valid atau bukan pendaftaran ujian skripsi.');
            redirect('admin/ujian/detail/'.$id);
            return;
        }

        // Cek apakah semua berkas syarat sudah ada
        $berkas = $this->db->get_where('berkas_syarat_ujian', ['pendaftaran_ujian_id' => $id])->result();
        if(count($berkas) < 15) {
            $this->session->set_flashdata('error', 'Berkas syarat belum lengkap (ditemukan '.count($berkas).' dari 15). Mahasiswa harus melengkapi terlebih dahulu.');
            redirect('admin/ujian/detail/'.$id);
            return;
        }

        $this->Ujian_model->update($id, [
            'is_syarat_valid' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Notifikasi ke Mahasiswa
        $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'Syarat Munaqosyah Divalidasi', 'Semua berkas syarat ujian skripsi (Munaqosyah) Anda telah divalidasi oleh Prodi. Menunggu penjadwalan.', 'mahasiswa/ujian');

        $this->_log_activity('Validasi Syarat', "Memvalidasi seluruh syarat munaqosyah untuk " . $pendaftaran->mhs_nama, 'Ujian');
        $this->session->set_flashdata('success', 'Seluruh berkas syarat Munaqosyah telah divalidasi. Penjadwalan kini diperbolehkan.');
        redirect('admin/ujian/detail/'.$id);
    }



    // Fungsi sementara: perbaiki jenis ujian yang kosong langsung via URL
    public function set_jenis($id, $jenis) {
        $allowed = ['skripsi', 'seminar_proposal', 'komprehensif'];
        if (!in_array($jenis, $allowed)) {
            die('Jenis tidak valid. Gunakan: skripsi, seminar_proposal, atau komprehensif');
        }

        $this->db->where('id', $id)->update('pendaftaran_ujian', [
            'jenis' => $jenis,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata('success', "Jenis ujian untuk pendaftaran #$id berhasil diubah ke: $jenis");
        redirect('admin/ujian/detail/' . $id);
    }

    // Fungsi sementara: hapus data pendaftaran yang rusak
    public function hapus_pendaftaran($id) {
        // Hapus berkas syarat terkait jika ada
        $this->db->delete('berkas_syarat_ujian', ['pendaftaran_ujian_id' => $id]);
        // Hapus dari jadwal_ujian
        $this->db->delete('jadwal_ujian', ['pendaftaran_id' => $id]);
        // Hapus pendaftaran
        $this->db->delete('pendaftaran_ujian', ['id' => $id]);

        $this->session->set_flashdata('success', "Pendaftaran #$id berhasil dihapus. Mahasiswa silakan daftar ulang.");
        redirect('admin/ujian/cek_jenis_kosong');
    }

    // Fungsi sementara: lihat semua ID pendaftaran yang jenis-nya kosong
    public function cek_jenis_kosong() {
        // Ambil SEMUA pendaftaran agar bisa lihat mana yang jenis kosong
        $list = $this->db->where("(jenis = '' OR jenis IS NULL)", null, false)
                         ->join('mahasiswa', 'mahasiswa.id = pendaftaran_ujian.mahasiswa_id')
                         ->select('pendaftaran_ujian.*, mahasiswa.nama as mhs_nama, mahasiswa.nim')
                         ->get('pendaftaran_ujian')->result();
        echo '<h3 style="font-family:sans-serif;">Pendaftaran dengan JENIS UJIAN kosong:</h3>';
        echo '<table border="1" cellpadding="8" style="font-family:sans-serif;border-collapse:collapse;">';
        echo '<tr style="background:#eee;"><th>ID</th><th>Mahasiswa</th><th>NIM</th><th>Status Dosen</th><th>Status Admin</th><th>Created At</th><th>Aksi</th></tr>';
        foreach ($list as $row) {
            echo "<tr>";
            echo "<td>#{$row->id}</td>";
            echo "<td>{$row->mhs_nama}</td>";
            echo "<td>{$row->nim}</td>";
            echo "<td>{$row->status_dosen}</td>";
            echo "<td>{$row->status_admin}</td>";
            echo "<td>{$row->created_at}</td>";
            echo "<td>
                <a href='" . base_url("admin/ujian/hapus_pendaftaran/{$row->id}") . "'
                   onclick=\"return confirm('Hapus pendaftaran #{$row->id} milik {$row->mhs_nama}? Mahasiswa harus daftar ulang!')\"
                   style='background:red;color:white;padding:4px 8px;text-decoration:none;border-radius:4px;'>&#128465; Hapus</a>
            </td>";
            echo "</tr>";
        }
        echo '</table>';
        if (empty($list)) echo '<p style="font-family:sans-serif;color:green;">&#10003; Tidak ada data dengan jenis kosong. Semua data baik-baik saja.</p>';
    }

    public function acc_pendaftaran($id) {
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if(!$pendaftaran || $pendaftaran->jenis != 'ujian_skripsi') {
            $this->session->set_flashdata('error', 'Aksi tidak valid.');
            redirect('admin/ujian');
        }

        $this->Ujian_model->update($id, [
            'status_admin' => 'disetujui',
            'updated_at'   => date('Y-m-d H:i:s')
        ]);

        $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'Pendaftaran Di-ACC', 'Pendaftaran skripsi (draft) Anda telah di-ACC oleh Prodi. Silakan unggah 15 Syarat Munaqosyah di halaman ujian Anda.', 'mahasiswa/ujian');
        $this->_log_activity('ACC Pendaftaran', "Admin meng-ACC pendaftaran draft skripsi untuk " . $pendaftaran->mhs_nama, 'Ujian');
        
        $this->session->set_flashdata('success', 'Pendaftaran berhasil di-ACC. Mahasiswa sekarang dapat mengunggah 15 Syarat Munaqosyah.');
        redirect('admin/ujian');
    }

    public function autofix_jenis() {
        $this->db->delete('pendaftaran_ujian', ["jenis" => ""]);
        $this->db->delete('pendaftaran_ujian', ["jenis" => null]);
        echo "Deleted all invalid empty registrations.";
    }

    public function simpan_nilai_official($id) {
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if(!$pendaftaran) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('admin/ujian');
        }

        if($this->input->post()) {
            $this->load->model('Penilaian_model');
            
            $penguji_ids = [
                1 => $pendaftaran->penguji1_id,
                2 => $pendaftaran->penguji2_id,
                3 => $pendaftaran->penguji3_id,
                4 => isset($pendaftaran->penguji4_id) ? $pendaftaran->penguji4_id : null
            ];

            $total = 0;
            $count = 0;

            foreach($penguji_ids as $idx => $dsn_id) {
                if(!$dsn_id) continue;
                
                $nilai = $this->input->post('nilai_penguji_'.$idx);
                $catatan = $this->input->post('catatan_penguji_'.$idx);
                
                if($nilai !== '' && $nilai !== null) {
                    $this->Penilaian_model->simpan_nilai([
                        'pendaftaran_id' => $id,
                        'dosen_id' => $dsn_id,
                        'nilai_angka' => $nilai,
                        'catatan_revisi' => $catatan ? $catatan : '-'
                    ]);
                    $total += floatval($nilai);
                    $count++;
                }
            }

            // Hitung rata-rata dan simpan sebagai nilai_official
            $rata_rata = $count > 0 ? round($total / $count, 2) : 0;

            $this->Ujian_model->update($id, [
                'nilai_official' => $rata_rata,
                'status_admin' => 'selesai',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Update status mahasiswa jika ujian skripsi
            if($pendaftaran->jenis == 'ujian_skripsi') {
                $this->Mahasiswa_model->set_status($pendaftaran->mahasiswa_id, 'selesai');
            }

            // Notifikasi ke mahasiswa
            $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'Nilai Ujian Telah Diinput', "Nilai ujian {$pendaftaran->jenis} Anda telah diinput oleh Prodi. Rata-rata nilai: {$rata_rata}. Silakan cek di dashboard.", 'mahasiswa/ujian');
            $this->_log_activity('Input Nilai', "Admin menginput nilai ujian per-penguji untuk " . $pendaftaran->mhs_nama . " (Rata-rata: $rata_rata)", 'Ujian');

            $this->session->set_flashdata('success', "Nilai per-penguji berhasil disimpan. Rata-rata: $rata_rata");
            redirect('admin/ujian/detail/'.$id);
        }
    }

    public function upload_a4_signed($id) {
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if(!$pendaftaran || $pendaftaran->jenis != 'ujian_skripsi') {
            redirect('admin/ujian');
        }

        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = '*';
        $config['max_size']      = 10240; // 10MB
        $config['file_name']     = 'A4_SIGNED_' . $pendaftaran->nim . '_' . time();

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('file_final_a4_signed')) {
            $data_upload = $this->upload->data();
            
            // Hapus file lama jika ada
            if ($pendaftaran->file_final_a4_signed && file_exists('./uploads/' . $pendaftaran->file_final_a4_signed)) {
                unlink('./uploads/' . $pendaftaran->file_final_a4_signed);
            }

            $this->Ujian_model->update($id, [
                'file_final_a4_signed' => $data_upload['file_name'],
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'Draft A4 Bertanda Tangan', 'Admin telah mengunggah draft A4 Anda yang sudah ditandatangani. Silakan unduh, cetak, lalu minta tanda tangan basah dosen penguji.', 'mahasiswa/ujian');
            
            $this->session->set_flashdata('success', 'File Draft A4 bertanda tangan berhasil dikirim ke mahasiswa.');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors('',''));
        }
        redirect('admin/ujian/detail/' . $id);
    }

    public function validasi_cetak_final($id) {
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if(!$pendaftaran || $pendaftaran->jenis != 'ujian_skripsi' || !$pendaftaran->file_skripsi_cetak) {
            redirect('admin/ujian');
        }

        $this->Ujian_model->update($id, [
            'is_cetak_valid' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->load->model('Mahasiswa_model');
        // Tandai mahasiswa telah lulus
        $this->Mahasiswa_model->set_status($pendaftaran->mahasiswa_id, 'lulus_skripsi');

        $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'Skripsi Selesai (LULUS)', 'Selamat! Skripsi cetak Anda telah divalidasi. Seluruh proses skripsi Anda telah dinyatakan SELESAI.', 'mahasiswa/ujian');
        
        $this->session->set_flashdata('success', 'Skripsi cetak divalidasi. Status mahasiswa diubah menjadi Lulus Skripsi.');
        redirect('admin/ujian/detail/' . $id);
    }
}
