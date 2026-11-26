<?php
// =====================================================
// USERS CRUD OPERATIONS
// =====================================================

require_once __DIR__ . '/../config/database.php';


// =====================================================
// CREATE — Register a new user
// =====================================================
function createUser($full_name, $email, $password, $phone = '', $role = 'donor') {
    global $conn;

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sssss", $full_name, $email, $hashed_password, $phone, $role);

    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return $new_id;
    }
    mysqli_stmt_close($stmt);
    return false;
}


// =====================================================
// READ — get all users
// =====================================================
function getAllUsers() {
    global $conn;

    $sql = "SELECT user_id, full_name, email, phone, role, created_at FROM users ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);

    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    return $users;
}


// =====================================================
// READ — Get one user by id
// =====================================================
function getUserById($user_id) {
    global $conn;

    $sql = "SELECT user_id, full_name, email, phone, role, created_at FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $user;
}


// =====================================================
// READ — Get user by email (used for login)
// =====================================================
function getUserByEmail($email) {
    global $conn;

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $user;
}


// =====================================================
// UPDATE — Edit user information
// =====================================================
function updateUser($user_id, $full_name, $email, $phone, $role) {
    global $conn;

    $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $email, $phone, $role, $user_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;  // true or false
}


// =====================================================
// DELETE — Remove a user
// =====================================================
function deleteUser($user_id) {
    global $conn;

    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}


// =====================================================
// SEARCH — Find users by name or email
// =====================================================
function searchUsers($search_term) {
    global $conn;

    $search = "%" . $search_term . "%";

    $sql = "SELECT user_id, full_name, email, phone, role, created_at
            FROM users
            WHERE full_name LIKE ? OR email LIKE ?
            ORDER BY full_name ASC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $users;
}


// =====================================================
// LOGIN — Verify email and password
// =====================================================
function loginUser($email, $password) {
    $user = getUserByEmail($email);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            return $user;  // successful
        }
    }
    return false;  // failed
}
?>
