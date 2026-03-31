# 🔄 WORKFLOW & FLOW DIAGRAM

## User Flow - Registrasi

```
┌─────────────────────────────────────────────────────────────┐
│                    HALAMAN WELCOME                          │
│         (http://localhost/perpustakaan/index.php)           │
└──────────────────┬──────────────────────────────────────────┘
                   │
                   │ Click "Login Anggota" atau akses /user
                   ▼
┌─────────────────────────────────────────────────────────────┐
│                    HALAMAN LOGIN ANGGOTA                    │
│         (http://localhost/perpustakaan/user)                │
│                                                             │
│    ┌──────────────────────────────────────┐                │
│    │  Login Anggota Peminjaman            │                │
│    ├──────────────────────────────────────┤                │
│    │ Username: [           ]              │                │
│    │ Password: [           ]              │                │
│    │ [LOGIN] [BATAL]                     │                │
│    │                                      │                │
│    │ Belum punya akun?                   │                │
│    │ ▶ Daftar di sini ◀ (CLICK HERE)    │                │
│    └──────────────────────────────────────┘                │
└──────────────────┬──────────────────────────────────────────┘
                   │
                   │ Click "Daftar di sini"
                   ▼
┌─────────────────────────────────────────────────────────────┐
│                HALAMAN REGISTRASI ANGGOTA                   │
│      (http://localhost/perpustakaan/user/form_register)     │
│                                                             │
│    ┌──────────────────────────────────────┐                │
│    │ REGISTRASI ANGGOTA BARU              │                │
│    ├──────────────────────────────────────┤                │
│    │ * Nama Lengkap: [                ]   │                │
│    │ * Tempat Lahir: [                ]   │                │
│    │ * Tanggal Lahir: [                ]   │                │
│    │   Kelas: [                       ]   │                │
│    │ * Jurusan: [                     ]   │                │
│    │ * Gender: [L / P            ]        │                │
│    │   Telp: [                        ]   │                │
│    │ * Alamat: [                      ]   │                │
│    │ * Username: [                    ]   │                │
│    │ * Password: [                    ]   │                │
│    │ * Konfirmasi: [                  ]   │                │
│    │ [DAFTAR] [KEMBALI KE LOGIN]          │                │
│    └──────────────────────────────────────┘                │
└──────────────────┬──────────────────────────────────────────┘
                   │
                   │ Isi form lengkap
                   │ Click "DAFTAR"
                   ▼
        ┌──────────────────────┐
        │  VALIDASI FORM       │
        │ (Client side)        │
        └──────────────────────┘
                   │
                   │ Form valid?
          ─────────┴──────────
         │                    │
        NO                   YES
         │                    │
         ▼                    ▼
    ┌────────────┐    ┌──────────────┐
    │ Show Error │    │ Kirim ke     │
    └────────────┘    │ (POST)       │
                      │ /user/register
                      └──────────────┘
                         │
                         ▼
                ┌──────────────────────┐
                │  VALIDASI SERVER     │
                │ - Username min 5 chr │
                │ - Username unique?   │
                │ - Password min 6 chr │
                │ - Pwd match?         │
                └──────────────────────┘
                         │
          ───────────────┴───────────────
         │                               │
        FAIL                           SUCCESS
         │                               │
         ▼                               ▼
    ┌──────────────┐          ┌──────────────────┐
    │ Set Flashdata│          │ Insert ke DB     │
    │ Redirect ke  │          │ /user/form_regis │
    │ form_register│          └──────────────────┘
    └──────────────┘                   │
                                       ▼
                            ┌──────────────────┐
                            │ Set Flashdata    │
                            │ SUCCESS MESSAGE  │
                            │ Redirect ke /user│
                            │ (login page)     │
                            └──────────────────┘
                                       │
                                       ▼
                    ┌─────────────────────────────────┐
                    │ REGISTRASI BERHASIL             │
                    │ Kembali ke Login Page           │
                    │ Siap untuk login dengan akun    │
                    │ username dan password yang baru │
                    └─────────────────────────────────┘
```

---

## User Flow - Login

```
┌─────────────────────────────────────────────────────────────┐
│                    HALAMAN LOGIN ANGGOTA                    │
│         (http://localhost/perpustakaan/user)                │
└──────────────────┬──────────────────────────────────────────┘
                   │
                   │ Input Username & Password
                   │ Click "LOGIN"
                   ▼
        ┌──────────────────────┐
        │  VALIDASI FORM       │
        │ (Client side)        │
        │ - Username required? │
        │ - Password required? │
        └──────────────────────┘
                   │
         ──────────┴──────────
        │                    │
       NO (ERROR)           YES
        │                    │
        ▼                    ▼
    ┌────────────┐    ┌──────────────┐
    │ Show Error │    │  POST ke     │
    │ Stay on    │    │  /user/dologi
    │ Login Page │    │  n            │
    └────────────┘    └──────────────┘
                         │
                         ▼
              ┌──────────────────────────┐
              │ QUERY DATABASE           │
              │ WHERE USERNAME = ?       │
              │   AND PASSWORD = MD5(?) │
              └──────────────────────────┘
                         │
          ───────────────┴───────────────
         │                               │
     NOT FOUND                         FOUND
         │                               │
         ▼                               ▼
    ┌──────────────┐          ┌──────────────────┐
    │ Credentials  │          │ Set Session Data │
    │ Invalid      │          │ - logged_in      │
    │ Set Flashd   │          │ - role = member  │
    │ Redirect     │          │ - user_id        │
    │ ke login     │          │ - fullname       │
    └──────────────┘          │ - username       │
                              │ - jurusan        │
                              └──────────────────┘
                                     │
                                     ▼
                        ┌────────────────────────┐
                        │ Redirect ke            │
                        │ /peminjaman            │
                        │ (Member Dashboard)     │
                        └────────────────────────┘
                                     │
                                     ▼
                        ┌────────────────────────────────┐
                        │ LOGIN BERHASIL                 │
                        │                                │
                        │ Session Active:                │
                        │ - Bisa akses halaman member    │
                        │ - Bisa pinjam buku             │
                        │ - Session set untuk N jam      │
                        │ - Ada tombol LOGOUT            │
                        └────────────────────────────────┘

```

---

## User Flow - Logout

```
┌────────────────────────────────────┐
│ HALAMAN PEMINJAMAN (Logged In)    │
│ (Member Dashboard)                 │
│                                    │
│ Welcome, Budi Santoso              │
│ [PEMINJAMAN] [RIWAYAT] [LOGOUT] ◀─┼─ Click LOGOUT
│                                    │
└────────────────────────────────────┘
              │
              │ Click LOGOUT
              ▼
   ┌──────────────────────┐
   │ Destroy Session      │
   │ - Hapus session data │
   │ - Clear cookies      │
   └──────────────────────┘
              │
              ▼
   ┌──────────────────────┐
   │ Redirect ke /user    │
   │ (Login Page Kosong)  │
   └──────────────────────┘
              │
              ▼
   ┌──────────────────────────────────┐
   │ LOGOUT BERHASIL                  │
   │                                  │
   │ User kembali ke login page       │
   │ Session destroyed                │
   │ Tidak bisa akses /peminjaman     │
   │ (akan auto-redirect ke /user)    │
   └──────────────────────────────────┘
```

---

## Database Structure - Login Process

```
┌──────────────────────────────────┐
│         TABLE: anggota           │
├──────────────────────────────────┤
│ ID_ANGGOTA   │ AGT001           │
│ USERNAME     │ n.aini           │◄─── Dari form login
│ PASSWORD     │ 8c6976e5b5410... │ (MD5 hash)
│ FULL_NAME    │ Nur Aini         │
│ JURUSAN      │ IPA              │
│ KELAS        │ 12 IPA 1         │
│ GENDER       │ P                │
│ TELP         │ 087669887659     │
│ ALAMAT       │ Jl. Rengas...    │
│ D_CREATED    │ 2025-05-28       │
└──────────────────────────────────┘

PROSES:
1. User input username & password
2. Password di-hash dengan MD5()
3. Query: SELECT * FROM anggota 
          WHERE USERNAME = 'n.aini'
            AND PASSWORD = MD5('input_password')
4. Jika 1 row found → Login berhasil
5. Jika 0 row found → Login gagal
```

---

## Database Constraints - Username

```
┌────────────────────────────────────────┐
│ UNIQUE CONSTRAINT: username            │
├────────────────────────────────────────┤
│                                        │
│ Database Business Rule:                │
│ - Tidak boleh ada 2 user dengan       │
│   username sama                        │
│ - Enforced di database level          │
│ - Prevents duplicate even jika        │
│   code tidak catch error               │
│                                        │
│ Implementation:                        │
│ ALTER TABLE anggota ADD UNIQUE        │
│   KEY UNIQUE_USERNAME (USERNAME);     │
│                                        │
│ Error jika duplikat:                   │
│ → "Duplicate entry 'username' for     │
│    key 'UNIQUE_USERNAME'"             │
└────────────────────────────────────────┘
```

---

## Form Validation Rules

```
╔════════════════════════════════════════════════════════════╗
║           REGISTRASI FORM VALIDATION                       ║
╠════════════════════════════════════════════════════════════╣
║ FIELD              │ RULE              │ ERROR MESSAGE      ║
╠════════════════════════════════════════════════════════════╣
║ Nama Lengkap       │ Required          │ "Nama harus      ║
║                    │ Min 3 chars       │  diisi"           ║
╠════════════════════════════════════════════════════════════╣
║ Tempat Lahir       │ Required          │ "Tempat lahir    ║
║                    │                   │  harus diisi"    ║
╠════════════════════════════════════════════════════════════╣
║ Tanggal Lahir      │ Required          │ "Tanggal lahir   ║
║                    │ Valid date format │  harus diisi"    ║
╠════════════════════════════════════════════════════════════╣
║ Kelas              │ Optional          │ -                 ║
╠════════════════════════════════════════════════════════════╣
║ Jurusan            │ Required          │ "Jurusan harus   ║
║                    │                   │  diisi"           ║
╠════════════════════════════════════════════════════════════╣
║ Jenis Kelamin      │ Required          │ "Jenis kelamin   ║
║                    │                   │  harus dipilih"  ║
╠════════════════════════════════════════════════════════════╣
║ Telp               │ Optional          │ -                 ║
╠════════════════════════════════════════════════════════════╣
║ Alamat             │ Required          │ "Alamat harus    ║
║                    │                   │  diisi"           ║
╠════════════════════════════════════════════════════════════╣
║ Username           │ Required          │ "Username harus  ║
║                    │ Min 5 chars       │  diisi min 5"    ║
║                    │ Alphanumeric      │ "Username sudah  ║
║                    │ Unique in DB      │  terdaftar"      ║
╠════════════════════════════════════════════════════════════╣
║ Password           │ Required          │ "Password harus  ║
║                    │ Min 6 chars       │  diisi min 6"    ║
╠════════════════════════════════════════════════════════════╣
║ Password Confirm   │ Required          │ "Konfirmasi      ║
║                    │ Match Password    │  harus cocok"    ║
╚════════════════════════════════════════════════════════════╝
```

---

## Session Management

```
┌─────────────────────────────────────────────────┐
│           SESSION LIFECYCLE                     │
└─────────────────────────────────────────────────┘

LOGIN
  ↓
┌─────────────────────────────────────────────────┐
│ $this->session->set_userdata(array(             │
│   'logged_in' => true,                          │
│   'role' => 'member',                           │
│   'user_id' => 'AGT001',                        │
│   'fullname' => 'Budi Santoso',                 │
│   'jurusan' => 'IPA',                           │
│   'username' => 'budi.santoso'                  │
│ ));                                              │
└─────────────────────────────────────────────────┘
  ↓
┌────────────────────────────────────────────────────┐
│ Session Active                                     │
│ - Cookie saved di browser                         │
│ - Session file di server: application/cache/     │
│ - User bisa akses member pages                   │
└────────────────────────────────────────────────────┘
  ↓ (Page navigation, refresh, dll)
  ├─ Session tetap active (persistent)
  ├─ Data accessible: $this->session->userdata()
  └─ Timeout bisa di-set di config
  ↓
LOGOUT atau TIMEOUT
  ↓
┌─────────────────────────────────────────────────┐
│ $this->session->sess_destroy();                 │
│ - Hapus session data                            │
│ - Delete session file                           │
│ - Clear cookies                                 │
└─────────────────────────────────────────────────┘
  ↓
┌────────────────────────────────────────────────────┐
│ Session Destroyed                                  │
│ - Tidak bisa akses member pages lagi             │
│ - Auto-redirect ke /user (login page)            │
│ - Perlu login ulang untuk akses                  │
└────────────────────────────────────────────────────┘
```

---

## Directory & File Reference

```
perpustakaan/
│
├── application/
│   ├── controllers/
│   │   └── user.php ✏️ UPDATED
│   │       • form_register() - show registration form
│   │       • register() - process registration
│   │       • check_username() - validate username
│   │       • dologin() - process login
│   │       • logout() - destroy session
│   │
│   ├── models/
│   │   └── user_model.php ✏️ UPDATED
│   │       • register_anggota() - insert new member
│   │       • login_user_auth() - authenticate user
│   │       • username_exists() - check duplicate
│   │       • login_user() - old method (compat)
│   │
│   ├── helpers/
│   │   └── auth_helper.php 🆕 NEW
│   │       • Utility functions untuk auth
│   │
│   └── views/
│       └── user/
│           ├── user_view.php ✏️ UPDATED
│           │   • Login form UI
│           │   • Username + Password inputs
│           │
│           └── register_view.php 🆕 NEW
│               • Registration form UI
│               • Form validation display
│
├── database/
│   └── migration_add_auth_to_anggota.sql 🆕 NEW
│       • SQL untuk add authentication columns
│
├── FITUR_REGISTRASI_LOGIN_README.md 🆕 NEW
│   • Technical documentation
│
├── PANDUAN_IMPLEMENTASI.md 🆕 NEW
│   • Step-by-step guide (Bahasa Indonesia)
│
├── TESTING_GUIDE.md 🆕 NEW
│   • 16 test cases untuk QA
│
└── RINGKASAN_IMPLEMENTASI.md 🆕 NEW
    • Overview dan checklist
```

---

## URL Routing Map

```
┌──────────────────────────────────────────────────────┐
│              URL ROUTING REFERENCE                   │
├──────────────────────────────────────────────────────┤
│ METHOD │ URL                      │ Action           │
├──────────────────────────────────────────────────────┤
│ GET    │ /user                    │ index()          │
│        │                          │ → show login     │
│        │                          │   form           │
├──────────────────────────────────────────────────────┤
│ GET    │ /user/form_register      │ form_register()  │
│        │                          │ → show reg form  │
├──────────────────────────────────────────────────────┤
│ POST   │ /user/register           │ register()       │
│        │                          │ → process reg    │
│        │                          │ → validate       │
│        │                          │ → insert to DB   │
├──────────────────────────────────────────────────────┤
│ POST   │ /user/dologin            │ dologin()        │
│        │                          │ → validate login │
│        │                          │ → auth user      │
│        │                          │ → set session    │
├──────────────────────────────────────────────────────┤
│ GET    │ /user/logout             │ logout()         │
│        │                          │ → destroy       │
│        │                          │   session        │
│        │                          │ → redirect       │
└──────────────────────────────────────────────────────┘
```

---

**Update:** 30 Maret 2026
**Version:** 1.0

---
