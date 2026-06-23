<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_user extends CI_Model
{
    public function datausers()
    {
        $this->db->select('tb_user.*, tb_user.status AS status, tb_user.id AS id,
            tb_cs.nama, tb_cs.jabatan,
            tb_cs.email AS cs_email, tb_user.email AS email');
        $this->db->from('tb_user');
        $this->db->join('tb_cs', 'tb_user.cs_id = tb_cs.id', 'left');
        $this->db->order_by('tb_user.status', 'ASC');
        return $this->db->get()->result_array();
    }

    public function cek_akun_guru($cs_id)
    {
        return $this->db->where('cs_id', $cs_id)->count_all_results('tb_user');
    }

    public function aktifkan($id)
    {
        $this->db->update('tb_user', ['status' => 1], ['id' => $id]);
        return $this->db->affected_rows();
    }

    public function nonaktifkan($id)
    {
        $this->db->update('tb_user', ['status' => 0], ['id' => $id]);
        return $this->db->affected_rows();
    }

    public function tambahdata($data)
    {
        // Pisahkan status karena nilai 0 kadang diabaikan CI db->insert
        $status = isset($data['status']) ? (int)$data['status'] : 1;
        unset($data['status']);

        $this->db->insert('tb_user', $data);
        $id = $this->db->insert_id();

        if ($id) {
            $this->db->query("UPDATE tb_user SET status = ? WHERE id = ?", [$status, $id]);
        }

        return $this->db->affected_rows();
    }

    public function hapusdata($id)
    {
        $this->db->delete('tb_user', ['id' => $id]);
        return $this->db->affected_rows();
    }

    public function updatedata($id, $data)
    {
        $this->db->update('tb_user', $data, ['id' => $id]);
        return $this->db->affected_rows();
    }
}