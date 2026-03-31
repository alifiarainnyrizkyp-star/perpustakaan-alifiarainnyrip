<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	private function generateAnggotaID(){
		$query = $this->db->select('ID_ANGGOTA')->order_by('ID_ANGGOTA', 'DESC')->limit(1)->get('anggota')->row('ID_ANGGOTA');
		if($query){
			$num = (int) substr($query, 3) + 1;
		} else {
			$num = 1;
		}
		return sprintf('AGT%03d', $num);
	}

	/**
	 * Register anggota baru
	 * @return bool
	 */
	public function register_anggota(){
		$id_anggota = $this->generateAnggotaID();
		$data = array(
			'ID_ANGGOTA' => $id_anggota,
			'USERNAME' => $this->input->post('username'),
			'PASSWORD' => md5($this->input->post('password')),
			'FULL_NAME' => $this->input->post('full_name'),
			'TMP_LAHIR' => $this->input->post('tmp_lahir'),
			'TGL_LAHIR' => $this->input->post('tgl_lahir'),
			'KELAS' => $this->input->post('kelas'),
			'JURUSAN' => $this->input->post('jurusan'),
			'GENDER' => $this->input->post('gender'),
			'TELP' => $this->input->post('telp'),
			'ALAMAT' => $this->input->post('alamat'),
			'FOTO' => 'default.png',
			'D_CREATED' => date('Y-m-d')
		);

		$this->db->insert('anggota', $data);
		if($this->db->affected_rows() > 0){
			return true;
		}else{
			return false;
		}
	}

	/**
	 * Login dengan username dan password
	 * @return object|false
	 */
	public function login_user_auth($username, $password){
		$check = $this->db->where('USERNAME', $username)
					 ->where('PASSWORD', md5($password))
					 ->get('anggota')
					 ->row();

		if($check){
			return $check;
		} else {
			return false;
		}
	}

	/**
	 * Check apakah username sudah terdaftar
	 * @return bool
	 */
	public function username_exists($username, $exclude_id = null){
		$query = $this->db->where('USERNAME', $username);
		if($exclude_id){
			$query->where('ID_ANGGOTA !=', $exclude_id);
		}
		$result = $query->get('anggota');
		return $result->num_rows() > 0;
	}

	/**
	 * Lama login (untuk backward compatibility)
	 * @deprecated Gunakan login_user_auth() sebagai gantinya
	 */
	public function login_user($nama, $jurusan){
		$check = $this->db->where('FULL_NAME', $nama)
					 ->where('JURUSAN', $jurusan)
					 ->get('anggota')
					 ->row();

		if($check) return $check;

		$id_anggota = $this->generateAnggotaID();
		$data = array(
			'ID_ANGGOTA' => $id_anggota,
			'ID_ADMIN' => NULL,
			'FULL_NAME' => $nama,
			'JURUSAN' => 'Umum',
			'PASSWORD' => md5('skiel106'),
			'TMP_LAHIR' => NULL,
			'TGL_LAHIR' => NULL,
			'ALAMAT' => NULL,
			'GENDER' => NULL,
			'TELP' => NULL,
			'FOTO' => 'default.png',
			'D_CREATED' => date('Y-m-d')
		);

		$this->db->insert('anggota', $data);
		if($this->db->affected_rows() > 0){
			return (object) $data;
		}

		return false;
	}
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */
