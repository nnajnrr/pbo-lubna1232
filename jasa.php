<?php

namespace Praktikum;

require_once('./produk.php');
require_once('./payment.php');

use Praktikum\Produk;

class Jasa extends Produk {

    public function payment(PaymentInterface  $payment) {

return $payment->pay();
    }
}