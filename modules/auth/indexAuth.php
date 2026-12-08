<?php
Auth::requireLogin();
$user = Auth::user();
?>

<section class="page-header">
    <h1>Dashboard Autentikasi</h1>
    <p class="subtitle">Halaman terproteksi yang hanya dapat diakses setelah login berhasil.</p>
</section>

<div class="card">
    <h2>Informasi Sesi Aktif</h2>
    <table class="table-detail" style="margin-top: 12px;">
        <tr>
            <th>ID Pengguna</th>
            <td><?= (int) $user['id']; ?></td>
        </tr>
        <tr>
            <th>Nama Lengkap</th>
            <td><?= e($user['nama']); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= e($user['email']); ?></td>
        </tr>
        <tr>
            <th>Role Akses</th>
            <td><strong><?= e(strtoupper($user['role'])); ?></strong></td>
        </tr>
        <tr>
            <th>Waktu Login</th>
            <td><?= e($user['login_at']); ?></td>
        </tr>
    </table>

    <div class="action-group" style="margin-top: 18px;">
        <a href="barang" class="btn btn-primary">Kelola Data Barang</a>
        <?php if (Auth::role() === 'admin') : ?>
            <a href="admin/kelola" class="btn btn-warning">Panel Admin (Kelola)</a>
        <?php endif; ?>
        <a href="logout" class="btn btn-danger" onclick="return confirm('Keluar dari sesi login?');">Logout</a>
    </div>
</div>