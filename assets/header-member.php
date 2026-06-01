<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="bar">
            <h1><a href="./catalog.php" style="text-decoration:none; color:white">Furniland</a></h1>
            <nav class="nav-links">
                <a href="./catalog.php" class="home">Home</a>
                <a href="./catalog.php" class="home">Catalog</a>
                <div class="right-side">
                    <a href="../member/profile.php"><p>Hello, <?php 
                    if (isset($_SESSION['email'])) {
                        $email = $_SESSION['email'];
                        $query = mysqli_query($conn, "SELECT users.* FROM `users` WHERE users.email='$email'");
                        while ($row = mysqli_fetch_array($query)) {
                            echo $row['username'];
                        }
                    }
                    ?></p></a>
                    <a href="./cart.php" class="home">Cart</a>
                    <a href="./history.php" class="home">History</a>
                    <a href="../assets/logout.php" class = "logout">Logout</a>
                </div>
            </nav>
    </div>
</body>
</html>