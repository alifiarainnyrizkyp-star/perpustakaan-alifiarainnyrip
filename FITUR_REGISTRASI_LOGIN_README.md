# Dokumentasi: Fitur Registrasi dan Login Anggota Perpustakaan

## 📋 Ringkasan Fitur
Fitur ini menambahkan sistem registrasi mandiri dan login berbasis username/password untuk anggota/peserta perpustakaan.

## 🔧 Komponen yang Dibuat/Diubah

### 1. Database Migration
**File:** `database/migration_add_auth_to_anggota.sql`

Menambahkan kolom authentication ke tabel `anggota`:
- `USERNAME` (varchar 128) - username unik untuk login
- `PASSWORD` (mediumtext) - password ter-hash MD5

**Cara eksekusi:**
```bash
# Di PhpMyAdmin atau MySQL command line
mysqli_query($connection, file_get_contents('database/migration_add_auth_to_anggota.sql'));
```

Atau copy-paste SQL statements berikut di PhpMyAdmin:
```sql
ALTER TABLE `anggota` ADD COLUMN `USERNAME` varchar(128) DEFAULT NULL AFTER `ID_ANGGOTA`;
ALTER TABLE `anggota` ADD COLUMN `PASSWORD` mediumtext DEFAULT NULL AFTER `USERNAME`;
ALTER TABLE `anggota` ADD UNIQUE KEY `UNIQUE_USERNAME` (`USERNAME`);

UPDATE `anggota` SET 
    `USERNAME` = LOWER(REPLACE(REPLACE(FULL_NAME, ' ', '.'), 'ä', 'a')), 
    `PASSWORD` = MD5('12345678') 
WHERE `USERNAME` IS NULL;
```

### 2. View - Login Anggota
**File:** `application/views/user/user_view.php` (DIUPDATE)

Perubahan:
- Mengganti form input dari (Nama + Jurusan) menjadi (Username + Password)
- Menambahkan link registrasi di bawah form
- Perbaikan UI dengan alert dismissible

### 3. View - Registrasi Anggota (BARU)
**File:** `application/views/user/register_view.php`

Form registrasi dengan field:
- Nama Lengkap (required)
- Tempat Lahir (required)
- Tanggal Lahir (required, date input)
- Kelas/Organisasi (optional)
- Jurusan/Program (required)
- Jenis Kelamin (required, select L/P)
- No. Telepon (optional)
- Alamat (required, textarea)
- Username (required, min 5 karakter, harus unik)
- Password (required, min 6 karakter)
- Konfirmasi Password (harus cocok dengan password)

**Validasi:**
- Username minimal 5 karakter
- Username harus unik (tidak boleh ada duplikat)
- Password minimal 6 karakter
- Password and Confirm Password harus sama

### 4. Model - User Model
**File:** `application/models/user_model.php` (DIUPDATE)

Fungsi baru:
- `register_anggota()` - Registrasi anggota baru
- `login_user_auth($username, $password)` - Login dengan username & password
- `username_exists($username, $exclude_id = null)` - Cek username sudah ada
- Old methods masih tersedia untuk backward compatibility

### 5. Controller - User Controller
**File:** `application/controllers/user.php` (DIUPDATE)

Method baru:
- `form_register()` - Menampilkan halaman form registrasi
- `register()` - Proses registrasi anggota baru
- `check_username()` - Custom validation untuk cek username unik

Method yang diupdate:
- `dologin()` - Sekarang menggunakan username & password (bukan nama & jurusan)
- `index()` - Menampilkan halaman login

Method lama (untuk backward compatibility):
- `old_dologin()` - Metode login lama berdasarkan nama & jurusan

## 🚀 Cara Menggunakan

### Alur Registrasi
1. User click link "Daftar di sini" di halaman login
2. User mengisi form registrasi lengkap
3. System validasi data
4. Jika valid, system simpan data anggota dengan username & password ter-hash
5. User redirect ke halaman login
6. User login dengan username & password yang baru

### Alur Login
1. User masuk halaman login (`base_url/user`)
2. Input username dan password
3. System verifikasi di database
4. Jika valid, set session dan redirect ke halaman peminjaman
5. Jika tidak valid, tampilkan error message

### URL yang Tersedia
- `base_url/user` - Halaman login anggota
- `base_url/user/form_register` - Halaman form registrasi
- `base_url/user/logout` - Logout session anggota

## 📊 Database Schema Update

```sql
ALTER TABLE `anggota` ADD COLUMN `USERNAME` varchar(128) DEFAULT NULL;
ALTER TABLE `anggota` ADD COLUMN `PASSWORD` mediumtext DEFAULT NULL;
ALTER TABLE `anggota` ADD UNIQUE KEY `UNIQUE_USERNAME` (`USERNAME`);
```

### Struktur Tabel Anggota Setelah Update:
| Column | Type | Null | Key | Default |
|--------|------|------|-----|---------|
| ID_ANGGOTA | varchar(10) | NO | PRI | NULL |
| **USERNAME** | varchar(128) | YES | UNI | NULL |
| **PASSWORD** | mediumtext | YES | | NULL |
| ID_ADMIN | varchar(10) | YES | | NULL |
| FULL_NAME | varchar(128) | YES | | NULL |
| KELAS | varchar(50) | YES | | NULL |
| JURUSAN | varchar(100) | YES | | NULL |
| TMP_LAHIR | varchar(90) | YES | | NULL |
| TGL_LAHIR | varchar(20) | YES | | NULL |
| ALAMAT | mediumtext | YES | | NULL |
| GENDER | char(1) | YES | | NULL |
| TELP | varchar(20) | YES | | NULL |
| FOTO | mediumtext | YES | | NULL |
| D_CREATED | date | YES | | NULL |

## 🔐 Keamanan

### Password Hashing
- Menggunakan MD5 (untuk konsistensi dengan sistem lama)
- Rekomendasi: Update ke bcrypt untuk keamanan lebih baik

### Username
- Harus unik (UNIQUE constraint di database)
- Minimal 5 karakter
- Tidak ada enkripsi (plaintext di database)

### Validasi Form
- Username: min 5 karakter
- Password: min 6 karakter
- Email tidak digunakan (bisa ditambah di update berikutnya)

## 📝 Migrasi Data Lama

Untuk anggota yang sudah ada di database:
```sql
-- Generate username dari nama dan password default
UPDATE `anggota` 
SET 
    `USERNAME` = LOWER(CONCAT(
        SUBSTRING(FULL_NAME, 1, 1),
        '.',
        SUBSTRING_INDEX(FULL_NAME, ' ', -1)
    )),
    `PASSWORD` = MD5('12345678')
WHERE `USERNAME` IS NULL;
```

Anggota lama dapat login dengan:
- Username: generated dari nama mereka
- Password: `12345678` (harus diganti setelah login)

## 🐛 Testing Checklist

- [ ] Run database migration
- [ ] Akses halaman user login (`/user`)
- [ ] Click "Daftar di sini"
- [ ] Fill form registrasi dengan data valid
- [ ] Submit form dan verify data disimpan
- [ ] Try submit dengan username yang sudah ada (harus error)
- [ ] Login dengan user yang baru didaftar
- [ ] Verify session dan redirect ke peminjaman
- [ ] Try login dengan username/password salah (harus error)
- [ ] Click logout dan verify session destroyed

## 🔄 Backward Compatibility

Fungsi login lama masih tersedia via `User_model->login_user($nama, $jurusan)` untuk kompatibilitas dengan code yang existing.

## 📚 File yang Dimodifikasi/Dibuat

✅ Created:
- `database/migration_add_auth_to_anggota.sql`
- `application/views/user/register_view.php`

✏️ Modified:
- `application/views/user/user_view.php`
- `application/models/user_model.php`
- `application/controllers/user.php`

## ⚠️ Catatan Penting

1. **Database Migration**: Pastikan jalankan SQL migration di database sebelum menggunakan fitur ini
2. **Session Management**: Pastikan session di CodeIgniter sudah dikonfigurasi dengan benar di `config/config.php`
3. **Password Lama**: Anggota dengan data lama akan memiliki password default `12345678` setelah migration
4. **Security**: Pertimbangkan untuk upgrade dari MD5 ke bcrypt/argon2 di masa depan

## 🎯 Fitur Tambahan (Future Enhancement)

- [ ] Email verification saat registrasi
- [ ] Password reset functionality
- [ ] Update profile / change password
- [ ] Upgrade password hashing ke bcrypt
- [ ] Two-factor authentication
- [ ] Forgot password email
- [ ] Profile photo upload di registration form
- [ ] Account activation/deactivation
