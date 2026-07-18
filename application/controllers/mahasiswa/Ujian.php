<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ujian extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role('mahasiswa');
        $this->load->model('Ujian_model');
        $this->load->model('Bimbingan_model');
        $this->load->model('Auth_model');
    }

    public function index() {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $this->load->model('Mahasiswa_model');
        $data['mhs'] = $this->Mahasiswa_model->get_by_id($mhs_id);
        
        $data['title'] = 'Pendaftaran & Jadwal Ujian';
        $data['judul_aktif'] = $this->Bimbingan_model->get_active_judul($mhs_id);
        
        $this->load->model('Penilaian_model');
        $ujian_list = $this->Ujian_model->get_pendaftaran_by_mhs($mhs_id);
        
        foreach ($ujian_list as &$u) {
            $u->nilai_akhir = $this->Penilaian_model->get_rata_rata_nilai($u->id);
        }
        
        $data['ujian_list'] = $ujian_list;
        
        $this->_render('mahasiswa/ujian/index', $data);
    }

    public function daftar() {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $judul = $this->Bimbingan_model->get_active_judul($mhs_id);

        if(!$judul) {
            $this->session->set_flashdata('error', 'Anda harus memiliki judul yang disetujui terlebih dahulu.');
            redirect('mahasiswa/ujian');
        }

        if($this->input->post()) {
            $this->load->model('Mahasiswa_model');
            $mhs = $this->Mahasiswa_model->get_by_id($mhs_id);
            $jenis = $this->input->post('jenis_ujian');

            if(empty($jenis)) {
                $this->session->set_flashdata('error', 'Gagal: Jenis ujian wajib dipilih.');
                redirect('mahasiswa/ujian');
            }

            if($jenis == 'ujian_skripsi' && !$mhs->acc_skripsi_at) {
                $this->session->set_flashdata('error', 'Gagal: Anda belum mendapatkan ACC Skripsi (Munaqosya) dari pembimbing.');
                redirect('mahasiswa/ujian');
            }
            
            // Handle file uploads
            $file_draft = null;
            $file_persetujuan = null;
            
            if(!empty($_FILES['file_draft']['name'])) {
                $upload1 = $this->_do_upload('file_draft', 'pdf', 10240); // 10MB
                if($upload1['status']) $file_draft = $upload1['data']['file_name'];
                else {
                    $this->session->set_flashdata('error', $upload1['error']);
                    redirect('mahasiswa/ujian');
                }
            }
            
            if(!empty($_FILES['file_persetujuan']['name'])) {
                $upload2 = $this->_do_upload('file_persetujuan', 'pdf|jpg|png|jpeg', 5120);
                if($upload2['status']) $file_persetujuan = $upload2['data']['file_name'];
                else {
                    $this->session->set_flashdata('error', $upload2['error']);
                    redirect('mahasiswa/ujian');
                }
            }

            // Munaqosyah (ujian_skripsi) tidak butuh validasi dosen lagi, langsung disetujui
            $status_dosen = ($jenis == 'ujian_skripsi') ? 'disetujui' : 'menunggu';

            $data = [
                'mahasiswa_id' => $mhs_id,
                'jenis' => $jenis,
                'file_draft' => $file_draft,
                'file_persetujuan' => $file_persetujuan,
                'status_dosen' => $status_dosen,
                'status_admin' => 'menunggu',
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->Ujian_model->insert($data);
            $this->_log_activity('mahasiswa', "Mendaftar ujian/seminar: $jenis");
            
            // Notifikasi
            if ($jenis == 'ujian_skripsi') {
                // Notif ke Admin karena bypass dosen
                $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
                foreach ($admin_list as $adm) {
                    $this->_send_notification($adm->id, 'admin', 'Pendaftaran Munaqosyah', "Mahasiswa mengajukan pendaftaran Munaqosyah. Menunggu mahasiswa melengkapi 15 syarat.", 'admin/ujian');
                }
            } else {
                $this->_send_notification($judul->dosen_pembimbing1_id, 'dosen', 'Validasi Pendaftaran Ujian', "Mahasiswa mengajukan pendaftaran $jenis. Mohon divalidasi.", 'dosen/ujian');
            }

            if($jenis == 'ujian_skripsi') {
                $this->session->set_flashdata('success', 'Pendaftaran berhasil! Sekarang lengkapi 15 syarat Munaqosyah di bawah.');
            } else {
                $this->session->set_flashdata('success', 'Pendaftaran berhasil. Menunggu ACC Dosen Pembimbing.');
            }
            redirect('mahasiswa/ujian');
        }
    }

    // Upload 15 syarat Munaqosyah (langkah terpisah setelah daftar)
    public function upload_syarat($pendaftaran_id) {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $ujian  = $this->Ujian_model->get_pendaftaran_by_id($pendaftaran_id);

        if(!$ujian || $ujian->mahasiswa_id != $mhs_id || $ujian->jenis != 'ujian_skripsi') {
            $this->session->set_flashdata('error', 'Data tidak valid.');
            redirect('mahasiswa/ujian');
        }

        $syarat_list = [
            'kartu_bimbingan'       => 'Kartu Bimbingan Skripsi (TTD 2 Pembimbing & Kaprodi)',
            'pengantar_pembimbing'  => 'Pengantar dari Pembimbing',
            'bukti_spp'             => 'Asli Bukti Pembayaran SPP Semester 1 s/d Akhir',
            'khs_krs'               => 'Asli KHS & KRS Semester 1 s/d Akhir',
            'kartu_kendali_seminar' => 'Kartu Kendali Seminar Proposal (TTD Kaprodi)',
            'foto_ktm'              => 'Foto KTM',
            'ktp_kk'                => 'Fotokopi KTP & KK',
            'cek_plagiasi'          => 'Cek Plagiasi (TTD Pejabat Berwenang)',
            'pratranskrip'          => 'Asli Pratranskrip Akademik (TTD Pengelola)',
            'skek'                  => 'SKEK (TTD Pejabat Berwenang)',
            'nilai_komprehensif'    => 'Asli Nilai Ujian Komprehensif',
            'toefl_toafl'           => 'Sertifikat TOEFL & TOAFL',
            'surat_pernyataan'      => 'Surat Pernyataan Skripsi (Materai 10.000)',
            'bukti_siakad'          => 'Bukti Mendaftar Munaqosyah di SIAKAD',
            'pas_foto'              => 'Pas Foto Studio Almamater Merah 3x4'
        ];

        // Hapus yang lama agar bisa upload ulang
        $this->db->delete('berkas_syarat_ujian', ['pendaftaran_ujian_id' => $pendaftaran_id]);

        $uploaded = 0;
        foreach ($syarat_list as $key => $nama_syarat) {
            $field = 'syarat_' . $key;
            if (!empty($_FILES[$field]['name'])) {
                $upload = $this->_do_upload($field, 'pdf|jpg|png|jpeg', 5120);
                if ($upload['status']) {
                    $this->db->insert('berkas_syarat_ujian', [
                        'pendaftaran_ujian_id' => $pendaftaran_id,
                        'nama_syarat'          => $nama_syarat,
                        'file_path'            => $upload['data']['file_name']
                    ]);
                    $uploaded++;
                } else {
                    $this->session->set_flashdata('error', "Upload $nama_syarat gagal: " . $upload['error']);
                    redirect('mahasiswa/ujian');
                }
            }
        }

        // Notifikasi admin
        $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
        foreach ($admin_list as $adm) {
            $this->_send_notification($adm->id, 'admin', '15 Syarat Munaqosyah Diunggah', "Mahasiswa telah mengunggah $uploaded berkas syarat. Silakan validasi.", 'admin/ujian/detail/'.$pendaftaran_id);
        }
        $this->_log_activity('mahasiswa', "Mengunggah $uploaded syarat munaqosyah untuk pendaftaran #$pendaftaran_id");
        $this->session->set_flashdata('success', "$uploaded berkas syarat berhasil diunggah. Admin Prodi akan segera memvalidasi.");
        redirect('mahasiswa/ujian');
    }

    public function upload_revisi($id) {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $ujian = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$ujian || $ujian->mahasiswa_id != $mhs_id) {
            $this->session->set_flashdata('error', 'Data tidak valid.');
            redirect('mahasiswa/ujian');
        }

        if(!empty($_FILES['file_revisi_seminar']['name'])) {
            $upload = $this->_do_upload('file_revisi_seminar', 'pdf', 10240); // 10MB
            if($upload['status']) {
                $this->Ujian_model->update($id, [
                    'file_revisi_seminar' => $upload['data']['file_name']
                ]);
                $this->_log_activity('mahasiswa', "Mengunggah revisi seminar untuk ujian ID: $id");
                
                // Beritahu penguji
                if($ujian->penguji1_id) $this->_send_notification($ujian->penguji1_id, 'dosen', 'Revisi Seminar Mahasiswa', "Mahasiswa telah mengunggah revisi seminar.", 'dosen/ujian');
                if($ujian->penguji2_id) $this->_send_notification($ujian->penguji2_id, 'dosen', 'Revisi Seminar Mahasiswa', "Mahasiswa telah mengunggah revisi seminar.", 'dosen/ujian');
                if($ujian->penguji3_id) $this->_send_notification($ujian->penguji3_id, 'dosen', 'Revisi Seminar Mahasiswa', "Mahasiswa telah mengunggah revisi seminar.", 'dosen/ujian');

                $this->session->set_flashdata('success', 'File Revisi berhasil diunggah.');
            } else {
                $this->session->set_flashdata('error', $upload['error']);
            }
        } else {
            $this->session->set_flashdata('error', 'Pilih file terlebih dahulu.');
        }
        redirect('mahasiswa/ujian');
    }

    public function upload_final_a4($id) {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $ujian = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$ujian || $ujian->mahasiswa_id != $mhs_id || $ujian->status_admin != 'selesai') {
            $this->session->set_flashdata('error', 'Akses ditolak atau ujian belum dinyatakan selesai.');
            redirect('mahasiswa/ujian');
        }

        if(!empty($_FILES['file_final_a4']['name'])) {
            $upload = $this->_do_upload('file_final_a4', 'pdf', 10240); // 10MB
            if($upload['status']) {
                $this->Ujian_model->update($id, [
                    'file_final_a4' => $upload['data']['file_name']
                ]);
                
                // Beritahu admin prodi
                $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
                foreach ($admin_list as $adm) {
                    $this->_send_notification($adm->id, 'admin', 'Draft Final A4 Diunggah', "Mahasiswa telah mengunggah Draft Revisi A4. Silakan unduh dan berikan balasan file yang sudah ditandatangani.", 'admin/ujian/detail/'.$id);
                }

                $this->session->set_flashdata('success', 'Draft Revisi A4 berhasil diunggah. Menunggu balasan dari Admin.');
            } else {
                $this->session->set_flashdata('error', $upload['error']);
            }
        }
        redirect('mahasiswa/ujian');
    }

    public function upload_proposal_final($id) {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $ujian = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$ujian || $ujian->mahasiswa_id != $mhs_id) {
            $this->session->set_flashdata('error', 'Data tidak valid.');
            redirect('mahasiswa/ujian');
        }

        if(!empty($_FILES['file_proposal_final']['name'])) {
            $upload = $this->_do_upload('file_proposal_final', 'pdf', 10240);
            if($upload['status']) {
                $this->Ujian_model->update($id, [
                    'file_proposal_final' => $upload['data']['file_name']
                ]);
                $this->_log_activity('mahasiswa', "Mengunggah proposal final untuk pendaftaran #$id");
                
                // Notifikasi ke Admin
                $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
                foreach ($admin_list as $adm) {
                    $this->_send_notification($adm->id, 'admin', 'Berkas Seminar Diunggah', "Mahasiswa telah mengunggah proposal revisi dan Berita Acara (ACC Penyeminar). Siap untuk diterbitkan SK Pembimbing.", 'admin/ujian/layanan_dokumen');
                }
                
                $this->session->set_flashdata('success', 'Berkas pasca seminar berhasil diunggah. Prodi akan segera memproses SK Pembimbing.');
            } else {
                $this->session->set_flashdata('error', $upload['error']);
            }
        } else {
            $this->session->set_flashdata('error', 'Pilih file terlebih dahulu.');
        }
        redirect('mahasiswa/ujian');
    }

    public function upload_skripsi_cetak($id) {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $ujian = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$ujian || $ujian->mahasiswa_id != $mhs_id || !$ujian->file_final_a4_signed) {
            $this->session->set_flashdata('error', 'Akses ditolak atau Admin belum mengembalikan Draft A4 yang ditandatangani.');
            redirect('mahasiswa/ujian');
        }

        if(!empty($_FILES['file_skripsi_cetak']['name'])) {
            $upload = $this->_do_upload('file_skripsi_cetak', 'pdf', 10240);
            if($upload['status']) {
                $this->Ujian_model->update($id, [
                    'file_skripsi_cetak' => $upload['data']['file_name']
                ]);
                
                // Beritahu admin
                $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
                foreach ($admin_list as $adm) {
                    $this->_send_notification($adm->id, 'admin', 'Skripsi Cetak Diunggah', "Mahasiswa telah mengunggah Scan Skripsi Cetak. Silakan lakukan validasi final.", 'admin/ujian/detail/'.$id);
                }

                $this->session->set_flashdata('success', 'Scan Skripsi Cetak berhasil diunggah. Menunggu verifikasi akhir dari Admin.');
            } else {
                $this->session->set_flashdata('error', $upload['error']);
            }
        }
        redirect('mahasiswa/ujian');
    }

    private function _do_upload($field_name, $types, $max_size) {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = '*'; // Bypass CI3 strict MIME checking
        $config['max_size']      = $max_size;
        $config['file_name']     = $field_name . '_' . time();

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!$this->upload->do_upload($field_name)) {
            return ['status' => false, 'error' => $this->upload->display_errors('', '')];
        } else {
            return ['status' => true, 'data' => $this->upload->data()];
        }
    }
}
