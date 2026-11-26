<?php
require_once('iPayment.php');

class CardPayment implements iPayment {
    public function pay($amount) {
        echo "Paid $" . $amount . " using Card.<br>";
    }
}

?>
