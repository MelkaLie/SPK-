<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hasil_analisis extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_cs', 'cs');
        $this->load->model('model_proses', 'proses');
    }

    public function index()
    {
        $d['title']  = "Hasil Analisis";
        $d["konten"] = "hasil_analisis";
        $d['class']  = "Home";
        $d['class2'] = "Hasil Analisis";

        $session = $this->session->userdata('logged_in');

        if (!$session) {
            redirect('login');
            return;
        }

        $role  = $session->haka;
        $cs_id = $session->cs_id;

        if ($role !== 'Administrator') {
            redirect('login');
            return;
        }

        $d['db_total']   = $this->proses->total_data();
        $d['get_proses'] = $this->proses->get_proses();

        $get_costumer       = $this->cs->datacs_id($cs_id);
        $d['nama_pengguna'] = !empty($get_costumer) ? $get_costumer[0]['nama'] : 'Administrator';
        $d['haka']          = !empty($get_costumer) && isset($get_costumer[0]['haka'])
                              ? $get_costumer[0]['haka']
                              : 'Administrator';

        $this->load->view('template/home', $d);
    }

    public function hapusdata()
    {
        $session = $this->session->userdata('logged_in');
        if (!$session || $session->haka !== 'Administrator') {
            redirect('login');
            return;
        }

        $id = $this->input->post('id');

        if ($this->proses->hapusdata($id) > 0) {
            $this->session->set_flashdata('pesan', 'hapus');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }

        redirect("hasil_analisis");
    }

    // =====================================================
    // FIX: DB sekarang menyimpan 0-3 langsung
    // Tidak perlu dikurangi atau dikonversi
    // =====================================================
    private function nilai_risiko($keputusan)
    {
        $kep = intval(trim($keputusan));
        if ($kep >= 0 && $kep <= 3) {
            return strval($kep);
        }
        return '-';
    }

    public function download()
    {
        $session = $this->session->userdata('logged_in');
        if (!$session || $session->haka != 'Administrator') {
            redirect('login');
        }

        $data = $this->proses->get_proses();

        $filename = 'data_analisis_' . date('Ymd_His') . '.csv';

        header('Content-Type: application/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'No', 'Nama Siswa', 'Usia Siswa', 'Jenis Kelamin',
            'Intimidasi', 'Diserang Fisik', 'Berkelahi Fisik',
            'Bolos Sekolah', 'Kesepian', 'Teman Dekat',
            'Keputusan', 'Tanggal'
        ]);

        $label_keputusan = [
            '0' => '0 - Ringan',
            '1' => '1 - Sedang',
            '2' => '2 - Berat',
            '3' => '3 - Sangat Berat',
        ];

        $no = 1;
        foreach ($data as $row) {
            $keputusan = $this->nilai_risiko($row['keputusan'] ?? '');
            fputcsv($output, [
                $no++,
                $row['nama_siswa']      ?? '-',
                $row['usia_siswa']      ?? '-',
                $row['Jenis_kelamin']   ?? '-',
                $row['Diintimidasi']    ?? '-',
                $row['Diserang_fisik']  ?? '-',
                $row['Berkelahi_fisik'] ?? '-',
                $row['Bolos_sekolah']   ?? '-',
                $row['Kesepian']        ?? '-',
                $row['Teman_dekat']     ?? '-',
                $label_keputusan[$keputusan] ?? $keputusan,
                $row['tanggal']         ?? '-',
            ]);
        }

        fclose($output);
        exit;
    }
}