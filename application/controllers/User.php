<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('model_user', 'user');
        $this->load->model('model_cs',   'cs');
    }

    public function index()
    {
        if (!$this->session->userdata('logged_in')) { redirect('login'); }

        $session = $this->session->userdata('logged_in');
        $role    = isset($session->haka)  ? $session->haka  : '';
        $cs_id   = isset($session->cs_id) ? $session->cs_id : '';

        if ($role !== 'Administrator') { redirect('login'); }

        $d['title']  = "Set Master Data Akun";
        $d['konten'] = "user";
        $d['class']  = "Set Master Data";
        $d['class1'] = "Set Master Data";
        $d['class2'] = "Akun";

        $d['db_user']           = $this->user->datausers();
        $d['db_cs']             = $this->cs->datacs_all();
        $d['db_guru_available'] = $this->cs->datacs_belum_akun();

        $get_guru = $this->cs->datacs_id($cs_id);
        if (!empty($get_guru)) {
            $d['nama_pengguna'] = isset($get_guru[0]['nama']) ? $get_guru[0]['nama'] : 'Administrator';
            $d['haka']          = isset($get_guru[0]['haka']) ? $get_guru[0]['haka'] : $role;
        } else {
            $d['nama_pengguna'] = "Administrator";
            $d['haka']          = $role;
        }

        $this->load->view('template/home', $d);
    }

    public function tambahdata()
    {
        $cs_id    = $this->input->post('cs_id');
        $password = $this->input->post('password');

        $guru = $this->cs->datacs_id($cs_id);
        if (empty($guru)) {
            $this->session->set_flashdata('pesan', 'gagal');
            redirect('user'); return;
        }
        $guru = $guru[0];

        if ($this->user->cek_akun_guru($cs_id) > 0) {
            $this->session->set_flashdata('pesan', 'sudah_ada');
            redirect('user'); return;
        }

        $username = strtolower(str_replace(' ', '_', $guru['nama']));
        $email    = $guru['email']   ?? '';
        $haka     = 'guru';
        $status   = 1;
        $nip      = $guru['nip']     ?? '';
        $kelas    = $guru['kelas']   ?? '';
        $jabatan  = $guru['jabatan'] ?? '';

        $sql = "INSERT INTO tb_user (cs_id, username, email, password, haka, status, nip, kelas, jabatan) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $this->db->query($sql, [
            $cs_id, $username, $email, sha1($password),
            $haka, $status, $nip, $kelas, $jabatan
        ]);

        if ($this->db->affected_rows() > 0) {
            $this->session->set_flashdata('pesan', 'berhasil');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }
        redirect('user');
    }

    public function resetpassword()
    {
        $user_id  = $this->input->post('user_id');
        $password = $this->input->post('password');

        if (empty($user_id) || empty($password)) {
            $this->session->set_flashdata('pesan', 'gagal');
            redirect('user'); return;
        }

        $this->db->query(
            "UPDATE tb_user SET password = ? WHERE id = ?",
            [sha1($password), $user_id]
        );

        if ($this->db->affected_rows() > 0) {
            $this->session->set_flashdata('pesan', 'berhasil');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }
        redirect('user');
    }

    public function aktifkan()
    {
        $id = $this->input->post('id');
        if ($this->user->aktifkan($id) > 0) {
            $this->session->set_flashdata('pesan', 'aktif');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }
        redirect('user');
    }

    public function nonaktifkan()
    {
        $id = $this->input->post('id');
        if ($this->user->nonaktifkan($id) > 0) {
            $this->session->set_flashdata('pesan', 'nonaktif');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }
        redirect('user');
    }

    public function updatedata()
    {
        $id     = $this->input->post('id');
        $status = (int) $this->input->post('status');
        $email  = $this->input->post('email');
        $haka   = $this->input->post('haka');
        $id_cs  = $this->input->post('id_cs');

        // Mapping haka -> jabatan yang benar untuk disimpan ke tb_cs
        // Karena di form option value 'guru' tapi jabatan aslinya 'Guru BK'
        if (strtolower($haka) === 'guru') {
            $jabatan_cs = 'Guru BK';
        } elseif ($haka === 'Kepala Sekolah') {
            $jabatan_cs = 'Kepala Sekolah';
        } elseif ($haka === 'Administrator') {
            $jabatan_cs = 'Administrator';
        } else {
            $jabatan_cs = $haka; // fallback
        }

        // Update tb_user
        $sql = "UPDATE tb_user SET cs_id=?, email=?, haka=?, jabatan=?, status=? WHERE id=?";
        $this->db->query($sql, [$id_cs, $email, $haka, $jabatan_cs, $status, $id]);

        // Jika admin mengisi password, update password
        $pw = $this->input->post('password');
        if (!empty($pw)) {
            $this->db->query("UPDATE tb_user SET password=? WHERE id=?", [sha1($pw), $id]);
        }

        // Sinkronkan jabatan ke tb_cs agar halaman Guru ikut terupdate
        if (!empty($id_cs)) {
            $this->db->update('tb_cs', ['jabatan' => $jabatan_cs], ['id' => $id_cs]);
        }

        $this->session->set_flashdata('pesan', 'rubah');
        redirect('user');
    }

    public function hapusdata()
    {
        $id = $this->input->post('id');
        if ($this->user->hapusdata($id) > 0) {
            $this->session->set_flashdata('pesan', 'hapus');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }
        redirect('user');
    }
}