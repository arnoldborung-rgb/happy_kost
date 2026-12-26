<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kamar_model extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('kode_kamar', 'ASC')->get('kamar')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('kamar', ['id' => $id])->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('kamar', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('kamar', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('kamar');
    }
}