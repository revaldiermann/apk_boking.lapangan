<?php
class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
    }

    public function index() {
        $this->load->view('auth/login');
    }

    public function login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->check_login($username, $password);

        if ($user) {
            $this->session->set_userdata([
                'user_id' => $user->id,
                'username' => $user->username,
                'role' => $user->role,
                'logged_in' => TRUE
            ]);

            // Arahkan ke dashboard sesuai role
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth');
        }
    }


    public function register() {
        if ($_POST) {
            // Validasi & simpan ke database
            $data = [
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'role' => $this->input->post('role')

            ];
            $this->db->insert('users', $data);
            $this->session->set_flashdata('message', 'Akun berhasil dibuat. Silakan login.');
            redirect('auth');
        }
        $this->load->view('auth/register');
    }


    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }

    
    public function profile()
    {
        // Mengecek apakah user sudah login
        if (!$this->session->userdata('is_logged_in')) 
        $this->load->view('user/profile');
    }
    public function update_profil()
{
    if (!$this->session->userdata('is_logged_in')) {
        redirect('auth/login');
    }

    $id = $this->session->userdata('id');
    $data = [
        'nama_lengkap' => $this->input->post('nama_lengkap'),
        'username'     => $this->input->post('username'),
        'email'        => $this->input->post('email'),
    ];

    // Upload foto jika ada
    if ($_FILES['foto']['name']) {
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name'] = 'user_' . time();

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto')) {
            $data['foto'] = $this->upload->data('file_name');
            $this->session->set_userdata('foto', $data['foto']);
        }
    }

    // Update ke database
    $this->db->where('id', $id);
    $this->db->update('users', $data);

    // Update session
    $this->session->set_userdata($data);

    redirect('user/profile');
}

    
}
