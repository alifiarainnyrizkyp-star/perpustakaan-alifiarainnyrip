<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('User_model');
	}

	/**
	 * Halaman login (user view)
	 */
	public function index(){
		if($this->session->userdata('logged_in') && $this->session->userdata('role') === 'member'){
			redirect('peminjaman');
		}
		$data = array(
			'title' => 'Login Anggota',
			'primary_view' => 'user/user_view'
		);
		$this->load->view('template_view', $data);
	}

	/**
	 * Proses login dengan username dan password
	 */
	public function dologin(){
		if($this->input->post('submit')){
			$this->form_validation->set_rules('username', 'Username', 'trim|required');
			$this->form_validation->set_rules('password', 'Password', 'trim|required');

			if($this->form_validation->run() == true){
				$username = $this->input->post('username');
				$password = $this->input->post('password');
				
				$agt = $this->User_model->login_user_auth($username, $password);

				if($agt){
					$this->session->set_userdata(array(
						'logged_in' => true,
						'role' => 'member',
						'user_id' => $agt->ID_ANGGOTA,
						'fullname' => $agt->FULL_NAME,
						'jurusan' => $agt->JURUSAN,
						'username' => $agt->USERNAME
					));
					redirect('peminjaman');
				} else {
					$this->session->set_flashdata('announce', 'Username atau password salah. Silakan coba lagi.');
					redirect('user');
				}

			} else {
				$this->session->set_flashdata('announce', validation_errors());
				redirect('user');
			}
		}
	}

	/**
	 * Halaman form registrasi
	 */
	public function form_register(){
		if($this->session->userdata('logged_in') && $this->session->userdata('role') === 'member'){
			redirect('peminjaman');
		}
		$data = array(
			'title' => 'Registrasi Anggota Baru',
			'primary_view' => 'user/register_view'
		);
		$this->load->view('template_view', $data);
	}

	/**
	 * Proses registrasi anggota baru
	 */
	public function register(){
		if($this->input->post('register')){
			// Set validasi
			$this->form_validation->set_rules('full_name', 'Nama Lengkap', 'trim|required|min_length[3]');
			$this->form_validation->set_rules('tmp_lahir', 'Tempat Lahir', 'trim|required');
			$this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'trim|required');
			$this->form_validation->set_rules('jurusan', 'Jurusan', 'trim|required');
			$this->form_validation->set_rules('gender', 'Jenis Kelamin', 'trim|required');
			$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
			$this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[5]|callback_check_username');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|regex_match[/^(?=.*[a-zA-Z])(?=.*[0-9])/]');
			$this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');

			if($this->form_validation->run() == true){
				if($this->User_model->register_anggota()){
					$this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login dengan username dan password Anda.');
					redirect('user');
				} else {
					$this->session->set_flashdata('announce', 'Registrasi gagal. Silakan coba lagi.');
					redirect('user/form_register');
				}
			} else {
				$this->session->set_flashdata('announce', validation_errors());
				redirect('user/form_register');
			}
		}
	}

	/**
	 * Validasi custom untuk cek username sudah ada atau tidak
	 */
	public function check_username(){
		$username = $this->input->post('username');
		if($this->User_model->username_exists($username)){
			$this->form_validation->set_message('check_username', 'Username ini sudah terdaftar. Silakan gunakan username lain.');
			return false;
		}
		return true;
	}

	/**
	 * Logout anggota
	 */
	public function logout(){
		$this->session->sess_destroy();
		redirect('user');
	}

	/**
	 * Lama method login (untuk backward compatibility)
	 * @deprecated Gunakan dologin() sebagai gantinya
	 */
	public function old_dologin(){
		if($this->input->post('submit')){
			$this->form_validation->set_rules('nama', 'Nama', 'trim|required');
			$this->form_validation->set_rules('jurusan', 'Jurusan', 'trim|required');

			if($this->form_validation->run() == true){
				$agt = $this->User_model->login_user(
					$this->input->post('nama'),
					$this->input->post('jurusan')
				);

				if($agt){
					$this->session->set_userdata(array(
						'logged_in' => true,
						'role' => 'member',
						'user_id' => $agt->ID_ANGGOTA,
						'fullname' => $agt->FULL_NAME,
						'jurusan' => $agt->JURUSAN,
						'username' => $agt->FULL_NAME
					));
					redirect('peminjaman');
				} else {
					$this->session->set_flashdata('announce', 'Gagal login, coba ulang');
					redirect('user');
				}

			} else {
				$this->session->set_flashdata('announce', validation_errors());
				redirect('user');
			}
		}
	}
}

/* End of file User.php */
/* Location: ./application/controllers/User.php */
