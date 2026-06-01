<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../guest/login.php');
    exit();
}

$productID = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productID == 0) {
    header('Location: product.php');
    exit();
}

$query = "SELECT * FROM products WHERE productID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $productID);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header('Location: product.php');
    exit();
}

$vendors_query = "SELECT vendorID, vendorName FROM vendors ORDER BY vendorName ASC";
$vendors_result = $conn->query($vendors_query);

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $productName = trim($_POST['product-name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $vendorID = $_POST['vendorID'] ?? '';
    $current_image = $product['image'];
    
    if ($productName === '') {
        $err = 'Product name must be filled.';
    } 
    
    elseif (strlen($productName) < 3 || strlen($productName) > 30) {
        $err = 'Product name must be between 3-30 characters.';
    } 
    
    elseif ($description === '') {
        $err = 'Description must be filled.';
    } 
    
    elseif ($price === '') {
        $err = 'Price must be filled.';
    } 
    
    elseif (!is_numeric($price)) {
        $err = 'Price must be a number.';
    } 
    
    elseif ($price <= 0) {
        $err = 'Price must be greater than 0.';
    } 
    
    elseif ($vendorID === '') {
        $err = 'Please select a vendor.';
    }
    
    if (empty($err) && isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file_info = pathinfo($_FILES['image']['name']);
        $file_extension = strtolower($file_info['extension']);
        
        if (!in_array($file_extension, ['jpg', 'jpeg', 'png'])) {
            $err = 'Image must be .jpg or .png format only.';
        } elseif (getimagesize($_FILES['image']['tmp_name']) === false) {
            $err = 'File is not a valid image.';
        } else {
            $upload_dir = '../assets/pictures/';
            if (!empty($current_image) && file_exists($upload_dir . $current_image)) {
                unlink($upload_dir . $current_image);
            }
            
            $unique_name = uniqid() . '_' . time() . '.' . $file_extension;
            $target_path = $upload_dir . $unique_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $current_image = $unique_name;
            } else {
                $err = 'Failed to upload image file.';
            }
        }
    }
    
    if (empty($err)) {
        $update_query = "UPDATE products 
                        SET productName = ?, description = ?, price = ?, vendorID = ?, image = ?
                        WHERE productID = ?";
        $update_stmt = $conn->prepare($update_query);
        if ($update_stmt) {
            $update_stmt->bind_param("ssdssi", $productName, $description, $price, $vendorID, $current_image, $productID);
            if ($update_stmt->execute()) {
                $update_stmt->close();
                $_SESSION['product-success'] = 'Product updated successfully.';
                header('Location: product.php');
                exit();
            } else {
                $err = 'Failed to update product: ' . $conn->error;
                $update_stmt->close();
            }
        } else {
            $err = 'Failed to prepare statement: ' . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit-Product</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php include '../assets/header-admin.php'; ?>
    </header>

    <main class="content">
        <div class="form-container">
            <?php if ($err): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <h3>Edit Product</h3>

                <div class="form">
                    <label for="product-name">Product Name</label>
                    <input type="text" id="product-name" name="product-name" value="<?php echo htmlspecialchars($product['productName']); ?>">
                </div>

                <div class="form">
                    <label for="description">Description</label>
                    <textarea id="description" rows="4" name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="form">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo $product['price']; ?>">
                </div>

                <div class="form">
                    <label for="vendorID">Vendor</label>
                    <select id="vendorID" name="vendorID">
                        <option value="">-- Select Vendor --</option>
                        <?php
                        if ($vendors_result && $vendors_result->num_rows > 0) {
                            while ($vendor = $vendors_result->fetch_assoc()) {
                                $selected = ($product['vendorID'] == $vendor['vendorID']) ? 'selected' : '';
                                echo '<option value="' . $vendor['vendorID'] . '" ' . $selected . '>' . htmlspecialchars($vendor['vendorName']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form">
                    <label for="image">Product Image(leave blank to keep current)</label>
                    <input type="file" id="image" name="image" accept=".jpg,.png">
                </div>

                <input type="submit" name="update" value="Update Product" class="btn">
            </form>
        </div>
    </main>

    <footer>
        <?php include '../assets/footer.html'; ?>
    </footer>
</body>
</html>