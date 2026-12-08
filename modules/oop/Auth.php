<?php

class Auth
{
    /**
     * Menyimpan data user terautentikasi ke session (tanpa password/hash)
     */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'       => (int) $user['id'],
            'nama'     => $user['nama'],
            'email'    => $user['email'],
            'role'     => $user['role'] ?? 'user',
            'login_at' => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * Menghapus seluruh data session dan cookie session
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Memeriksa apakah pengguna sedang login
     */
    public static function check(): bool
    {
        return isset($_SESSION['user']['id']) && !empty($_SESSION['user']['id']);
    }

    /**
     * Mengambil data user yang sedang login
     */
    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    /**
     * Mengambil role user yang sedang login
     */
    public static function role(): ?string
    {
        return self::check() ? ($_SESSION['user']['role'] ?? 'user') : null;
    }

    /**
     * Memaksa pengguna login sebelum mengakses halaman tertentu
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            setFlash('error', 'Akses dibatasi! Silakan login terlebih dahulu.');
            header('Location: ' . base_url('login'));
            exit;
        }
    }

    /**
     * Membatasi akses halaman hanya untuk role tertentu (misal: 'admin')
     */
    public static function requireRole(string $role): void
    {
        self::requireLogin();

        if (self::role() !== $role) {
            http_response_code(403);
            echo '<div class="card not-found">';
            echo '<h1>403</h1>';
            echo '<h2>Akses Ditolak (Forbidden)</h2>';
            echo '<p>Halaman ini hanya dapat diakses oleh role <strong>' . htmlspecialchars($role, ENT_QUOTES, 'UTF-8') . '</strong>.</p>';
            echo '<a href="' . base_url('auth') . '" class="btn btn-primary" style="margin-top: 14px;">Kembali ke Dashboard</a>';
            echo '</div>';
            require_once ROOT_PATH . '/views/footer.php';
            exit;
        }
    }
}
