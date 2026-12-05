<?php

/* Untuk Latihan Pengayaan A (modules/oop/pengayaan.php) */
class Produk
{
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    public function __construct(string $kode, string $nama, int $harga, int $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = max(0, $harga);
        $this->stok  = max(0, $stok);
    }

    public function ubahHarga(int $hargaBaru): void
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok(int $jumlah): void
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function tampilkanInfo(): array
    {
        return [
            'kode'  => $this->kode,
            'nama'  => $this->nama,
            'harga' => 'Rp ' . number_format($this->harga, 0, ',', '.'),
            'stok'  => $this->stok,
        ];
    }
}
