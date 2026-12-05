<?php
require_once ROOT_PATH . '/modules/oop/Mobil.php';
require_once ROOT_PATH . '/modules/oop/Mahasiswa.php';

$db = new Database();

// 1. Proses Hapus User (Latihan 3)
if (isset($_GET['delete_user'])) {
    $delId = (int) $_GET['delete_user'];
    if ($delId > 0 && $db->deleteUser($delId)) {
        setFlash('success', 'Data user berhasil dihapus melalui Database::deleteUser().');
    } else {
        setFlash('error', 'Gagal menghapus data user.');
    }
    header('Location: ' . base_url('oop'));
    exit;
}

// 2. Proses Simpan User ke Tabel users (Integrasi Form & Database)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'user_db') {
    $namaUser  = trim($_POST['nama_user'] ?? '');
    $emailUser = trim($_POST['email_user'] ?? '');

    if ($namaUser === '' || !validasiEmail($emailUser)) {
        setFlash('error', 'Nama wajib diisi dan format email harus valid.');
    } else {
        try {
            if ($db->insertUser($namaUser, $emailUser)) {
                setFlash('success', 'User "' . $namaUser . '" berhasil disimpan ke tabel users.');
            } else {
                setFlash('error', 'Gagal menyimpan data user.');
            }
        } catch (Throwable $e) {
            setFlash('error', 'Gagal menyimpan: kemungkinan email sudah terdaftar.');
        }
    }
    header('Location: ' . base_url('oop'));
    exit;
}

// 3. Proses Uji Form Dinamis (Latihan 2)
$hasilFormDinamis = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'latihan_form') {
    $hasilFormDinamis = [
        'nama'          => $_POST['nama'] ?? '',
        'tgl_lahir'     => $_POST['tgl_lahir'] ?? '',
        'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
        'agama'         => $_POST['agama'] ?? '',
        'hobi'          => $_POST['hobi'] ?? [],
        'alamat'        => $_POST['alamat'] ?? '',
    ];
}

// Instansiasi Praktik Mobil
$mobilA = new Mobil();
$mobilB = new Mobil('Hijau', 'Toyota', 250000000);
$infoMobilAwal = $mobilA->tampilkanInfo();
$mobilA->gantiWarna('Merah');
$infoMobilUbah = $mobilA->tampilkanInfo();

// Instansiasi Latihan 1 Mahasiswa (3 Objek Independen)
$mhs1 = new Mahasiswa('312510077', 'Jumari', 'Teknik Informatika');
$mhs2 = new Mahasiswa('312510081', 'Rizky Opras', 'Sistem Informasi');
$mhs3 = new Mahasiswa('312510092', 'Chantika', 'Teknik Industri');
$mhs2->ubahProgramStudi('Teknik Informatika');
$daftarMhs = [$mhs1->tampilkanData(), $mhs2->tampilkanData(), $mhs3->tampilkanData()];

// Instansiasi Form Latihan 2 (Semua tipe field termasuk date, required, default value)
$formLatihan = new Form('oop', 'Uji Form Dinamis');
$formLatihan
    ->addField('nama', 'Nama Lengkap', 'text', [], '', true)
    ->addField('pass', 'Password', 'password', [], '', true)
    ->addField('tgl_lahir', 'Tanggal Lahir', 'date', [], '2003-05-15', true)
    ->addField('jenis_kelamin', 'Jenis Kelamin', 'radio', ['L' => 'Laki-laki', 'P' => 'Perempuan'], 'L', true)
    ->addField('agama', 'Agama', 'select', ['Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Budha' => 'Budha'], 'Islam', true)
    ->addField('hobi', 'Hobi (Checkbox Multi-Nilai)', 'checkbox', ['Coding' => 'Coding', 'Membaca' => 'Membaca', 'Desain' => 'Desain'], ['Coding'])
    ->addField('alamat', 'Alamat Lengkap', 'textarea', [], 'Cikarang Pusat, Kabupaten Bekasi', true)
    ->addHidden('form_type', 'latihan_form');

// Instansiasi Form Integrasi Database (Bagian 6)
$formUser = new Form('oop', 'Simpan User ke DB');
$formUser
    ->addField('nama_user', 'Nama Pengguna', 'text', [], '', true)
    ->addField('email_user', 'Alamat Email', 'text', [], '', true)
    ->addHidden('form_type', 'user_db');

$users = $db->getAllUsers();
?>

<section class="page-header">
    <h1>Praktikum 10 — Demonstrasi OOP</h1>
    <p class="subtitle">Pengujian Class Mobil, Mahasiswa, Form Dinamis, dan Integrasi Class Database.</p>
</section>

<!-- Bagian 1: Class Mobil & Latihan 1 Mahasiswa -->
<div class="card">
    <h2>1. Class &amp; Object (Mobil &amp; Latihan 1 Mahasiswa)</h2>
    <p style="margin-top: 8px;"><strong>Mobil A (Awal):</strong> <?= $infoMobilAwal; ?></p>
    <p><strong>Mobil A (Setelah gantiWarna):</strong> <?= $infoMobilUbah; ?></p>
    <p style="margin-bottom: 14px;"><strong>Mobil B (Independen):</strong> <?= $mobilB->tampilkanInfo(); ?></p>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarMhs as $m) : ?>
                    <tr>
                        <td><?= e($m['nim']); ?></td>
                        <td><?= e($m['nama']); ?></td>
                        <td><?= e($m['program_studi']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bagian 2: Latihan 2 Pengembangan Class Form -->
<div class="card">
    <h2>2. Latihan 2 — Pengembangan Class Form Dinamis</h2>
    <p class="subtitle" style="margin-bottom: 14px;">Mencakup tipe text, password, date, radio, select, checkbox, textarea, atribut required, dan nilai default.</p>
    <?php $formLatihan->displayForm(); ?>

    <?php if ($hasilFormDinamis !== null) : ?>
        <div class="alert alert-success" style="margin-top: 16px;">
            <strong>Hasil POST (Escaped):</strong><br>
            Nama: <?= e($hasilFormDinamis['nama']); ?> |
            Tgl Lahir: <?= e($hasilFormDinamis['tgl_lahir']); ?> |
            JK: <?= e($hasilFormDinamis['jenis_kelamin']); ?> |
            Agama: <?= e($hasilFormDinamis['agama']); ?> |
            Hobi: <?= e(implode(', ', (array) $hasilFormDinamis['hobi'])); ?> |
            Alamat: <?= e($hasilFormDinamis['alamat']); ?>
        </div>
    <?php endif; ?>
</div>

<!-- Bagian 3: Latihan 3 & Integrasi Form + Database -->
<div class="card">
    <h2>3. Latihan 3 — Integrasi Class Form &amp; Database (Tabel <code>users</code>)</h2>
    <p class="subtitle" style="margin-bottom: 14px;">Penyimpanan dan penghapusan data menggunakan MySQLi Prepared Statement.</p>
    <?php $formUser->displayForm(); ?>

    <div class="table-responsive" style="margin-top: 20px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)) : ?>
                    <?php foreach ($users as $u) : ?>
                        <tr>
                            <td><?= (int) $u['id']; ?></td>
                            <td><?= e($u['nama']); ?></td>
                            <td><?= e($u['email']); ?></td>
                            <td>
                                <a href="oop?delete_user=<?= (int) $u['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4">Belum ada data pada tabel <code>users</code>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>