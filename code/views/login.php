<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
    header("Location: dashboard.php"); exit();
}
require_once "../config/auth.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    if (empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $ok = login($email, $password);
        if ($ok) { header("Location: dashboard.php"); exit(); }
        else { $error = "Wrong email or password."; }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login — Ramadan Charity</title>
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
        .logo { text-align: center; margin-bottom: 28px; }
        .logo .moon { font-size: 52px; }
        .logo h1 { font-size: 22px; color: #1b5e20; margin-top: 8px; }
        .logo p  { color: #888; font-size: 13px; margin-top: 4px; }
        label { display: block; margin-top: 16px; color: #555; font-size: 14px; font-weight: bold; }
        input {
            width: 100%; padding: 11px 13px; margin-top: 6px;
            border: 1px solid #ddd; border-radius: 6px;
            font-size: 15px; background: #fafafa;
        }
        input:focus { outline: none; border-color: #2e7d32; background: white;
                      box-shadow: 0 0 0 3px rgba(46,125,50,0.1); }
        button {
            width: 100%; padding: 13px; margin-top: 24px;
            background: #2e7d32; color: white; border: none;
            border-radius: 6px; font-size: 17px; font-weight: bold; cursor: pointer;
        }
        button:hover { background: #1b5e20; }
        .error {
            background: #ffebee; color: #c62828; border: 1px solid #ef9a9a;
            border-radius: 6px; padding: 12px; margin-top: 14px; font-size: 14px;
        }
        .footer { text-align: center; margin-top: 18px; font-size: 14px; color: #666; }
        .footer a { color: #2e7d32; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <div class="logo">
        <div class="moon">🌙</div>
        <h1>Ramadan Charity Platform</h1>
        <p>Sign in to your account</p>
    </div>
    <?php if ($error != ""): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com"
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Min 6 characters" required>
        <button type="submit">Login</button>
    </form>
    <p class="footer">No account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
