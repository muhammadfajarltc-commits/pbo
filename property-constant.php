<?php
namespace Pbo\Marketplace;

class produk {

    //property
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    //constant
    public const PAJAK = 0.11; // 11%

    public function __construct() {
    }

    //setter
    public function setKode(string $kode) {
        $this->kode = $kode;
        return $this;
    }

    public function setNama(string $nama) {
        $this->nama = $nama;
        return $this;
    }

    public function setHarga(int $harga) {
        if ($harga <= 0) {
            echo "harga tidak boleh 0";
            exit();
        }
        $this->harga = $harga;
        return $this;
    }

    public function setStok(int $stok) {
        if ($stok <= 0) {
            echo "stok tidak boleh 0";
            exit();
        }
        $this->stok = $stok;
        return $this;
    }

    //getter
    public function getKode(): string {
        return $this->kode;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getHarga(): int {
        return $this->harga;
    }

    public function getStok(): int {
        return $this->stok;
    }

    public function pajak(): float {
        return $this->harga * self::PAJAK;
    }

    public function total(): float {
        return $this->harga + $this->pajak();
    }
}