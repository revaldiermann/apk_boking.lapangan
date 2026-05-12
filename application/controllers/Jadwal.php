<?php
class Jadwal extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Jadwal_model');
        $this->load->model('Lapangan_model'); // Buat dropdown lapangan
        $this->load->library('session');
    }

    public function index() {
        $data['jadwal'] = $this->Jadwal_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('jadwal/index', $data);
        $this->load->view('layout/footer');
        // $this->load->view('auth/jadwal/index');
    }

    public function create() {
        if ($_POST) {
            $data = [
                'lapangan_id' => $this->input->post('lapangan_id'),
                'tanggal' => $this->input->post('tanggal'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai')
            ];
            $this->Jadwal_model->insert($data);
            redirect('jadwal');
        }
        $data['lapangan'] = $this->Lapangan_model->get_all();
        $this->load->view('jadwal/form', $data);
    }

    public function edit($id) {
        if ($_POST) {
            $data = [
                'lapangan_id' => $this->input->post('lapangan_id'),
                'tanggal' => $this->input->post('tanggal'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai')
            ];
            $this->Jadwal_model->update($id, $data);
            redirect('jadwal');
        }
        $data['jadwal'] = $this->Jadwal_model->get_by_id($id);
        $data['lapangan'] = $this->Lapangan_model->get_all();
        $this->load->view('jadwal/form', $data);
    }

    public function delete($id) {
        $this->Jadwal_model->delete($id);
        redirect('jadwal');
    }
}
