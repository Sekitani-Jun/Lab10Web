<?php

class Mahasiswa
{
    private string $nim;
    private string $nama;
    private string $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi(string $programStudiBaru): void
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData(): array
    {
        return [
            'nim'           => $this->nim,
            'nama'          => $this->nama,
            'program_studi' => $this->programStudi,
        ];
    }
}
