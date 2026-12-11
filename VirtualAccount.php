<?php

namespace Pbo\marketplace;

require_once ('./Payment.php');

use Pbo\marketplace\Payment;

class VirtualAccount extends Payment {
    
    public function pay() {
        return "bayar via virtual account";
    }

}