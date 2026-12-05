<?php
$db = new Database();

if (isset($_POST['submit'])) {
    $id           = (int) ($_POST['id'] ?? 0);
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $keterangan   = trim($_POST['keterangan'] ?? '');

    if ($id > 0 && $namaKategori !== '' && $db->update('kategori', ['nama_kategori' => $namaKategori, 'keterangan' => $keterangan], 'id', $id)) {
        setFlash('success', 'Kategori "' . $namaKategori . '" berhasil diperbarui.');
    } else {
        setFlash('error', 'Gagal memperbarui data kategori.');
    }

    header('Location: ' . base_url('kategori'));
    exit;
}

$id   = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$data = $db->getById('kategori', 'id', $id);

if (!$data) {
    setFlash('error', 'Data kategori tidak ditemukan.');
    header('Location: ' . base_url('kategori'));
    exit;
}

$form = new Form('kategori/ubah', 'Simpan', 'kategori', 'Batal');
$form
    ->addField('nama_kategori', 'Nama Kategori', 'text', [], $data['nama_kategori'], true)
    ->addField('keterangan', 'Keterangan', 'textarea', [], $data['keterangan'], false)
    ->addHidden('id', (int) $data['id']);
?>

<section class="page-header">
    <h1>Ubah Kategori</h1>
    <p class="subtitle">Perbarui informasi kategori.</p>
</section>

<div class="card">
    <?php $form->displayForm(); ?>
</div>