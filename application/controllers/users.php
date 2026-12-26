<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Manajemen User';
        $this->db->select('users.*, roles.role_name');
        $this->db->join('roles', 'roles.id = users.role_id');
        $data['users'] = $this->db->get('users')->result_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar', $data);
        $this->load->view('users/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[4]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah User';
            $data['roles'] = $this->db->get('roles')->result_array();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('users/form', $data);
            $this->load->view('templates/footer');
        } else {
            $this->db->insert('users', [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role_id' => $this->input->post('role_id'),
                'is_active' => $this->input->post('is_active')
            ]);
            $this->session->set_flashdata('success', 'User berhasil ditambah');
            redirect('users');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('name', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit User';
            $data['user'] = $this->db->get_where('users', ['id' => $id])->row_array();
            $data['roles'] = $this->db->get('roles')->result_array();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar', $data);
            $this->load->view('users/form', $data);
            $this->load->view('templates/footer');
        } else {
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'role_id' => $this->input->post('role_id'),
                'is_active' => $this->input->post('is_active')
            ];
            if ($this->input->post('password')) {
                $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            $this->db->where('id', $id)->update('users', $data);
            $this->session->set_flashdata('success', 'User berhasil diubah');
            redirect('users');
        }
    }

    public function hapus($id)
    {
        $this->db->where('id', $id)->delete('users');
        $this->session->set_flashdata('success', 'User berhasil dihapus');
        redirect('users');
    }
}