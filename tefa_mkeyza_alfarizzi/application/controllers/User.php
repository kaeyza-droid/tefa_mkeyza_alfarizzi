<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['judul'] = "User | App Tefa";
		$data['user'] = $this->User_model->getAllUser();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('user/index', $data);
		$this->load->view('templates/footer');
	}

	public function tambah()
	{
		$data['judul'] = "Tambah User | App Tefa";

		$this->form_validation->set_rules('nama_user', 'Nama_user', 'required');
		$this->form_validation->set_rules('username', 'Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required', 'md5');
		$this->form_validation->set_rules('level', 'Level', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('user/tambah', $data);
			$this->load->view('templates/footer');
		} else {
			$this->User_model->addUser();
			$this->session->set_flashdata('flash', 'DiTambah');
			redirect('User');
		}
	}

	public function edit($id)
	{
		$data['judul'] = "Edit User | App Tefa";
		$data['user'] = $this->User_model->getUserById($id);

		$this->form_validation->set_rules('nama_user', 'Nama_user', 'required');
		$this->form_validation->set_rules('username', 'Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required', 'md5');
		$this->form_validation->set_rules('level', 'Level', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('user/edit', $data);
			$this->load->view('templates/footer');
		} else {
			$this->User_model->UpdateUser($id);
			$this->session->set_flashdata('flash', 'DiUpdate');
			redirect('User');
		}
	}
	public function hapus($id)
	{
		$this->User_model->DeleteUser($id);
		$this->session->set_flashdata('flash', 'DiHapus');
		redirect('User');
	}
}
