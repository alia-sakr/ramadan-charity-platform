<?php
session_start();
require_once "../config/auth.php";
requireLogin();
require_once "../includes/orders_crud.php";
$user_id = $_SESSION["user_id"];
$error = ""; $success = "";
$action = $_GET["action"] ?? "add";
$id     = (int)($_GET["id"] ?? 0);

// DELETE
if ($action == "delete" && $id > 0) {
    deleteOrder($id);
    header("Location: dashboard.php"); exit();
}

// VIEW
$view_order = null; $order_items = [];
if ($action == "view" && $id > 0) {
    $view_order  = getOrderById($id);
    $order_items = getOrderDetails($id);
}

// SUBMIT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name        = trim($_POST["item_name"]);
    $quantity         = $_POST["quantity"];
    $unit_price       = $_POST["unit_price"];
    $delivery_address = trim($_POST["delivery_address"]);
    $payment_method   = $_POST["payment_method"];
    if (empty($item_name)) {
        $error = "Item name is required.";
    } elseif (empty($delivery_address)) {
        $error = "Delivery address is required.";
    } elseif (!is_numeric($quantity) || (int)$quantity <= 0) {
        $error = "Quantity must be a positive number. Cannot be zero or negative.";
    } elseif (!is_numeric($unit_price) || $unit_price <= 0) {
        $error = "Price must be a positive number. Cannot be zero or negative.";
    } else {
        $total    = $quantity * $unit_price;
        $order_id = createOrder($user_id, $total, $delivery_address, $payment_method);
        if ($order_id) {
            addOrderDetail($order_id, $item_name, (int)$quantity, (float)$unit_price);
            $success = "✔ Order placed successfully! Order ID: <b>#$order_id</b>";
        } else { $error = "Something went wrong. Please try again."; }
    }
}
$page_title = "Orders";
include "navbar.php";
?>

<?php if ($action == "view" && $view_order): ?>
    <div class="page-header">
        <h2>📦 Order #<?php echo $view_order['order_id']; ?></h2>
        <a href="dashboard.php" class="btn btn-green">← Back</a>
    </div>
    <div class="detail-box">
        <div class="detail-row">
            <span class="detail-label">Customer</span>
            <span><?php echo htmlspecialchars($view_order['full_name']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Date</span>
            <span><?php echo date('d M Y', strtotime($view_order['order_date'])); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span><span class="badge badge-<?php echo $view_order['status']; ?>"><?php echo ucfirst($view_order['status']); ?></span></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Address</span>
            <span><?php echo htmlspecialchars($view_order['delivery_address']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Total</span>
            <span class="total-amount">$<?php echo number_format($view_order['total_amount'], 2); ?></span>
        </div>
    </div>
    <br>
    <h3 style="color:#2e7d32;margin-bottom:12px">Items Ordered</h3>
    <div class="table-wrap" style="max-width:620px">
        <table>
            <tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr>
            <?php foreach ($order_items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                <td><b>$<?php echo number_format($item['subtotal'], 2); ?></b></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

<?php else: ?>
    <div class="page-header">
        <h2>📦 Place a New Order</h2>
        <a href="dashboard.php" class="btn btn-green">← Back</a>
    </div>
    <?php if ($error   != ""): ?><div class="msg-err"><?php echo $error;   ?></div><?php endif; ?>
    <?php if ($success != ""): ?><div class="msg-ok" ><?php echo $success; ?></div><?php endif; ?>
    <div class="form-box">
    <form method="POST" action="">
        <label>Item Name</label>
        <input type="text" name="item_name" placeholder="e.g. Ramadan Food Basket"
               value="<?php echo htmlspecialchars($_POST['item_name'] ?? ''); ?>" required>
        <label>Quantity</label>
        <input type="number" name="quantity" min="1"
               value="<?php echo htmlspecialchars($_POST['quantity'] ?? '1'); ?>" required>
        <label>Unit Price ($)</label>
        <input type="number" name="unit_price" step="0.01" min="0.01" placeholder="Price per item"
               value="<?php echo htmlspecialchars($_POST['unit_price'] ?? ''); ?>" required>
        <label>Delivery Address</label>
        <textarea name="delivery_address" placeholder="Enter your full delivery address" required><?php echo htmlspecialchars($_POST['delivery_address'] ?? ''); ?></textarea>
        <label>Payment Method</label>
        <select name="payment_method">
            <option value="cash"  >💵 Cash on Delivery</option>
            <option value="card"  >💳 Credit / Debit Card</option>
            <option value="wallet">👜 Wallet</option>
        </select>
        <br>
        <button type="submit" class="submit-btn">📦 Place Order</button>
        <a href="dashboard.php" class="cancel-link">Cancel</a>
    </form>
    </div>
<?php endif; ?>

</div></body></html>
