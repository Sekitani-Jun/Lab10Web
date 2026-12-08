## A.Identitas dan Capaian Praktikum

|             |                 |
| ----------- | --------------- |
| Nama        | Jumari          |
| NIM         | 312510077       |
| Kelas       | I252A           |
| Mata Kuliah | Pemrograman Web |
| Nomor Modul | 11              |
| Topik       | Session Login   |

Tujuan:

- Memahami autentikasi, otorisasi, session, dan cookie.
- Mengembangkan registrasi pengguna dengan password hash.
- Mengimplementasikan login, logout, dan verifikasi password.
- Mengelola session PHP dan membatasi akses route berdasarkan status login/role.
- Mengintegrasikan fitur autentikasi dengan Database, router, module, dan template Praktikum 10.

## B. Praktikum

```text
Lab11Web/
├── .htaccess
├── index.php                  # Front controller, session_start(), whitelist rute auth & proteksi akses
├── config/
│   └── database.php
├── helpers/
│   └── functions.php          # Sinkronisasi isLoggedIn() dengan Auth::check()
├── views/
│   ├── header.php             # Topbar & pembuka wadah .layout-body
│   ├── sidebar.php            # Navigasi dinamis sesuai status login & role (Auth::check / Auth::role)
│   ├── footer.php             # Penutup .main, .layout-body, dan .container
│   ├── dashboard.php
│   ├── profil.php
│   ├── kontak.php
│   ├── login.php              # (Legacy — digantikan oleh modules/auth/login.php)
│   ├── logout.php             # (Legacy — digantikan oleh modules/auth/logout.php)
│   └── 404.php
├── modules/
│   ├── auth/                  # Modul Autentikasi & RBAC (Baru)
│   │   ├── indexAuth.php      # Dashboard autentikasi terproteksi (menampilkan info sesi aktif)
│   │   ├── login.php          # Form & proses login (password_verify)
│   │   ├── register.php       # Form & proses registrasi akun baru (password_hash)
│   │   ├── logout.php         # Hapus data session & cookie session
│   │   └── admin_kelola.php   # Halaman khusus role admin (Auth::requireRole)
│   ├── oop/
│   │   ├── Auth.php           # Class Auth (login, logout, check, user, role, requireRole) (Baru)
│   │   ├── Database.php       # Diperluas dengan findUserByEmail() & registerUser()
│   │   ├── Form.php
│   │   ├── Mobil.php
│   │   ├── Mahasiswa.php
│   │   ├── Produk.php
│   │   ├── latihan.php
│   │   └── pengayaan.php
│   ├── kategori/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── barang/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
└── assets/
    ├── css/
    │   └── style.css
    └── gambar/
        ├── hp_samsung.jpg
        ├── hp_xiaomi.jpg
        └── hp_oppo.jpg
```

### 1. Persiapkan database

Tambahkan password_hash dan role pada tabel latihan1/users

![gambar](media/1.png)

Hasil:

![gambar](media/2.png)

### 2. Perluas modules/oop/Database.php

Membahkan password_hash dan role pada $allowedColumns['users']

![gambar](media/3.png)

Menambahkan method findUserByEmail() dan registerUser()

![gambar](media/4.png)

### 3. Membuat Class modules/oop/Auth.php

Class ini mengasumsikan session_start() sudah dijalankan di index.php, tidak pernah menyimpan password_hash ke session, dan menangani penghapusan cookie session saat logout.

![gambar](media/5.png)

### 4. Memperbarui index.php

Memuat Auth.php, mendaftarkan seluruh rute auth dan admin/kelola ke whitelist, serta melindungi rute perubahan data (barang/\*, kategori/tambah, kategori/ubah, auth, admin/kelola).

![gambar](media/6.png)

Memuat seluruh logika lama (definisi ROOT_PATH, BASE_URL, semua rute lama, parsing URL, hingga render layout) sekaligus menambahkan Auth.php, rute autentikasi, proteksi Auth::requireLogin(), dan menghapus duplikasi ob_end_flush().

Inisialisasi Awal (ob_start() & session_start()): Diletakkan di baris paling atas sebelum ada output HTML. Ini wajib agar PHP bisa membaca/menulis session dan melakukan header('Location: ...') tanpa error "Headers already sent".

### 5. Perubahan pada helpers/functions.php

Mengubah isi isLoggedIn() menjadi return Auth::check(); agar views/dashboard.php tetap sinkron dengan class Auth.)

![gambar](media/7.png)

### 6. Buat Modul Registrasi modules/auth/register.php

Menggunakan HTML native (type="email", required, minlength="6"), validasi server-side, dan password_hash() dengan PASSWORD_DEFAULT.

![gambar](media/8.png)

Hashing Password: Sebelum masuk database, password di-hash menggunakan password_hash($password, PASSWORD_DEFAULT) (menghasilkan hash satu arah dengan salt acak). Password asli tidak pernah disimpan.

### 7. Membuat Modul Login modules/auth/login.php

Mengambil user berdasarkan email, memverifikasi password dengan password_verify(), dan menampilkan pesan error umum agar tidak membocorkan keberadaan email.

![gambar](media/9.png)

Penyimpanan Sesi Aman: Saat berhasil, Auth::login($user) menjalankan session_regenerate_id(true) (mencegah session fixation) dan hanya menyimpan id, nama, email, role, dan login_at ke $\_SESSION['user']—tanpa pernah menyimpan password atau password_hash.

### 8. Membuat Dashboard modules/auth/IndexAuth.php

![gambar](media/10.png)

Mengambil data sesi aktif lewat Auth::user() dan menampilkannya dengan e() (escaping anti-XSS)

Menampilkan tombol pintasan ke admin/kelola hanya jika Auth::role() === 'admin'.

### 9. Membuat fitur logout modules/auth/logout/php

![gambar](media/11.png)

Memanggil Auth::logout() yang mengosongkan $\_SESSION = [], menghapus cookie PHPSESSID di browser dengan mengatur waktu kedaluwarsa ke masa lalu (time() - 42000), lalu memanggil session_destroy().

### 10. Menyesuaikan side bar views/sidebar.php

Menampilkan menu secara dinamis sesuai status login (Auth::check()) dan role (Auth::role()).

![gambar](media/12.png)

Jika Belum Login (else): Hanya menampilkan menu Login dan Register.

Jika Sudah Login (Auth::check()): Menampilkan menu Dashboard Auth dan Logout (Nama User). Jika Auth::role() === 'admin', menu Kelola Admin ikut ditampilkan.

### 11. Membuat role khusus admin modules/auth/admin_kelola.php

![gambar](media/13.png)

Penolakan Akses: Jika pengguna yang login berstatus user, server mengembalikan status HTTP 403 Forbidden, memasang pesan error lewat setFlash(), dan mengarahkannya kembali ke /auth.

## C. Pengujian

### 1. Akses /auth/register

![gambar](media/14.png)

### 2. Registrasi data kosong/email tidak valid

Dengan menambahkan novalidate sementara di browser melalui inspect element (dev tools), seluruh aturan HTML5 dinonaktifkan untuk sekali pengujian, sehingga data kosong atau email asal-asalan langsung dikirim ke PHP dan ditolak oleh alert merah dari server.

![gambar](media/15.png)

hasil: menggunakan novalidate untuk menonaktifkan HTML5

![gambar](media/16.png)

hasil: tanpa mengubah html di inspect

![gambar](media/17.png)

### 3. Password kurang dari 8 karakter

Dengan mengisi 2 karakter, diminta menambahkan teks 6 karakter atau lebih

![gambar](media/18.png)

### 4. Email sudah digunakan

![gambar](media/19.png)

### 5. Registrasi Valid

perhatikan password

![gambar](media/20.png)

hasil: myphpadmin
membuktikan hash telah berhasil

![gambar](media/21.png)

### 6. Login password salah

![gambar](media/22.png)

### 7. Login password benar

![gambar](media/23.png)

### 8. Akses dashboard tanpa login

![gambar](media/24.png)

Dikembalikan ke halaman login

![gambar](media/25.png)

### 9. Refresh Dashboard

Tetap stay di auth meski di refresh berulang kali

![gambar](media/26.png)

### 10. logout lalu akses dashboard

Klik Logout, lalu ketik manual /auth di address bar.
Akses dibatasi (dalam kondisi tidak di refresh setelah logout)

![gambar](media/27.png)

### 11. Akses route tak terdaftar

![gambar](media/28.png)

### 12. Role user membuka route admin

Kondisi jika login dengan role admin.
Ada menu tambahan pada sidebar yaitu kelola admin

![gambar](media/29.png)

hasil: jika login tanpa login menggunakan akun admin
Akan dibatasi dan kembali ke panel login

![gambar](media/30.png)

### 13. Kendala beserta solusi

a. Validasi HTML5 Browser Menghalangi Pengujian Validasi Server-Side

- Kendala: Saat menguji skenario registrasi data kosong dan email tidak valid, atribut HTML native (required dan type="email") langsung memblokir pengiriman form di sisi browser sebelum request sempat diproses oleh server PHP.
- Solusi: Menambahkan atribut novalidate sementara pada tag <form> melalui Inspect Element (DevTools) browser tanpa mengubah kode program asli. Dengan demikian, data tetap terkirim dan dapat dibuktikan bahwa validasi server-side PHP menolak input tidak valid tersebut.

b. Status HTTP 403 Forbidden Tertimpa Menjadi 302 Redirect

- Kendala: Pemanggilan http_response_code(403) yang diikuti langsung oleh header('Location: ...') di dalam Auth::requireRole() membuat server mengganti kode status respons menjadi 302 (redirect), sehingga tidak sesuai dengan skenario uji penolakan 403.
- Solusi: Menghapus redirect saat role tidak sesuai di Auth::requireRole(), mempertahankan http_response_code(403), lalu langsung menampilkan pesan halaman error 403 Forbidden beserta views/footer.php dan menghentikan eksekusi skrip dengan exit.

## D.Pertanyaan

### 1. Perbedaan Autentikasi dan Otorisasi

- Autentikasi (Authentication): Proses memverifikasi identitas pengguna ("siapa Anda?"), misalnya dengan memeriksa kecocokan email dan password saat login.
- Otorisasi (Authorization): Proses menentukan hak akses atau izin yang dimiliki pengguna setelah teridentifikasi ("apa yang boleh Anda lakukan?"), misalnya memeriksa apakah akun memiliki role admin sebelum mengizinkan akses ke halaman /admin/kelola.

### 2. Alasan Password Tidak Boleh Disimpan sebagai Teks Biasa (Plaintext)

- Jika database bocor (akibat SQL Injection, kebocoran file backup, atau penyalahgunaan akses internal), penyerang dapat langsung membaca seluruh password pengguna.
- Menimbulkan risiko credential stuffing: banyak pengguna memakai password yang sama di berbagai layanan lain (email, media sosial, atau perbankan), sehingga kebocoran satu aplikasi membahayakan akun mereka di tempat lain.

### 3. Perbedaan password_hash() dan password_verify()

- password_hash(): Digunakan saat registrasi atau mengubah password untuk mengubah password teks biasa menjadi string hash satu arah yang dilengkapi salt acak (misalnya Bcrypt/Argon2 melalui PASSWORD_DEFAULT).
- password_verify(): Digunakan saat login untuk mencocokkan password input pengguna dengan string hash yang tersimpan di database, lalu mengembalikan nilai boolean (true jika cocok, false jika tidak).

### 4. Fungsi session_start() dan Alasan Dipanggil Sebelum Output

- Fungsi: Memulai sesi baru atau melanjutkan sesi yang sudah ada dengan memeriksa/membuat Session ID (melalui cookie PHPSESSID) dan memuat datanya ke superglobal $\_SESSION.
- Alasan sebelum output: Pengiriman cookie sesi dilakukan melalui HTTP response header. Jika sudah ada output ke browser (seperti tag HTML, echo, atau spasi sebelum <?php), header HTTP sudah telanjur dikirim sehingga session_start() akan gagal dan memicu error "Headers already sent".

### 5. Alasan session_regenerate_id(true) Dipanggil Setelah Login

- Untuk mencegah serangan Session Fixation, di mana penyerang mencoba memaksa pengguna memakai Session ID yang sudah diketahui penyerang sebelum login.
- Dengan mengganti Session ID baru setelah autentikasi berhasil, Session ID lama tidak lagi berlaku, dan parameter true memastikan file sesi lama langsung dihapus dari server

### 6. Data yang Layak Disimpan ke Session

- Hanya data identitas minimal dan non-sensitif yang diperlukan lintas halaman, seperti id pengguna, nama, email, role, dan waktu login (login_at).
- Data sensitif seperti password atau password_hash, serta data berukuran besar, tidak boleh disimpan di dalam session.

### 7. Alasan Route Dashboard Harus Diperiksa di Sisi Server

- Protokol HTTP bersifat stateless dan pengguna dapat mengetik URL dashboard (/auth atau /barang) secara langsung di address bar browser.
- Pemeriksaan di sisi server (melalui router dan Auth::requireLogin()) memastikan akses benar-benar ditolak dan dialihkan ke halaman /login sebelum konten halaman dirender.

### 8. Perbedaan Menyembunyikan Menu dan Membatasi Akses Route

- Menyembunyikan menu (misalnya dengan kondisi Auth::check() atau Auth::role() di sidebar.php) hanya merupakan pengaturan tampilan (UI/UX) agar navigasi rapi; halaman tetap bisa dibuka jika pengguna mengetik URL-nya secara langsung.
- Membatasi akses route (di index.php dan Auth::requireRole()) adalah mekanisme keamanan sesungguhnya di sisi server yang memblokir permintaan tidak sah dengan redirect ke /login atau mengembalikan status HTTP 403 Forbidden.

### 9. Alasan Role Tidak Boleh Dipilih Bebas Saat Registrasi Publik

- Untuk mencegah celah Privilege Escalation (eskalasi hak akses). Jika form registrasi menyediakan pilihan admin atau menerima nilai role dari input pengguna ($\_POST), siapa pun dapat mendaftar sebagai administrator dan mengambil alih sistem.
- Role akun baru wajib ditetapkan secara tetap di sisi server ($role = 'user'), sedangkan penetapan admin hanya dilakukan melalui database atau oleh admin yang berwenang.

### 10. Alur Login Hingga Dashboard Ditampilkan

- Pengguna mengisi email dan password pada form di /login, lalu mengirimkannya lewat metode POST melalui .htaccess ke index.php.
- index.php menjalankan session_start(), memuat class Database dan Auth, lalu mengarahkan permintaan ke modules/auth/login.php berdasarkan whitelist rute.
- login.php memvalidasi input, mencari data pengguna berdasarkan email melalui Database::findUserByEmail(), lalu mencocokkan password input dengan password_hash di database menggunakan password_verify().
- Jika cocok, Auth::login($user) dipanggil untuk menjalankan session_regenerate_id(true) dan menyimpan data non-sensitif pengguna (id, nama, email, role, login_at) ke $\_SESSION['user'].
- Sistem menyimpan pesan sukses (setFlash) dan mengalihkan (redirect) browser ke rute /auth.
- Permintaan /auth masuk kembali ke index.php; karena terdaftar di $protectedRoutes, router memeriksa sesi lewat Auth::requireLogin() yang kini bernilai valid.
- Router memuat views/header.php, views/sidebar.php (menampilkan menu sesuai status login dan role), modules/auth/indexAuth.php (menampilkan informasi sesi aktif dari Auth::user()), dan views/footer.php ke browser.
