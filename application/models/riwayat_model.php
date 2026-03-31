<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat_model extends CI_Model {

	public function getRiwayat(){
		$this->db->select('peminjaman.*, anggota.FULL_NAME as NAMA_ANGGOTA, admin.FULLNAME as NAMA_PETUGAS');
		$this->db->join('anggota', 'anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA', 'left');
		$this->db->join('admin', 'admin.ID_ADMIN = peminjaman.ID_ADMIN', 'left');
		$this->db->order_by('peminjaman.TGL_PINJAM', 'DESC');
		return $this->db->get('peminjaman')->result();
	}

	public function getRiwayatById($id){
		$this->db->select('peminjaman.*, anggota.FULL_NAME as NAMA_ANGGOTA, admin.FULLNAME as NAMA_PETUGAS');
		$this->db->join('anggota', 'anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA', 'left');
		$this->db->join('admin', 'admin.ID_ADMIN = peminjaman.ID_ADMIN', 'left');
		$this->db->where('peminjaman.ID_PINJAM', $id);
		return $this->db->get('peminjaman')->row();
	}

	public function getDetailByPeminjaman($id){
		$this->db->select('detail_pinjam.*, buku.TITLE, buku.AUTHOR');
		$this->db->join('buku', 'buku.ID_BUKU = detail_pinjam.ID_BUKU', 'left');
		$this->db->where('detail_pinjam.ID_PINJAM', $id);
		return $this->db->get('detail_pinjam')->result();
	}

}

/* End of file Riwayat_model.php */
/* Location: ./application/models/Riwayat_model.php */
