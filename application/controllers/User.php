<?php
class User extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');

        // Cek apakah admin
        if ($this->session->userdata('role') !== 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['user'] = $this->User_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('user/list', $data);
        $this->load->view('layout/footer');
    }

    public function create() {
        if ($_POST) {
            $data = [
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => $this->input->post('role')
            ];
            $this->User_model->insert($data);
            redirect('user');
        }

        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('user/form');
        $this->load->view('layout/footer');
    }

    public function edit($id) {
        if ($_POST) {
            $data = [
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'role' => $this->input->post('role')
            ];

            // Kalau password diisi, update juga
            if (!empty($this->input->post('password'))) {
                $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            $this->User_model->update($id, $data);
            redirect('user');
        }

        $data['user'] = $this->User_model->get_by_id($id);
        $this->load->view('layout/header');
        $this->load->view('layout/navbar');
        $this->load->view('user/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($id) {
        $this->User_model->delete($id);
        redirect('user');
    }

    // User.php (controller)


}
