<?php

namespace pbo\Marketplace;

class Product {

    //property
    public string $kode;
    public string $nama;
    public int $harga;
    public int $stok;

    //constant
    public const PAJAK = 0.11;

    public function __construct(string $kode, string $nama, int $harga, int $stok) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function pajak() {
        return self::PAJAK * 100; //11
    }

    public function total() {
        return $this->harga + ($this->harga * self::PAJAK);
    }
}

//object
$product = new Product('p001', 'laptop', 10000000, 5);

//hasil
echo "Product: " . $product->nama;
echo "<br>";
echo "Harga: " . $product->harga;
echo "<br>";
echo "Stok: " . $product->stok;
echo "<br>";
echo "Pajak: " . $product->pajak() . "%";
echo "<br><br>";
echo "Total setelah pajak: Rp." . $product->total();