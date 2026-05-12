<?php
class Booking extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Booking_model');
        $this->load->model('Jadwal_model');
        $this->load->model('Riwayat_model');
        $this->load->library('session');
        $this->load->helper('url');
    }


    // public function list() {
    //     echo "Halaman Booking List Aktif!";
    // }



    public function list()
    {
        $data['jadwal'] = $this->Jadwal_model->get_tersedia();
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('booking/list', $data);
        $this->load->view('layout/footer');
    }


    public function create($id_jadwal)
    {
        // print_r('testttt');
        // exit();
        if ($_POST) {

            $data = [
                'id_user' => $this->session->userdata('id'),
                'id_jadwal' => $id_jadwal,
                'tanggal_booking' => date('Y-m-d'),
                'status' => 'pending'
            ];
            $this->Booking_model->insert($data);
            redirect('booking/riwayat');
        }

        $data['jadwal'] = $this->Jadwal_model->get_by_id($id_jadwal);
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('booking/form', $data);
        $this->load->view('layout/footer');
    }

    public function tambah_riwayat()
    {
        $id_jadwal = $_POST["id_jadwal"];
        $data = [
            'status' => 'tidak_tersedia',
        ];
        $this->Jadwal_model->update($id_jadwal, $data);
        $id_user = $this->session->userdata('user_id');
        $data = [
            'id_user' => $id_user,
            'id_jadwal' => $id_jadwal,
            'status' => 'pending',
            'tanggal_booking' => date('Y-m-d')
        ];
        $this->Riwayat_model->insert($data);
        redirect('booking/riwayat');
    }

    public function riwayat()
    {
        $id_user = $this->session->userdata('user_id');
        $data['data_riwayat'] = $this->Riwayat_model->get_by_user($id_user);
        // print_r($data);
        // exit();
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('booking/riwayat', $data);
        $this->load->view('layout/footer');
    }


    public function approval()
    {
        // hanya admin/pengelola, bisa kamu kasih pengecekan role nanti
        $data['booking'] = $this->Riwayat_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('booking/approval', $data);
        $this->load->view('layout/footer');
    }


    public function approve($id)
    {
        // print_r($id);
        // exit();


        $this->Riwayat_model->update_status($id, 'disetujui');
        redirect('booking/approval'); // atau redirect sesuai halaman admin/pengelola
    }

    public function reject($id)
    {
        // print_r($id);
        $data['booking'] = $this->Riwayat_model->get_by_id($id);
        // print_r($data['booking']);
        // exit();

        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('booking/reject_form', $data);
        $this->load->view('layout/footer');
    }

    public function process_reject($id = null)
    {
        // print_r($id);
        // exit();

        if ($_POST) {
            $alasan = $this->input->post('alasan_ditolak');

            $this->Riwayat_model->update_status($id, 'ditolak', $alasan);
        }

        $data['booking'] = $this->Riwayat_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('booking/approval', $data);
        $this->load->view('layout/footer');
    }
}
