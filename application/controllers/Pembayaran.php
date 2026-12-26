<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model('Pembayaran_model');
        $this->load->model('Penghuni_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Pembayaran';
        $data['pembayaran'] = $this->Pembayaran_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar', $data);
        $this->load->view('pembayaran/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('penghuni_id', 'Penghuni', 'required');
        $this->form_validation->set_rules('periode', 'Periode', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Pembayaran';
            $data['penghuni'] = $this->Penghuni_model->get_all();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('pembayaran/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Pembayaran_model->insert($this->input->post(null, true));
            $this->session->set_flashdata('success', 'Pembayaran berhasil ditambah');
            redirect('pembayaran');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Pembayaran';
            $data['pembayaran'] = $this->Pembayaran_model->get_by_id($id);
            $data['penghuni'] = $this->Penghuni_model->get_all();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('pembayaran/form', $data);
            $this->load->view('templates/footer');
        } else {
            $data = $this->input->post(null, true);
            $data['tanggal_bayar'] = $data['tanggal_bayar'] ?: NULL;
            $this->Pembayaran_model->update($id, $data);
            $this->session->set_flashdata('success', 'Pembayaran berhasil diubah');
            redirect('pembayaran');
        }
    }

    public function hapus($id)
    {
        $this->Pembayaran_model->delete($id);
        $this->session->set_flashdata('success', 'Pembayaran berhasil dihapus');
        redirect('pembayaran');
    }
}