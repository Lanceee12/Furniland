<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header-admin</title>
</head>
<body>
    <div class="bar">
            <h1><a href="./dashboard.php" style="text-decoration:none; color:white">Furniland</a></h1>
            <nav class="nav-links">
                <a href="./dashboard.php" class="home">Dashboard</a>
                <div class="right-side">
                    <a href="../admin/profile.php"><p>Hello, <?php 
                    if (isset($_SESSION['email'])) {
                        $email = $_SESSION['email'];
                        $query = mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
                        while ($row = mysqli_fetch_array($query)) {
                            echo $row['username'];
                        }
                    }
                    ?></p></a>
                    <a href="../assets/logout.php" class = "logout">Logout</a>
                </div>
            </nav>
    </div>
</body>
</html>