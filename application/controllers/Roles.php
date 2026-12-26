<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Roles extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Manajemen Role';
        $data['roles'] = $this->db->get('roles')->result_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar', $data);
        $this->load->view('roles/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('role_name', 'Nama Role', 'required|is_unique[roles.role_name]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Role';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('roles/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->db->insert('roles', ['role_name' => $this->input->post('role_name')]);
            $this->session->set_flashdata('success', 'Role berhasil ditambah');
            redirect('roles');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('role_name', 'Nama Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Role';
            $data['role'] = $this->db->get_where('roles', ['id' => $id])->row_array();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('roles/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->db->where('id', $id)->update('roles', ['role_name' => $this->input->post('role_name')]);
            $this->session->set_flashdata('success', 'Role berhasil diubah');
            redirect('roles');
        }
    }

    public function hapus($id)
    {
        $this->db->where('id', $id)->delete('roles');
        $this->session->set_flashdata('success', 'Role berhasil dihapus');
        redirect('roles');
    }
}
