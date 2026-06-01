<?php
session_start();
include '../guest/connect.php';

$vendor_filter = isset($_GET['vendor']) ? (int)$_GET['vendor'] : 0;
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$vendors_query = "SELECT vendorID, vendorName FROM vendors ORDER BY vendorName ASC";
$vendors_result = $conn->query($vendors_query);

$query = "SELECT p.*, v.vendorName 
          FROM products p 
          LEFT JOIN vendors v ON p.vendorID = v.vendorID 
          WHERE 1=1";

$params = [];
$types = '';

if ($vendor_filter > 0) {
    $query .= " AND p.vendorID = ?";
    $params[] = $vendor_filter;
    $types .= 'i';
}

if (!empty($search)) {
    $query .= " AND (p.productName LIKE ? OR p.description LIKE ?)";
    $search_param = '%' . $search . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

switch ($sort_by) {
    case 'price_asc':
        $query .= " ORDER BY p.price ASC";
        break;
    case 'price_desc':
        $query .= " ORDER BY p.price DESC";
        break;
    case 'name_asc':
        $query .= " ORDER BY p.productName ASC";
        break;
    case 'name_desc':
        $query .= " ORDER BY p.productName DESC";
        break;
    default:
        $query .= " ORDER BY p.productID DESC";
}

if (!empty($params)) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products_result = $stmt->get_result();
} else {
    $products_result = $conn->query($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage-Member</title>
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
            <h2>Product Catalog</h2>
            <p>Browse, filter, and sort furniture</p>
        </div>

        <section class="filter-tab">
            <form method="GET" action="" style="width: 100%; display: flex; justify-content: space-between; align-items: center;">
                <div class="filter-left">
                    <div class="select-dropdown">
                        <select id="vendor-dropdown" name="vendor" onchange="this.form.submit()">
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

                    <div>
                        <select id="sort-dropdown" name="sort" onchange="this.form.submit()">
                            <option value="">Sort By</option>
                            <option value="price_asc" <?php echo ($sort_by == 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_desc" <?php echo ($sort_by == 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name_asc" <?php echo ($sort_by == 'name_asc') ? 'selected' : ''; ?>>Name: A to Z</option>
                            <option value="name_desc" <?php echo ($sort_by == 'name_desc') ? 'selected' : ''; ?>>Name: Z to A</option>
                        </select>
                    </div>
                </div>

                <div class="filter-right">
                    <input type="search" name="search" id="search" placeholder="Search Product" value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="button">Apply</button>
                </div>

            </form>
        </section>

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
                        <a href="detail.php?productID=<?php echo $product['productID']; ?>" class="card-button">View Details</a>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="no-products" style="color: white; padding: 100px;font-style: italic;">No products found. Try adjusting your filters.</div>';
            }
            ?>
        </section>
    </main>

    <footer>
        <?php
        include '../assets/footer.html';
        ?>
    </footer>
</body>
</html>