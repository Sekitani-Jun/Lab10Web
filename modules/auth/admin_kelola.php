<?php
Auth::requireRole('admin');

$db    = new Database();
$users = $db->getAll('users', 'id DESC');
?>

<section class="page-header">
    <h1>Panel Admin — Kelola Pengguna</h1>
    <p class="subtitle">Halaman khusus dengan pembatasan akses <code>Auth::requireRole('admin')</code>.</p>
</section>

<div class="card table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)) : ?>
                <?php foreach ($users as $u) : ?>
                    <tr>
                        <td><?= (int) $u['id']; ?></td>
                        <td><?= e($u['nama']); ?></td>
                        <td><?= e($u['email']); ?></td>
                        <td><strong><?= e($u['role']); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4">Belum ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>