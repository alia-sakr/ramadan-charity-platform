<?php
session_start();
require_once "../config/auth.php";
requireLogin();
require_once "../includes/users_crud.php";
require_once "../config/database.php";
$user_id = $_SESSION["user_id"];
$error = ""; $success = "";
$user  = getUserById($user_id);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"]);
    $email     = trim($_POST["email"]);
    $phone     = trim($_POST["phone"]);
    $password  = $_POST["password"];
    if (empty($full_name) || empty($email)) {
        $error = "Full name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!empty($password) && strlen($password) < 6) {
        $error = "New password must be at least 6 characters.";
    } else {
        $ok = updateUser($user_id, $full_name, $email, $phone, $user['role']);
        if ($ok && !empty($password)) {
            global $conn;
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql  = "UPDATE users SET password = ? WHERE user_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "si", $hashed, $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
        if ($ok) {
            $_SESSION["full_name"] = $full_name;
            $_SESSION["email"]     = $email;
            $success = "✔ Profile updated successfully!";
            $user    = getUserById($user_id);
        } else {
            $error = "Could not save. This email may already be used by another account.";
        }
    }
}
$page_title = "My Profile";
include "navbar.php";
?>

<div class="page-header">
    <h2>👤 My Profile</h2>
    <a href="dashboard.php" class="btn btn-green">← Back</a>
</div>

<?php if ($error   != ""): ?><div class="msg-err"><?php echo $error;   ?></div><?php endif; ?>
<?php if ($success != ""): ?><div class="msg-ok" ><?php echo $success; ?></div><?php endif; ?>

<div class="form-box">
<form method="POST" action="">
    <label>Full Name</label>
    <input type="text"  name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

    <label>Email Address</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <label>Phone</label>
    <input type="text"  name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
           placeholder="+20 100 000 0000">

    <label>New Password <small style="color:#aaa;font-weight:normal">(leave empty to keep current)</small></label>
    <input type="password" name="password" placeholder="Type a new password…">

    <br>
    <button type="submit" class="submit-btn">💾 Save Changes</button>
    <a href="dashboard.php" class="cancel-link">Cancel</a>
</form>
</div>

</div></body></html>
