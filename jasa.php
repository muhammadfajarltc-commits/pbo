<?php

namespace Pbo\Marketplace;

require_once __DIR__ . '/property_constant.php';

class Jasa extends Produk
{
    public function payment(string $tipe)
    {
        return match ($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "hanya bisa virtual account dan qris",
        };
    }
}