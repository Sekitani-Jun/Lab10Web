<?php
if (isLoggedIn()) {
    header('Location: ' . base_url('barang'));
    exit;
}

// Kredensial simulasi autentikasi 
$validUser = 'admin';
$validPass = 'admin123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === $validUser && $password === $validPass) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'username' => $username,
            'login_at' => date('Y-m-d H:i:s'),
        ];
        setFlash('success', 'Login berhasil! Selamat datang, ' . $username . '.');
        header('Location: ' . base_url('barang'));
        exit;
    } else {
        setFlash('error', 'Username atau password salah.');
        header('Location: ' . base_url('login'));
        exit;
    }
}
?>

<section class="page-header">
    <h1>Login Pengguna</h1>
    <p class="subtitle">Masuk untuk membuka akses modul CRUD Data Barang.</p>
</section>

<div class="card">
    <form method="post" action="login" class="form-grid">
        <div class="input">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="input">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        <div class="submit">
            <button type="submit" class="btn btn-primary">Masuk</button>
        </div>
    </form>
</div>