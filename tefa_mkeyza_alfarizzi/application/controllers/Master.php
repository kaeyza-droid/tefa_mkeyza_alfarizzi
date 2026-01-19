<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Master_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['judul'] = "Master | App Tefa";
		$data['master'] = $this->Master_model->getAllMaster();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('master/index', $data);
		$this->load->view('templates/footer');
	}

	public function tambah()
	{
		$data['judul'] = "Tambah Master | App Tefa";

		$this->form_validation->set_rules('kode_produk', 'Kode_produk', 'required');
		$this->form_validation->set_rules('nama_produk', 'Nama_produk', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('master/tambah', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Master_model->addMaster();
			$this->session->set_flashdata('flash', 'DiTambah');
			redirect('Master');
		}
	}

	public function edit($kode)
	{
		$data['judul'] = "Edit Master | App Tefa";
		$data['master'] = $this->Master_model->getMasterByKode($kode);

		$this->form_validation->set_rules('kode_produk', 'Kode_produk', 'required');
		$this->form_validation->set_rules('nama_produk', 'Nama_produk', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('master/edit', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Master_model->UpdateMaster($kode);
			$this->session->set_flashdata('flash', 'DiUpdate');
			redirect('master');
		}
	}
	public function hapus($kode)
	{
		$this->Master_model->DeleteMaster($kode);
		$this->session->set_flashdata('flash', 'DiHapus');
		redirect('master');
	}
}
