<?php
require_once('iPayment.php');

class CashPayment implements iPayment {
    public function pay($amount) {
        echo "Paid $" . $amount . " using Cash.<br>";
    }
}

?>
