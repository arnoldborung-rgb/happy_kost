<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penghuni_model extends CI_Model {

    public function get_all()
    {
        $this->db->select('penghuni.*, kamar.kode_kamar');
        $this->db->join('kamar', 'kamar.id = penghuni.kamar_id');
        return $this->db->order_by('penghuni.nama', 'ASC')->get('penghuni')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('penghuni', ['id' => $id])->row_array();
    }

    public function insert($data)
    {
        $this->db->insert('penghuni', $data);
        $this->db->where('id', $data['kamar_id'])->update('kamar', ['status' => 'Terisi']);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('penghuni', $data);
    }

    public function delete($id)
    {
        $penghuni = $this->get_by_id($id);
        $this->db->where('id', $penghuni['kamar_id'])->update('kamar', ['status' => 'Kosong']);
        return $this->db->where('id', $id)->delete('penghuni');
    }
}