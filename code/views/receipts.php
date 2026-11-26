<?php
session_start();
require_once "../config/auth.php";
requireLogin();
require_once "../includes/receipts_crud.php";
$user_id = $_SESSION["user_id"];
$action  = $_GET["action"] ?? "list";
$id      = (int)($_GET["id"] ?? 0);
$receipt = null;
if ($action == "view" && $id > 0) { $receipt = getReceiptById($id); }
$page_title = "Receipts";
include "navbar.php";
?>

<?php if ($action == "view" && $receipt): ?>
    <div class="page-header">
        <h2>🧾 Receipt <?php echo $receipt['receipt_number']; ?></h2>
        <a href="receipts.php" class="btn btn-green">← Back</a>
    </div>
    <div class="detail-box">
        <div class="detail-row">
            <span class="detail-label">Issued To</span>
            <span><?php echo htmlspecialchars($receipt['full_name']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Receipt #</span>
            <span><b><?php echo $receipt['receipt_number']; ?></b></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Date Issued</span>
            <span><?php echo $receipt['issued_date']; ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Total Amount</span>
            <span class="total-amount">$<?php echo number_format($receipt['total_amount'], 2); ?></span>
        </div>
        <?php if ($receipt['donation_id']): ?>
        <div class="detail-row">
            <span class="detail-label">For Donation</span>
            <span>#<?php echo $receipt['donation_id']; ?></span>
        </div>
        <?php endif; ?>
        <?php if ($receipt['order_id']): ?>
        <div class="detail-row">
            <span class="detail-label">For Order</span>
            <span>#<?php echo $receipt['order_id']; ?></span>
        </div>
        <?php endif; ?>
        <?php if ($receipt['notes']): ?>
        <div class="detail-row">
            <span class="detail-label">Notes</span>
            <span><?php echo htmlspecialchars($receipt['notes']); ?></span>
        </div>
        <?php endif; ?>
    </div>

<?php else: ?>
    <div class="page-header">
        <h2>🧾 My Receipts / Invoices</h2>
    </div>
    <?php $receipts = getReceiptsByUser($user_id); ?>
    <div class="table-wrap">
        <table>
            <tr><th>Receipt #</th><th>Amount</th><th>Date</th><th>Notes</th><th>Action</th></tr>
            <?php if (count($receipts) == 0): ?>
                <tr class="empty-row"><td colspan="5">No receipts yet.</td></tr>
            <?php else: ?>
                <?php foreach ($receipts as $r): ?>
                <tr>
                    <td><b><?php echo $r['receipt_number']; ?></b></td>
                    <td><b>$<?php echo number_format($r['total_amount'], 2); ?></b></td>
                    <td><?php echo $r['issued_date']; ?></td>
                    <td><?php echo htmlspecialchars($r['notes']); ?></td>
                    <td><a href="receipts.php?action=view&id=<?php echo $r['receipt_id']; ?>" class="btn btn-blue">View</a></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
<?php endif; ?>

</div></body></html>
