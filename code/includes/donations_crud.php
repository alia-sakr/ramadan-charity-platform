<?php
// =====================================================
// DONATIONS CRUD OPERATIONS
// =====================================================

require_once __DIR__ . '/../config/database.php';

// Decorator Pattern
require_once __DIR__ . '/../patterns/BasicDonation.php';
require_once __DIR__ . '/../patterns/WithNotification.php';
require_once __DIR__ . '/../patterns/WithReceipt.php';


// CREATE — Record a new donation
function createDonation($user_id, $campaign_id, $amount, $donation_type = 'general', $message = '') {
    global $conn;

    if (empty($campaign_id)) {
        $campaign_id = null;
    }

    $sql = "INSERT INTO donations (user_id, campaign_id, amount, donation_type, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "iidss", $user_id, $campaign_id, $amount, $donation_type, $message);

    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        if ($campaign_id) {
            require_once __DIR__ . '/campaigns_crud.php';
            updateRaisedAmount($campaign_id);
        }

        // Decorator Pattern — add notification and receipt to the donation
        $donation = new BasicDonation($amount);
        $donation = new WithNotification($donation);
        $donation = new WithReceipt($donation);

        echo $donation->getDescription() . " - $" . $donation->getAmount() . "<br>";

        return $new_id;
    }
    mysqli_stmt_close($stmt);
    return false;
}


// READ — Get all donations (with user and campaign names using JOIN)
function getAllDonations() {
    global $conn;

    $sql = "SELECT d.*, u.full_name, c.campaign_name
            FROM donations d
            JOIN users u ON d.user_id = u.user_id
            LEFT JOIN campaigns c ON d.campaign_id = c.campaign_id
            ORDER BY d.donated_at DESC";

    $result = mysqli_query($conn, $sql);
    $donations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $donations[] = $row;
    }
    return $donations;
}


// READ — Get donations by a specific user
function getDonationsByUser($user_id) {
    global $conn;

    $sql = "SELECT d.*, c.campaign_name
            FROM donations d
            LEFT JOIN campaigns c ON d.campaign_id = c.campaign_id
            WHERE d.user_id = ?
            ORDER BY d.donated_at DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $donations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $donations[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $donations;
}


// READ — Get single donation by ID
function getDonationById($donation_id) {
    global $conn;

    $sql = "SELECT d.*, u.full_name, c.campaign_name
            FROM donations d
            JOIN users u ON d.user_id = u.user_id
            LEFT JOIN campaigns c ON d.campaign_id = c.campaign_id
            WHERE d.donation_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $donation_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $donation = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $donation;
}


// UPDATE — Edit a donation
function updateDonation($donation_id, $amount, $donation_type, $message) {
    global $conn;

    $sql = "UPDATE donations SET amount = ?, donation_type = ?, message = ? WHERE donation_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "dssi", $amount, $donation_type, $message, $donation_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($success) {
        $donation = getDonationById($donation_id);
        if ($donation && $donation['campaign_id']) {
            require_once __DIR__ . '/campaigns_crud.php';
            updateRaisedAmount($donation['campaign_id']);
        }
    }

    return $success;
}


// DELETE — Remove a donation
function deleteDonation($donation_id) {
    global $conn;
    $donation = getDonationById($donation_id);
    $campaign_id = $donation ? $donation['campaign_id'] : null;

    $sql = "DELETE FROM donations WHERE donation_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $donation_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($success && $campaign_id) {
        require_once __DIR__ . '/campaigns_crud.php';
        updateRaisedAmount($campaign_id);
    }

    return $success;
}


// EXTRA — Get total of all donations
function getTotalDonations() {
    global $conn;

    $sql = "SELECT SUM(amount) as total FROM donations";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}


// EXTRA — Get total by donation type
function getTotalByType($type) {
    global $conn;

    $sql = "SELECT SUM(amount) as total FROM donations WHERE donation_type = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $type);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row['total'] ?? 0;
}
?>
