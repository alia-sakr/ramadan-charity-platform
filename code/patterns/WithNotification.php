<?php
require_once('DonationDecorator.php');

class WithNotification extends DonationDecorator {
    public function getDescription() {
        return $this->donation->getDescription() . " + Notification";
    }
}

?>
