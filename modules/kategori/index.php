<?php
$db       = new Database();
$kategori = $db->getAll('kategori', 'id DESC');
?>

<section class="page-header flex-between">
    <div>
        <h1>Data Kategori</h1>
        <p class="subtitle">Latihan Pengayaan D — Manajemen tabel <code>kategori</code> dengan routing modular.</p>
    </div>
    <a href="kategori/tambah" class="btn btn-primary">+ Tambah Kategori</a>
</section>

<div class="card table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($kategori)) : ?>
                <?php foreach ($kategori as $row) : ?>
                    <tr>
                        <td><?= (int) $row['id']; ?></td>
                        <td><?= e($row['nama_kategori']); ?></td>
                        <td><?= e($row['keterangan']); ?></td>
                        <td class="aksi-cell">
                            <a href="kategori/ubah/<?= (int) $row['id']; ?>" class="btn btn-sm btn-warning">Ubah</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4">Belum ada data kategori.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>