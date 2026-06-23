<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_prediksi extends CI_Model
{
    /**
     * Mengambil data user/guru berdasarkan ID
     */
    public function get_user($cs_id)
    {
        return $this->db->where('id', $cs_id)->get('tb_cs')->row();
    }

    /**
     * Mengambil data riwayat hasil prediksi siswa.
     * Semua role (Guru BK & Kepala Sekolah) hanya melihat data yang diinput sendiri.
     */
    public function get_by_cs($cs_id, $jabatan)
    {
        // FIX: Semua role filter berdasarkan cs_id masing-masing
        $this->db->where('cs_id', $cs_id);
        $query = $this->db->get('tb_proses');
        return $query->result_array();
    }

    /**
     * Menyimpan data hasil prediksi kuesioner baru ke database
     */
    public function simpan($data)
    {
        $this->db->insert('tb_proses', $data);
        return $this->db->affected_rows();
    }

    /**
     * Menghapus data riwayat prediksi berdasarkan ID data
     */
    public function hapus($id)
    {
        $this->db->where('id', $id)->delete('tb_proses');
        return $this->db->affected_rows();
    }
}