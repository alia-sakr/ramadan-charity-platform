<?php
// =====================================================
// RECEIPTS CRUD OPERATIONS
// =====================================================

require_once __DIR__ . '/../config/database.php';


// CREATE — Generate a new receipt
function createReceipt($user_id, $donation_id, $order_id, $total_amount, $notes = '') {
    global $conn;

    // Generate a unique receipt number: RCP-YEAR-XXXXX
    $receipt_number = 'RCP-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
    $issued_date = date('Y-m-d');

    if (empty($donation_id)) $donation_id = null;
    if (empty($order_id)) $order_id = null;

    $sql = "INSERT INTO receipts (user_id, donation_id, order_id, receipt_number, total_amount, issued_date, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiisdss", $user_id, $donation_id, $order_id, $receipt_number, $total_amount, $issued_date, $notes);

    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return $new_id;
    }
    mysqli_stmt_close($stmt);
    return false;
}


// READ — Get all receipts (with user name)
function getAllReceipts() {
    global $conn;

    $sql = "SELECT r.*, u.full_name
            FROM receipts r
            JOIN users u ON r.user_id = u.user_id
            ORDER BY r.issued_date DESC";

    $result = mysqli_query($conn, $sql);
    $receipts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $receipts[] = $row;
    }
    return $receipts;
}


// READ — Get receipts for a specific user
function getReceiptsByUser($user_id) {
    global $conn;

    $sql = "SELECT * FROM receipts WHERE user_id = ? ORDER BY issued_date DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $receipts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $receipts[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $receipts;
}


// READ — Get single receipt by ID
function getReceiptById($receipt_id) {
    global $conn;

    $sql = "SELECT r.*, u.full_name
            FROM receipts r
            JOIN users u ON r.user_id = u.user_id
            WHERE r.receipt_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $receipt_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $receipt = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $receipt;
}


// UPDATE — Edit a receipt
function updateReceipt($receipt_id, $total_amount, $notes) {
    global $conn;

    $sql = "UPDATE receipts SET total_amount = ?, notes = ? WHERE receipt_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "dsi", $total_amount, $notes, $receipt_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// DELETE — Remove a receipt
function deleteReceipt($receipt_id) {
    global $conn;

    $sql = "DELETE FROM receipts WHERE receipt_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $receipt_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// SEARCH — Find receipts by receipt number or user name
function searchReceipts($search_term) {
    global $conn;

    $search = "%" . $search_term . "%";
    $sql = "SELECT r.*, u.full_name
            FROM receipts r
            JOIN users u ON r.user_id = u.user_id
            WHERE r.receipt_number LIKE ? OR u.full_name LIKE ?
            ORDER BY r.issued_date DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $receipts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $receipts[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $receipts;
}
?>
