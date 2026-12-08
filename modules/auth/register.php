<?php
if (Auth::check()) {
    header('Location: ' . base_url('auth'));
    exit;
}

$db    = new Database();
$error = '';
$nama  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama            = trim($_POST['nama'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($nama === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!validasiEmail($email)) {
        $error = 'Format alamat email tidak valid.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal harus terdiri dari 8 karakter.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif ($db->findUserByEmail($email) !== null) {
        $error = 'Email sudah terdaftar. Silakan gunakan email lain atau login.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($db->registerUser($nama, $email, $passwordHash)) {
            setFlash('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
            header('Location: ' . base_url('login'));
            exit;
        } else {
            $error = 'Terjadi kesalahan saat menyimpan data registrasi.';
        }
    }
}
?>

<section class="page-header">
    <h1>Registrasi Akun</h1>
    <p class="subtitle">Daftar akun baru untuk mengakses dashboard dan modul terproteksi.</p>
</section>

<div class="card">
    <?php if ($error !== '') : ?>
        <div class="alert alert-error"><?= e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="register" class="form-grid">
        <div class="input">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama); ?>" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="input">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?= e($email); ?>" placeholder="contoh@domain.com" required>
        </div>

        <div class="input">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
        </div>

        <div class="input">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="6" placeholder="Ulangi password" required>
        </div>

        <div class="action-group">
            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
            <a href="login" class="btn btn-secondary">Sudah punya akun? Login</a>
        </div>
    </form>
</div>