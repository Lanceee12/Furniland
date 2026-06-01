<?php
session_start();
include '../guest/connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../guest/login.php');
    exit();
}

$productID = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productID == 0) {
    $_SESSION['product-error'] = 'Invalid product ID.';
    header('Location: ../admin/product.php');
    exit();
}

$query = "SELECT image FROM products WHERE productID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $productID);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    $_SESSION['product-error'] = 'Product not found.';
    header('Location: ../admin/product.php');
    exit();
}

$delete_query = "DELETE FROM products WHERE productID = ?";
$delete_stmt = $conn->prepare($delete_query);
$delete_stmt->bind_param("i", $productID);

if ($delete_stmt->execute()) {
    if (!empty($product['image'])) {
        $image_path = '../assets/pictures/' . $product['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    $_SESSION['product-success'] = 'Product deleted successfully.';
} else {
    $_SESSION['product-error'] = 'Failed to delete product: ' . $conn->error;
}

header('Location: ../admin/product.php');
exit();
?>
