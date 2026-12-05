<?php
$db     = new Database();
$barang = $db->getAll('data_barang', 'id_barang DESC');
?>

<section class="page-header flex-between">
    <div>
        <h1>Data Barang</h1>
        <p class="subtitle">Manajemen inventaris tabel <code>data_barang</code> berbasis OOP.</p>
    </div>
    <a href="barang/add" class="btn btn-primary">+ Tambah Barang</a>
</section>

<div class="card table-responsive">
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Promo (-5%)</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($barang)) : ?>
                <?php foreach ($barang as $row) : ?>
                    <?php
                    $namaFileGambar = !empty($row['gambar']) ? basename($row['gambar']) : '';
                    $pathFisik      = ROOT_PATH . '/assets/gambar/' . $namaFileGambar;
                    ?>
                    <tr>
                        <td>
                            <?php if ($namaFileGambar !== '' && file_exists($pathFisik)) : ?>
                                <img src="assets/gambar/<?= e($namaFileGambar); ?>" alt="<?= e($row['nama']); ?>" class="thumb-img">
                            <?php else : ?>
                                <span class="no-img">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td title="<?= e($row['nama']); ?>"><?= e(ringkasTeks($row['nama'], 28)); ?></td>
                        <td><?= e($row['kategori']); ?></td>
                        <td><?= formatRupiah($row['harga_jual']); ?></td>
                        <td><?= formatRupiah(hitungDiskon($row['harga_jual'], 5)); ?></td>
                        <td><?= formatRupiah($row['harga_beli']); ?></td>
                        <td><?= (int) $row['stok']; ?></td>
                        <td class="aksi-cell">
                            <a href="barang/edit/<?= (int) $row['id_barang']; ?>" class="btn btn-sm btn-warning">Ubah</a>
                            <a href="barang/delete/<?= (int) $row['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data barang ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="8" class="text-center">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>