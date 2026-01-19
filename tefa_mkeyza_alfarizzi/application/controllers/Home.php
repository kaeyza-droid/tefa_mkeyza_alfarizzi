<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Home_model');
	}

	public function index()
	{
		$data['judul'] = "Home | App Tefa";
		$data['total_user'] = $this->Home_model->jumlahUser();
		$data['total_master'] = $this->Home_model->jumlahMaster();
		$data['total_trans'] = $this->Home_model->jumlahTrans();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('home/index', $data);
		$this->load->view('templates/footer');
	}
}
