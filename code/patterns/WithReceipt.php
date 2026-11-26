<?php
require_once('DonationDecorator.php');

class WithReceipt extends DonationDecorator {
    public function getDescription() {
        return $this->donation->getDescription() . " + Receipt";
    }
}

?>
