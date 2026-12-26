<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['total_kamar'] = $this->db->count_all('kamar');
        $data['kamar_kosong'] = $this->db->where('status', 'Kosong')->count_all_results('kamar');
        $data['kamar_terisi'] = $this->db->where('status', 'Terisi')->count_all_results('kamar');
        $data['total_penghuni'] = $this->db->where('status', 'Aktif')->count_all_results('penghuni');

        $this->db->select_sum('jumlah');
        $data['pemasukan'] = $this->db->get_where('pembayaran', [
            'periode' => date('Y-m'),
            'status' => 'Lunas'
        ])->row()->jumlah ?? 0;

        $data['belum_bayar'] = $this->db->where('status', 'Belum Bayar')->count_all_results('pembayaran');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}