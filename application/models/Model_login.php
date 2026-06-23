<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_login extends CI_Model
{
    public function cekLogin($email, $password)
    {
        $nama_user = $this->db->escape($email);

        $sql = "SELECT 
                    tb_user.id,
                    tb_user.cs_id,
                    tb_user.username,
                    tb_user.password,
                    tb_user.haka,
                    tb_user.status,
                    tb_user.email       AS email,
                    tb_cs.nama,
                    tb_cs.email         AS cs_email,
                    tb_cs.foto,
                    tb_cs.kelas,
                    tb_cs.jabatan,
                    tb_cs.nip
                FROM tb_user
                LEFT JOIN tb_cs ON tb_cs.id = tb_user.cs_id
                WHERE (tb_user.username = $nama_user OR tb_user.email = $nama_user)
                AND tb_user.password = '$password'
                AND tb_user.status = '1'
                LIMIT 1";

        $result = $this->db->query($sql);

        if ($result->num_rows() == 0) {
            return false;
        }

        $user = $result->row();

        $this->session->set_userdata('logged_in', $user);
        $this->session->set_userdata('cs_id',    $user->cs_id);
        $this->session->set_userdata('nama',     $user->nama     ?? '-');
        $this->session->set_userdata('email',    $user->email    ?? '-');
        $this->session->set_userdata('kelas',    $user->kelas    ?? '-');
        $this->session->set_userdata('jabatan',  $user->jabatan  ?? '-');
        $this->session->set_userdata('nip',      $user->nip      ?? '-');
        $this->session->set_userdata('username', $user->username ?? '-');
        $this->session->set_userdata('foto',     $user->foto     ?? 'default.png'); // ← FIX

        return true;
    }

    public function tambahdata($data)
    {
        $this->db->insert('tb_user', $data);
        return $this->db->affected_rows();
    }

    public function tambah_daftar($data)
    {
        $this->db->insert('tb_cs', $data);
        $id = $this->db->insert_id();
        return ($id) ? $id : false;
    }
}