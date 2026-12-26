<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('session');
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Pemesanan Kamar';
        $data['pemesanan'] = $this->db
            ->select('pemesanan.*, kamar.kode_kamar, kamar.harga_per_bulan')
            ->from('pemesanan')
            ->join('kamar', 'kamar.id = pemesanan.kamar_id')
            ->order_by('pemesanan.id', 'DESC')
            ->get()->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('pemesanan/index', $data);
        $this->load->view('templates/footer');
    }

    public function setujui($id)
    {
        $p = $this->db->get_where('pemesanan', ['id' => $id])->row_array();
        $this->db->update('pemesanan', ['status' => 'Disetujui'], ['id' => $id]);
        $this->db->update('kamar', ['status' => 'Terisi'], ['id' => $p['kamar_id']]);
        $this->session->set_flashdata('sukses', 'Pemesanan disetujui, kamar sekarang Terisi.');
        redirect('pemesanan');
    }

    public function tolak($id)
    {
        $this->db->update('pemesanan', ['status' => 'Ditolak'], ['id' => $id]);
        $this->session->set_flashdata('sukses', 'Pemesanan ditolak.');
        redirect('pemesanan');
    }
}