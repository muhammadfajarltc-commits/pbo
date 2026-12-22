<?php
namespace Pbo\Marketplace;

require_once __DIR__ . '/property-constant.php';

class Jasa extends Produk {
    public const PAJAK = 0.11;

    public function payment (Payment $payment) {
        return $payment->pay ();
    }
}