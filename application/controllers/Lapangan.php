<?php
class Lapangan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Lapangan_model');
        $this->load->library('session');
    }

    public function index() {
        $data['lapangan'] = $this->Lapangan_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('lapangan/list', $data);
        $this->load->view('layout/footer');
    }

    public function create() {
        if ($_POST) {
            $this->Lapangan_model->insert($_POST);
            redirect('lapangan');
        }
        // $this->load->view('layout/header');
        // $this->load->view('layout/navbar');
        $this->load->view('lapangan/form');
        // $this->load->view('layout/footer');
    }

    public function edit($id) {
        if ($_POST) {
            $this->Lapangan_model->update($id, $_POST);
            redirect('lapangan');
        }
        $data['lapangan'] = $this->Lapangan_model->get_by_id($id);
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('lapangan/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($id) {
        $this->Lapangan_model->delete($id);
        redirect('lapangan');
    }
}
