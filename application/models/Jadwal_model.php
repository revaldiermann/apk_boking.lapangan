<?php
class Jadwal_model extends CI_Model {
    public function get_all() {
        $this->db->select('jadwal.*, lapangan.nama');
        $this->db->from('jadwal');
        $this->db->join('lapangan', 'jadwal.lapangan_id = lapangan.id');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('jadwal', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('jadwal', $data);
    }

    public function update($id, $data) {
        return $this->db->update('jadwal', $data, ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete('jadwal', ['id' => $id]);
    }
    public function get_tersedia() {
        $this->db->select('jadwal.*, lapangan.nama AS nama_lapangan');
        $this->db->from('jadwal');
        $this->db->join('lapangan', 'jadwal.lapangan_id = lapangan.id');
        $this->db->where('jadwal.status', 'tersedia');
        return $this->db->get()->result();
    }
    
    
}
