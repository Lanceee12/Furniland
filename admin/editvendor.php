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
$msg = '';

$vendorID = isset($_GET['vendorID']) ? (int) $_GET['vendorID'] : (int) ($_POST['vendorID'] ?? 0);

if ($vendorID <= 0) {
    $_SESSION['error'] = 'Invalid vendor id.';
    header('Location: vendor.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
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
        $stmt = $conn->prepare('UPDATE vendors SET vendorName = ?, location = ? WHERE vendorID = ?');
        if ($stmt) {
            $stmt->bind_param('ssi', $vendorName, $location, $vendorID);
            if ($stmt->execute()) {
                $stmt->close();
                $_SESSION['vendor-success'] = 'Vendor updated successfully.';
                header('Location: vendor.php');
                exit();
            } else {
                $err = 'Failed to update vendor: ' . $conn->error;
                $stmt->close();
            }
        } else {
            $err = 'Failed to prepare update: ' . $conn->error;
        }
    }
}

$stmt = $conn->prepare('SELECT vendorName, location FROM vendors WHERE vendorID = ? LIMIT 1');
$stmt->bind_param('i', $vendorID);
$stmt->execute();
$result = $stmt->get_result();
$vendor = $result->fetch_assoc();
$stmt->close();

if (!$vendor) {
    $_SESSION['vendor-error'] = 'Vendor not found.';
    header('Location: vendor.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit-Vendors</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php
        include '../assets/header-admin.php';
        ?>
    </header>

    <main class="content">
        <div class="form-container">
            <?php if ($err): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>
            <form method="post">
                <h3>Edit Vendor</h3>

                <input type="hidden" name="vendorID" value="<?php echo (int)$vendorID; ?>">

                <div class="form">
                    <label for="vendor-name">Vendor Name</label>
                    <input type="text" id="vendor-name" name="vendor-name" value="<?php echo $vendor['vendorName'] ?? ''; ?>">
                </div>

                <div class="form">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?php echo $vendor['location'] ?? ''; ?>">
                </div>

                <input type="submit" name="save" value="Save Changes" class="btn">
            </form>
        </div>
    </main>

    <footer>
        <?php
        include '../assets/footer.html';
        ?>
    </footer>
</body>
</html>