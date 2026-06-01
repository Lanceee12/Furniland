<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header('Location: ../guest/login.php');
    exit();
}

$email = $_SESSION['email'];
$user_query = "SELECT userID FROM users WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($user_query);
$stmt->bind_param('s', $email);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    header('Location: ../guest/login.php');
    exit();
}

$userID = $user['userID'];

if (isset($_GET['remove']) && isset($_GET['cartID'])) {
    $cartID = (int)$_GET['cartID'];
    $delete_query = "DELETE FROM cart WHERE cartID = ? AND userID = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param('ii', $cartID, $userID);
    
    if ($stmt->execute()) {
        $_SESSION['cart-success'] = 'Item removed from cart successfully!';
    } else {
        $_SESSION['cart-error'] = 'Error removing item from cart.';
    }
    $stmt->close();
    header('Location: catalog.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $cartID = (int)$_POST['cartID'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity < 1) {
        $_SESSION['cart-error'] = 'Quantity must be at least 1.';
    } else {
        $update_query = "UPDATE cart SET quantity = ? WHERE cartID = ? AND userID = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param('iii', $quantity, $cartID, $userID);
        
        if ($stmt->execute()) {
            $_SESSION['cart-success'] = 'Cart updated successfully!';
        } else {
            $_SESSION['cart-error'] = 'Error updating cart.';
        }
        $stmt->close();
    }
    header('Location: cart.php');
    exit();
}

$cart_query = "SELECT c.cartID, c.quantity, p.productID, p.productName, p.price, p.image FROM cart c INNER JOIN products p ON c.productID = p.productID WHERE c.userID = ? ORDER BY c.cartID DESC";

$stmt = $conn->prepare($cart_query);
$stmt->bind_param('i', $userID);
$stmt->execute();
$cart_result = $stmt->get_result();
$stmt->close();

$total = 0;
$cart_items = [];
while ($item = $cart_result->fetch_assoc()) {
    $subtotal = $item['price'] * $item['quantity'];
    $item['subtotal'] = $subtotal;
    $total += $subtotal;
    $cart_items[] = $item;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php
        include '../assets/header-member.php';
        ?>
    </header>

    <main class="content">
        <div class="opening">
            <h2>Your Cart</h2>
            <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <p style="color:white; font-style:italic;">Your cart is empty.</p>
            </div>
            
            <?php else: ?>
        </div>

        <?php
            if (isset($_SESSION['cart-success'])) {
                echo '<div class="success-manage">' . htmlspecialchars($_SESSION['cart-success']) . '</div>';
                unset($_SESSION['cart-success']);
            }
            if (isset($_SESSION['cart-error'])) {
                echo '<div class="error-manage">' . htmlspecialchars($_SESSION['cart-error']) . '</div>';
                unset($_SESSION['cart-error']);
            }
        ?>

        <div>
            <table class="tables">
                <thead class="table-heads">
                    <tr>
                        <th class="inside-tables">Product</th>
                        <th class="inside-tables">Qty</th>
                        <th class="inside-tables">Subtotal</th>
                        <th class="inside-tables">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-bodys">
                    <?php foreach ($cart_items as $item): 
                        $image_path = !empty($item['image']) ? '../assets/pictures/' . $item['image'] : '';

                    ?>
                    <tr>

                        <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">
                            <span class="product-name">
                                <?php echo htmlspecialchars($item['productName']); ?>

                                <?php if (empty($item['image'])): ?>
                                    <small style="color:gray; font-style:italic; margin-left:5px;">
                                        (placeholder.jpg)
                                    </small>
                                <?php endif; ?>
                            </span>
                        </td>

                        <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">
                            <?php echo $item['quantity']; ?>
                        </td>

                        <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">
                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                        </td>

                        <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">
                            <a href="?remove=1&cartID=<?php echo $item['cartID']; ?>" class="delete" onclick="return confirm('Are you sure you want to remove this item from the cart?');">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
                <form action="checkout.php" method="post" style="margin-top:15px;">
                    <button type="submit" class="btn" style="width:85%; margin: 0 auto; display: block;">Checkout</button>
                </form>
            </div>
            <?php endif; ?>
        </div>

    </main>

    <footer>
        <?php
        include '../assets/footer.html';
        ?>
    </footer>
</body>
</html>