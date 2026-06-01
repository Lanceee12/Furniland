<?php
session_start();
include '../guest/connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage-Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php
        include '../assets/header-admin.php';
        ?>
    </header>

    <main class="content">
        <div class="opening">
            <h2 class= "admin-dash">Admin Dashboard</h2>
        </div>

        <section class="admin-container">
            <a href="./product.php" class="admin-cards-link">
                <div class="admin-cards">
                    <h3>Manage Products</h3>
                    <p>View, edit, and add furniture products.</p>
                </div>
            </a>

            <a href="./vendor.php" class="admin-cards-link">
                <div class="admin-cards">
                    <h3>Manage Vendors</h3>
                    <p>View and manage furniture vendors.</p>
                </div>
            </a>

            <a href="./user.php" class="admin-cards-link">
                <div class="admin-cards">
                    <h3>Manage Users</h3>
                    <p>View and control user accounts.</p>
                </div>
            </a>
            
            <a href="./transaction.php" class="admin-cards-link">
                <div class="admin-cards">
                    <h3>View Transactions</h3>
                    <p>Monitor purchase history and details.</p>
                </div>
            </a>
        </section>
            
        <div class="intro-admin">
            <h3>Welcome, Admin <?php 
                if (isset($_SESSION['email'])) {
                    $email = $_SESSION['email'];
                    $query = mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
                    while ($row = mysqli_fetch_array($query)) {
                        echo $row['username'];
                    }
                }
                ?>!</h3>
            <p>Use the card above to manage the platform. Keep track of users, vendors, and transaction efficiently.</p>
        </div>
    </main>

    <footer>
        <?php
        include '../assets/footer.html';
        ?>
    </footer>
</body>
</html>