<?php
$db = new Database();

if (isset($_POST['submit'])) {
    $nama       = trim($_POST['nama'] ?? '');
    $kategori   = $_POST['kategori'] ?? 'Elektronik';
    $harga_jual = (int) ($_POST['harga_jual'] ?? 0);
    $harga_beli = (int) ($_POST['harga_beli'] ?? 0);
    $stok       = (int) ($_POST['stok'] ?? 0);
    $gambar     = '';

    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] === UPLOAD_ERR_OK) {
        $ext        = strtolower(pathinfo($_FILES['file_gambar']['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($ext, $allowedExt, true)) {
            $cleanName   = str_replace(' ', '_', basename($_FILES['file_gambar']['name']));
            $filename    = time() . '_' . $cleanName;
            $destination = ROOT_PATH . '/assets/gambar/' . $filename;

            if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $destination)) {
                $gambar = $filename;
            }
        }
    }

    $inserted = $db->insert('data_barang', [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_jual' => $harga_jual,
        'harga_beli' => $harga_beli,
        'stok'       => $stok,
        'gambar'     => $gambar,
    ]);

    if ($inserted) {
        setFlash('success', 'Data barang "' . $nama . '" berhasil ditambahkan.');
    } else {
        setFlash('error', 'Gagal menambahkan data barang.');
    }

    header('Location: ' . base_url('barang'));
    exit;
}

$kategoriOptions = [
    'Komputer'   => 'Komputer',
    'Elektronik' => 'Elektronik',
    'Hand Phone' => 'Hand Phone',
];

$form = new Form('barang/add', 'Simpan', 'barang', 'Batal');
$form
    ->addField('nama', 'Nama Barang', 'text', [], '', true)
    ->addField('kategori', 'Kategori', 'select', $kategoriOptions, 'Komputer', true)
    ->addField('harga_jual', 'Harga Jual', 'number', [], '', true)
    ->addField('harga_beli', 'Harga Beli', 'number', [], '', true)
    ->addField('stok', 'Stok', 'number', [], '', true)
    ->addField('file_gambar', 'File Gambar', 'file');
?>

<section class="page-header">
    <h1>Tambah Barang</h1>
    <p class="subtitle">Tambahkan item baru ke tabel <code>data_barang</code> menggunakan Class Form &amp; Database.</p>
</section>

<div class="card">
    <?php $form->displayForm(); ?>
</div>