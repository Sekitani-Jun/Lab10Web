<?php
$db = new Database();

if (isset($_POST['submit'])) {
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $keterangan   = trim($_POST['keterangan'] ?? '');

    if ($namaKategori === '') {
        setFlash('error', 'Nama kategori wajib diisi.');
        header('Location: ' . base_url('kategori/tambah'));
        exit;
    }

    if ($db->insert('kategori', ['nama_kategori' => $namaKategori, 'keterangan' => $keterangan])) {
        setFlash('success', 'Kategori "' . $namaKategori . '" berhasil ditambahkan.');
    } else {
        setFlash('error', 'Gagal menambahkan kategori.');
    }

    header('Location: ' . base_url('kategori'));
    exit;
}

$form = new Form('kategori/tambah', 'Simpan', 'kategori', 'Batal');
$form
    ->addField('nama_kategori', 'Nama Kategori', 'text', [], '', true)
    ->addField('keterangan', 'Keterangan', 'textarea', [], '', false);
?>

<section class="page-header">
    <h1>Tambah Kategori</h1>
    <p class="subtitle">Tambahkan kategori baru ke tabel <code>kategori</code>.</p>
</section>

<div class="card">
    <?php $form->displayForm(); ?>
</div>