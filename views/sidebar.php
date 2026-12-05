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
        <?php if (isLoggedIn()) : ?>
            <a href="logout" class="nav-logout" onclick="return confirm('Keluar dari sesi login?');">Logout (<?= e($_SESSION['user']['username']); ?>)</a>
        <?php else : ?>
            <a href="login" class="<?= active_menu($currentRoute, ['login']); ?>">Login</a>
        <?php endif; ?>
    </nav>
</aside>

<main class="main">
    <?= showFlash(); ?>