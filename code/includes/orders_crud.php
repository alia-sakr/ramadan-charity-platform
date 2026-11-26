<?php
// =====================================================
// ORDERS & ORDER DETAILS CRUD OPERATIONS
// =====================================================

require_once __DIR__ . '/../config/database.php';

// Strategy Pattern
require_once __DIR__ . '/../patterns/Order.php';
require_once __DIR__ . '/../patterns/CashPayment.php';
require_once __DIR__ . '/../patterns/CardPayment.php';
require_once __DIR__ . '/../patterns/WalletPayment.php';


// =====================================================
// ORDERS
// =====================================================

// CREATE — Place a new order
function createOrder($user_id, $total_amount, $delivery_address = '', $payment_method = 'cash') {
    global $conn;

    $sql = "INSERT INTO orders (user_id, total_amount, delivery_address, status) VALUES (?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ids", $user_id, $total_amount, $delivery_address);

    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        // Strategy Pattern — choose payment method
        $order = new Order();

        if ($payment_method == 'card') {
            $order->setPayment(new CardPayment());
        } elseif ($payment_method == 'wallet') {
            $order->setPayment(new WalletPayment());
        } else {
            $order->setPayment(new CashPayment());
        }

        $order->checkout($total_amount);

        return $new_id;
    }
    mysqli_stmt_close($stmt);
    return false;
}


// READ — Get all orders (with user name using JOIN)
function getAllOrders() {
    global $conn;

    $sql = "SELECT o.*, u.full_name
            FROM orders o
            JOIN users u ON o.user_id = u.user_id
            ORDER BY o.order_date DESC";

    $result = mysqli_query($conn, $sql);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    return $orders;
}


// READ — Get orders for a specific user
function getOrdersByUser($user_id) {
    global $conn;

    $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $orders;
}


// READ — Get single order by ID
function getOrderById($order_id) {
    global $conn;

    $sql = "SELECT o.*, u.full_name
            FROM orders o
            JOIN users u ON o.user_id = u.user_id
            WHERE o.order_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $order_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $order;
}


// UPDATE — Change order status
function updateOrderStatus($order_id, $status) {
    global $conn;

    $sql = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $order_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// DELETE — Remove an order
function deleteOrder($order_id) {
    global $conn;

    $sql = "DELETE FROM orders WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $order_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// =====================================================
// ORDER DETAILS
// =====================================================

// CREATE — Add an item to an order
function addOrderDetail($order_id, $item_name, $quantity, $unit_price) {
    global $conn;

    $subtotal = $quantity * $unit_price;

    $sql = "INSERT INTO order_details (order_id, item_name, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isidd", $order_id, $item_name, $quantity, $unit_price, $subtotal);

    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return $new_id;
    }
    mysqli_stmt_close($stmt);
    return false;
}


// READ — Get all details for an order
function getOrderDetails($order_id) {
    global $conn;

    $sql = "SELECT * FROM order_details WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $order_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $details = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $details[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $details;
}


// DELETE — Remove an item from an order
function deleteOrderDetail($detail_id) {
    global $conn;

    $sql = "DELETE FROM order_details WHERE detail_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $detail_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}
?>
