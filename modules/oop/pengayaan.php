<?php

/* Halaman Pengujian Latihan Pengayaan A, B, dan C (Rute: /pengayaan) */
require_once ROOT_PATH . '/modules/oop/Produk.php';

$db = new Database();

// 1. Proses Hapus Artikel (Pengayaan C)
if (isset($_GET['delete_artikel'])) {
    $delId = (int) $_GET['delete_artikel'];
    if ($delId > 0 && $db->deleteArtikel($delId)) {
        setFlash('success', 'Artikel berhasil dihapus.');
    } else {
        setFlash('error', 'Gagal menghapus artikel.');
    }
    header('Location: ' . base_url('pengayaan'));
    exit;
}

// 2. Pengujian Class Produk (Pengayaan A)
$produk1 = new Produk('PRD-01', 'Keyboard Mechanical', 450000, 10);
$produk2 = new Produk('PRD-02', 'Mouse Wireless', 180000, 15);
$produk1->ubahHarga(425000);
$produk1->tambahStok(5);
$daftarProduk = [$produk1->tampilkanInfo(), $produk2->tampilkanInfo()];

// 3. Inisialisasi Nilai Awal Form Artikel & Mode Edit (Pengayaan B & C)
$errorArtikel = '';
$editId       = isset($_GET['edit_artikel']) ? (int) $_GET['edit_artikel'] : 0;
$oldArtikel   = [
    'id'       => 0,
    'judul'    => '',
    'kategori' => 'Teknologi',
    'status'   => 'Draft',
    'tag'      => ['PHP'],
    'isi'      => '',
];

if ($editId > 0) {
    $dataEdit = $db->getById('artikel', 'id', $editId);
    if ($dataEdit) {
        $oldArtikel = [
            'id'       => (int) $dataEdit['id'],
            'judul'    => $dataEdit['judul'],
            'kategori' => $dataEdit['kategori'],
            'status'   => $dataEdit['status'],
            'tag'      => $dataEdit['tag'] !== '' ? explode(', ', $dataEdit['tag']) : [],
            'isi'      => $dataEdit['isi'],
        ];
    }
}

// 4. Validasi Server-Side & Simpan/Update Artikel (Pengayaan B & C)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $postId   = (int) ($_POST['id'] ?? 0);
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $status   = trim($_POST['status'] ?? '');
    $tagArray = isset($_POST['tag']) && is_array($_POST['tag']) ? $_POST['tag'] : [];
    $isi      = trim($_POST['isi'] ?? '');

    // Menyimpan kembali seluruh input ke $oldArtikel agar data tidak hilang jika validasi gagal
    $oldArtikel = [
        'id'       => $postId,
        'judul'    => $judul,
        'kategori' => $kategori,
        'status'   => $status,
        'tag'      => $tagArray,
        'isi'      => $isi,
    ];

    if ($judul === '' || $kategori === '' || $status === '' || empty($tagArray) || $isi === '') {
        $errorArtikel = 'Validasi gagal: Judul, Kategori, Status, minimal 1 Tag, dan Isi artikel wajib diisi.';
    } else {
        $payload = [
            'judul'    => $judul,
            'kategori' => $kategori,
            'status'   => $status,
            'tag'      => implode(', ', $tagArray),
            'isi'      => $isi,
        ];

        $sukses = ($postId > 0)
            ? $db->updateArtikel($postId, $payload)
            : $db->insertArtikel($payload);

        if ($sukses) {
            setFlash('success', $postId > 0 ? 'Artikel berhasil diperbarui.' : 'Artikel berhasil disimpan.');
            header('Location: ' . base_url('pengayaan'));
            exit;
        } else {
            $errorArtikel = 'Terjadi kesalahan saat menyimpan artikel ke database.';
        }
    }
}

// 5. Mengambil Opsi Kategori Dinamis dari Tabel kategori
$listKategori = $db->getAll('kategori', 'id ASC');
$opsiKategori = [];
foreach ($listKategori as $kat) {
    $opsiKategori[$kat['nama_kategori']] = $kat['nama_kategori'];
}
if (empty($opsiKategori)) {
    $opsiKategori = ['Teknologi' => 'Teknologi', 'Pemrograman Web' => 'Pemrograman Web'];
}

// 6. Membangun Form Artikel (required = false agar validasi server-side PHP dapat diuji langsung)
$labelTombol = $oldArtikel['id'] > 0 ? 'Perbarui Artikel' : 'Simpan Artikel';
$urlBatal    = $oldArtikel['id'] > 0 ? 'pengayaan' : '';

$formArtikel = new Form('pengayaan', $labelTombol, $urlBatal, 'Batal Ubah');
$formArtikel
    ->addField('judul', 'Judul Artikel', 'text', [], $oldArtikel['judul'], false)
    ->addField('kategori', 'Kategori', 'select', $opsiKategori, $oldArtikel['kategori'], false)
    ->addField('status', 'Status Publikasi', 'radio', ['Draft' => 'Draft', 'Publish' => 'Publish'], $oldArtikel['status'], false)
    ->addField('tag', 'Tag Artikel', 'checkbox', ['PHP' => 'PHP', 'OOP' => 'OOP', 'MySQL' => 'MySQL', 'Tutorial' => 'Tutorial'], $oldArtikel['tag'], false)
    ->addField('isi', 'Isi Artikel (Uji Tanda Kutip & Karakter Khusus)', 'textarea', [], $oldArtikel['isi'], false)
    ->addHidden('id', $oldArtikel['id']);

$daftarArtikel = $db->getAllArtikel();
?>

<section class="page-header">
    <h1>Latihan Pengayaan (A, B, dan C)</h1>
    <p class="subtitle">Pengembangan Class Produk, Form Artikel (Sticky Validation), dan CRUD Prepared Statement.</p>
</section>

<!-- Pengayaan A: Class Produk -->
<div class="card">
    <h2>A. Pengembangan Class <code>Produk</code></h2>
    <div class="table-responsive" style="margin-top: 12px;">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarProduk as $p) : ?>
                    <tr>
                        <td><?= e($p['kode']); ?></td>
                        <td><?= e($p['nama']); ?></td>
                        <td><?= e($p['harga']); ?></td>
                        <td><?= (int) $p['stok']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pengayaan B & C: Form Artikel Dinamis + Validasi Server-Side + CRUD -->
<div class="card">
    <h2>B &amp; C. Form Artikel Dinamis &amp; CRUD Prepared Statement</h2>
    <p class="subtitle" style="margin-bottom: 14px;">Kosongkan salah satu kolom untuk menguji validasi server-side tanpa menghilangkan data input, atau uji dengan tanda kutip (<code>'</code> / <code>"</code>).</p>

    <?php if ($errorArtikel !== '') : ?>
        <div class="alert alert-error"><?= e($errorArtikel); ?></div>
    <?php endif; ?>

    <?php $formArtikel->displayForm(); ?>

    <div class="table-responsive" style="margin-top: 20px;">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tag</th>
                    <th>Isi Ringkas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daftarArtikel)) : ?>
                    <?php foreach ($daftarArtikel as $art) : ?>
                        <tr>
                            <td><?= e($art['judul']); ?></td>
                            <td><?= e($art['kategori']); ?></td>
                            <td><?= e($art['status']); ?></td>
                            <td><?= e($art['tag']); ?></td>
                            <td title="<?= e($art['isi']); ?>"><?= e(ringkasTeks($art['isi'], 45)); ?></td>
                            <td class="aksi-cell">
                                <a href="pengayaan?edit_artikel=<?= (int) $art['id']; ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <a href="pengayaan?delete_artikel=<?= (int) $art['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus artikel ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6">Belum ada data artikel.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>