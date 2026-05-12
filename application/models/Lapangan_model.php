<?php
class Lapangan_model extends CI_Model {
    public function get_all() {
        return $this->db->get('lapangan')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('lapangan', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('lapangan', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('lapangan', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('lapangan');
    }
}
