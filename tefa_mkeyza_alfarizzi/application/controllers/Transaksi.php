<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller //Transaksi jadi transaksi
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Transaksi_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['judul'] = "Transaksi | App tefa";
		$data['transaksi'] = $this->Transaksi_model->getAllTransaksi();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('transaksi/index', $data);
		$this->load->view('templates/footer');
	}

    public function tambah()
	{
		$data['judul'] = "Tambah transaksi | App tefa";
		$data['master'] = $this->Transaksi_model->getAllMaster();
		$data['user'] = $this->Transaksi_model->getAllUser();

		$this->form_validation->set_rules('kode_transaksi', 'kode_transaksi', 'required');
		$this->form_validation->set_rules('id_user', 'id_user', 'required');
		$this->form_validation->set_rules('kode_produk', 'kode_produk', 'required');
		$this->form_validation->set_rules('nama_konsumen', 'nama_konsumen', 'required');
		$this->form_validation->set_rules('tgl_transaksi', 'tgl_transaksi', 'required');
		$this->form_validation->set_rules('jumlah_pesan', 'jumlah_pesan', 'required');
		$this->form_validation->set_rules('harga', 'harga', 'required');
		$this->form_validation->set_rules('total', 'total', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('transaksi/tambah', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Transaksi_model->addTransaksi();
			$this->session->set_flashdata('flash', 'DiTambah');
			redirect('transaksi');
		}
	}

    public function edit($kode)
	{
		$data['judul'] = "Edit Disrtributor | App Apotik";
		$data['transaksi'] = $this->Transaksi_model->getTransaksiByKode($kode);

		$this->form_validation->set_rules('kode_transaksi', 'Kode_transaksi', 'required');
		$this->form_validation->set_rules('id_user', 'Id_user', 'required');
		$this->form_validation->set_rules('kode_produk', 'Kode_produk', 'required');
		$this->form_validation->set_rules('nama_konsumen', 'Nama_konsumen', 'required');
		$this->form_validation->set_rules('tgl_transaksi', 'Tgl_transaksi', 'required');
		$this->form_validation->set_rules('jumlah_pesan', 'Jumlah_pesan', 'required');
		$this->form_validation->set_rules('harga', 'Harga', 'required');
		$this->form_validation->set_rules('total', 'Total', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('transaksi/edit', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Transaksi_model->UpdateTransaksi($kode);
			$this->session->set_flashdata('flash', 'DiUpdate');
			redirect('transaksi');
		}
	}
    public function hapus($kode)
	{
		$this->Master_model->DeleteTransaksi($kode);
		$this->session->set_flashdata('flash', 'DiHapus');
		redirect('transaksi');
	}
}