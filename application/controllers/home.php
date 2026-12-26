<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index()
    {
        $data['kamar'] = $this->db
            ->order_by('kode_kamar', 'ASC')
            ->get('kamar')
            ->result_array();

        $this->load->view('home', $data);
    }

    public function pesan($id)
    {
        $data['kamar'] = $this->db->get_where('kamar', ['id' => $id])->row_array();
        if (!$data['kamar'] || $data['kamar']['status'] != 'Kosong') {
            redirect();
        }
        $this->load->view('pesan', $data);
    }

    public function simpan_pesan()
    {
        $this->db->insert('pemesanan', [
            'kamar_id'      => $this->input->post('kamar_id'),
            'nama'          => $this->input->post('nama'),
            'no_hp'         => $this->input->post('no_hp'),
            'tanggal_masuk' => $this->input->post('tanggal_masuk'),
            'durasi'        => $this->input->post('durasi'),
        ]);
        $this->session->set_flashdata('sukses', 'Pemesanan berhasil dikirim! Admin akan menghubungi Anda.');
        redirect();
    }
}