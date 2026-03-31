<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Riwayat_model');
		if($this->session->userdata('logged_in') == false){
			redirect('welcome');
		}
	}

	public function index(){
		$data = array(
			'title' => 'Riwayat Peminjaman',
			'riwayat' => $this->Riwayat_model->getRiwayat(),
			'primary_view' => 'transaksi/riwayat_view'
		);
		$this->load->view('template_view', $data);
	}

	public function detail($id){
		$data = array(
			'title' => 'Detail Riwayat #'.$id,
			'riwayat' => $this->Riwayat_model->getRiwayatById($id),
			'detail' => $this->Riwayat_model->getDetailByPeminjaman($id),
			'primary_view' => 'transaksi/riwayat_detail_view'
		);
		$this->load->view('template_view', $data);
	}
}

/* End of file Riwayat.php */
/* Location: ./application/controllers/Riwayat.php */
