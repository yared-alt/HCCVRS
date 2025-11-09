<?php
// auth_check.php - Include this at top of every protected page
session_start();

//Check whether the session variable SESS_MEMBER_ID is present or not
if (!isset($_SESSION['id']) || (trim($_SESSION['id']) == '')) {
    header("location: index.php");
    exit();
}

$session_id = $_SESSION['id'];

// Optional: Check if user is logged in with additional security
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("location: index.php");
    exit();
}

// Optional: Role-based access control function
function checkUserType($allowed_types) {
    if (!isset($_SESSION['user_type']) || !in_array($_SESSION['user_type'], (array)$allowed_types)) {
        header("Location: index.php");
        exit();
    }
}
?>