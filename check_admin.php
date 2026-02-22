<?php
/**
 * Admin Authentication Check
 * Include this file at the top of all admin pages to protect them
 */

session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    header('Location: ../login.php');
    exit('Access Denied. Admin access required.');
}

// Check if admin_id exists
if (!isset($_SESSION['admin_id'])) {
    session_destroy();
    header('Location: ../login.php');
    exit('Session expired. Please login again.');
}
?>
