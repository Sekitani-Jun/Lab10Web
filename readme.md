# A. Identitas dan Capaian Praktikum

| | |
| :--- | :--- |
| Nama | Jumari |
| NIM | 312510077 |
| Kelas | I252A |
| Mata Kuliah | Pemrograman Web |
| Nomor Modul | 10 |
| Topik | PHP OOP dan Framework Modular |

Tujuan:

Memahami konsep dasar OOP pada PHP serta hubungan class, object, property, method, constructor, dan visibility. Membuat class dan object menggunakan operator new serta menerapkan method. Membuat class library yang dapat digunakan kembali, khususnya Form dan Database. Menggunakan Form untuk menghasilkan field text, password, textarea, select, radio, dan checkbox. Mengelola koneksi dan operasi database melalui class Database. Menyusun aplikasi dengan direktori class, module, template, dan konfigurasi. Menerapkan front controller, routing, halaman 404, dan URL rewrite melalui .htaccess.

Kebutuhan Perangkat:

- Web Server: Apache HTTP Server 2.4+ (melalui Laragon, XAMPP, atau WAMP) dengan modul mod_rewrite aktif.
- PHP: PHP versi 8.0 atau lebih baru dengan ekstensi mysqli dan mbstring aktif.
- Database Server: MySQL 8.0+ (menggunakan database latihan1 dan tabel data_barang).
- Web Browser: Google Chrome, Mozilla Firefox, atau Microsoft Edge versi terbaru.
- Code Editor: Visual Studio Code atau editor teks sejenis.

# B. Praktikum

```text
Lab10Web/
├── .htaccess
├── index.php                  #Whitelist rute kategori & pengayaan + render sidebar.php
├── config/
│   └── database.php
├── helpers/
│   └── functions.php
├── views/
│   ├── header.php             #Topbar & pembuka wadah .layout-body
│   ├── sidebar.php            #Template navigasi vertikal (menu Kategori & Pengayaan)
│   ├── footer.php             #Penutup .main, .layout-body, dan .container
│   ├── dashboard.php
│   ├── profil.php
│   ├── kontak.php
│   ├── login.php
│   ├── logout.php
│   └── 404.php
├── modules/
│   ├── oop/
│   │   ├── Database.php       #Whitelist & CRUD Prepared Statement (artikel & kategori)
│   │   ├── Form.php
│   │   ├── Mobil.php
│   │   ├── Mahasiswa.php
│   │   ├── Produk.php         #Pengayaan A: Class Produk
│   │   ├── latihan.php
│   │   └── pengayaan.php      #Pengayaan A, B & C: Uji Produk, Form Validasi & CRUD Artikel
│   ├── kategori/              #Pengayaan D: Modul CRUD Kategori
│   │   ├── index.php          #Daftar data kategori & proses hapus
│   │   ├── tambah.php         #Tambah data kategori baru
│   │   └── ubah.php           #Ubah data kategori
│   └── barang/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
└── assets/
    ├── css/
    │   └── style.css          #Perbaikan selector (*) & layout .layout-body / .sidebar
    └── gambar/
        ├── hp_samsung.jpg
        ├── hp_xiaomi.jpg
        └── hp_oppo.jpg
```

Tidak memakai dua database, hanya menambahkan table pada database latihan1 dengan menggunakan IF NOT EXISTS untuk mencegah timpa table.

![deskripsi](media/1.png)

CREATE TABLE IF NOT EXISTS users: Membuat tabel users langsung di dalam database aktif (latihan1) tanpa perintah CREATE DATABASE atau USE, sehingga mencegah galat duplikasi apabila tabel sudah ada.

Hasil:

![deskripsi](media/2.png)

![deskripsi](media/3.png)

- return [ ... ];: Mengembalikan array asosiatif berisi kredensial koneksi MySQL
- Pemisahan file konfigurasi ini memisahkan kredensial server dari logika class Database, sehingga perubahan konfigurasi database cukup dilakukan pada satu file tanpa mengubah kode class.

![deskripsi](media/4.png)

![deskripsi](media/5.png)

- protected mysqli $conn;
  Menyimpan instance objek koneksi MySQLi dengan visibilitas protected agar hanya dapat diakses oleh class Database dan turunannya.

- __construct()
  Dijalankan otomatis saat new Database() dipanggil. Method ini memuat array konfigurasi dari config/database.php, membuka koneksi mysqli, mengecek galat koneksi, serta menetapkan encoding utf8mb4.

- validateIdentifier()
  Memastikan nama tabel dan kolom berada dalam daftar putih (whitelist), karena prepared statement hanya mengamankan nilai parameter dan tidak dapat mengikat nama identifier SQL.

- getAll(), getById(), insert(), update(), delete()
  Merangkum seluruh operasi CRUD menggunakan $this->conn->prepare() dan bind_param() sehingga input pengguna terpisah dari struktur perintah SQL dan aman dari serangan SQL Injection.

![deskripsi](media/6.png)

private array $fields = [] dan private array $hiddenFields = []
Menyimpan daftar definisi input formulir secara terenkapsulasi di dalam objek Form.

![deskripsi](media/7.png)

addField()
Mendaftarkan konfigurasi field ke array $this->fields, mendukung tipe text, textarea, select, radio, checkbox, password, number, date, dan file, lengkap dengan dukungan nilai bawaan ($value), atribut wajib ($required), dan catatan kecil ($hint).

![deskripsi](media/8.png)

displayForm()
Melakukan iterasi pada $this->fields dan merender elemen `<form>` beserta tombol submit serta tombol batal sesuai struktur CSS aplikasi.

Praktik 2.2 Mobil

![deskripsi](media/9.png)

private string $warna, $merk dan private int $harga
Mendefinisikan property internal class Mobil dengan visibilitas private agar tidak dapat diubah sembarangan dari luar class.

![deskripsi](media/10.png)

__construct()
Menginisialisasi nilai awal ketiga property saat objek dibuat melalui operator new Mobil(...).

![deskripsi](media/11.png)

gantiWarna() & tampilkanInfo()
Merupakan method bervisibilitas public untuk memodifikasi nilai $this->warna dan menampilkan informasi objek secara aman.

### Latihan 1
Mahasiswa

![deskripsi](media/12.png)

- private string $nim, $nama, $programStudi
  Menyimpan atribut identitas mahasiswa secara terlindung di dalam class.

- __construct()
  Menerima tiga argumen wajib saat instansiasi objek (new Mahasiswa(...)) dan mengisinya ke masing-masing property menggunakan referensi $this.

![deskripsi](media/13.png)

ubahProgramStudi() & tampilkanData()
Mengubah program studi pada satu instance objek tanpa memengaruhi instance objek Mahasiswa lainnya, sekaligus membuktikan sifat independensi antar-objek dalam OOP.

Halaman Pengujian

![deskripsi](media/14.png)

require_once ROOT_PATH . '/modules/oop/Mobil.php' dan Mahasiswa.php
Memuat file definisi class dari folder modules/oop/ satu kali agar tidak terjadi galat cannot redeclare class.

![deskripsi](media/15.png)

$mobilA & $mobilB serta $mhs1, $mhs2, $mhs3
Membuktikan bahwa setiap objek hasil instansiasi new memiliki ruang memori dan status property tersendiri yang independen satu sama lain.

### Front Controller, Template, dan CSS

A. index.php

![deskripsi](media/16.png)

- require_once ROOT_PATH . '/modules/oop/Database.php' dan Form.php
  Menggantikan pemuatan koneksi prosedural lama dengan class library OOP di folder modules/oop/, sehingga seluruh modul di bawah index.php dapat langsung menginstansiasi new Database() dan new Form()

- 'oop' => 'modules/oop/latihan.php'
  Mendaftarkan rute oop ke dalam array whitelist $routes agar halaman demonstrasi Latihan 1–3 dapat diakses dengan clean URL.

B. dashboard.php

![deskripsi](media/17.png)

- $db = new Database(); dan $db->query(...)
  Mengganti variabel prosedural $conn dengan pemanggilan method OOP dari objek $db serta membaca hasil baris menggunakan gaya objek $qCount->fetch_assoc()

C. Pembaharuan folder views

a. header.php

![deskripsi](media/18.png)

Menambahkan menu baru yang dipakai untuk menyimpan latihan 1,2, dan 3

Hasil:

![deskripsi](media/19.png)

b. footer.php

![deskripsi](media/20.png)

Memperbaharui tulisan footer dengan mempertahankan date (year)

Hasil:

![deskripsi](media/21.png)

c. style.css

![deskripsi](media/22.png)

- .input input[type="date"] & .input input[type="file"]
  Menyamakan tampilan kolom tanggal dan unggah berkas dengan input teks agar konsisten dengan variabel warna tema --border dan –surface

- .choice-group & .choice-item
  Mengatur tata letak pilihan radio dan checkbox secara sejajar (flex) dengan jarak yang proporsional.

### Latihan 2
Pengembangan Class Form Dinamis

A. Form.php

![deskripsi](media/23.png)

Dukungan date & required pada Form.php
Array $allowed menyertakan tipe date, sementara parameter $required = true otomatis menyisipkan atribut HTML required pada elemen input saat displayForm() dijalankan.

![deskripsi](media/24.png)

![deskripsi](media/25.png)

Nilai Default & checkbox Multi-Nilai
Parameter $value mengisi nilai bawaan pada select ('Islam'), textarea ('Cikarang Pusat...'), dan date ('2003-05-15'). Pada tipe checkbox, atribut name diberi akhiran [] (name="hobi[]") agar browser dapat mengirim banyak pilihan sekaligus dalam bentuk array PHP.

B. latihan.php

![deskripsi](media/26.png)

![deskripsi](media/27.png)

- Dukungan date & required pada Form.php
  Array $allowed menyertakan tipe date, sementara parameter $required = true otomatis menyisipkan atribut HTML required pada elemen input saat displayForm() dijalankan.

- Nilai Default & checkbox Multi-Nilai
  Parameter $value mengisi nilai bawaan pada select ('Islam'), textarea ('Cikarang Pusat...'), dan date ('2003-05-15'). Pada tipe checkbox, atribut name diberi akhiran [] (name="hobi[]") agar browser dapat mengirim banyak pilihan sekaligus dalam bentuk array PHP.

### Latihan 3
Class Database & Prepared Statement

A. database.php

![deskripsi](media/28.png)

B. Database.php

![deskripsi](media/29.png)

Koneksi via Constructor (__construct)
Saat $db = new Database() dipanggil, constructor memuat kredensial dari config/database.php yang terhubung ke database latihan1 dan melempar RuntimeException apabila koneksi gagal.

![deskripsi](media/30.png)

Operasi getAllUsers(), insertUser(), dan deleteUser()
Ketiga method membungkus operasi pembacaan, penambahan, dan penghapusan data pada tabel users menggunakan $this->conn->prepare() dan bind_param().

C. latihan.php

![deskripsi](media/31.png)

- Deteksi & Sanitasi Parameter ID (isset($_GET['delete_user']) & (int))
  Memeriksa keberadaan parameter delete_user pada URL saat tombol hapus diklik, lalu mengonversi nilainya menjadi tipe bilangan bulat (int) agar hanya ID angka valid yang diteruskan ke database.

- Eksekusi Hapus via Objek Database ($db->deleteUser($delId))
  Memvalidasi bahwa $delId > 0, kemudian memanggil method deleteUser() pada instance $db untuk menghapus baris data di tabel users menggunakan MySQLi Prepared Statement.

- Notifikasi & Pola PRG (setFlash() & header())
  Menyimpan pesan konfirmasi sukses atau gagal ke dalam $_SESSION, lalu mengalihkan halaman kembali ke rute oop diikuti exit; agar aksi penghapusan tidak tereksekusi ulang ketika browser di-refresh.

![deskripsi](media/32.png)

- Filter Metode & Identitas Form ($_SERVER['REQUEST_METHOD'] === 'POST' & form_type === 'user_db')
  Memastikan blok pemrosesan hanya berjalan ketika formulir simpan user dikirim melalui metode POST, sehingga tidak tertukar dengan pengiriman data milik form Latihan 2 di halaman yang sama.

- Sanitasi & Validasi Server-Side (trim() & validasiEmail())
  Menghapus spasi kosong di awal dan akhir input nama_user serta email_user, lalu memeriksa kelengkapan nama dan keabsahan format alamat email sebelum data dikirim ke database.

- Penyimpanan Aman & Penanganan Galat (try ... catch (Throwable $e))
  Menyimpan data baru melalui $db->insertUser($namaUser, $emailUser) dengan parameter terikat. Blok catch menangkap pengecualian (exception) dari database—seperti pelanggaran aturan UNIQUE KEY ketika email sudah terdaftar—dan menampilkannya sebagai pesan kesalahan setFlash('error', ...) tanpa memunculkan Fatal Error.

### Refactoring Modul CRUD Barang ke OOP

A. modules/barang/list.php

![deskripsi](media/33.png)

$db = new Database(); dan $barang = $db->getAll('data_barang', 'id_barang DESC');
Mengambil seluruh baris data barang terurut dari ID terbaru dalam bentuk array asosiatif tanpa menulis kueri SQL mentah di file tampilan.

![deskripsi](media/34.png)

foreach ($barang as $row)
Melakukan perulangan array hasil method getAll() serta tetap memanfaatkan helper ringkasTeks(), formatRupiah(), dan hitungDiskon().

B. modules/barang/add.php

![deskripsi](media/35.png)

$db->insert('data_barang', [...])
Menyimpan data barang baru melalui prepared statement tanpa perlu melakukan mysqli_real_escape_string() secara manual karena seluruh nilai dikirim sebagai parameter terikat.

![deskripsi](media/36.png)

$form = new Form('barang/add', 'Simpan', 'barang', 'Batal') & $form->displayForm()
Membangun dan menampilkan seluruh elemen input tambah barang secara dinamis menggunakan class Form.

C. modules/barang/edit.php

![deskripsi](media/37.png)

$data = $db->getById('data_barang', 'id_barang', $id);
Mengambil satu rekaman data lama secara aman menggunakan prepared statement berdasarkan id_barang dari clean URL.

![deskripsi](media/38.png)

$form->addField(..., $data['nama'], ...) dan $form->addHidden('id', ...)
Mengisi nilai awal setiap field formulir ubah data langsung melalui argumen $value pada objek Form serta menyisipkan input tersembunyi id.

![deskripsi](media/39.png)

$db->update('data_barang', $updateData, 'id_barang', $id)
Memperbarui kolom yang berubah (termasuk kolom gambar hanya apabila pengguna mengunggah berkas gambar baru).

D. modules/barang/delete.php

![deskripsi](media/40.png)

$row = $db->getById('data_barang', 'id_barang', $id);
Mengambil nama file gambar lama terlebih dahulu sebelum rekaman dihapus dari database agar file fisik pada assets/gambar/ ikut dibersihkan dengan unlink().

![deskripsi](media/41.png)

$db->delete('data_barang', 'id_barang', $id)
Menghapus baris data dari tabel data_barang secara aman menggunakan prepared statement dan mengembalikan true apabila baris benar-benar terhapus.

### Pengujian CRUD, navigasi, dan penanganan halaman tidak ditemukan

1. Pengujian Navigasi dan Pembatasan Akses

![deskripsi](media/42.png)

Tidak ada tampilan url index.php pada home, data barang, latihan OOP, profil, kontak.

![deskripsi](media/43.png)

Jika mengakses http://localhost/Lab10Web/barang tanpa login, maka akan muncul notifikasi yang kemudian diarahkan ke http://localhost/Lab10Web/login

![deskripsi](media/44.png)

Setelah login, maka akan masuk ke http://localhost/Lab10Web/barang

2. CRUD

a. Read

![deskripsi](media/45.png)
gambar, nama barang, kategori, promo, harga jual, harga beli, stok, dan aksi dapat dilihat dengan normal.

b. Create

![deskripsi](media/46.png)
Bisa menambahkan gambar, nama, kategori, harga jual, harga harga promo, harga beli, stok, dan aksi.

c. Update

![deskripsi](media/47.png)
Tampilan berubah sesuai kemauan.

d. Delete

![deskripsi](media/48.png)
Axioo Hype 7 dapat terhapus dan ada notifikasi pada bagian atas.

3. Pengujian Halaman Tidak Ditemukan

![deskripsi](media/49.png)
saat memasukkan http://localhost/Lab10Web/index menampilkan Halaman Tidak Ditemukan.

### Pengayaan

Sebelum mengerjakan, buat table baru terlebih dahulu

![deskripsi](media/50.png)
Hasil:

![deskripsi](media/51.png)

A. Pengembangan class

![deskripsi](media/52.png)

buat file modules/oop/Produk.php

- Enkapsulasi (private string $kode, private int $harga, dll.)
  Kata kunci private membatasi hak akses keempat property agar hanya dapat dibaca atau diubah dari dalam class Produk sendiri, sehingga nilai harga maupun stok tidak bisa dimanipulasi sembarangan dari luar class.

- Constructor (public function __construct(...))
  Magic method yang otomatis dieksekusi saat objek dibuat dengan operator new Produk(...). Fungsi max(0, ...) memastikan nilai awal $harga dan $stok tidak pernah bernilai negatif.

- Mutator Method (ubahHarga() dan tambahStok())
  Bertindak sebagai gerbang terkontrol untuk memodifikasi property internal. Operator penugasan gabungan $this->stok += $jumlah menambahkan jumlah stok baru ke stok yang sudah ada, dengan syarat $jumlah > 0.

![deskripsi](media/53.png)


Accessor Method (tampilkanInfo(): array)
Mengembalikan informasi objek dalam bentuk array asosiatif dan memformat nominal $this->harga ke format ribuan Rupiah menggunakan number_format().

B. Pengayaan C (Database)
Perbarui modules/oop/Database.php

![deskripsi](media/54.png)

Pembaruan Array Whitelist ($allowedTables & $allowedColumns)
Method validateIdentifier() di dalam Database.php memeriksa setiap nama tabel dan kolom sebelum kueri dijalankan. Penambahan 'artikel' dan 'kategori' ke daftar whitelist mengizinkan kedua tabel tersebut diproses oleh method generik getAll(), getById(), insert(), update(), dan delete().

![deskripsi](media/55.png)

getAllArtikel(): array
Mengambil seluruh rekaman dari tabel artikel dengan memanggil $this->getAll('artikel', 'id DESC'). Hasilnya dikembalikan dalam bentuk array asosiatif yang sudah terurut dari id terbaru ke terlama.

C. Pengayaan A, B, C
Dibuat dalam satu file yaitu pengayaan.php
Bagian A ada di class produk
Bagian B ada di Form Artikel dan Validasi
Bagian C ada di database CRUD Artikel

Pengayaan A

![deskripsi](media/56.png)

![deskripsi](media/57.png)

Instansiasi $produk1, $produk2, dan pemanggilan method

Pengayaan B (Form Artikel dan Validasi)

![deskripsi](media/58.png)

- $errorArtikel = '';
  Menyiapkan variabel string kosong untuk menampung pesan kesalahan apabila validasi server-side gagal.

- $editId = isset($_GET['edit_artikel']) ? (int) $_GET['edit_artikel'] : 0;
  Menggunakan operator ternary dan integer casting (int) untuk membaca parameter edit_artikel dari URL secara aman; bernilai 0 saat mode tambah data baru dan bernilai ID artikel saat mode ubah data.

- $oldArtikel = [ ... ];
  Array asosiatif yang menyimpan nilai bawaan (default) untuk setiap kolom formulir (judul, kategori, status, tag, dan isi). Pada bagian validasi POST, array ini akan ditimpa ulang oleh input pengguna agar data yang sudah diketik tidak hilang ketika terjadi kesalahan validasi (sticky form).

![deskripsi](media/59.png)

- Instansiasi Objek (new Form(...))
  Membuat objek $formArtikel yang mengarahkan aksi pengiriman (submit) ke rute 'pengayaan' dengan label tombol dinamis ($labelTombol) serta tautan pembatalan ($urlBatal) saat mode ubah data aktif.

Pengayaan C (database CRUD Artikel)

![deskripsi](media/60.png)

- Deteksi & Sanitasi Parameter (isset($_GET['delete_artikel']) & (int))
  Memeriksa apakah parameter delete_artikel dikirim melalui URL ketika tombol Hapus diklik, lalu mengonversi nilainya menjadi bilangan bulat (int) agar input selain angka tidak diproses.

- Validasi ID & Eksekusi Hapus ($delId > 0 && $db->deleteArtikel($delId))
  Menggunakan operator logika && untuk memastikan $delId bernilai positif sebelum menjalankan method deleteArtikel() yang menghapus baris data menggunakan parameter terikat (bind_param)

- Notifikasi Umpan Balik (setFlash(...))
  Menyimpan pesan konfirmasi sukses ('success') ke dalam $_SESSION apabila baris di database benar-benar terhapus, atau pesan kesalahan ('error') apabila proses gagal.

![deskripsi](media/61.png)

- Kondisi Pembaruan Data ($db->updateArtikel($postId, $payload))
  Jika $postId > 0 (pengguna sedang berada dalam mode ubah data), objek $db memanggil method updateArtikel() untuk memperbarui kolom artikel pada baris dengan ID yang sesuai.

D. Pengayaan D
Membuat folder baru pada modules dengan path modules/kategori/index.php, tambah.php, dan ubah.php

1. index.php

![deskripsi](media/62.png)

$db->getAll('kategori', 'id DESC')
Mengambil seluruh rekaman dari tabel kategori secara terurut dari ID terbesar ke terkecil dalam bentuk array asosiatif.

![deskripsi](media/63.png)

foreach ($kategori as $row)
Melakukan perulangan untuk merender setiap baris data ke elemen `<tr>` dan `<td>`, serta menyisipkan ID ke tautan clean URL kategori/ubah/{id} yang output-nya dilindungi fungsi escaping e().

2. tambah.php

![deskripsi](media/64.png)

- Validasi & Penyimpanan ($db->insert('kategori', ...))
  Memeriksa apakah tombol submit telah ditekan, memastikan $namaKategori tidak kosong setelah dibersihkan dengan trim(), lalu menyisipkan data ke tabel kategori menggunakan prepared statement dan mengalihkan halaman ke daftar kategori melalui pola Post-Redirect-Get (PRG).

![deskripsi](media/65.png)

- Instansiasi Form (new Form(...))
  Membangun formulir tambah kategori secara dinamis dengan method chaining addField() untuk kolom nama_kategori (required = true) dan keterangan (textarea).

3. ubah.php

![deskripsi](media/66.png)

- Pengambilan Data Lama ($db->getById('kategori', 'id', $id))
  Membaca parameter $_GET['id'] yang dipetakan oleh router index.php dari URL bertingkat (misalnya kategori/ubah/1), lalu mengambil satu baris data lama. Jika data tidak ditemukan (!$data), sistem langsung mengembalikan pengguna ke /kategori dengan pesan galat.

![deskripsi](media/67.png)

- Instansiasi Objek Form ($form = new Form(...))
  Membuat instance baru dari class Form dengan empat parameter konfigurasi: 'kategori/ubah' sebagai rute tujuan POST (action), 'Simpan' sebagai teks tombol submit, 'kategori' sebagai rute pengalihan saat dibatalkan, dan 'Batal' sebagai label tombol batal.

- Method Chaining (->addField(...))
  Memanggil method addField() secara berantai (fluent interface) untuk menyusun elemen input secara ringkas tanpa mengulang variabel $form. Baris pertama membentuk `<input type="text">` untuk kolom nama_kategori yang wajib diisi (true), sedangkan baris kedua membentuk `<textarea>` untuk kolom keterangan yang bersifat opsional (false).

- Penyisipan Kunci Utama Tersembunyi (->addHidden('id', (int) $data['id']))
  Menghasilkan elemen `<input type="hidden" name="id">` yang nilainya dipastikan bertipe bilangan bulat melalui integer casting (int). Secara logika program, hidden input ini membawa identitas id saat formulir dikirim agar blok pemrosesan POST mengetahui baris mana yang harus diperbarui pada tabel kategori.

E. Pengayaan D Whitelist Router (index.php) dan Menu Navigasi (view/header.php)

A. index.php

![deskripsi](media/68.png)

Menambahkan routes baru

![deskripsi](media/69.png)

Menambah segment baru

# C. Review Akhir

A. Penambahan Side Bar

![deskripsi](media/70.png)

B. Home

![deskripsi](media/71.png)

Fitur Kelola Data Barang akan berpindah ke Data Barang saat diklik
Uji Latihan OOP akan berpindah ke Latihan OOP

C. Data Barang

![deskripsi](media/72.png)

Fitur Tambah Barang

![deskripsi](media/73.png)

Jika gagal menambah barang

![deskripsi](media/74.png)

Jika berhasil menambah barang
ada notifikasi berhasil dan data barang langsung terupdate

![deskripsi](media/75.png)

Fitur Ubah

![deskripsi](media/76.png)

Fitur Hapus
ada notifikasi terhapus dan barang sudah hilang pada data barang

![deskripsi](media/77.png)

D. Kategori

![deskripsi](media/78.png)

Ubah
adanya notifikasi saat berubah

![deskripsi](media/79.png)

E. OOP

![deskripsi](media/80.png)

Scroll ke bawah untuk latihan 2

![deskripsi](media/81.png)

Hasil:

![deskripsi](media/82.png)

Scroll kembali untuk latihan 3

![deskripsi](media/83.png)

Hasil: jika tidak sesuai format email

![deskripsi](media/84.png)

Hasil: jika sesuai format

![deskripsi](media/85.png)

F. Pengayaan

![deskripsi](media/86.png)

Scroll ke bawah

![deskripsi](media/87.png)

Hasil: jika menyimpan artikel

![deskripsi](media/88.png)

G. Untuk Profil dan Kontak Tidak ada Perubahan

## Pertanyaan dan Pemahaman

1. Perbedaan class dan object dengan contoh
   - Class adalah cetak biru (blueprint) atau rancangan yang mendefinisikan struktur data (properties/atribut) dan perilaku (methods/fungsi). Class belum mengalokasikan memori untuk data instance tertentu.
   - Object adalah wujud nyata (instance) yang dibuat dari class menggunakan kata kunci new, sehingga memiliki nilai property sendiri di memori.

   contoh:

```php
class Mobil {
    public string $warna;

    public function jalan(): string {
        return "Mobil berwarna {$this->warna} sedang melaju.";
    }
}

$mobil1 = new Mobil(); // Object pertama
$mobil1->warna = "Merah";
$mobil2 = new Mobil(); // Object kedua
$mobil2->warna = "Hitam";
```

2. Fungsi constructor dan kapan __construct() dijalankan
   - Fungsi: Menyiapkan keadaan awal (initialization) objek saat dibuat—seperti mengisi nilai property awal, membuka koneksi, atau menyuntikkan dependensi/konfigurasi agar objek siap dipakai.
   - Waktu eksekusi: Otomatis dijalankan oleh PHP tepat pada saat objek diinstansiasi dengan new NamaClass(...), sebelum pemanggilan method lain pada objek tersebut.

3. Perbedaan public, private, dan protected

   | Modifier | Dalam class itu sendiri | Di child class | Dari luar class |
   | :--- | :--- | :--- | :--- |
   | public | Bisa diakses | Bisa diakses | Bisa diakses |
   | protected | Bisa diakses | Bisa diakses | Tidak bisa diakses |
   | private | Bisa diakses | Tidak bisa diakses | Tidak bisa diakses |

4. Fungsi $this di dalam method class
   $this adalah pseudo-variabel yang merujuk pada instance objek aktif yang sedang memanggil method tersebut. Fungsinya untuk mengakses property atau method milik objek yang bersangkutan dan membedakannya dari variabel lokal atau parameter method.

5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?
   Karena file library hanya berisi definisi struktur dan logika yang siap pakai, bukan kode eksekusi tampilan yang langsung dipicu saat file dimuat. Agar menghasilkan output atau halaman, class tersebut harus di-new menjadi objek dan method-nya dipanggil sesuai kebutuhan alur aplikasi (misalnya di controller atau module). Ini menjaga class tetap reusable, modular, dan terpisah dari rendering halaman.

6. Alur penggunaan class Form dari membuat object hingga menampilkan form
   - Memuat definisi class: Pastikan file Form.php sudah dimuat (misalnya lewat require_once atau autoloader).
   - Instansiasi object: Buat objek dengan new Form(...), misalnya sambil menentukan action URL dan method HTTP (POST/GET).
   - Menambahkan elemen input: Panggil method pembangun field berulang kali (misalnya addInput(...), addSelect(...), addTextarea(...), addSubmit(...)) untuk menyusun atribut seperti name, type, label, atau nilai bawaan.
   - Merender/menampilkan form: Panggil method render (atau echo $form jika mengimplementasikan __toString()) untuk menghasilkan string HTML `<form>...</form>` ke output halaman.

7. Tanggung jawab class Database
   - Mengelola koneksi ke database (misalnya menggunakan PDO atau MySQLi) secara terpusat.
   - Menyediakan antarmuka eksekusi kueri yang aman (terutama prepared statement dengan parameter terikat) untuk operasi baca/tulis data.
   - Mengambil hasil kueri (fetch baris/kolom), mengembalikan last insert ID atau jumlah baris terdampak, serta menangani error koneksi/kueri secara konsisten.

8. Mengapa konfigurasi koneksi dipisahkan dari class Database?
   - Keamanan & lingkungan berbeda: Kredensial (host, dbname, username, password) berbeda antara lingkungan development, staging, dan production, sehingga lebih aman disimpan di file konfigurasi/environment terpisah (dan tidak di-hardcode di dalam class).
   - Kemudahan pemeliharaan & reusability: Jika kredensial atau parameter koneksi berubah, cukup ubah file konfigurasi tanpa menyentuh logika inti class Database. Class Database juga lebih mudah dipakai ulang atau diuji dengan konfigurasi berbeda.

9. Perbedaan module dan template
   - Module adalah unit fitur atau domain fungsional aplikasi (misalnya user, produk, laporan) yang menggabungkan logika pemrosesan data, aturan bisnis, dan tampilan khusus fitur tersebut.
   - Template adalah kerangka tata letak (layout) atau komponen antarmuka visual umum (seperti header, navbar, sidebar, footer) yang membungkus konten agar konsisten di seluruh halaman.

10. Fungsi index.php sebagai front controller
    index.php bertindak sebagai satu pintu masuk tunggal untuk setiap request HTTP ke aplikasi. Tugas utamanya:
    - Memuat konfigurasi, autoloader/library, dan router
    - Menangani cross-cutting concern terpusat (seperti session, header keamanan, atau penanganan error global).
    - Meneruskan request ke route/module yang sesuai sehingga tidak ada file script internal yang tersebar dan dipanggil langsung secara sembarangan.

11. Bagaimana .htaccess meneruskan URL ke index.php?
    Pada server Apache dengan mod_rewrite, .htaccess menggunakan aturan RewriteEngine On, RewriteCond, dan RewriteRule untuk memeriksa apakah URL yang diminta bukan file atau direktori fisik yang ada (!-f dan !-d). Jika bukan file/folder nyata, seluruh path URL dialihkan secara internal (rewrite) ke index.php (sering kali menyertakan parameter query seperti index.php?url=$1), sementara di sisi browser alamat URL tetap terlihat bersih.

12. Mengapa router perlu whitelist route?
    - Keamanan (access control & path traversal): Mencegah pengguna mengakses module, aksi, atau file internal yang tidak dimaksudkan untuk terekspos lewat URL.
    - Validasi & kejelasan kontrak: Memastikan hanya jalur dan method HTTP yang memang terdaftar dan didukung yang diproses; request di luar daftar dapat ditolak secara konsisten dengan respons 404 Not Found atau 405 Method Not Allowed

13. Risiko SQL injection dan peran prepared statement
    - Risiko SQL injection: Terjadi ketika input pengguna digabungkan langsung (concatenation) ke dalam string kueri SQL. Penyerang dapat menyisipkan sintaks SQL berbahaya untuk memanipulasi logika kueri—seperti melewati autentikasi, membaca data sensitif, mengubah/menghapus data, atau mengeksekusi perintah lanjutan tergantung hak akses akun database.
    - Cara prepared statement menguranginya: Kueri SQL dengan placeholder (? atau :nama) dikirim dan dikompilasi (parse) terlebih dahulu oleh database, lalu nilai parameter dikirim secara terpisah. Dengan begitu, input pengguna diperlakukan murni sebagai data literal, bukan bagian dari perintah/struktur SQL yang dapat dieksekusi.

14. Alur request browser hingga konten module ditampilkan
    - Browser mengirim request: Pengguna mengakses URL (misalnya /produk/detail?id=5) melalui method GET atau POST.
    - Web server & .htaccess: Server menerima request dan mengarahkannya ke index.php (front controller).
    - Inisialisasi di index.php: Konfigurasi, koneksi database/library, dan router disiapkan.
    - Pencocokan route: Router membaca URL dan method HTTP, lalu mencocokkannya dengan daftar whitelist route.
    - Eksekusi module: Router memanggil handler/controller pada module terkait, yang mengambil/mengolah data melalui class Database atau library lain.
    - Penyusunan & pengiriman respons: Hasil module dimasukkan ke dalam template layout menjadi HTML (atau format lain), lalu dikirim kembali oleh PHP dan web server ke browser untuk dirender.
