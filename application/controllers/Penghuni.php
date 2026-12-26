<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penghuni extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model('Penghuni_model');
        $this->load->model('Kamar_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Manajemen Penghuni';
        $data['penghuni'] = $this->Penghuni_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar', $data);
        $this->load->view('penghuni/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('telepon', 'Telepon', 'required');
        $this->form_validation->set_rules('kamar_id', 'Kamar', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Penghuni';
            $data['kamar'] = $this->Kamar_model->get_all();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('penghuni/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Penghuni_model->insert([
                'kamar_id' => $this->input->post('kamar_id'),
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'telepon' => $this->input->post('telepon'),
                'alamat' => $this->input->post('alamat'),
                'tanggal_masuk' => $this->input->post('tanggal_masuk'),
                'status' => 'Aktif'
            ]);
            $this->session->set_flashdata('success', 'Penghuni berhasil ditambah');
            redirect('penghuni');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Penghuni';
            $data['penghuni'] = $this->Penghuni_model->get_by_id($id);
            $data['kamar'] = $this->Kamar_model->get_all();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('penghuni/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Penghuni_model->update($id, [
                'kamar_id' => $this->input->post('kamar_id'),
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'telepon' => $this->input->post('telepon'),
                'alamat' => $this->input->post('alamat'),
                'tanggal_masuk' => $this->input->post('tanggal_masuk'),
                'tanggal_keluar' => $this->input->post('tanggal_keluar') ?: NULL,
                'status' => $this->input->post('status')
            ]);
            $this->session->set_flashdata('success', 'Penghuni berhasil diubah');
            redirect('penghuni');
        }
    }

    public function hapus($id)
    {
        $this->Penghuni_model->delete($id);
        $this->session->set_flashdata('success', 'Penghuni berhasil dihapus');
        redirect('penghuni');
    }
}