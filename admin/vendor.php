<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../guest/login.php');
    exit();
}

$currentUserEmail = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage-Vendors</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php include '../assets/header-admin.php'; ?>
    </header>

    <main class="content">
        <div class="openings">
            <h2 class="manage-vendor">Manage Vendors</h2>
            <a href="addvendor.php" class="btn vendor">+ Add Vendor</a>
        </div>

        <?php
        if (isset($_SESSION['vendor-success'])) {
            echo '<div class="success-manage">' . $_SESSION['vendor-success'] . '</div>';
            unset($_SESSION['vendor-success']);
        }
        if (isset($_SESSION['vendor-error'])) {
            echo '<div class="error-manage">' . $_SESSION['vendor-error'] . '</div>';
            unset($_SESSION['vendor-error']);
        }
        ?>

        <div>
            <table class="tables">
                <thead class="table-heads">
                    <tr>
                        <th class="inside-tables">Vendor Name</th>
                        <th class="inside-tables">Location</th>
                        <th class="inside-tables">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-bodys">
                    <?php
                    $query = "SELECT vendorID, vendorName, location FROM vendors";
                    $result = $conn->query($query);

                    if (!$result) {
                        echo '<tr><td colspan="3">No vendors found or query failed.</td></tr>';
                    } else {
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <tr>
                                <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo $row['vendorName'] ?? ''; ?></td>
                                <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo $row['location'] ?? ''; ?></td>
                                <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">
                                    <a href="editvendor.php?vendorID=<?php echo (int)$row['vendorID']; ?>" class="edit">Edit</a>
                                    <br>
                                    <a href="deletevendor.php?vendorID=<?php echo (int)$row['vendorID']; ?>" class="delete" onclick="return confirm('Are you sure you want to delete this vendor?');">Delete</a>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <?php include '../assets/footer.html'; ?>
    </footer>
</body>
</html>