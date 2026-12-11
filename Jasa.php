<?php

namespace Pbo\marketplace;

require_once ('./PropertyConstan.php');
require_once ('./Payment.php');

use Pbo\marketplace\produk;
use Pbo\marketplace\Payment;

class Jasa {

    use produk;

    public function payment(Payment $payment) {
        
        return $payment->pay();
    }
}