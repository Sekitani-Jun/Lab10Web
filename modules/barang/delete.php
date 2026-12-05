<?php
$db = new Database();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $row = $db->getById('data_barang', 'id_barang', $id);

    if ($row) {
        $namaFile = !empty($row['gambar']) ? basename($row['gambar']) : '';
        $filePath = ROOT_PATH . '/assets/gambar/' . $namaFile;
        if ($namaFile !== '' && file_exists($filePath)) {
            unlink($filePath);
        }
    }

    if ($db->delete('data_barang', 'id_barang', $id)) {
        setFlash('success', 'Data barang berhasil dihapus.');
    } else {
        setFlash('error', 'Gagal menghapus data atau ID barang tidak ditemukan.');
    }
} else {
    setFlash('error', 'ID barang tidak valid.');
}

header('Location: ' . base_url('barang'));
exit;
