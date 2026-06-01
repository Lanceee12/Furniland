<?php
session_start();
include '../guest/connect.php';

$query = "SELECT p.*, v.vendorName FROM products p LEFT JOIN vendors v ON p.vendorID = v.vendorID ORDER BY RAND() LIMIT 6";

$products_result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage-Guest</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php include '../assets/header-guest.html'; ?>
    </header>
    
    <main class="content">
        <div class="opening">
            <h2>Furniland</h2>
            <p>Furnitures you might love</p>
        </div>
        
        <section class="cards">
            <?php
            if ($products_result && $products_result->num_rows > 0) {
                while ($product = $products_result->fetch_assoc()) {
                    $image_path = !empty($product['image']) ? '../assets/pictures/' . $product['image'] : '../assets/placeholder.jpg';
                    ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($product['productName']); ?>">
                        <h3><?php echo htmlspecialchars($product['productName']); ?></h3>
                        <p class="descs"><?php echo htmlspecialchars($product['description']); ?></p>
                        <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                        <a href="#" onclick="showLoginAlert(); return false;" class="card-button">View Details</a>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="no-products" style="color: white; padding: 100px;font-style: italic;">No products available at the moment.</div>';
            }
            ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Furniland. All rights reserved.</p>
        <div class="contact">
            <p>Contact us at <span class="color">furniland.support@gmail.com</span></p>
        </div>
    </footer>

    <script>
        function showLoginAlert() {
            alert('You must login first to view details');
        }
    </script>

</body>
</html>