<?php

/**
 * Menghasilkan URL lengkap aplikasi berdasarkan BASE_URL
 */
function base_url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

/**
 * Menandai menu navigasi aktif berdasarkan rute yang sedang dibuka
 */
function active_menu(string $currentRoute, array $targets): string
{
    return in_array($currentRoute, $targets, true) ? 'active' : '';
}

/**
 * Menentukan atribut selected pada elemen <option> (dari ubah.php lama)
 */
function is_select($var, $val): string
{
    return ($var == $val) ? 'selected="selected"' : '';
}

/**
 * Escape output HTML untuk mencegah celah XSS
 */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/* ==========================================================================
   4 FUNCTION HELPER UTAMA
   ========================================================================== */

/**
 * 1. Mengubah angka nominal menjadi format mata uang Rupiah
 */
function formatRupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/**
 * 2. Menghitung harga akhir setelah dikurangi persentase diskon
 */
function hitungDiskon($harga, float $persenDiskon): float
{
    $harga    = (float) $harga;
    $persen   = max(0.0, min(100.0, $persenDiskon));
    $potongan = $harga * ($persen / 100);
    return $harga - $potongan;
}

/**
 * 3. Memvalidasi format alamat email
 */
function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * 4. Memotong teks panjang menjadi ringkasan dengan elipsis (...)
 */
function ringkasTeks(string $teks, int $maksKarakter = 40): string
{
    $teksBersih = trim(strip_tags($teks));
    if (mb_strlen($teksBersih) <= $maksKarakter) {
        return $teksBersih;
    }
    return rtrim(mb_substr($teksBersih, 0, $maksKarakter)) . '...';
}

/* ==========================================================================
   HELPER FLASH MESSAGE (NOTIFIKASI CRUD) & AUTENTIKASI SEDERHANA
   ========================================================================== */

/**
 * Menyimpan pesan notifikasi sukses/gagal sementara ke session
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash_message'] = [
        'type'    => $type, // 'success' atau 'error'
        'message' => $message,
    ];
}

/**
 * Menampilkan dan langsung menghapus pesan notifikasi dari session
 */
function showFlash(): string
{
    if (!isset($_SESSION['flash_message'])) {
        return '';
    }

    $flash = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);

    $typeClass = ($flash['type'] === 'success') ? 'alert-success' : 'alert-error';
    return '<div class="alert ' . $typeClass . '">' . e($flash['message']) . '</div>';
}

/**
 * Memeriksa status login pengguna
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}
