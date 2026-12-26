<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index()
    {
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->view('auth/login');
    }

    public function blocked()
    {
        echo '403 - Akses Ditolak';
    }

    

    public function login()
    {
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->db->get_where('users', ['email' => $email])->row();

        if ($user && $user->is_active == 1 && password_verify($password, $user->password)) {
            $this->session->set_userdata([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $user->role_id
            ]);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->load->library('session');
        $this->load->helper('url');
        $this->session->sess_destroy();
        redirect('auth');
    }
}