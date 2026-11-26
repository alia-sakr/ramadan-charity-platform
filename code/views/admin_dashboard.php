<?php
session_start();
require_once "../config/auth.php";
requireAdmin();
require_once "../includes/users_crud.php";
require_once "../includes/donations_crud.php";
require_once "../includes/orders_crud.php";
require_once "../includes/campaigns_crud.php";
$success = "";
$action  = $_GET["action"] ?? "";
$id      = (int)($_GET["id"] ?? 0);
if ($action == "delete_user"     && $id > 0) { deleteUser($id);     $success = "User deleted.";     }
if ($action == "delete_donation" && $id > 0) { deleteDonation($id); $success = "Donation deleted."; }
if ($action == "delete_order"    && $id > 0) { deleteOrder($id);    $success = "Order deleted.";    }
if ($action == "delete_campaign" && $id > 0) { deleteCampaign($id); $success = "Campaign deleted."; }
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_status"])) {
    updateOrderStatus((int)$_POST["order_id"], $_POST["status"]);
    $success = "Order status updated.";
}
$all_users     = getAllUsers();
$all_donations = getAllDonations();
$all_orders    = getAllOrders();
$all_campaigns = getAllCampaigns();
$total_donated = getTotalDonations();
$page_title    = "Admin Dashboard";
include "navbar.php";
?>

<div class="page-header">
    <h2>⚙ Admin Dashboard</h2>
</div>

<?php if ($success != ""): ?><div class="msg-ok"><?php echo $success; ?></div><?php endif; ?>

<div class="cards">
    <div class="card"><p>Total Users</p><h3><?php echo count($all_users); ?></h3></div>
    <div class="card gold"><p>Total Donated</p><h3>$<?php echo number_format($total_donated, 0); ?></h3></div>
    <div class="card blue"><p>Total Orders</p><h3><?php echo count($all_orders); ?></h3></div>
    <div class="card purple"><p>Campaigns</p><h3><?php echo count($all_campaigns); ?></h3></div>
</div>

<!-- ALL USERS -->
<div class="section-header"><h3>👥 All Users</h3></div>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th><th>Delete</th></tr>
        <?php foreach ($all_users as $u): ?>
        <tr>
            <td>#<?php echo $u['user_id']; ?></td>
            <td><?php echo htmlspecialchars($u['full_name']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo htmlspecialchars($u['phone'] ?? '—'); ?></td>
            <td><span class="badge badge-<?php echo $u['role']; ?>"><?php echo ucfirst($u['role']); ?></span></td>
            <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
            <td>
                <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
                    <a href="?action=delete_user&id=<?php echo $u['user_id']; ?>" class="btn btn-red"
                       onclick="return confirm('Delete this user?')">Delete</a>
                <?php else: ?><span style="color:#aaa">You</span><?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<!-- ALL DONATIONS -->
<div class="section-header"><h3>💚 All Donations</h3></div>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Donor</th><th>Campaign</th><th>Amount</th><th>Type</th><th>Date</th><th>Delete</th></tr>
        <?php foreach ($all_donations as $d): ?>
        <tr>
            <td>#<?php echo $d['donation_id']; ?></td>
            <td><?php echo htmlspecialchars($d['full_name']); ?></td>
            <td><?php echo htmlspecialchars($d['campaign_name'] ?? 'General'); ?></td>
            <td><b>$<?php echo number_format($d['amount'], 2); ?></b></td>
            <td><span class="badge badge-<?php echo $d['donation_type']; ?>"><?php echo ucfirst($d['donation_type']); ?></span></td>
            <td><?php echo date('d M Y', strtotime($d['donated_at'])); ?></td>
            <td>
                <a href="?action=delete_donation&id=<?php echo $d['donation_id']; ?>" class="btn btn-red"
                   onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<!-- ALL ORDERS -->
<div class="section-header"><h3>📦 All Orders</h3></div>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Update Status</th><th>Delete</th></tr>
        <?php foreach ($all_orders as $o): ?>
        <tr>
            <td>#<?php echo $o['order_id']; ?></td>
            <td><?php echo htmlspecialchars($o['full_name']); ?></td>
            <td><b>$<?php echo number_format($o['total_amount'], 2); ?></b></td>
            <td><span class="badge badge-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span></td>
            <td>
                <form method="POST" action="" style="display:flex;gap:6px;align-items:center">
                    <input type="hidden" name="order_id" value="<?php echo $o['order_id']; ?>">
                    <select name="status" style="padding:6px;border-radius:4px;border:1px solid #ccc;font-size:13px">
                        <?php foreach (['pending','processing','delivered','cancelled'] as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo ($o['status']==$s)?'selected':''; ?>><?php echo ucfirst($s); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button name="update_status" type="submit" class="btn btn-green" style="padding:5px 10px">Save</button>
                </form>
            </td>
            <td>
                <a href="?action=delete_order&id=<?php echo $o['order_id']; ?>" class="btn btn-red"
                   onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<!-- ALL CAMPAIGNS -->
<div class="section-header"><h3>🎯 All Campaigns</h3></div>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Name</th><th>Goal</th><th>Raised</th><th>Progress</th><th>Status</th><th>Delete</th></tr>
        <?php foreach ($all_campaigns as $c):
            $pct = ($c['goal_amount'] > 0) ? min(100, round(($c['raised_amount']/$c['goal_amount'])*100)) : 0;
        ?>
        <tr>
            <td>#<?php echo $c['campaign_id']; ?></td>
            <td><?php echo htmlspecialchars($c['campaign_name']); ?></td>
            <td>$<?php echo number_format($c['goal_amount'],   2); ?></td>
            <td>$<?php echo number_format($c['raised_amount'], 2); ?></td>
            <td style="min-width:120px">
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?php echo $pct; ?>%"></div>
                </div>
                <small style="color:#666"><?php echo $pct; ?>%</small>
            </td>
            <td><span class="badge badge-<?php echo $c['status']; ?>"><?php echo ucfirst($c['status']); ?></span></td>
            <td>
                <a href="?action=delete_campaign&id=<?php echo $c['campaign_id']; ?>" class="btn btn-red"
                   onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</div></body></html>
