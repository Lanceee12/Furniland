<?php
session_start();
include '../guest/connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../guest/login.php');
    exit();
}

if (!isset($_GET['vendorID'])) {
    $_SESSION['vendor-error'] = 'Missing vendorID.';
    header('Location: vendor.php');
    exit();
}

$vendorID = (int) $_GET['vendorID'];

$stmt = $conn->prepare('DELETE FROM vendors WHERE vendorID = ?');
if (!$stmt) {
    $_SESSION['vendor-error'] = 'Failed to prepare delete: ' . $conn->error;
    header('Location: vendor.php');
    exit();
}

$stmt->bind_param('i', $vendorID);
if ($stmt->execute()) {
    $_SESSION['vendor-success'] = 'Vendor deleted successfully.';
    $stmt->close();
    header('Location: vendor.php');
    exit();
} else {
    $_SESSION['vendor-error'] = 'Failed to delete vendor: ' . $conn->error;
    $stmt->close();
    header('Location: vendor.php');
    exit();
}

?>
