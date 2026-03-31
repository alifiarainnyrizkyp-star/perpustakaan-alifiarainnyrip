<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth Helper
 * Helper functions untuk authentication dan member management
 */

/**
 * Get current logged-in member data
 * @return object|null
 */
function get_current_member(){
    $CI = &get_instance();
    if($CI->session->userdata('logged_in') && $CI->session->userdata('role') === 'member'){
        $user_id = $CI->session->userdata('user_id');
        return $CI->db->where('ID_ANGGOTA', $user_id)->get('anggota')->row();
    }
    return null;
}

/**
 * Check apakah user adalah member (anggota)
 * @return bool
 */
function is_member(){
    $CI = &get_instance();
    return $CI->session->userdata('logged_in') && $CI->session->userdata('role') === 'member';
}

/**
 * Get member profile photo URL
 * @param string $photo - nama file foto
 * @return string - URL to photo or default photo
 */
function get_member_photo_url($photo = null){
    $CI = &get_instance();
    
    if(!$photo){
        $photo = 'default.png';
    }
    
    $photo_path = 'assets/images/upload/anggota/' . $photo;
    
    if(file_exists($photo_path)){
        return base_url($photo_path);
    } else {
        return base_url('assets/images/default-member.png');
    }
}

/**
 * Generate ID Anggota
 * @return string - ID anggota format AGTXXX
 */
function generate_anggota_id(){
    $CI = &get_instance();
    $query = $CI->db->select('ID_ANGGOTA')
                    ->order_by('ID_ANGGOTA', 'DESC')
                    ->limit(1)
                    ->get('anggota')
                    ->row('ID_ANGGOTA');
    
    if($query){
        $num = (int) substr($query, 3) + 1;
    } else {
        $num = 1;
    }
    
    return sprintf('AGT%03d', $num);
}

/**
 * Format password untuk hashing
 * Future-proof untuk upgrade ke bcrypt
 * @param string $password - plain password
 * @return string - hashed password
 */
function hash_password($password){
    // TODO: Upgrade ke password_hash() / bcrypt di masa depan
    return md5($password);
}

/**
 * Verify password
 * @param string $password - plain password
 * @param string $hash - hashed password
 * @return bool
 */
function verify_password($password, $hash){
    // TODO: Upgrade ke password_verify() saat menggunakan bcrypt
    return md5($password) === $hash;
}

/**
 * Get member peminjaman count
 * @param string $member_id - ID_ANGGOTA
 * @return int - jumlah buku yang dipinjam
 */
function get_member_borrow_count($member_id){
    $CI = &get_instance();
    $result = $CI->db->where('ID_ANGGOTA', $member_id)
                      ->where('STATS', 'pinjam')
                      ->get('peminjaman')
                      ->num_rows();
    return $result;
}

/**
 * Get member riwayat peminjaman
 * @param string $member_id - ID_ANGGOTA
 * @return array - list riwayat peminjaman
 */
function get_member_history($member_id, $limit = 10){
    $CI = &get_instance();
    return $CI->db->where('ID_ANGGOTA', $member_id)
                   ->order_by('TGL_PINJAM', 'DESC')
                   ->limit($limit)
                   ->get('riwayat')
                   ->result();
}

/**
 * Check apakah member dapat meminjam buku
 * @param string $member_id - ID_ANGGOTA
 * @return array - ['can_borrow' => bool, 'reason' => string]
 */
function check_member_can_borrow($member_id){
    $CI = &get_instance();
    
    // Check active loans
    $active_loans = $CI->db->where('ID_ANGGOTA', $member_id)
                             ->where('STATS', 'pinjam')
                             ->get('peminjaman')
                             ->num_rows();
    
    // Limit: max 3 buku per member
    $max_loans = 3;
    
    if($active_loans >= $max_loans){
        return [
            'can_borrow' => false,
            'reason' => 'Anda sudah mencapai batas maksimal peminjaman (3 buku). Silakan kembalikan salah satu untuk meminjam buku lain.'
        ];
    }
    
    // Check member status/account (optional: bisa cek apakah member aktif, dll)
    
    return [
        'can_borrow' => true,
        'reason' => 'Member dapat meminjam'
    ];
}

/**
 * Truncate string untuk display
 * @param string $string - string yang akan dipotong
 * @param int $length - panjang maksimal
 * @param string $suffix - suffix jika kelebihan panjang
 * @return string
 */
function truncate_string($string, $length = 50, $suffix = '...'){
    if(strlen($string) <= $length){
        return $string;
    }
    return substr($string, 0, $length) . $suffix;
}

/* End of file auth_helper.php */
/* Location: ./application/helpers/auth_helper.php */
