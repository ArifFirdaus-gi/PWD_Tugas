<?php

class Hewan {
    private string $nama;
    private int $umur;

    public function __construct(string $nama = "", int $umur = 0) {
        $this->setNama($nama);
        $this->setUmur($umur);
    }

    // Setter & Getter untuk nama
    public function setNama(string $nama): void {
        $this->nama = trim($nama);
    }

    public function getNama(): string {
        return $this->nama;
    }

    // Setter & Getter untuk umur
    public function setUmur(int $umur): void {
        $this->umur = max(0, $umur); // Mencegah umur negatif
    }

    public function getUmur(): int {
        return $this->umur;
    }

    // Method umum untuk menampilkan informasi dasar hewan
    public function tampilkanInfo(string $jenis, string $suara): string {
        return "Nama: {$this->getNama()} | Umur: {$this->getUmur()} tahun | Jenis: {$jenis} | Suara: {$suara}";
    }
}