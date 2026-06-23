<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_login', 'login');
    }

    public function index()
    {
        if (!empty($this->session->userdata('logged_in'))) {
            $role = $this->session->userdata('logged_in');
            if ($role->haka == "Administrator") {
                $this->session->set_flashdata('pesan', 'berhasil');
                redirect('home', 'refresh');
            } else if ($role->haka == 'guru') {
                $this->session->set_flashdata('pesan', 'berhasil');
                redirect('prediksi', 'refresh');
            }
        } else {
            $d['title']  = "Masuk Sistem SPK BULLYING";
            $d['konten'] = "login";
            $this->load->view('template/home', $d);
        }
    }

    public function getLogin()
    {
        $email    = $this->input->post('email', true);
        $password = sha1($this->input->post('password', true));

        $hasil = $this->login->cekLogin($email, $password);

        if ($hasil) {
            // FIX: Baca session SETELAH cekLogin() menyimpannya
            $role = $this->session->userdata('logged_in');

            $this->session->set_flashdata('pesan', 'berhasil');

            if ($role->haka == 'Administrator') {
                redirect('home', 'refresh');
            } else {
                redirect('prediksi', 'refresh');
            }
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
            redirect('login');
        }
    }

    public function daftar()
    {
        $d['title']  = "Form Pendaftaran";
        $d['konten'] = "daftar";
        $this->load->view('template/home', $d);
    }

    public function getDaftar()
    {
        $nama     = $this->input->post('nama');
        $password = sha1($this->input->post('password')); // hash sekali, pakai dua kali

        // FIX: Tambahkan password ke tb_cs
        $data_cs = [
            'nama'     => $nama,
            'email'    => $this->input->post('email'),

            'jabatan'  => $this->input->post('jabatan'),
            'nip'      => $this->input->post('nip'),
            'sekolah'  => $this->input->post('sekolah'), // FIX: simpan sekolah ke tb_cs

            'kelas'    => $this->input->post('kelas'),
            'password' => $password, // ← FIX: password masuk ke tb_cs
        ];

        $cs_id = $this->login->tambah_daftar($data_cs);

        if ($cs_id) {
            // Simpan ke tb_user — langsung aktif
            $data_user = [
                'cs_id'    => $cs_id,
                'username' => strtolower(str_replace(' ', '_', $nama)),
                'email'    => $this->input->post('email'),
                'password' => $password, // ← pakai variabel yang sama
                'haka'     => 'guru',
                'status'   => '1', // langsung aktif
                'nip'      => $this->input->post('nip'),
                'kelas'    => $this->input->post('kelas'),
                'sekolah'  => $this->input->post('sekolah'), // FIX: simpan sekolah ke tb_user juga
                'jabatan'  => $this->input->post('jabatan'),
            ];

            $this->login->tambahdata($data_user);

            $this->session->set_flashdata('pesan', 'daftar_berhasil');
            redirect('login');
        } else {
            $this->session->set_flashdata('pesan', 'daftar_gagal');
            redirect('login/daftar');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('logged_in');
        $this->session->unset_userdata('cs_id');
        $this->session->sess_destroy();
        redirect('login', 'refresh');
    }
}