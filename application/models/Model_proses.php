<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_proses extends CI_Model
{
    /**
     * Ambil semua data proses + join tb_cs
     * Dipakai di controller Decision (admin)
     */
    public function data_proses()
    {
        $this->db->select('tb_proses.*, tb_cs.nama, tb_cs.email, tb_cs.kelas, tb_cs.jabatan, tb_cs.nip');
        $this->db->from('tb_proses');
        $this->db->join('tb_cs', 'tb_cs.id = tb_proses.cs_id');
        $this->db->where('tb_proses.keputusan IS NOT NULL', null, false);
        $this->db->where('tb_proses.keputusan !=', '');
        $this->db->order_by('tb_proses.tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Ambil semua data proses untuk ditampilkan di tabel hasil_analisis
     * Kolom sesuai struktur tb_proses di database
     */
    public function get_proses()
    {
        $this->db->select('
            id,
            nama_siswa,
            usia_siswa,
            Jenis_kelamin,
            Diintimidasi,
            Diserang_fisik,
            Berkelahi_fisik,
            Bolos_sekolah,
            Kesepian,
            Teman_dekat,
            keputusan,
            tanggal
        ');
        $this->db->from('tb_proses');
        $this->db->where('keputusan IS NOT NULL', null, false);
        $this->db->where('keputusan !=', '');
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Total semua data proses yang sudah punya keputusan
     */
    public function total_data()
    {
        $this->db->where('keputusan IS NOT NULL', null, false);
        $this->db->where('keputusan !=', '');
        return $this->db->get('tb_proses')->num_rows();
    }

    /**
     * Ambil 1 data proses berdasarkan id
     */
    public function data_proses_id($id)
    {
        return $this->db->get_where('tb_proses', ['id' => $id])->result_array();
    }

    /**
     * Ambil 1 data terakhir berdasarkan cs_id yang sudah punya keputusan
     */
    public function data_proses_csid($cs_id)
    {
        $this->db->where('cs_id', $cs_id);
        $this->db->where('keputusan IS NOT NULL', null, false);
        $this->db->where('keputusan !=', '');
        $this->db->order_by('tanggal', 'DESC');
        $this->db->limit(1);
        return $this->db->get('tb_proses')->result_array();
    }

    /**
     * Ambil semua riwayat berdasarkan cs_id yang sudah punya keputusan
     */
    public function histori($cs_id)
    {
        $this->db->where('cs_id', $cs_id);
        $this->db->where('keputusan IS NOT NULL', null, false);
        $this->db->where('keputusan !=', '');
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get('tb_proses')->result_array();
    }

    /**
     * Ambil data proses berdasarkan id dan cs_id
     */
    public function datajawaban($id, $cs_id)
    {
        return $this->db->get_where('tb_proses', [
            'id'    => $id,
            'cs_id' => $cs_id
        ])->result_array();
    }

    /**
     * Tambah data proses baru
     */
    public function tambahdata($data)
    {
        $this->db->insert('tb_proses', $data);
        $id = $this->db->insert_id();
        return $id ? $id : false;
    }

    /**
     * Update data proses berdasarkan id
     */
    public function updatedata($id, $data)
    {
        $this->db->update('tb_proses', $data, ['id' => $id]);
        return $this->db->affected_rows();
    }

    /**
     * Hapus data proses berdasarkan id
     */
    public function hapusdata($id)
    {
        $this->db->delete('tb_proses', ['id' => $id]);
        return $this->db->affected_rows();
    }

   
}