<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kamar extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model('Kamar_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Manajemen Kamar';
        $data['kamar'] = $this->Kamar_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar', $data);
        $this->load->view('kamar/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('kode_kamar', 'Kode Kamar', 'required|is_unique[kamar.kode_kamar]');
        $this->form_validation->set_rules('harga_per_bulan', 'Harga', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Kamar';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('kamar/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Kamar_model->insert([
                'kode_kamar' => $this->input->post('kode_kamar'),
                'harga_per_bulan' => $this->input->post('harga_per_bulan'),
                'fasilitas' => $this->input->post('fasilitas'),
                'deskripsi' => $this->input->post('deskripsi'),
                'status' => $this->input->post('status')
            ]);
            $this->session->set_flashdata('success', 'Kamar berhasil ditambah');
            redirect('kamar');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('kode_kamar', 'Kode Kamar', 'required');
        $this->form_validation->set_rules('harga_per_bulan', 'Harga', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Kamar';
            $data['kamar'] = $this->Kamar_model->get_by_id($id);
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('kamar/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Kamar_model->update($id, [
                'kode_kamar' => $this->input->post('kode_kamar'),
                'harga_per_bulan' => $this->input->post('harga_per_bulan'),
                'fasilitas' => $this->input->post('fasilitas'),
                'deskripsi' => $this->input->post('deskripsi'),
                'status' => $this->input->post('status')
            ]);
            $this->session->set_flashdata('success', 'Kamar berhasil diubah');
            redirect('kamar');
        }
    }

    public function hapus($id)
    {
        $this->Kamar_model->delete($id);
        $this->session->set_flashdata('success', 'Kamar berhasil dihapus');
        redirect('kamar');
    }
}