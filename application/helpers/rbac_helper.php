<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('check_access')) {
    function check_access()
    {
        $ci =& get_instance();

        // Periksa apakah pengguna sudah login
        if (!$ci->session->userdata('email')) {
            redirect('auth');
        }

        $role_id = $ci->session->userdata('role_id');
        $url = $ci->uri->segment(1);

        // Cari menu berdasarkan URL
        $menu = $ci->db
            ->get_where('menus', array('url' => $url))
            ->row_array();

        if (!$menu) {
            show_404();
        }

        // Periksa hak akses role terhadap menu
        $access = $ci->db
            ->get_where('role_access_menu', array(
                'role_id' => $role_id,
                'menu_id' => $menu['id']
            ))
            ->row_array();

        if (!$access) {
            show_error('Anda tidak memiliki hak akses ke halaman ini.', 403);
        }
    }
}

if (!function_exists('get_user_menus')) {
    function get_user_menus()
    {
        $ci =& get_instance();
        $role_id = $ci->session->userdata('role_id');

        if (!$role_id) {
            return array();
        }

        $ci->db->select('menus.*');
        $ci->db->from('menus');
        $ci->db->join(
            'role_access_menu',
            'role_access_menu.menu_id = menus.id'
        );
        $ci->db->where('role_access_menu.role_id', $role_id);
        $ci->db->order_by('menus.id', 'ASC');

        return $ci->db->get()->result_array();
    }
}

if (!function_exists('has_access')) {
    function has_access($role_id, $menu_id)
    {
        $ci =& get_instance();

        return $ci->db->get_where('role_access_menu', array(
            'role_id' => $role_id,
            'menu_id' => $menu_id
        ))->num_rows() > 0;
    }
}