<?php
class Booking_model extends CI_Model {


    public function insert($data) {
        return $this->db->insert('bookings', $data);
    }

    public function get_by_user($user_id) {
        $this->db->select('bookings.*, jadwal.tanggal, jadwal.jam_mulai, jadwal.jam_selesai, lapangan.nama AS nama_lapangan');
        $this->db->from('bookings');
        $this->db->join('jadwal', 'jadwal.id = bookings.id');
        $this->db->join('lapangan', 'lapangan.id = jadwal.lapangan_id');
        $this->db->where('bookings.user_id', $user_id);
        return $this->db->get()->result();
    }
    public function get_all_pending() {
        $this->db->select('bookings.*, lapangan.nama AS nama_lapangan, jadwal.tanggal, jadwal.jam_mulai, jadwal.jam_selesai, users.nama_lengkap AS nama_user');
        $this->db->from('bookings');
        $this->db->join('jadwal', 'jadwal.id = bookings.lapangan_id'); 
        $this->db->join('lapangan', 'lapangan.id = bookings.lapangan_id');
        $this->db->join('users', 'users.id = bookings.user_id');
        $this->db->where('bookings.status', 'pending');
        return $this->db->get()->result();
    }




    public function get_booking_count_per_lapangan() {
        $this->db->select('lapangan.nama, COUNT(*) as jumlah');
        $this->db->from('bookings');
        $this->db->join('jadwal', 'bookings.user_id = jadwal.id');
        $this->db->join('lapangan', 'jadwal.lapangan_id = lapangan.id');
        $this->db->group_by('lapangan.nama');
        return $this->db->get()->result_array();
    }
    
    public function get_status_summary() {
        $this->db->select('status, COUNT(*) as jumlah');
        $this->db->group_by('status');
        return $this->db->get('bookings')->result_array();
    }
    



    
    
//     public function update_status($id, $status, $alasan_ditolak = null) {
//         $data = ['status' => $status];
//         if ($alasan_ditolak !== null) {
//             $data['alasan_ditolak'] = $alasan_ditolak;
//         }
//         return $this->db->update('bookings', $data, ['id' => $id]);
//     }
//     public function get_tersedia() {
//     return $this->db->get_where('jadwal', ['status' => 'tersedia'])->result();
// }

    
    
}




// class Booking_model extends CI_Model {

//     public function insert($data) {
//         return $this->db->insert('bookings', $data);
//     }

//     public function get_all() {
//         $this->db->select('jadwal.*, lapangan.nama AS lapangan_nama');
//         $this->db->from('jadwal');
//         $this->db->join('lapangan', 'lapangan.id = jadwal.lapangan_id');
//         return $this->db->get()->result();
//     }

//     public function get_by_user($user_id) {
//         $this->db->select('bookings.*, lapangan.nama AS nama_lapangan, jadwal.tanggal, jadwal.jam_mulai, jadwal.jam_selesai');
//         $this->db->from('bookings');
//         $this->db->join('lapangan', 'lapangan.id = bookings.lapangan_id');
//         $this->db->join('jadwal', 'jadwal.id = bookings.lapangan_id'); // Sesuaikan jika perlu join lebih spesifik
//         $this->db->where('bookings.user_id', $user_id);
//         return $this->db->get()->result();
//     }

//     public function get_all_pending() {
//         $this->db->select('bookings.*, users.username, lapangan.nama AS nama_lapangan');
//         $this->db->from('bookings');
//         $this->db->join('users', 'users.id = bookings.user_id');
//         $this->db->join('lapangan', 'lapangan.id = bookings.lapangan_id');
//         $this->db->where('bookings.status', 'pending');
//         return $this->db->get()->result();
//     }

//     public function update_status($id, $status) {
//         return $this->db->update('bookings', ['status' => $status], ['id' => $id]);
//     }
// }
