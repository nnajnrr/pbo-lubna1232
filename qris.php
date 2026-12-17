<?php

namespace Praktikum;
require_once('./payment.php');

class Qris implements PaymentInterface  {

    public function pay() {
        return "bayar via Qris";
    }
}