<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header('Location: ../guest/login.php');
    exit();
}

$productID = isset($_GET['productID']) ? (int)$_GET['productID'] : 0;

if ($productID <= 0) {
    $_SESSION['error'] = 'Invalid product ID.';
    header('Location: homepage-member.php');
    exit();
}

$query = "SELECT p.*, v.vendorName, v.location FROM products p LEFT JOIN vendors v ON p.vendorID = v.vendorID WHERE p.productID = ? LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $productID);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    $_SESSION['error'] = 'Product not found.';
    header('Location: homepage-member.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add-cart'])) {
    $quantity = (int)$_POST['quantity'];

    $email = $_SESSION['email'];
    $sql = "SELECT userID FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $userID = $user['userID'];

    $check = "SELECT cartID, quantity FROM cart WHERE userID = ? AND productID = ?";
    $stmt = $conn->prepare($check);
    $stmt->bind_param('ii', $userID, $productID);
    $stmt->execute();
    $exist = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($exist) {
        $newQty = $exist['quantity'] + $quantity;
        $update = "UPDATE cart SET quantity = ? WHERE cartID = ?";
        $stmt = $conn->prepare($update);
        $stmt->bind_param('ii', $newQty, $exist['cartID']);
        $stmt->execute();
    } else {
        $insert = "INSERT INTO cart (userID, productID, quantity) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert);
        $stmt->bind_param('iii', $userID, $productID, $quantity);
        $stmt->execute();
    }

    header("Location: cart.php");
    exit();
}

$image_path = !empty($product['image']) ? '../assets/pictures/' . $product['image'] : '../assets/placeholder.jpg';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail-Product</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php include '../assets/header-member.php'; ?>
    </header>

    <main class="content">
        <div class="product-detail-container">
            <div class="product-image-section">
                <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($product['productName']); ?>" class="product-image">
            </div>
            
            <div class="product-info-section">
                <h1 class="title"><?php echo htmlspecialchars($product['productName']); ?></h1>
                <p class="desc"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                
                <div class="vendor-info">
                    <p class="vendors">Vendor: <?php echo htmlspecialchars($product['vendorName'] ?? 'Unknown'); ?></p>
                    <p class="location">Location: <?php echo htmlspecialchars($product['location'] ?? 'Not specified'); ?></p>
                </div>
                
                <form method="POST" action="add-to-cart.php">
                    <input type="hidden" name="productID" value="<?php echo $product['productID']; ?>">

                    <div class="quantity-section">
                        <label for="quantity" class="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="1" required>
                    </div>

                    <button type="submit" name="add-cart" class="add-cart">Add to Cart</button>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <?php include '../assets/footer.html'; ?>
    </footer>
</body>
</html>