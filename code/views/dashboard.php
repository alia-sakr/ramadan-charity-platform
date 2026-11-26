<?php
session_start();
require_once "../config/auth.php";
requireLogin();
require_once "../includes/donations_crud.php";
require_once "../includes/orders_crud.php";
require_once "../includes/receipts_crud.php";
$user_id      = $_SESSION["user_id"];
$my_donations = getDonationsByUser($user_id);
$my_orders    = getOrdersByUser($user_id);
$my_receipts  = getReceiptsByUser($user_id);
$my_total     = 0;
foreach ($my_donations as $d) { $my_total += $d['amount']; }
$page_title = "Dashboard";
include "navbar.php";
?>

<div class="page-header">
    <h2>🏠 My Dashboard</h2>
</div>

<div class="cards">
    <div class="card">
        <p>My Donations</p>
        <h3><?php echo count($my_donations); ?></h3>
    </div>
    <div class="card gold">
        <p>Total Donated</p>
        <h3>$<?php echo number_format($my_total, 0); ?></h3>
    </div>
    <div class="card blue">
        <p>My Orders</p>
        <h3><?php echo count($my_orders); ?></h3>
    </div>
    <div class="card purple">
        <p>My Receipts</p>
        <h3><?php echo count($my_receipts); ?></h3>
    </div>
</div>

<!-- MY DONATIONS -->
<div class="section-header">
    <h3>💚 My Donations</h3>
    <a href="donations.php" class="btn btn-green">+ New Donation</a>
</div>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Campaign</th><th>Amount</th><th>Type</th><th>Date</th><th>Actions</th></tr>
        <?php if (count($my_donations) == 0): ?>
            <tr class="empty-row"><td colspan="6">No donations yet. Make your first donation!</td></tr>
        <?php else: ?>
            <?php foreach ($my_donations as $d): ?>
            <tr>
                <td>#<?php echo $d['donation_id']; ?></td>
                <td><?php echo htmlspecialchars($d['campaign_name'] ?? 'General'); ?></td>
                <td><b>$<?php echo number_format($d['amount'], 2); ?></b></td>
                <td><span class="badge badge-<?php echo $d['donation_type']; ?>"><?php echo ucfirst($d['donation_type']); ?></span></td>
                <td><?php echo date('d M Y', strtotime($d['donated_at'])); ?></td>
                <td>
                    <a href="donations.php?action=edit&id=<?php echo $d['donation_id']; ?>" class="btn btn-blue">Edit</a>
                    <a href="donations.php?action=delete&id=<?php echo $d['donation_id']; ?>" class="btn btn-red"
                       onclick="return confirm('Delete this donation?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

<!-- MY ORDERS -->
<div class="section-header">
    <h3>📦 My Orders</h3>
    <a href="orders.php" class="btn btn-blue">+ New Order</a>
</div>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Date</th><th>Total</th><th>Status</th><th>Actions</th></tr>
        <?php if (count($my_orders) == 0): ?>
            <tr class="empty-row"><td colspan="5">No orders yet.</td></tr>
        <?php else: ?>
            <?php foreach ($my_orders as $o): ?>
            <tr>
                <td>#<?php echo $o['order_id']; ?></td>
                <td><?php echo date('d M Y', strtotime($o['order_date'])); ?></td>
                <td><b>$<?php echo number_format($o['total_amount'], 2); ?></b></td>
                <td><span class="badge badge-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span></td>
                <td>
                    <a href="orders.php?action=view&id=<?php echo $o['order_id']; ?>" class="btn btn-blue">View</a>
                    <a href="orders.php?action=delete&id=<?php echo $o['order_id']; ?>" class="btn btn-red"
                       onclick="return confirm('Delete this order?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

<!-- MY RECEIPTS -->
<div class="section-header">
    <h3>🧾 My Receipts</h3>
    <a href="receipts.php" class="btn btn-orange">View All</a>
</div>
<div class="table-wrap">
    <table>
        <tr><th>Receipt #</th><th>Amount</th><th>Date</th><th>Notes</th><th>Action</th></tr>
        <?php if (count($my_receipts) == 0): ?>
            <tr class="empty-row"><td colspan="5">No receipts yet.</td></tr>
        <?php else: ?>
            <?php foreach ($my_receipts as $r): ?>
            <tr>
                <td><?php echo $r['receipt_number']; ?></td>
                <td><b>$<?php echo number_format($r['total_amount'], 2); ?></b></td>
                <td><?php echo $r['issued_date']; ?></td>
                <td><?php echo htmlspecialchars($r['notes']); ?></td>
                <td><a href="receipts.php?action=view&id=<?php echo $r['receipt_id']; ?>" class="btn btn-blue">View</a></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

</div></body></html>
