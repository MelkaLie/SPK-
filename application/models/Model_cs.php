<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_cs extends CI_Model
{
    /**
     * FIX AMAN: Mengambil data guru sekaligus menyertakan data 'haka' dan 'status' dari tb_user
     * agar halaman views/user.php TIDAK MEMICU ERROR "Undefined array key".
     */
    public function datacs_all()
    {
        // Kita wajib menambahkan tb_user.haka dan tb_user.status di sini agar dibaca oleh View
        $this->db->select('tb_cs.*, tb_user.haka, tb_user.status, 
            CASE WHEN COUNT(tb_user.id) > 0 THEN 1 ELSE 0 END AS punya_akun');
        $this->db->from('tb_cs');
        $this->db->join('tb_user', 'tb_user.cs_id = tb_cs.id', 'left');
        
        // Tampilkan semua guru (Guru BK, Kepala Sekolah, dll) kecuali Administrator
        // Gunakan filter jabatan di tb_cs, bukan haka di tb_user,
        // agar tidak ada data yang tertinggal akibat perbedaan huruf kapital nilai haka
        $this->db->group_start();
        $this->db->where('tb_user.haka !=', 'Administrator');
        $this->db->or_where('tb_user.haka IS NULL');
        $this->db->group_end();

        $this->db->where('tb_cs.jabatan !=', 'Administrator');
        
        $this->db->group_by('tb_cs.id');
        return $this->db->get()->result_array();
    }

    /**
     * Ambil data guru yang BELUM punya akun di tb_user.
     * Digunakan untuk dropdown pilih guru saat tambah admin.
     */
    public function datacs_belum_akun()
    {
        $this->db->select('tb_cs.*');
        $this->db->from('tb_cs');
        $this->db->join('tb_user', 'tb_user.cs_id = tb_cs.id', 'left');
        $this->db->where('tb_user.id IS NULL');
        return $this->db->get()->result_array();
    }

    /**
     * Ambil data guru lama (kompatibilitas — hanya yang punya akun Costumer)
     */
    public function datacs($id = null)
    {
        $this->db->select('tb_cs.*, tb_user.haka, tb_user.status');
        $this->db->from('tb_cs');
        $this->db->join('tb_user', 'tb_user.cs_id = tb_cs.id', 'inner');
        $this->db->where('tb_user.haka', 'guru');
        $this->db->group_by('tb_cs.id');
        if ($id !== null) {
            $this->db->where('tb_cs.id', $id);
        }
        return $this->db->get()->result_array();
    }

    /**
     * Fungsi pembantu tambahan: Khusus mengambil data yang HANYA memiliki haka 'Administrator'
     */
    public function data_admin_only()
    {
        $this->db->select('tb_cs.*, tb_user.username, tb_user.haka, tb_user.status');
        $this->db->from('tb_cs');
        $this->db->join('tb_user', 'tb_user.cs_id = tb_cs.id', 'inner');
        $this->db->where('tb_user.haka', 'Administrator');
        $this->db->group_by('tb_cs.id');
        return $this->db->get()->result_array();
    }

    public function datacs_id($id)
    {
        return $this->db->get_where('tb_cs', ['id' => $id])->result_array();
    }

    public function tambahdata($data)
    {
        $this->db->insert('tb_cs', $data);
        return $this->db->affected_rows();
    }

    public function hapusdata($id)
    {
        $this->db->delete('tb_cs', ['id' => $id]);
        return $this->db->affected_rows();
    }

    public function updatedata($id, $data)
    {
        $this->db->update('tb_cs', $data, ['id' => $id]);
        return $this->db->affected_rows();
    }

    public function total_proses()     { return $this->db->count_all('tb_proses'); }
 
    public function total_cs()         { return $this->db->count_all('tb_cs'); }
    public function total_user()       { return $this->db->count_all('tb_user'); }
    public function total_keputusan() { return $this->db->count_all('tb_rules'); }
}