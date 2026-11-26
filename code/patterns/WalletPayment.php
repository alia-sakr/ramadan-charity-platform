<?php
require_once('iPayment.php');

class WalletPayment implements iPayment {
    public function pay($amount) {
        echo "Paid $" . $amount . " using Wallet.<br>";
    }
}

?>
