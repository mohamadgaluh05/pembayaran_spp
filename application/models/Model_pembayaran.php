<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_pembayaran extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get pembayaran by NISN
    public function get_by_nisn($nisn) {
        return $this->db->get_where('pembayaran', ['nisn' => $nisn])->result();
    }

    // Insert pembayaran baru
    public function insert($data) {
        $this->db->insert('pembayaran', $data);
        return $this->db->insert_id();
    }

    // Update pembayaran
    public function update($id, $data) {
        // Check if column exists (id or id_pembayaran)
        $key = $this->db->field_exists('id_pembayaran', 'pembayaran') ? 'id_pembayaran' : 'id';
        $this->db->where($key, $id);
        return $this->db->update('pembayaran', $data);
    }

    // Get pembayaran by order_id
    public function get_by_order_id($order_id) {
        return $this->db->get_where('pembayaran', ['order_id' => $order_id])->row();
    }

    private function primaryKey() {
        return $this->db->field_exists('id_pembayaran', 'pembayaran') ? 'id_pembayaran' : 'id';
    }

    // Check if bulan sudah dibayar
    public function is_bulan_paid($nisn, $bulan, $tahun) {
        $query = $this->db->get_where('pembayaran', [
            'nisn' => $nisn,
            'bulan_dibayar' => $bulan,
            'tahun_dibayar' => $tahun,
            'status' => 'Lunas'
        ]);
        return $query->num_rows() > 0;
    }
}