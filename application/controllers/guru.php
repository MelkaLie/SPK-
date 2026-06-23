<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Guru extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_cs', 'cs');
        $this->load->model('model_user', 'user'); 
    }

    public function index()
    {
        $session = $this->session->userdata('logged_in');
        if (!$session) { redirect('login'); return; }

        $role  = $session->haka;
        $cs_id = $session->cs_id;

        if ($role !== 'Administrator') { redirect('login'); return; }

        $d['title']  = "Set Master Data Guru";
        $d['konten'] = "guru";
        $d['class']  = "Set Master Data";
        $d['class2'] = "Guru";

        // Mengambil data guru yang sudah disaring bersih dari Administrator asli
        $d['db_cs'] = $this->cs->datacs_all();

        $get_costumer       = $this->cs->datacs_id($cs_id);
        $d['nama_pengguna'] = !empty($get_costumer) ? $get_costumer[0]['nama'] : 'Administrator';
        $d['haka']          = !empty($get_costumer) && isset($get_costumer[0]['haka'])
                                ? $get_costumer[0]['haka'] : 'Administrator';

        $this->load->view('template/home', $d);
    }

    public function tambahdata()
    {
        $data = [
            'nama'    => $this->input->post('nama'),
            'email'   => $this->input->post('email'),
            'sekolah' => $this->input->post('sekolah'),
            'jabatan' => $this->input->post('jabatan'),
            'nip'     => $this->input->post('nip'), 
            'kelas'   => $this->input->post('kelas'),   
        ];
        if ($this->cs->tambahdata($data) > 0) {
            $this->session->set_flashdata('pesan', 'berhasil');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }
        redirect("guru");
    }

    public function updatedata()
    {
        $id      = $this->input->post('id');
        $jabatan = $this->input->post('jabatan');
        $kelas   = $this->input->post('kelas');

        // Validasi: kelas wajib diisi jika jabatan bukan Kepala Sekolah
        if ($jabatan !== 'Kepala Sekolah' && empty(trim($kelas))) {
            $this->session->set_flashdata('pesan', 'kelas_wajib');
            redirect('guru');
            return;
        }

        // Jika Kepala Sekolah, kosongkan kelas
        if ($jabatan === 'Kepala Sekolah') {
            $kelas = '';
        }
        $data_cs = [
            'nama'    => $this->input->post('nama'),
            'email'   => $this->input->post('email'),
            'sekolah' => $this->input->post('sekolah'),
            'jabatan' => $jabatan,
            'nip'     => $this->input->post('nip'),
            'kelas'   => $kelas,  // sudah divalidasi di atas
        ];

        // Update profil di tb_cs
        $this->cs->updatedata($id, $data_cs);

        // Update akun di tb_user agar email, kelas, dll tetap sinkron
        $pw = $this->input->post('password');
        $cek_user = $this->db->get_where('tb_user', ['cs_id' => $id])->row();
        
        if ($cek_user) {
            $data_user = [
                'email'   => $this->input->post('email'),
                'sekolah' => $this->input->post('sekolah'),
                'kelas'   => $kelas,  // sudah divalidasi di atas
                'jabatan' => $jabatan,
                'nip'     => $this->input->post('nip')
            ];
            
            if (!empty($pw)) { 
                $data_user['password'] = sha1($pw); 
            }
            
            $this->db->update('tb_user', $data_user, ['cs_id' => $id]);
        }

        $this->session->set_flashdata('pesan', 'berhasil');
        redirect("guru");
    }

    /**
     * FUNGSI HAPUS UTAMA YANG SINKRON (CASCADING DELETE)
     * Menghapus data di tb_user dan tb_cs sekaligus secara bersih.
     */
    public function hapusdata()
    {
        $id = $this->input->post('id'); // Ini mendapatkan ID dari tb_cs

        if (!empty($id)) {
            // Langkah 1: Hapus akun login di tabel tb_user berdasarkan cs_id
            $this->db->where('cs_id', $id);
            $this->db->delete('tb_user');

            // Langkah 2: Hapus data profil gurunya di tabel tb_cs
            $this->cs->hapusdata($id);

            $this->session->set_flashdata('pesan', 'hapus');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }

        redirect("guru");
    }
}