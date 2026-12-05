<?php
$db = new Database();

if (isset($_POST['submit'])) {
    $id         = (int) ($_POST['id'] ?? 0);
    $nama       = trim($_POST['nama'] ?? '');
    $kategori   = $_POST['kategori'] ?? 'Elektronik';
    $harga_jual = (int) ($_POST['harga_jual'] ?? 0);
    $harga_beli = (int) ($_POST['harga_beli'] ?? 0);
    $stok       = (int) ($_POST['stok'] ?? 0);

    $updateData = [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_jual' => $harga_jual,
        'harga_beli' => $harga_beli,
        'stok'       => $stok,
    ];

    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] === UPLOAD_ERR_OK) {
        $ext        = strtolower(pathinfo($_FILES['file_gambar']['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($ext, $allowedExt, true)) {
            $cleanName   = str_replace(' ', '_', basename($_FILES['file_gambar']['name']));
            $filename    = time() . '_' . $cleanName;
            $destination = ROOT_PATH . '/assets/gambar/' . $filename;

            if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $destination)) {
                $updateData['gambar'] = $filename;
            }
        }
    }

    $updated = $db->update('data_barang', $updateData, 'id_barang', $id);

    if ($updated) {
        setFlash('success', 'Data barang "' . $nama . '" berhasil diperbarui.');
    } else {
        setFlash('error', 'Gagal memperbarui data barang.');
    }

    header('Location: ' . base_url('barang'));
    exit;
}

$id   = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$data = $db->getById('data_barang', 'id_barang', $id);

if (!$data) {
    setFlash('error', 'Data barang tidak ditemukan.');
    header('Location: ' . base_url('barang'));
    exit;
}

$kategoriOptions = [
    'Komputer'   => 'Komputer',
    'Elektronik' => 'Elektronik',
    'Hand Phone' => 'Hand Phone',
];

$hintGambar = !empty($data['gambar']) ? 'Gambar saat ini: ' . basename($data['gambar']) : '';

$form = new Form('barang/edit', 'Simpan', 'barang', 'Batal');
$form
    ->addField('nama', 'Nama Barang', 'text', [], $data['nama'], true)
    ->addField('kategori', 'Kategori', 'select', $kategoriOptions, $data['kategori'], true)
    ->addField('harga_jual', 'Harga Jual', 'number', [], (int) $data['harga_jual'], true)
    ->addField('harga_beli', 'Harga Beli', 'number', [], (int) $data['harga_beli'], true)
    ->addField('stok', 'Stok', 'number', [], (int) $data['stok'], true)
    ->addField('file_gambar', 'File Gambar (Kosongkan jika tidak diubah)', 'file', [], '', false, $hintGambar)
    ->addHidden('id', (int) $data['id_barang']);
?>

<section class="page-header">
    <h1>Ubah Barang</h1>
    <p class="subtitle">Perbarui informasi data barang menggunakan Class Form &amp; Database.</p>
</section>

<div class="card">
    <?php $form->displayForm(); ?>
</div>