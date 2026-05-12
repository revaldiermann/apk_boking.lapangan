<?php
class Riwayat_model extends CI_Model
{
    public function get_by_user($id_user)
    {
        $this->db->select('riwayat_bookings.*, jadwal.tanggal, jadwal.jam_mulai, jadwal.jam_selesai, lapangan.nama AS nama_lapangan');
        $this->db->from('riwayat_bookings');
        $this->db->join('jadwal', 'riwayat_bookings.id_jadwal = jadwal.id');
        $this->db->join('lapangan', 'jadwal.lapangan_id = lapangan.id');
        $this->db->where('riwayat_bookings.id_user', $id_user);
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('riwayat_bookings', ['id' => $id])->row();
    }

    public function get_all()
    {
        $this->db->select('riwayat_bookings.*, 
            jadwal.tanggal, 
            jadwal.jam_mulai, 
            jadwal.jam_selesai, 
            lapangan.nama AS nama_lapangan,
            users.nama_lengkap AS nama_user');

        $this->db->from('riwayat_bookings');
        $this->db->join('jadwal', 'riwayat_bookings.id_jadwal = jadwal.id');
        $this->db->join('lapangan', 'jadwal.lapangan_id = lapangan.id');
        $this->db->join('users', 'riwayat_bookings.id_user = users.id');
        $this->db->where('riwayat_bookings.status', 'pending');

        return $this->db->get()->result();
    }



    public function insert($data)
    {
        return $this->db->insert('riwayat_bookings', $data);
    }


    public function update_status($id, $status, $alasan = null)
    {
        $data = [
            'status' => $status
        ];

        if ($alasan) {
            $data['alasan_ditolak'] = $alasan;
        }

        return $this->db->where('id', $id)->update('riwayat_bookings', $data);
    }
}
