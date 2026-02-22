<?php
session_start();

// Check if user is logged in as customer
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'customer') {
    header('HTTP/1.1 403 Forbidden');
    header('Location: login.php');
    exit('Access Denied. Customer login required.');
}

// Check if user_id exists
if (!isset($_SESSION['user_id'])) {
    session_destroy();
    header('Location: login.php');
    exit('Session expired. Please login again.');
}
?>
