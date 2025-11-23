<?php

// start session and connect to the database
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../admin/connect.php";

// login
if (!isset($_POST['login'])) {
    header("Location: login.php");
    exit();
}

$email    = isset($_POST['email']) ? $_POST['email'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// fetch user by email
$result = $con->query("SELECT * FROM users WHERE email='$email' AND department_id = 7");

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['department_id'] = $user['department_id'];
        $_SESSION['territory_id'] = $user['territory_id'];
        // redirect to dashboard
        header("Location: ../content/dashboard.php");
        exit();
    }
}

// on failure, set error message and redirect back to login
$_SESSION['login_error'] = 'Invalid email or password!';
header("Location: login.php");
exit();

?>
