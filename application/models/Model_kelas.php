<?php
class Model_kelas extends CI_Model {

    public function __construct(){
        parent::__construct();
        $this->load->database();
    }

    // Ambil semua data kelas
    public function get_all() {
        $result = $this->db->get('kelas')->result();
        return $result ? $result : array();
    }

    // Ambil kelas berdasarkan ID
    public function get_by_id($id_kelas) {
        return $this->db->get_where('kelas', ['id_kelas' => $id_kelas])->row();
    }

    // Ambil kelas berdasarkan tingkat
    public function get_by_tingkat($tingkat) {
        $result = $this->db->get_where('kelas', ['tingkat' => $tingkat])->result();
        return $result ? $result : array();
    }

    // Tambah kelas baru
    public function insert_kelas($data) {
        return $this->db->insert('kelas', $data);
    }

    // Update kelas
    public function update_kelas($id_kelas, $data) {
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->update('kelas', $data);
    }

    // Hapus kelas
    public function delete_kelas($id_kelas) {
        return $this->db->delete('kelas', ['id_kelas' => $id_kelas]);
    }
}
?>
