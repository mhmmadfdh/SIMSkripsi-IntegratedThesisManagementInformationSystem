<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Rekomendasi - Sistem Pendukung Keputusan
 * Rekomendasi dosen pembimbing berdasarkan keyword matching
 * Rekomendasi perbaikan judul
 */
class Rekomendasi_model extends CI_Model {

    /**
     * Rekomendasi dosen pembimbing berdasarkan keyword judul
     */
    public function rekomendasi_dosen($judul, $bidang = '', $keywords = [])
    {
        // Ambil semua dosen dengan keahlian
        $dosen_list = $this->db->select('dosen.id, dosen.nama, dosen.nidn, dosen.kuota_bimbingan, dosen.jabatan_fungsional')
                               ->get('dosen')->result();

        $scores = [];
        $judul_lower = strtolower($judul . ' ' . $bidang . ' ' . implode(' ', $keywords));

        foreach ($dosen_list as $dosen) {
            // Hitung bimbingan aktif
            $bimbingan_aktif = $this->db->group_start()
                                        ->where('dosen_pembimbing1_id', $dosen->id)
                                        ->or_where('dosen_pembimbing2_id', $dosen->id)
                                       ->group_end()
                                       ->where('status_skripsi !=', 'selesai')
                                       ->count_all_results('mahasiswa');

            // Skip jika kuota penuh
            if ($bimbingan_aktif >= $dosen->kuota_bimbingan) continue;

            // Ambil keahlian dosen
            $keahlian = $this->db->where('dosen_id', $dosen->id)->get('keahlian_dosen')->result();
            
            $score = 0;
            $matched_keywords = [];

            foreach ($keahlian as $khl) {
                $keyword_lower = strtolower($khl->keyword);
                // Exact keyword match
                foreach ($keywords as $kw) {
                    if (strtolower(trim($kw)) == $keyword_lower) {
                        $score += 3;
                        $matched_keywords[] = $khl->keyword;
                    }
                }
                // Partial match in judul
                if (strpos($judul_lower, $keyword_lower) !== false && !in_array($khl->keyword, $matched_keywords)) {
                    $score += 2;
                    $matched_keywords[] = $khl->keyword;
                }
            }

            // Cek jurnal yang relevan
            $jurnals = $this->db->where('dosen_id', $dosen->id)->get('jurnal_dosen')->result();
            foreach ($jurnals as $j) {
                $jurnal_content = strtolower($j->judul . ' ' . $j->keywords . ' ' . $j->abstrak);
                foreach ($keywords as $kw) {
                    $kw_clean = strtolower(trim($kw));
                    if ($kw_clean && strpos($jurnal_content, $kw_clean) !== false) {
                        $score += 2; // Naikkan bobot karena relevansi keyword/abstrak lebih kuat dibanding judul saja
                        break;
                    }
                }
            }

            // Bonus: dosen yang masih punya banyak kuota
            $sisa_kuota = $dosen->kuota_bimbingan - $bimbingan_aktif;
            $score += min($sisa_kuota * 0.2, 1);

            if ($score > 0) {
                $scores[] = [
                    'dosen' => $dosen,
                    'score' => $score,
                    'matched_keywords' => $matched_keywords,
                    'bimbingan_aktif' => $bimbingan_aktif,
                    'sisa_kuota' => $sisa_kuota
                ];
            }
        }

        // Sort by score descending
        usort($scores, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array_slice($scores, 0, 5); // Top 5
    }

    /**
     * Rekomendasi perbaikan judul berdasarkan pattern
     */
    public function rekomendasi_judul($judul)
    {
        $saran = [];

        // Cek panjang judul
        $word_count = str_word_count($judul);
        if ($word_count < 5) {
            $saran[] = 'Judul terlalu pendek. Tambahkan detail objek penelitian, metode, atau studi kasus.';
        }
        if ($word_count > 25) {
            $saran[] = 'Judul terlalu panjang. Pertimbangkan untuk menyingkat menjadi maksimal 20 kata.';
        }

        // Cek kata kunci penting
        $kata_penting = ['analisis', 'implementasi', 'perancangan', 'pengembangan', 'sistem', 'rancang bangun', 'penerapan'];
        $has_method = false;
        foreach ($kata_penting as $kata) {
            if (stripos($judul, $kata) !== false) {
                $has_method = true;
                break;
            }
        }
        if (!$has_method) {
            $saran[] = 'Tambahkan kata kerja penelitian seperti: Analisis, Implementasi, Perancangan, Pengembangan, atau Rancang Bangun.';
        }

        // Cek studi kasus
        $has_case = (stripos($judul, 'studi kasus') !== false || 
                     stripos($judul, 'pada') !== false || 
                     stripos($judul, 'di ') !== false);
        if (!$has_case) {
            $saran[] = 'Pertimbangkan untuk menambahkan studi kasus atau konteks lokasi (misal: "Studi Kasus: ..." atau "Pada ...").';
        }

        // Cek metode
        $metode_list = ['machine learning', 'deep learning', 'data mining', 'web', 'mobile', 'iot', 'neural network', 'fuzzy', 'naive bayes', 'decision tree', 'svm', 'clustering', 'klasifikasi', 'algoritma'];
        $has_metode = false;
        foreach ($metode_list as $m) {
            if (stripos($judul, $m) !== false) {
                $has_metode = true;
                break;
            }
        }
        if (!$has_metode) {
            $saran[] = 'Pertimbangkan menambahkan metode atau teknologi yang digunakan (misal: Machine Learning, Web, Mobile, IoT, dll).';
        }

        if (empty($saran)) {
            $saran[] = 'Judul sudah cukup baik. Pastikan sesuai dengan bidang keahlian dosen pembimbing yang dipilih.';
        }

        return $saran;
    }
}
