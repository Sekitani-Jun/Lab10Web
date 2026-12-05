<?php
$db     = new Database();
$qCount = $db->query("SELECT COUNT(*) AS total_item, COALESCE(SUM(stok), 0) AS total_stok FROM data_barang");
$stats  = $qCount ? $qCount->fetch_assoc() : ['total_item' => 0, 'total_stok' => 0];

$qPromo = $db->query("SELECT nama, kategori, harga_jual FROM data_barang ORDER BY id_barang DESC LIMIT 3");

$deskripsiAplikasi = "Aplikasi web berbasis PHP OOP modular";
?>

<section class="page-header">
    <h1>Home &amp; Dashboard</h1>
    <p class="subtitle"><?= e(ringkasTeks($deskripsiAplikasi, 95)); ?></p>
</section>

<div class="stats-grid">
    <div class="card stat-card">
        <span class="stat-label">Jenis Barang</span>
        <strong class="stat-value"><?= (int) $stats['total_item']; ?></strong>
    </div>
    <div class="card stat-card">
        <span class="stat-label">Total Stok Tersedia</span>
        <strong class="stat-value"><?= (int) $stats['total_stok']; ?></strong>
    </div>
    <div class="card stat-card">
        <span class="stat-label">Status Modul Barang</span>
        <strong class="stat-value" style="font-size: 1.15rem; margin-top: 8px;">
            <?= isLoggedIn() ? 'Terbuka (Login)' : 'Terkunci (Wajib Login)'; ?>
        </strong>
    </div>
</div>

<div class="card">
    <h2>Simulasi Katalog Promo (Diskon 10%)</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Barang (Ringkas)</th>
                    <th>Kategori</th>
                    <th>Harga Normal</th>
                    <th>Harga Setelah Diskon 10%</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($qPromo && $qPromo->num_rows > 0) : ?>
                    <?php while ($item = $qPromo->fetch_assoc()) : ?>
                        <tr>
                            <td title="<?= e($item['nama']); ?>"><?= e(ringkasTeks($item['nama'], 25)); ?></td>
                            <td><?= e($item['kategori']); ?></td>
                            <td><?= formatRupiah($item['harga_jual']); ?></td>
                            <td><strong><?= formatRupiah(hitungDiskon($item['harga_jual'], 10)); ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4">Belum ada data barang pada database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="action-group">
        <a href="barang" class="btn btn-primary">Kelola Data Barang</a>
        <a href="oop" class="btn btn-secondary">Uji Latihan OOP</a>
        <?php if (!isLoggedIn()) : ?>
            <a href="login" class="btn btn-secondary">Login Sekarang</a>
        <?php endif; ?>
    </div>
</div>