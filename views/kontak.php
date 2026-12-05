<?php
$emailInput = '';
$namaInput  = '';
$pesanInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaInput  = trim($_POST['nama'] ?? '');
    $emailInput = trim($_POST['email'] ?? '');
    $pesanInput = trim($_POST['pesan'] ?? '');

    if ($namaInput === '' || $emailInput === '' || $pesanInput === '') {
        setFlash('error', 'Semua kolom formulir kontak wajib diisi.');
        header('Location: ' . base_url('kontak'));
        exit;
    } elseif (!validasiEmail($emailInput)) {
        setFlash('error', 'Alamat email "' . $emailInput . '" tidak valid menurut fungsi validasiEmail().');
        header('Location: ' . base_url('kontak'));
        exit;
    } else {
        $ringkasan = ringkasTeks($pesanInput, 35);
        setFlash('success', 'Pesan dari ' . $namaInput . ' (' . $emailInput . ') diterima. Ringkasan: "' . $ringkasan . '"');
        header('Location: ' . base_url('kontak'));
        exit;
    }
}
?>

<section class="page-header">
    <h1>Kontak &amp; Uji Validasi</h1>
</section>

<div class="card">
    <form method="post" action="kontak" class="form-grid">
        <div class="input">
            <label for="nama">Nama Pengirim</label>
            <input type="text" id="nama" name="nama" value="<?= e($namaInput); ?>" placeholder="Masukkan nama Anda">
        </div>
        <div class="input">
            <label for="email">Alamat Email</label>
            <input type="text" id="email" name="email" value="<?= e($emailInput); ?>" placeholder="contoh@domain.com">
        </div>
        <div class="input">
            <label for="pesan">Pesan</label>
            <textarea id="pesan" name="pesan" rows="4" placeholder="Tulis pesan lengkap Anda..."><?= e($pesanInput); ?></textarea>
        </div>
        <div class="submit">
            <button type="submit" class="btn btn-primary">Kirim &amp; Validasi</button>
        </div>
    </form>
</div>