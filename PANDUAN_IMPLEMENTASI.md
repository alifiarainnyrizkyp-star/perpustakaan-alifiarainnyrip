# 📖 PANDUAN IMPLEMENTASI FITUR REGISTRASI & LOGIN ANGGOTA

## ⚡ Quick Start (3 Langkah)

### LANGKAH 1: Update Database
1. Buka **PhpMyAdmin** di browser (http://localhost/phpmyadmin)
2. Login dengan akun database Anda
3. Pilih database `perpustakaan`
4. Klik tab **SQL**
5. Copy-paste kode SQL berikut dan jalankan (Klik GO):

```sql
ALTER TABLE `anggota` ADD COLUMN `USERNAME` varchar(128) DEFAULT NULL AFTER `ID_ANGGOTA`;
ALTER TABLE `anggota` ADD COLUMN `PASSWORD` mediumtext DEFAULT NULL AFTER `USERNAME`;
ALTER TABLE `anggota` ADD UNIQUE KEY `UNIQUE_USERNAME` (`USERNAME`);

UPDATE `anggota` SET 
    `USERNAME` = LOWER(CONCAT(
        SUBSTRING(FULL_NAME, 1, 1),
        '.',
        SUBSTRING_INDEX(FULL_NAME, ' ', -1)
    )),
    `PASSWORD` = MD5('12345678')
WHERE `USERNAME` IS NULL;
```

✅ Jika berhasil, tampil pesan "affected rows"

---

### LANGKAH 2: Load Helper Auth (Optional tapi Recommended)
Edit file `application/config/autoload.php` dan tambahkan helper auth di bagian autoload:

```php
// Cari ini di autoload.php (baris ~70)
$autoload['helpers'] = array();

// Ubah menjadi:
$autoload['helpers'] = array('auth');  // tambahkan 'auth'
```

---

### LANGKAH 3: Test Fitur
1. Buka browser ke `http://localhost/perpustakaan/user`
2. Anda akan melihat halaman **Login Anggota**
3. Click tombol **"Daftar di sini"** untuk test registrasi
4. Isi form dan submit
5. Login dengan akun yang baru didaftar

---

## 📝 Test Scenario

### Test 1: Registrasi Anggota Baru
```
URL: http://localhost/perpustakaan/user/form_register

Data isi:
- Nama Lengkap: Budi Santoso
- Tempat Lahir: Jakarta
- Tanggal Lahir: 2005-05-15
- Kelas: 12 IPA 1
- Jurusan: IPA
- Jenis Kelamin: Laki-laki
- No. Telp: 081234567890
- Alamat: Jl. Merdeka No.1, Jakarta
- Username: budi.santoso
- Password: Rahasia123
- Konfirmasi Password: Rahasia123

Expected Result:
✅ Data tersimpan di database
✅ Redirect ke halaman login
✅ Flash message "Registrasi berhasil!"
```

### Test 2: Login dengan Akun Baru
```
URL: http://localhost/perpustakaan/user

Data isi:
- Username: budi.santoso
- Password: Rahasia123

Expected Result:
✅ Session created
✅ Redirect ke halaman peminjaman
✅ User bisa lihat data buku dan pinjam
```

### Test 3: Login dengan Akun Lama (setelah migration)
```
Akun Lama: 
- ID: AGT001 (Nur Aini)
- Username: n.aini (auto-generated dari migration)
- Password: 12345678 (default)

Test:
- Login dengan username: n.aini dan password: 12345678
- Expected: ✅ Login berhasil
```

### Test 4: Validasi Form
```
Test 1 - Username Pendek (< 5 karakter):
- Username: abc
- Expected: ❌ Error "Username minimal 5 karakter"

Test 2 - Username Duplikat:
- Username: budi.santoso (sudah terdaftar)
- Expected: ❌ Error "Username ini sudah terdaftar"

Test 3 - Password Tidak Cocok:
- Password: Rahasia123
- Konfirmasi: Rahasia456
- Expected: ❌ Error "Konfirmasi Password tidak cocok"

Test 4 - Required Field Kosong:
- Kosongkan salah satu field required
- Expected: ❌ Field validation error
```

---

## 🗂️ File Structure Reference

File yang sudah dibuat/diupdate:

```
perpustakaan/
├── database/
│   └── migration_add_auth_to_anggota.sql [NEW]
│
├── application/
│   ├── controllers/
│   │   └── user.php [UPDATED]
│   │       - New: form_register()
│   │       - New: register()
│   │       - New: check_username()
│   │       - Updated: dologin()
│   │
│   ├── models/
│   │   ├── user_model.php [UPDATED]
│   │   │   - New: register_anggota()
│   │   │   - New: login_user_auth()
│   │   │   - New: username_exists()
│   │   │   - Old: login_user() [kept for compatibility]
│   │   │
│   │ ├── helpers/
│   │   └── auth_helper.php [NEW]
│   │       - Helper functions untuk auth
│   │
│   └── views/
│       └── user/
│           ├── user_view.php [UPDATED - login form]
│           └── register_view.php [NEW - registration form]
│
├── FITUR_REGISTRASI_LOGIN_README.md [NEW]
└── PANDUAN_IMPLEMENTASI.md [NEW - this file]
```

---

## 🔗 URL Reference

Setelah implementasi, URL berikut akan tersedia:

| URL | Deskripsi |
|-----|-----------|
| `/user` | Halaman login anggota |
| `/user/form_register` | Halaman form registrasi anggota baru |
| `/user/register` | Endpoint proses registrasi (POST) |
| `/user/dologin` | Endpoint proses login (POST) |
| `/user/logout` | Logout & destroy session |

---

## 🐛 Troubleshooting

### Problem 1: "URL /user/form_register not found"
**Solusi:** 
- Check file `application/controllers/user.php` sudah di-update
- Pastikan method `form_register()` ada di controller

### Problem 2: "Database error when registering"
**Solusi:**
- Pastikan kolom USERNAME dan PASSWORD sudah ditambah ke tabel anggota
- Jalankan SQL migration di PhpMyAdmin

### Problem 3: "Username validation error - 'check_username' callback"
**Solusi:**
- Pastikan form_validation callback `check_username` di-call dengan benar
- Check file `application/controllers/user.php` baris register() method

### Problem 4: "Session tidak tersimpan, malah redirect ke login"
**Solusi:**
- Check `application/config/config.php` - pastikan session config OK
- Cek session folder: `application/cache/` ada dan writable

### Problem 5: "Halaman registrasi tidak styled dengan baik"
**Solusi:**
- Pastikan file CSS sudah di-load (`template_view.php` includes bootstrap)
- Check path `assets/vendors/bootstrap/dist/css/bootstrap.min.css` accessible

---

## 🔒 Keamanan - Rekomendasi

### Saat Ini (MD5):
- ✅ Username sudah di-validate unique di database
- ⚠️ Password menggunakan MD5 (tidak ideal untuk production)

### Rekomendasi untuk Update Ke Depan:
1. **Upgrade ke bcrypt:**
   ```php
   // Di model, ganti:
   // 'PASSWORD' => md5($password)
   // Menjadi:
   'PASSWORD' => password_hash($password, PASSWORD_BCRYPT)
   ```

2. **Tambah Email di registrasi**
   - Untuk email verification
   - Untuk password reset

3. **Rate limiting pada login**
   - Cegah brute force attack

4. **HTTPS di production**
   - Enkripsi data saat transit

---

## 📊 Database Schema Verification

Untuk memverifikasi schema sudah benar, jalankan query ini:

```sql
DESCRIBE anggota;
```

Output harus include kolom baru:
```
USERNAME | varchar(128) | YES | UNI | NULL
PASSWORD | mediumtext  | YES |     | NULL
```

---

## ✅ Checklist Before Going Live

- [ ] Database migration sudah dijalankan
- [ ] File controller user.php sudah di-update
- [ ] File model user_model.php sudah di-update
- [ ] File view user/user_view.php sudah di-update
- [ ] File view user/register_view.php sudah dibuat
- [ ] Auth helper sudah di-autoload (optional)
- [ ] Test registrasi anggota baru
- [ ] Test login dengan akun baru
- [ ] Test login dengan akun lama
- [ ] Test logout
- [ ] Test form validation (username duplikat, password tidak cocok, etc)
- [ ] Check session berfungsi dengan benar
- [ ] Permission file writable (application/cache, application/logs)

---

## 📞 Support

Jika ada error, cek:
1. **Error Logs:** `application/logs/`
2. **Database Logs:** PhpMyAdmin > Event viewer
3. **Browser Console:** F12 untuk melihat JS errors

---

## 📌 Catatan Penting

⚠️ **Sebelum production:**
- Backup database
- Set `$config['display_errors']` = FALSE di `config.php`
- Review security practices
- Test di multiple browsers
- Load test untuk check performa

🎯 **Next Steps:**
- Buat admin panel untuk manage anggota
- Buat profile edit page
- Buat change password functionality
- Buat email verification system

---

**Update terakhir:** 30 Maret 2026
**Version:** 1.0
