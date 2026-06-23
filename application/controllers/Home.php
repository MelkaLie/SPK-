<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_cs', 'cs');
    }

    public function index()
    {
        $logged_in = $this->session->userdata('logged_in');

        if (!$logged_in) {
            redirect('login');
            return;
        }

        $role  = isset($logged_in->haka)  ? $logged_in->haka  : '';
        $cs_id = isset($logged_in->cs_id) ? $logged_in->cs_id : 0;

        if ($role !== 'Administrator') {
            redirect('login');
            return;
        }

        $d['title']  = "Dashboard";
        $d['konten'] = "dashboard";
        $d['class']  = "Home";
        $d['class2'] = "Dashboard";

        // Data total dashboard - semua dari model_cs
        $d['total_cs']        = $this->cs->total_cs();
        $d['total_user']      = $this->cs->total_user();
        $d['total_proses']    = $this->cs->total_proses();
  

        // Ambil data pengguna yang login
        $get_costumer = $this->cs->datacs($cs_id);
        if (!empty($get_costumer)) {
            $d['nama_pengguna'] = $get_costumer[0]['nama'] ?? 'Administrator';
            $d['haka']          = $get_costumer[0]['haka'] ?? 'Administrator';
        } else {
            $d['nama_pengguna'] = 'Administrator';
            $d['haka']          = 'Administrator';
        }

        $this->load->view('template/home', $d);
    }
}