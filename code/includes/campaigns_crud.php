<?php
// =====================================================
// CAMPAIGNS CRUD OPERATIONS
// =====================================================

require_once __DIR__ . '/../config/database.php';


// CREATE — Add a new campaign
function createCampaign($campaign_name, $description, $goal_amount) {
    global $conn;

    $sql = "INSERT INTO campaigns (campaign_name, description, goal_amount) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssd", $campaign_name, $description, $goal_amount);

    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return $new_id;
    }
    mysqli_stmt_close($stmt);
    return false;
}


// READ — Get all campaigns
function getAllCampaigns() {
    global $conn;

    $sql = "SELECT * FROM campaigns ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);

    $campaigns = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $campaigns[] = $row;
    }
    return $campaigns;
}


// READ — Get one campaign by ID
function getCampaignById($campaign_id) {
    global $conn;

    $sql = "SELECT * FROM campaigns WHERE campaign_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $campaign_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $campaign = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $campaign;
}


// UPDATE — Edit a campaign
function updateCampaign($campaign_id, $campaign_name, $description, $goal_amount, $status) {
    global $conn;

    $sql = "UPDATE campaigns SET campaign_name = ?, description = ?, goal_amount = ?, status = ? WHERE campaign_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssdsi", $campaign_name, $description, $goal_amount, $status, $campaign_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// UPDATE — Add to raised amount (when someone donates)
function updateRaisedAmount($campaign_id) {
    global $conn;

    $sql = "UPDATE campaigns SET raised_amount = (
                SELECT COALESCE(SUM(amount), 0) FROM donations WHERE campaign_id = ?
            ) WHERE campaign_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $campaign_id, $campaign_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// DELETE — Remove a campaign
function deleteCampaign($campaign_id) {
    global $conn;

    $sql = "DELETE FROM campaigns WHERE campaign_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $campaign_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// SEARCH — Find campaigns by name
function searchCampaigns($search_term) {
    global $conn;

    $search = "%" . $search_term . "%";
    $sql = "SELECT * FROM campaigns WHERE campaign_name LIKE ? OR description LIKE ? ORDER BY campaign_name ASC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $campaigns = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $campaigns[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $campaigns;
}
?>
