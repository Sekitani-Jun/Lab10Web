<?php

class Mobil
{
    private string $warna;
    private string $merk;
    private int $harga;

    public function __construct(string $warna = 'Biru', string $merk = 'BMW', int $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna(string $warnaBaru): void
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo(): string
    {
        $merk  = htmlspecialchars($this->merk, ENT_QUOTES, 'UTF-8');
        $warna = htmlspecialchars($this->warna, ENT_QUOTES, 'UTF-8');
        $harga = number_format($this->harga, 0, ',', '.');

        return "Merk: <strong>{$merk}</strong> | Warna: <strong>{$warna}</strong> | Harga: <strong>Rp {$harga}</strong>";
    }
}
