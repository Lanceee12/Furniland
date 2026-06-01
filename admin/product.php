<?php
session_start();
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../guest/login.php');
    exit();
}

$vendor_filter = isset($_GET['vendor']) ? $_GET['vendor'] : '';
if (!empty($vendor_filter)) {
    $sql = "SELECT p.*, v.vendorName FROM products p LEFT JOIN vendors v ON p.vendorID = v.vendorID WHERE p.vendorID = ? ORDER BY p.productID DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $vendor_filter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT p.*, v.vendorName FROM products p LEFT JOIN vendors v ON p.vendorID = v.vendorID ORDER BY p.productID DESC";
    $result = $conn->query($sql);
}

$vendors_sql = "SELECT vendorID, vendorName FROM vendors ORDER BY vendorName ASC";
$vendors_result = $conn->query($vendors_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage-Products</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php
        include '../assets/header-admin.php';
        ?>

        <script>
            function filterVendor() {
                var vendorID = document.getElementById("dropdown").value;

                if (vendorID === "") {
                    window.location.href = "product.php";
                } else {
                    window.location.href = "product.php?vendor=" + vendorID;
                }
            }
        </script>
    </header>

    <main class="content">
        <div class="openings">
            <h2 class="manage-vendor">Manage Products</h2>
            <a href="addproduct.php" class="btn vendor">+ Add Product</a>
        </div>

        <div class="select-dropdown" style="margin-left:120px">
            <select id="dropdown" name="dropdown" onchange="filterVendor()" class="drops">
            <option value="">All Vendors</option>
                <?php
                    if ($vendors_result && $vendors_result->num_rows > 0) {
                        while ($vendor = $vendors_result->fetch_assoc()) {
                            $selected = ($vendor_filter == $vendor['vendorID']) ? 'selected' : '';
                            echo "<option value='" . $vendor['vendorID'] . "' $selected>" . htmlspecialchars($vendor['vendorName']) . "</option>";
                        }
                    }
                ?>
            </select>
        </div>

        <?php if (!empty($_SESSION['product-success'])): ?>
            <div class="success-manage"><?php echo $_SESSION['product-success']; ?></div>
            <?php unset($_SESSION['product-success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['product-error'])): ?>
            <div class="error"><?php echo $_SESSION['product-error']; ?></div>
            <?php unset($_SESSION['product-error']); ?>
        <?php endif; ?>

        <div>
            <table class="tables">
                <thead class="table-heads">
                    <tr>
                        <th class="inside-tables">Image</th>
                        <th class="inside-tables">Name</th>
                        <th class="inside-tables">Price</th>
                        <th class="inside-tables">Vendor</th>
                        <th class="inside-tables">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-bodys">
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($product = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='inside-tables' style='border-bottom: rgb(3, 51, 81) 1px solid'>";
                            if (!empty($product['image']) && file_exists("../assets/pictures/" . $product['image'])) {
                                echo "<img src='../assets/pictures/" . htmlspecialchars($product['image']) . "' alt='" . htmlspecialchars($product['productName']) . "' class='product-image' style='height:70px; margin-top:10px'>";
                            } else {
                                echo "<div class='no-image'>No Image</div>";
                            }
                            echo "</td>";
                        
                            echo "<td class='inside-tables' style='border-bottom: rgb(3, 51, 81) 1px solid'>" . htmlspecialchars($product['productName']) . "</td>";
                        
                            echo "<td class='inside-tables' style='border-bottom: rgb(3, 51, 81) 1px solid'>Rp" . number_format($product['price'], 0) . "</td>";
                            
                            echo "<td class='inside-tables' style='border-bottom: rgb(3, 51, 81) 1px solid'>" . htmlspecialchars($product['vendorName'] ?? 'N/A') . "</td>";
                            
                            echo "<td class='inside-tables' style='border-bottom: rgb(3, 51, 81) 1px solid'>
                                    <div class='action-links'>
                                        <a href='editproduct.php?id=" . $product['productID'] . "' class='edit'>Edit</a>
                                        <br>
                                        <a href='deleteproduct.php?id=" . $product['productID'] . "' 
                                           class='delete' 
                                           onclick='return confirm(\"Are you sure you want to delete this product?\");'>Delete</a>
                                    </div>
                                  </td>";
                            
                            echo "</tr>";
                        }
                        } else {
                            echo "<tr><td colspan='5' class ='notif'>No products found.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <?php
        include '../assets/footer.html';
        ?>
    </footer>
</body>
</html>