# 🧪 TESTING GUIDE - Fitur Registrasi & Login Anggota

## Pre-Test Checklist
- [ ] Database migration sudah dijalankan
- [ ] Aplikasi dapat diakses di: `http://localhost/perpustakaan`
- [ ] File uploads writable: `application/cache/` dan `application/logs/`
- [ ] Browser di-refresh (Ctrl+F5) untuk clear cache
- [ ] PhpMyAdmin siap untuk memverifikasi database

---

## TEST CASE 1: Halaman Login Awal
**Objective:** Verify halaman login tampil dengan benar

**Steps:**
1. Buka browser, navigasi ke: `http://localhost/perpustakaan/user`
2. Verifikasi tampilan:
   - [ ] Heading "Login Anggota Peminjaman" visible
   - [ ] Form input Username visible
   - [ ] Form input Password visible (asterisk type)
   - [ ] Tombol Login ada
   - [ ] Link "Daftar di sini" visible
   - [ ] Tombol Batal ada

**Expected Result:** Halaman login tampil lengkap tanpa error

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 2: Navigate ke Halaman Registrasi
**Objective:** Verify dapat navigate dari login ke halaman registrasi

**Steps:**
1. Di halaman login (`/user`), click link "Daftar di sini"
2. Verifikasi halaman registrasi tampil:
   - [ ] URL berubah ke `/user/form_register`
   - [ ] Heading "Registrasi Anggota Baru" visible
   - [ ] Form input fields lengkap
   - [ ] Tombol Daftar ada
   - [ ] Link "Kembali ke Login" ada

**Expected Result:** Navigate ke halaman registrasi berhasil

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 3: Registrasi dengan Data Valid
**Objective:** Verify registrasi anggota baru berhasil

**Steps:**
1. Di halaman registrasi, isi form dengan data:
   ```
   Nama Lengkap: Andi Wijaya
   Tempat Lahir: Bandung
   Tanggal Lahir: 2000-05-20
   Kelas: 12 IPA 1
   Jurusan: IPA
   Jenis Kelamin: Laki-laki
   No. Telp: 081234567890
   Alamat: Jl. Merdeka No.123, Bandung
   Username: andi.wijaya
   Password: Andi12345
   Konfirmasi Password: Andi12345
   ```

2. Click tombol "Daftar"
3. Verifikasi:
   - [ ] Tidak ada error validation
   - [ ] Redirect ke halaman login
   - [ ] Alert success message tampil: "Registrasi berhasil!"

4. Buka PhpMyAdmin, cek database:
   - [ ] Data anggota baru ada di table `anggota`
   - [ ] Column USERNAME = `andi.wijaya`
   - [ ] Column PASSWORD ter-hash (bukan plaintext)
   - [ ] ID_ANGGOTA di-generate otomatis

**Expected Result:** Registrasi berhasil, data tersimpan di database

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 4: Login dengan Akun Baru
**Objective:** Verify login dengan username dan password baru

**Steps:**
1. Di halaman login (`/user`), isi form:
   ```
   Username: andi.wijaya
   Password: Andi12345
   ```

2. Click tombol Login
3. Verifikasi:
   - [ ] Redirect ke halaman peminjaman (`/peminjaman`)
   - [ ] Session berisi data user
   - [ ] Sidebar/menu tampil dengan nama user: "Andi Wijaya"
   - [ ] Dapat akses halaman peminjaman dengan normal

4. Check session:
   - [ ] Open Developer Tools (F12) > Application > Cookies
   - [ ] Verifikasi ada cookie dengan session data
   - [ ] Atau di backend: `$this->session->userdata('logged_in')` = true

**Expected Result:** Login berhasil, session created, redirect ke peminjaman

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 5: Logout
**Objective:** Verify logout menghapus session

**Steps:**
1. Dari halaman peminjaman (logged in), click tombol Logout
2. Verifikasi:
   - [ ] Redirect ke halaman login (`/user`)
   - [ ] Session destroyed
   - [ ] Tidak bisa akses `/peminjaman` lagi (redirect ke login)

3. Buka URL langsung: `http://localhost/perpustakaan/peminjaman`
   - [ ] Auto-redirect ke login page

**Expected Result:** Logout berhasil, session destroyed

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 6: Login dengan Akun Lama (Migration)
**Objective:** Verify akun lama dapat login setelah migration

**Steps:**
1. Dari halaman login, isi form dengan akun lama:
   ```
   Username: n.aini  (auto-generated dari: Nur Aini)
   Password: 12345678 (default password)
   ```

2. Click Login
3. Verifikasi:
   - [ ] Login berhasil
   - [ ] Redirect ke peminjaman
   - [ ] Data lama (Nur Aini) ter-load dengan benar

**Note:** Username di-generate dari nama lama: first letter + dot + last name

**Expected Result:** Akun lama dapat login dengan password default

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 7: Validasi - Username Terlalu Pendek
**Objective:** Verify validasi username minimal 5 karakter

**Steps:**
1. Di halaman registrasi, isi form kecuali:
   ```
   Username: abd  (hanya 3 karakter)
   ```

2. Click tombol Daftar
3. Verifikasi:
   - [ ] Form tidak submit
   - [ ] Error message tampil: "Username minimal 5 karakter"
   - [ ] Tetap di halaman registrasi

**Expected Result:** Validasi berhasil mencegah username pendek

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 8: Validasi - Username Duplikat
**Objective:** Verify validasi username harus unik

**Steps:**
1. Dari registrasi sebelumnya (Test Case 3), ada username: `andi.wijaya`
2. Coba registrasi lagi dengan password berbeda:
   ```
   Nama Lengkap: Andi Wijaya 2
   Username: andi.wijaya  (sama seperti sebelumnya)
   Password: NewPassword123
   ```

3. Click Daftar
4. Verifikasi:
   - [ ] Form tidak submit
   - [ ] Error message tampil: "Username ini sudah terdaftar. Silakan gunakan username lain."
   - [ ] Tetap di halaman registrasi

**Expected Result:** Validasi mencegah username duplikat

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 9: Validasi - Password Tidak Cocok
**Objective:** Verify password confirmation validation

**Steps:**
1. Di halaman registrasi, isi form:
   ```
   Password: SecurePass123
   Konfirmasi Password: DifferentPass123  (berbeda dari password)
   ```

2. Click Daftar
3. Verifikasi:
   - [ ] Form tidak submit
   - [ ] Error message tampil
   - [ ] Tetap di halaman registrasi

**Expected Result:** Validasi mencegah password tidak cocok

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 10: Validasi - Required Field Kosong
**Objective:** Verify semua required field harus diisi

**Steps:**
1. Di halaman registrasi, biarkan beberapa field kosong:
   - Nama Lengkap: (kosong)
   - Jurusan: (kosong)

2. Click Daftar
3. Verifikasi:
   - [ ] Form tidak submit
   - [ ] Error messages tampil untuk field kosong
   - [ ] Tetap di halaman registrasi

**Expected Result:** Validasi mencegah field kosong

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 11: Login Gagal - Username Salah
**Objective:** Verify error saat username tidak ditemukan

**Steps:**
1. Di halaman login, isi form:
   ```
   Username: invalid.username
   Password: AnySomePassword
   ```

2. Click Login
3. Verifikasi:
   - [ ] Form tidak berhasil
   - [ ] Alert/error message: "Username atau password salah"
   - [ ] Tetap di halaman login
   - [ ] Session tidak created

**Expected Result:** Login gagal, error message tampil

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 12: Login Gagal - Password Salah
**Objective:** Verify error saat password tidak sesuai

**Steps:**
1. Gunakan akun yang sudah ada (dari Test Case 3):
   ```
   Username: andi.wijaya
   Password: WrongPassword123  (password salah)
   ```

2. Click Login
3. Verifikasi:
   - [ ] Login gagal
   - [ ] Error message: "Username atau password salah"
   - [ ] Tetap di halaman login

**Expected Result:** Login gagal dengan password salah

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 13: Security - Password di-Hash
**Objective:** Verify password di-hash saat disimpan

**Steps:**
1. Registrasi dengan password: `TestPass123`
2. Buka PhpMyAdmin > table `anggota`
3. Lihat kolom PASSWORD untuk user baru
4. Verifikasi:
   - [ ] Password BUKAN plaintext "TestPass123"
   - [ ] Password adalah hash/encrypted string (terlihat random)

**Expected Result:** Password ter-hash di database, bukan plaintext

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 14: Navigasi Antar Halaman
**Objective:** Verify link navigasi berfungsi

**Steps:**
1. Di halaman registrasi, click "Kembali ke Login"
   - [ ] Redirect ke halaman login

2. Di halaman login, click "Daftar di sini"
   - [ ] Redirect ke halaman registrasi

3. Di halaman login, click "Batal"
   - [ ] Redirect ke halaman welcome/home

**Expected Result:** Semua link navigasi berfungsi

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 15: Session Persistence
**Objective:** Verify session tetap active setelah page navigation

**Steps:**
1. Login dengan akun yang valid
2. Redirect ke `/peminjaman`
3. Refresh page (F5)
   - [ ] Tetap logged in, tidak redirect ke login
4. Klik berbagai menu
   - [ ] Session tetap active
5. Tutup browser tab, buka lagi
   - [ ] Session expired, redirect ke login (normal)

**Expected Result:** Session persist across page navigation

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## TEST CASE 16: Edge Cases
**Objective:** Test edge cases dan special characters

**Test Data:**
- Username dengan: `user.name123` (dot, numbers)
  - [ ] Register berhasil
  - [ ] Login berhasil

- Nama dengan: special characters `Muhamad Abul-Qur'an`
  - [ ] Register berhasil
  - [ ] Data tersimpan dengan benar

- Password dengan: special char `Pass@123!#`
  - [ ] Register berhasil
  - [ ] Login berhasil

- Alamat panjang: minimum 100+ karakter
  - [ ] Tersimpan lengkap di database
  - [ ] Tidak ada truncation

**Expected Result:** Edge cases ditangani dengan baik

**Pass/Fail:** ☐ PASS ☐ FAIL

---

## Summary Report

**Total Test Cases:** 16
**Passed:** ___ / 16
**Failed:** ___ / 16
**Pass Rate:** ____%

### Issues Found (if any):
```
1. ___________________________________________________
2. ___________________________________________________
3. ___________________________________________________
```

### Notes:
```
_________________________________________________________________
_________________________________________________________________
```

---

**Tester:** _______________
**Date:** _______________
**Environment:** XAMPP / PHP 8.2.12 / MariaDB 10.4.32

---

## Post-Testing Checklist
- [ ] All tests passed
- [ ] Database clean (no redundant data)
- [ ] Error logs clean (`application/logs/`)
- [ ] No JavaScript console errors (F12)
- [ ] Performance acceptable (page load < 2s)
- [ ] Ready for production deployment

---
