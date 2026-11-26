<?php
session_start();
require_once "../config/auth.php";
requireLogin();
require_once "../includes/donations_crud.php";
require_once "../includes/campaigns_crud.php";
$user_id = $_SESSION["user_id"];
$error = ""; $success = "";
$action = $_GET["action"] ?? "add";
$id     = (int)($_GET["id"] ?? 0);

// DELETE
if ($action == "delete" && $id > 0) {
    deleteDonation($id);
    header("Location: dashboard.php"); exit();
}

// LOAD FOR EDIT
$edit = null;
if ($action == "edit" && $id > 0) { $edit = getDonationById($id); }

// SUBMIT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount        = $_POST["amount"];
    $campaign_id   = $_POST["campaign_id"];
    $donation_type = $_POST["donation_type"];
    $message       = trim($_POST["message"]);
    $form_action   = $_POST["form_action"];
    if (empty($amount)) {
        $error = "Amount is required.";
    } elseif (!is_numeric($amount) || $amount <= 0) {
        $error = "Amount must be a positive number. Cannot be zero or negative.";
    } else {
        if ($form_action == "edit") {
            updateDonation($_POST["edit_id"], $amount, $donation_type, $message);
            $success = "✔ Donation updated successfully!";
            $action = "add"; $edit = null;
        } else {
            createDonation($user_id, $campaign_id, $amount, $donation_type, $message);
            $success = "✔ Donation submitted! Jazakallahu Khayran 🤲";
        }
    }
}
$campaigns  = getAllCampaigns();
$page_title = "Donations";
include "navbar.php";
?>

<div class="page-header">
    <h2>💚 <?php echo ($action == "edit") ? "Edit Donation" : "Make a Donation"; ?></h2>
    <a href="dashboard.php" class="btn btn-green">← Back</a>
</div>

<?php if ($error   != ""): ?><div class="msg-err"><?php echo $error;   ?></div><?php endif; ?>
<?php if ($success != ""): ?><div class="msg-ok" ><?php echo $success; ?></div><?php endif; ?>

<div class="form-box">
<form method="POST" action="">
    <?php if ($action == "edit" && $edit): ?>
        <input type="hidden" name="form_action" value="edit">
        <input type="hidden" name="edit_id"     value="<?php echo $edit['donation_id']; ?>">
    <?php else: ?>
        <input type="hidden" name="form_action" value="add">
    <?php endif; ?>

    <label>Campaign</label>
    <select name="campaign_id">
        <option value="">-- General Donation --</option>
        <?php foreach ($campaigns as $c): ?>
            <?php $sel = (isset($edit) && $edit['campaign_id'] == $c['campaign_id']) ? 'selected' : ''; ?>
            <option value="<?php echo $c['campaign_id']; ?>" <?php echo $sel; ?>>
                <?php echo htmlspecialchars($c['campaign_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Amount ($)</label>
    <input type="number" name="amount" step="0.01" min="0.01" placeholder="e.g. 50.00"
           value="<?php echo htmlspecialchars($edit['amount'] ?? ''); ?>" required>

    <label>Donation Type</label>
    <select name="donation_type">
        <?php
        $types    = ['general' => 'General', 'sadaqah' => 'Sadaqah', 'zakat' => 'Zakat'];
        $cur_type = $edit['donation_type'] ?? 'general';
        foreach ($types as $val => $lbl):
            $sel = ($cur_type == $val) ? 'selected' : '';
        ?>
            <option value="<?php echo $val; ?>" <?php echo $sel; ?>><?php echo $lbl; ?></option>
        <?php endforeach; ?>
    </select>

    <label>Message <small style="color:#aaa;font-weight:normal">(optional)</small></label>
    <textarea name="message" placeholder="Write a message..."><?php echo htmlspecialchars($edit['message'] ?? ''); ?></textarea>

    <br>
    <button type="submit" class="submit-btn">
        <?php echo ($action == "edit") ? "💾 Save Changes" : "🤲 Donate Now"; ?>
    </button>
    <a href="dashboard.php" class="cancel-link">Cancel</a>
</form>
</div>

</div></body></html>
