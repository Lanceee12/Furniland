<?php
session_start();
include '../guest/connect.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header('Location: ../guest/login.php');
    exit();
}

$email = $_SESSION['email'];

$user_query = "SELECT userID FROM users WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($user_query);
if (!$stmt) {
    $_SESSION['cart-error'] = 'Database error: Unable to prepare user query.';
    header('Location: cart.php');
    exit();
}

$stmt->bind_param('s', $email);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

if (!$user) {
    $_SESSION['cart-error'] = 'User not found.';
    header('Location: cart.php');
    exit();
}

$userID = (int)$user['userID'];

$sql_cart = "
    SELECT c.cartID, c.productID, c.quantity,
           p.price,
           p.productName
    FROM cart c
    JOIN products p ON c.productID = p.productID
    WHERE c.userID = ?
";

$stmt = $conn->prepare($sql_cart);
if (!$stmt) {
    $_SESSION['cart-error'] = 'Database error: Unable to prepare cart query.';
    header('Location: cart.php');
    exit();
}

$stmt->bind_param('i', $userID);
$stmt->execute();
$cart_result = $stmt->get_result();
$stmt->close();

if ($cart_result->num_rows == 0) {
    $_SESSION['cart-error'] = 'Your cart is empty.';
    header('Location: cart.php');
    exit();
}

$total = 0;
$items = [];

while ($row = $cart_result->fetch_assoc()) {
    $price = (float)$row['price'];
    $quantity = (int)$row['quantity'];
    $subtotal = $price * $quantity;
    $total += $subtotal;

    $items[] = [
        'productID' => (int)$row['productID'],
        'quantity' => $quantity,
        'subtotal' => (int)round($subtotal)
    ];
}

$conn->begin_transaction();

try {
    $date = date("Y-m-d");

    $sql_trans = "INSERT INTO transactions (userID, totalPrice, transactionDate) VALUES (?, ?, ?)";
    $stmt_trans = $conn->prepare($sql_trans);
    $stmt_trans->bind_param("ids", $userID, $total, $date);
    $stmt_trans->execute();
    $transactionID = $stmt_trans->insert_id;
    $stmt_trans->close();

    $sql_detail = "INSERT INTO transaction_details (transactionID, productID, quantity, subtotal) VALUES (?, ?, ?, ?)";
    $stmt_detail = $conn->prepare($sql_detail);

    foreach ($items as $item) {
        $stmt_detail->bind_param("iiii", 
            $transactionID, 
            $item['productID'], 
            $item['quantity'], 
            $item['subtotal']
        );
        $stmt_detail->execute();
    }
    $stmt_detail->close();

    $sql_clear = "DELETE FROM cart WHERE userID = ?";
    $stmt_clear = $conn->prepare($sql_clear);
    $stmt_clear->bind_param("i", $userID);
    $stmt_clear->execute();
    $stmt_clear->close();

    $conn->commit();

    $_SESSION['transaction-success'] = 'Checkout successful! Your order has been placed.';
    header("Location: history.php?id=" . $transactionID);
    exit();

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['cart-error'] = 'Checkout failed: ' . $e->getMessage();
    header('Location: cart.php');
    exit();
}
?>