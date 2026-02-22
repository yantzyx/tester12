<?php
require_once 'check_admin.php';
require_once '../db_conn.php';
header('Content-Type: application/json');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$stock = isset($_POST['stock']) ? (int)$_POST['stock'] : null;
if ($id <= 0 || $stock === null || $stock < 0) {
    echo json_encode(['success'=>false,'message'=>'Invalid input']); exit;
}

$stmt = mysqli_prepare($conn, "UPDATE products SET stock = ? WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success'=>false,'message'=>mysqli_error($conn)]); exit;
}
mysqli_stmt_bind_param($stmt, 'ii', $stock, $id);
if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>mysqli_stmt_error($stmt)]);
}

?>
