<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Cek apakah user sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index2()
    {
        $this->load->model('Booking_model');
        $lapanganData = $this->Booking_model->get_booking_count_per_lapangan();

        $data['lapangan'] = array_column($lapanganData, 'nama_lapangan');
        $data['jumlah'] = array_column($lapanganData, 'jumlah');

        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('dashboard/pengelola/', $data);
        $this->load->view('layout/footer');
    }


    public function index()
    {
        $role = $this->session->userdata('role');

        // Data yang bisa dipakai semua role
        $data['username'] = $this->session->userdata('username');
        $data['role'] = $role;

        // print_r($data);
        // exit();


        $this->load->model('Booking_model');
        // Grafik Jumlah Booking per Lapangan
        $lapangan = $this->Booking_model->get_booking_count_per_lapangan();
        $data['label_lapangan'] = array_column($lapangan, 'nama_lapangan');
        $data['data_lapangan'] = array_column($lapangan, 'jumlah');

        // Grafik Status Booking
        $status = $this->Booking_model->get_status_summary();
        $data['label_status'] = array_column($status, 'status');
        $data['data_status'] = array_column($status, 'jumlah');
        // $data['username'] = $this->session->userdata('nama_lengkap');
        // Load view sesuai role
        switch ($role) {
            case 'admin':
                $this->load->view('layout/header');
                $this->load->view('layout/navbar');
                $this->load->view('dashboard/admin', $data);
                $this->load->view('dashboard_pengelola/index', $data);
                $this->load->view('layout/footer');
                break;

            case 'pengelola':
                $this->load->view('layout/header');
                $this->load->view('layout/navbar');
                $this->load->view('dashboard/pengelola', $data);
                // $this->load->view('dashboard_pengelola/index', $data);
                $this->load->view('layout/footer');
                break;

            case 'user':
                $this->load->view('layout/header');
                $this->load->view('layout/navbar');
                $this->load->view('dashboard/user', $data);
                $this->load->view('layout/footer');
                break;

            default:
                show_error("Role tidak dikenali.");
        }
    }
}
