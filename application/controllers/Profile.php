<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Profil Saya';
        $this->db->select('users.*, roles.role_name');
        $this->db->join('roles', 'roles.id = users.role_id');
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar', $data);
        $this->load->view('profile/index', $data);
        $this->load->view('templates/footer');
    }

    public function edit()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required');

        if ($this->form_validation->run() == FALSE) {
            redirect('profile');
        }

        $data = ['name' => $this->input->post('name')];
        if ($this->input->post('password')) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }
        $this->db->where('email', $this->session->userdata('email'))->update('users', $data);
        $this->session->set_flashdata('success', 'Profil berhasil diubah');
        redirect('profile');
    }
}