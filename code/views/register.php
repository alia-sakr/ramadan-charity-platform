<?php
session_start();
require_once "../includes/users_crud.php";
$error = ""; $success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"]);
    $email     = trim($_POST["email"]);
    $password  = $_POST["password"];
    $phone     = trim($_POST["phone"]);
    if (empty($full_name) || empty($email) || empty($password)) {
        $error = "Full name, email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $result = createUser($full_name, $email, $password, $phone);
        if ($result) { $success = "Account created! <a href='login.php'>Click here to login</a>"; }
        else          { $error   = "This email is already registered."; }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register — Ramadan Charity</title>
    <meta charset="UTF-8">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1b5e20, #2e7d32, #388e3c);
            min-height: 100vh; display: flex;
            justify-content: center; align-items: center;
        }
        .box {
            background: white; width: 420px; padding: 40px;
            border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        }
        .logo { text-align: center; margin-bottom: 24px; }
        .logo .moon { font-size: 52px; }
        .logo h1 { font-size: 22px; color: #1b5e20; margin-top: 8px; }
        .logo p  { color: #888; font-size: 13px; margin-top: 4px; }
        label { display: block; margin-top: 14px; color: #555; font-size: 14px; font-weight: bold; }
        input {
            width: 100%; padding: 11px 13px; margin-top: 6px;
            border: 1px solid #ddd; border-radius: 6px; font-size: 15px; background: #fafafa;
        }
        input:focus { outline: none; border-color: #2e7d32; background: white;
                      box-shadow: 0 0 0 3px rgba(46,125,50,0.1); }
        button {
            width: 100%; padding: 13px; margin-top: 22px;
            background: #2196F3; color: white; border: none;
            border-radius: 6px; font-size: 17px; font-weight: bold; cursor: pointer;
        }
        button:hover { background: #1565c0; }
        .msg-err { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a;
                   border-radius: 6px; padding: 12px; margin-top: 14px; font-size: 14px; }
        .msg-ok  { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7;
                   border-radius: 6px; padding: 12px; margin-top: 14px; font-size: 14px; }
        .msg-ok a { color: #1b5e20; font-weight: bold; }
        .footer { text-align: center; margin-top: 18px; font-size: 14px; color: #666; }
        .footer a { color: #2e7d32; font-weight: bold; text-decoration: none; }
        small { color: #aaa; font-weight: normal; }
    </style>
</head>
<body>
<div class="box">
    <div class="logo">
        <div class="moon">🌙</div>
        <h1>Create Account</h1>
        <p>Join the Ramadan Charity Platform</p>
    </div>
    <?php if ($error   != ""): ?><div class="msg-err"><?php echo $error;   ?></div><?php endif; ?>
    <?php if ($success != ""): ?><div class="msg-ok" ><?php echo $success; ?></div><?php endif; ?>
    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="full_name" placeholder="Ahmed Hassan"
               value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com"
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        <label>Password <small>(min 6 characters)</small></label>
        <input type="password" name="password" placeholder="••••••" required>
        <label>Phone <small>(optional)</small></label>
        <input type="text" name="phone" placeholder="+20 100 000 0000"
               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        <button type="submit">Create Account</button>
    </form>
    <p class="footer">Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
