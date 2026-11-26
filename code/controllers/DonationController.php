<?php
// controllers/DonationController.php

class DonationController {
    
    // This function handles the request when someone wants to submit a donation
    public function submitDonation($amountInput) {
        
        // 1. We create a new instance of our model
        require_once __DIR__ . '/../models/Donation.php';
        $myDonationModel = new Donation();
        
        // 2. We pass the user's input data into the model
        $myDonationModel->amount = $amountInput;
        
        // 3. We call the model's function to process the save
        $statusMessage = $myDonationModel->saveToDatabase();
        
        // 4. We send the result back to the user (The View layer)
        return "Controller says: " . $statusMessage;
    }
}
?>