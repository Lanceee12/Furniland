<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../guest/login.php');
    exit();
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $productName = trim($_POST['product-name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $vendorID = $_POST['vendorID'] ?? '';
    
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
    
    elseif (!isset($_FILES['image']) || $_FILES['image']['error'] == 4) {
        $err = 'Product image must be uploaded.';
    } 
    
    else {
        $check_vendor = $conn->prepare('SELECT vendorID FROM vendors WHERE vendorID = ?');
        $check_vendor->bind_param('i', $vendorID);
        $check_vendor->execute();
        if ($check_vendor->get_result()->num_rows == 0) {
            $err = 'Selected vendor does not exist.';
        }
        $check_vendor->close();
        
        if (empty($err) && $_FILES['image']['error'] == 0) {
            $file_info = pathinfo($_FILES['image']['name']);
            $file_extension = strtolower($file_info['extension']);
            
            if (!in_array($file_extension, ['jpg', 'jpeg', 'png'])) {
                $err = 'Image must be .jpg or .png format only.';
            } elseif (getimagesize($_FILES['image']['tmp_name']) === false) {
                $err = 'File is not a valid image.';
            }
        }
    }
    if (empty($err)) {
        $upload_dir = '../assets/pictures/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_info = pathinfo($_FILES['image']['name']);
        $file_extension = strtolower($file_info['extension']);
        $unique_name = uniqid() . '_' . time() . '.' . $file_extension;
        $target_path = $upload_dir . $unique_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $stmt = $conn->prepare('INSERT INTO products (productName, description, price, vendorID, image) VALUES (?, ?, ?, ?, ?)');
            if ($stmt) {
                $stmt->bind_param('ssdis', $productName, $description, $price, $vendorID, $unique_name);
                if ($stmt->execute()) {
                    $stmt->close();
                    header('Location: ../admin/product.php');
                    exit();
                } else {
                    $err = 'Failed to add product: ' . $conn->error;
                    $stmt->close();
                    if (file_exists($target_path)) {
                        unlink($target_path);
                    }
                }
            } else {
                $err = 'Failed to prepare statement: ' . $conn->error;
                if (file_exists($target_path)) {
                    unlink($target_path);
                }
            }
        } else {
            $err = 'Failed to upload image file.';
        }
    }
}

$vendors_sql = 'SELECT vendorID, vendorName FROM vendors ORDER BY vendorName ASC';
$vendors_result = $conn->query($vendors_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add-Product</title>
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
                <h3>Add Product</h3>

                <div class="form">
                    <label for="product-name">Product Name</label>
                    <input type="text" id="product-name" name="product-name" value="<?php echo $_POST['product-name'] ?? ''; ?>">
                </div>

                <div class="form">
                    <label for="description">Description</label>
                    <textarea id="description" rows="4" name="description"><?php echo $_POST['description'] ?? ''; ?></textarea>
                </div>

                <div class="form">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo $_POST['price'] ?? ''; ?>">
                </div>

                <div class="form">
                    <label for="vendorID">Vendor</label>
                    <select id="vendorID" name="vendorID">
                        <option value="" >-- Select Vendor --</option>
                        <?php
                        if ($vendors_result && $vendors_result->num_rows > 0) {
                            while ($vendor = $vendors_result->fetch_assoc()) {
                                $selected = (isset($_POST['vendorID']) && $_POST['vendorID'] == $vendor['vendorID']) ? 'selected' : '';
                                echo '<option value="' . $vendor['vendorID'] . '" ' . $selected . '>' 
                                     . htmlspecialchars($vendor['vendorName']) 
                                     . '</option>';
                            }
                        } else {
                            echo '<option value="" disabled>No vendors available</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form">
                    <label for="image">Product Image</label>
                    <input type="file" id="image" name="image" accept=".jpg,.png">
                </div>

                <input type="submit" name="add" value="Add Product" class="btn">
            </form>
        </div>
    </main>

    <footer>
        <?php include '../assets/footer.html'; ?>
    </footer>
</body>
</html>