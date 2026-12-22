<?php
require('./jasa.php');
require('./VirtualAccount.php');
require('./Qris.php');

use Pbo\Marketplace\jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

//object
$produk = new jasa();

$produk->setKode('P0001')
        ->setNama('Laptop')
        ->setHarga(1000000)
        ->setStok(5);

//hasil
echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: ". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak(). "%";
echo "<br/>";

echo "Total Harga Setelah Pajak: Rp". $produk->total();

echo "<br>";
echo "Metode Pembayaran: ". $produk -> payment(new VirtualAccount());

echo "<br>";
echo "Metode Pembayaran: ". $produk -> payment(new Qris());