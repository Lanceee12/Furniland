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

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $vendorName = trim($_POST['vendor-name'] ?? '');
    $location = trim($_POST['location'] ?? '');

    if ($vendorName === '' || $location === '') {
        $err = 'Please provide vendor name and location.';
    } 
    
    if (strlen($vendorName) > 20) {
        $err = 'Vendor name must be 20 characters or less.';
    } 
    
    if (strlen($location) > 100) {
        $err = 'Location must be 100 characters or less.';
    }

    if (empty($err)) {
        $stmt = $conn->prepare('INSERT INTO vendors (vendorName, location) VALUES (?, ?)');
        if ($stmt) {
            $stmt->bind_param('ss', $vendorName, $location);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: vendor.php');
                exit();
            } else {
                $err = 'Failed to add vendor: ' . $conn->error;
                $stmt->close();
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
    <title>Add-Vendors</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php include '../assets/header-admin.php'; ?>
    </header>

    <main class="content">
        <div class="form-container">
            <?php if ($err): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>
            <form method="post">
                <h3>Add Vendor</h3>

                <div class="form">
                    <label for="vendor-name">Vendor Name</label>
                    <input type="text" id="vendor-name" name="vendor-name" value="<?php echo $_POST['vendor-name'] ?? ''; ?>">
                </div>

                <div class="form">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?php echo $_POST['location'] ?? ''; ?>">
                </div>

                <input type="submit" name="add" value="Add Vendor" class="btn">
            </form>
        </div>
    </main>

    <footer>
        <?php include '../assets/footer.html'; ?>
    </footer>
</body>
</html>