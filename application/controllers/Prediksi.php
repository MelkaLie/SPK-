<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prediksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_prediksi', 'model_prediksi');
        $this->load->library('session');
    }

    public function index()
    {
        if (empty($this->session->userdata('logged_in'))) {
            redirect('login');
        }

        $cs_id   = $this->session->userdata('cs_id');
        $jabatan = $this->session->userdata('jabatan');

        $user    = $this->model_prediksi->get_user($cs_id);
        $riwayat = $this->model_prediksi->get_by_cs($cs_id, $jabatan);

        $data['nama_pengguna'] = $user->nama    ?? $this->session->userdata('nama')    ?? '-';
        $data['email']         = $user->email   ?? $this->session->userdata('email')   ?? '-';
        $data['sekolah']       = $user->sekolah ?? $this->session->userdata('sekolah') ?? '-';
        $data['kelas']         = $user->kelas   ?? $this->session->userdata('kelas')   ?? '-';
        $data['jabatan']       = $user->jabatan ?? $jabatan                             ?? '-';
        $data['nip']           = $user->nip     ?? $this->session->userdata('nip')     ?? '-';
        $data['riwayat']       = $riwayat ?? [];
        $data['foto']          = (!empty($user->foto)) ? $user->foto : 'default.png';

        $this->load->view('dashboard_guru', $data);
    }

    public function form()
    {
        if (empty($this->session->userdata('logged_in'))) {
            redirect('login');
        }

        $this->load->view('prediksi/form');
    }

    public function prediksi()
    {
        if (empty($this->session->userdata('logged_in'))) {
            redirect('login');
        }

        // Ambil data dari form
        $nama_siswa      = $this->input->post('Nama_siswa');
        $usia            = $this->input->post('Usia');
        $jenis_kelamin   = $this->input->post('Jenis_kelamin');
        $diintimidasi    = $this->input->post('Diintimidasi');
        $diserang_fisik  = $this->input->post('Diserang_fisik');
        $berkelahi_fisik = $this->input->post('Berkelahi_fisik');
        $bolos_sekolah   = $this->input->post('Bolos_sekolah');
        $kesepian        = $this->input->post('Kesepian');
        $teman_dekat     = $this->input->post('Teman_dekat');

        // Kirim ke API Flask
        $api_url = 'http://127.0.0.1:5000/predict';

        $payload = json_encode([
            'Pernah diintimidasi diSekolah dalam 12 bulan terakhir' => (int)$diintimidasi,
            'Usia siswa'                                             => (int)$usia,
            'Jenis kelamin'                                          => (int)$jenis_kelamin,
            'Pernah diserang secara fisik'                           => (int)$diserang_fisik,
            'Pernah berkelahi secara Fisik'                          => (int)$berkelahi_fisik,
            'Merasa Kesepian'                                        => (int)$kesepian,
            'Jumlah Teman Dekat'                                     => (int)$teman_dekat,
            'Tidak Masuk Sekolah Tanpa Izin'                         => (int)$bolos_sekolah,
        ]);

        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response   = curl_exec($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($curl_error) {
            $hasil = [
                'nama'  => $nama_siswa,
                'error' => 'Gagal terhubung ke API: ' . $curl_error,
            ];
        } else {
            $api_result = json_decode($response, true);

            // Ambil status STRING dari Flask ("RINGAN","SEDANG","BERAT","SANGAT BERAT")
            $prediction_status = $api_result['status']     ?? null;
            // Ambil angka 0-3 dari Flask
            $prediction_angka  = isset($api_result['prediction']) ? (int)$api_result['prediction'] : null;

            if ($prediction_status === null || $prediction_angka === null) {
                $hasil = [
                    'nama'  => $nama_siswa,
                    'error' => 'Respons API tidak valid: ' . $response,
                ];
            } else {
                // =====================================================
                // FIX: Simpan langsung angka 0-3 ke DB (tidak diubah)
                // Halaman admin sudah disesuaikan untuk membaca 0-3
                // =====================================================
                $angka_keputusan = $prediction_angka; // 0=Ringan, 1=Sedang, 2=Berat, 3=Sangat Berat

                // Simpan ke database
                $this->model_prediksi->simpan([
                    'cs_id'           => $this->session->userdata('cs_id'),
                    'nama_siswa'      => $nama_siswa,
                    'usia_siswa'      => (int)$usia,
                    'Jenis_kelamin'   => (int)$jenis_kelamin,
                    'Diintimidasi'    => (int)$diintimidasi,
                    'Diserang_fisik'  => (int)$diserang_fisik,
                    'Berkelahi_fisik' => (int)$berkelahi_fisik,
                    'Bolos_sekolah'   => (int)$bolos_sekolah,
                    'Kesepian'        => (int)$kesepian,
                    'Teman_dekat'     => (int)$teman_dekat,
                    'keputusan'       => $angka_keputusan,
                    'tanggal'         => date('Y-m-d'),
                ]);

                // Kirim string status ke View
                $hasil = [
                    'nama'       => $nama_siswa,
                    'prediction' => $prediction_status, // "RINGAN" / "SEDANG" / "BERAT" / "SANGAT BERAT"
                ];
            }
        }

        $data['hasil'] = $hasil;
        $this->load->view('prediksi/hasil_bullying', $data);
    }

    public function hapus($id = NULL)
    {
        if (empty($this->session->userdata('logged_in'))) {
            redirect('login');
        }

        if ($id === NULL) {
            show_404();
        }

        $this->model_prediksi->hapus($id);
        redirect('prediksi');
    }

    public function update_foto_profil()
    {
        if (empty($this->session->userdata('logged_in'))) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $config['upload_path']   = FCPATH . 'assets/img/profile/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 10240;
        $config['file_name']     = 'profile_' . $this->session->userdata('cs_id') . '_' . time();
        $config['overwrite']     = TRUE;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('foto_profil')) {
            echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
        } else {
            $upload_data = $this->upload->data();
            $file_name   = $upload_data['file_name'];

            $this->session->set_userdata('foto', $file_name);

            $cs_id = $this->session->userdata('cs_id');
            $this->db->where('id', $cs_id);
            $this->db->update('tb_cs', ['foto' => $file_name]);

            echo json_encode(['status' => 'success', 'file' => $file_name]);
            
            
        }
    }
}