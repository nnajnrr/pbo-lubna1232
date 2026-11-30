<?php

namespace Praktikum\Produk;

require_once('./produk.php');

use Praktikum\Produk;

class Jasa extends Produk {

    public function payment($tipe) {

        return match ($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "hanya bisa virtual account dan qris"
        };
    }
}