<?php
require_once('iDonation.php');

abstract class DonationDecorator implements iDonation {
    protected $donation;

    public function __construct(iDonation $donation) {
        $this->donation = $donation;
    }

    public function getDescription() {
        return $this->donation->getDescription();
    }

    public function getAmount() {
        return $this->donation->getAmount();
    }
}

?>
