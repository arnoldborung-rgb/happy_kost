<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model {

    public function get_all()
    {
        $this->db->select('pembayaran.*, penghuni.nama, kamar.kode_kamar');
        $this->db->join('penghuni', 'penghuni.id = pembayaran.penghuni_id');
        $this->db->join('kamar', 'kamar.id = penghuni.kamar_id');
        return $this->db->order_by('pembayaran.periode', 'DESC')->get('pembayaran')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('pembayaran', ['id' => $id])->row_array();
    }

    public function insert($data) { return $this->db->insert('pembayaran', $data); }
    public function update($id, $data) { return $this->db->where('id', $id)->update('pembayaran', $data); }
    public function delete($id) { return $this->db->where('id', $id)->delete('pembayaran'); }
}