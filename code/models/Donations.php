<?php
// models/Donation.php

class Donation {
    // 1. The data attributes (What a donation contains) 
    public $user_id;
    public $campaign_id;
    public $amount;

    // 2. The methods (What a donation can do) 
    public function saveToDatabase() {
        // This is a simple placeholder to show the concept of saving data 
        return "Successfully saved a donation of $" . $this->amount . " to the database!";
    }

    public function getAllDonations() {
        // This is a simple placeholder to show how data is pulled 
        return "Fetching all donations from the database...";
    }
}
?>