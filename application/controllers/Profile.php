<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('model_cs', 'cs');
    }

    public function index()
    {
        if (empty($this->session->userdata('logged_in'))) {
            redirect('login');
        }

        $session = $this->session->userdata('logged_in');
        $cs_id   = $session->cs_id;
        $role    = $session->haka;

        // Fetch latest user data from database
        $user_data = $this->db->select('tb_user.*, tb_cs.nama, tb_cs.foto, tb_cs.sekolah, tb_cs.email AS cs_email')
                              ->from('tb_user')
                              ->join('tb_cs', 'tb_user.cs_id = tb_cs.id', 'left')
                              ->where('tb_user.cs_id', $cs_id)
                              ->get()->row();

        if (empty($user_data)) {
            $this->session->set_flashdata('pesan', 'gagal');
            redirect('login');
            return;
        }

        $d['title']          = "Profil & Password";
        $d['nama_pengguna']  = $user_data->nama ?? 'Administrator';
        $d['haka']           = $user_data->haka ?? $role;
        $d['username']       = $user_data->username;
        $d['email']          = $user_data->email;
        $d['nip']            = $user_data->nip;
        $d['sekolah']        = $user_data->sekolah;
        $d['kelas']          = $user_data->kelas;
        $d['jabatan']        = $user_data->jabatan;
        $d['foto']           = (!empty($user_data->foto)) ? $user_data->foto : 'default.png';

        if ($role === 'Administrator') {
            $d['konten'] = 'profile_admin';
            $d['class']  = "Profil";
            $d['class1'] = "Profil Saya";
            $d['class2'] = "";
            $this->load->view('template/home', $d);
        } else {
            $this->load->view('profile_guru', $d);
        }
    }

    public function update_profile()
    {
        if (empty($this->session->userdata('logged_in'))) {
            redirect('login');
        }

        $session = $this->session->userdata('logged_in');
        $cs_id   = $session->cs_id;
        $role    = $session->haka;

        $nama     = $this->input->post('nama');
        $email    = $this->input->post('email');

        // Proteksi: Jika POST kosong karena file upload melebihi php.ini post_max_size
        if (empty($nama) || empty($email)) {
            $this->session->set_flashdata('error_upload', 'Ukuran data atau file foto terlalu besar. Silakan kompres gambar terlebih dahulu (maksimal 2MB untuk PHP server default).');
            $this->session->set_flashdata('pesan', 'upload_gagal');
            redirect('profile');
            return;
        }

        // Check if email already exists for other users
        $cek_email = $this->db->where('email', $email)
                              ->where('cs_id !=', $cs_id)
                              ->count_all_results('tb_user');
        if ($cek_email > 0) {
            $this->session->set_flashdata('pesan', 'email_ada');
            redirect('profile');
            return;
        }

        // Handle File Upload
        $foto_uploaded = false;
        $file_name     = '';
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path']   = FCPATH . 'assets/img/profile/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size']      = 10240;
            $config['file_name']     = 'profile_' . $cs_id . '_' . time();
            $config['overwrite']     = TRUE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto')) {
                $upload_data   = $this->upload->data();
                $file_name     = $upload_data['file_name'];
                $foto_uploaded = true;
            } else {
                $this->session->set_flashdata('error_upload', $this->upload->display_errors());
                $this->session->set_flashdata('pesan', 'upload_gagal');
                redirect('profile');
                return;
            }
        }

        // Update tb_cs
        $cs_data = [
            'nama'  => $nama,
            'email' => $email
        ];
        if ($foto_uploaded) {
            $cs_data['foto'] = $file_name;
        }
        $this->db->update('tb_cs', $cs_data, ['id' => $cs_id]);

        // Update tb_user
        $user_data = [
            'email'    => $email
        ];
        $this->db->update('tb_user', $user_data, ['cs_id' => $cs_id]);

        // Sync with Session
        $session->email    = $email;
        $session->nama     = $nama;
        if ($foto_uploaded) {
            $session->foto = $file_name;
            $this->session->set_userdata('foto', $file_name);
        }
        $this->session->set_userdata('logged_in', $session);
        $this->session->set_userdata('nama',     $nama);
        $this->session->set_userdata('email',    $email);

        $this->session->set_flashdata('pesan', 'profile_sukses');
        redirect('profile');
    }

    public function update_password()
    {
        if (empty($this->session->userdata('logged_in'))) {
            redirect('login');
        }

        $session = $this->session->userdata('logged_in');
        $cs_id   = $session->cs_id;

        $current_password = $this->input->post('current_password');
        $new_password     = $this->input->post('new_password');
        $confirm_password = $this->input->post('confirm_password');

        // Fetch current password from database
        $user = $this->db->get_where('tb_user', ['cs_id' => $cs_id])->row();

        if (sha1($current_password) !== $user->password) {
            $this->session->set_flashdata('pesan', 'pw_lama_salah');
            redirect('profile');
            return;
        }

        if ($new_password !== $confirm_password) {
            $this->session->set_flashdata('pesan', 'pw_beda');
            redirect('profile');
            return;
        }

        $new_hash = sha1($new_password);

        // Update tb_user & tb_cs
        $this->db->update('tb_user', ['password' => $new_hash], ['cs_id' => $cs_id]);
        $this->db->update('tb_cs',   ['password' => $new_hash], ['id' => $cs_id]);

        // Update session password
        $session->password = $new_hash;
        $this->session->set_userdata('logged_in', $session);

        $this->session->set_flashdata('pesan', 'pw_sukses');
        redirect('profile');
    }
}