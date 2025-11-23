<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// if no logged in user, dont let them access other pages
if (empty($_SESSION['user_id'])) {
    header('Location: ../admin/login.php');
    exit;
}
