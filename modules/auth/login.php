<?php
if (Auth::check()) {
    header('Location: ' . base_url('auth'));
    exit;
}

$db    = new Database();
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $user = $db->findUserByEmail($email);

        if ($user && !empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
            Auth::login($user);
            setFlash('success', 'Login berhasil! Selamat datang, ' . $user['nama'] . '.');
            header('Location: ' . base_url('auth'));
            exit;
        } else {
            // Pesan umum agar tidak membocorkan apakah email terdaftar atau tidak
            $error = 'Email atau password salah.';
        }
    }
}
?>

<section class="page-header">
    <h1>Login Pengguna</h1>
    <p class="subtitle">Masuk menggunakan email dan password akun yang telah terdaftar.</p>
</section>

<div class="card">
    <?php if ($error !== '') : ?>
        <div class="alert alert-error"><?= e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="login" class="form-grid">
        <div class="input">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?= e($email); ?>" placeholder="contoh@domain.com" required>
        </div>

        <div class="input">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>

        <div class="action-group">
            <button type="submit" class="btn btn-primary">Masuk</button>
            <a href="register" class="btn btn-secondary">Daftar Akun Baru</a>
        </div>
    </form>
</div>