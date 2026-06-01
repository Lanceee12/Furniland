<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email'])) {
    header("Location: ../guest/login.php");
    exit();
}

$email = $_SESSION['email'];

$stmt = $conn->prepare("SELECT userID FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$userID = $user['userID'];

$productID = $_POST['productID'];
$quantity = $_POST['quantity'];

$check = $conn->prepare("SELECT cartID, quantity FROM cart WHERE userID=? AND productID=?");
$check->bind_param("ii", $userID, $productID);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $newQty = $row['quantity'] + $quantity;

    $update = $conn->prepare("UPDATE cart SET quantity=? WHERE cartID=?");
    $update->bind_param("ii", $newQty, $row['cartID']);
    $update->execute();
} else {
    $insert = $conn->prepare("INSERT INTO cart (userID, productID, quantity) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $userID, $productID, $quantity);
    $insert->execute();
}

$_SESSION['cart-success'] = "Item added to cart!";
header("Location: cart.php");
exit();
?>
