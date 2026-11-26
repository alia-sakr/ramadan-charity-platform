<?php
require_once('iDonation.php');

class BasicDonation implements iDonation {
    private $amount;

    public function __construct($amount) {
        $this->amount = $amount;
    }

    public function getDescription() {
        return "Basic Donation";
    }

    public function getAmount() {
        return $this->amount;
    }
}

?>
