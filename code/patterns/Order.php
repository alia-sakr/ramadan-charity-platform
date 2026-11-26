<?php
require_once('iPayment.php');

class Order {
    private $payment;

    public function setPayment(iPayment $payment) {
        $this->payment = $payment;
    }

    public function checkout($amount) {
        $this->payment->pay($amount);
    }
}

?>
