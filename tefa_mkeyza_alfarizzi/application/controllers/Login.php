<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['judul'] = "Tefa DKV | Login";

        $this->load->view('login/index', $data);
    }

    public function aksi_login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $where = array(
            'username' => $username,
            'password' => md5($password)
        );
        $cek = $this->Login_model->cek_login("tbl_user", $where)->num_rows();
        if ($cek > 0) {
            $data_session = array(
                'username' => $username,
                'status' => "login"
            );
            $this->session->set_userdata($data_session);
            redirect('admin'); //admin jadi 4dmin
        } else {
            echo "Username Dan Password Salah !";
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login'); 
    }
}
