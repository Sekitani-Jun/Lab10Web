<?php
$profil = [
    'nama'        => 'Jumari',
    'prodi'       => 'Teknik Informatika',
    'universitas' => 'Universitas Pelita Bangsa',
    'email'       => 'jumari@pelitabangsa.ac.id',
    'topik'       => 'PHP OOP dan Framework Modular',
];
?>

<section class="page-header">
    <h1>Profil Mahasiswa</h1>
    <p class="subtitle">Implementasi PHP OOP dan arsitektur modular berbasis class library</p>
</section>

<div class="card">
    <table class="table-detail">
        <tr>
            <th>Nama Lengkap</th>
            <td><?= e($profil['nama']); ?></td>
        </tr>
        <tr>
            <th>Program Studi</th>
            <td><?= e($profil['prodi']); ?></td>
        </tr>
        <tr>
            <th>Institusi</th>
            <td><?= e($profil['universitas']); ?></td>
        </tr>
        <tr>
            <th>Email Kontak</th>
            <td>
                <?= e($profil['email']); ?>
                <?php if (validasiEmail($profil['email'])) : ?>
                    <span class="badge-valid">Format Valid</span>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>Topik Praktikum</th>
            <td><?= e($profil['topik']); ?></td>
        </tr>
    </table>
</div>