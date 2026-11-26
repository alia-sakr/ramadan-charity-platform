<?php
// =====================================================
// SESSION / AUTHENTICATION HANDLER
// =====================================================

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../includes/users_crud.php';


// =====================================================
// LOGIN — Start a session for the user
// =====================================================
function login($email, $password) {
    $user = loginUser($email, $password);

    if ($user) {
        // Store user info in the session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        return true;
    }
    return false;
}


// =====================================================
// LOGOUT — Destroy the session
// =====================================================
function logout() {
    $_SESSION = [];  // Clear all session data

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();
}


// =====================================================
// CHECK FUNCTIONS
// =====================================================

// Is the user logged in?
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// Is the user an admin?
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

// Redirect to login if not logged in
// Call this at the top of any protected page
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>
