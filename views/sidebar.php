<aside class="sidebar">
    <div class="sidebar-title">Menu Navigasi</div>
    <nav class="sidebar-nav">
        <a href="home" class="<?= active_menu($currentRoute, ['home', 'dashboard']); ?>">Home</a>
        <a href="barang" class="<?= active_menu($currentRoute, ['barang', 'barang/list', 'barang/add', 'barang/edit']); ?>">Data Barang</a>
        <a href="kategori" class="<?= active_menu($currentRoute, ['kategori', 'kategori/index', 'kategori/tambah', 'kategori/ubah']); ?>">Kategori</a>
        <a href="oop" class="<?= active_menu($currentRoute, ['oop']); ?>">Latihan OOP</a>
        <a href="pengayaan" class="<?= active_menu($currentRoute, ['pengayaan']); ?>">Pengayaan</a>
        <a href="profil" class="<?= active_menu($currentRoute, ['profil']); ?>">Profil</a>
        <a href="kontak" class="<?= active_menu($currentRoute, ['kontak']); ?>">Kontak</a>

        <?php if (Auth::check()) : ?>
            <a href="auth" class="<?= active_menu($currentRoute, ['auth', 'auth/dashboard']); ?>">Dashboard Auth</a>
            <?php if (Auth::role() === 'admin') : ?>
                <a href="admin/kelola" class="<?= active_menu($currentRoute, ['admin/kelola']); ?>">Kelola Admin</a>
            <?php endif; ?>
            <a href="logout" class="nav-logout" onclick="return confirm('Keluar dari sesi login?');">
                Logout (<?= e(Auth::user()['nama']); ?>)
            </a>
        <?php else : ?>
            <a href="login" class="<?= active_menu($currentRoute, ['login', 'auth/login']); ?>">Login</a>
            <a href="register" class="<?= active_menu($currentRoute, ['register', 'auth/register']); ?>">Register</a>
        <?php endif; ?>
    </nav>
</aside>

<main class="main">
    <?= showFlash(); ?>