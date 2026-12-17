<?php

namespace Praktikum;
require_once('./payment.php');

class VirtualAccount implements PaymentInterface {

    public function pay() {
        return "bayar via Virtual Account";
    }
}