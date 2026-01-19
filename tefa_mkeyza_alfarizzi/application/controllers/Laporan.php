<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller //laporan jadi laporann
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Laporan_model');
	}

	public function index()
	{
		$data['judul'] = "Laporan | App Tefa";
		$data['laporan'] = $this->Laporan_model->getAllLaporan();
		$data['transaksi'] = $this->Laporan_model->getAllTransaksi();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('laporan/index', $data);
		$this->load->view('templates/footer');
	}

	public function cetak()
    {
        $data['judul'] = 'Print - Inventaris';
        $data['cetak'] = $this->Laporan_model->getAllLaporan(); 
		$data['transaksi'] = $this->Laporan_model->getAllTransaksi(); //getAll jadi getall

        $this->load->view('templates/headercetak', $data);
        $this->load->view('laporan/cetak', $data);
        $this->load->view('templates/footer');
    }
}
