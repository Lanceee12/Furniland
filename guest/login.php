<?php
session_start();
include 'connect.php';

if (isset($_SESSION['email'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../member/catalog.php");
    }
    exit();
}

if (isset($_COOKIE['remember_userID']) && !isset($_SESSION['email'])) {
    $userID = $_COOKIE['remember_userID'];
    
    $sql = "SELECT * FROM users WHERE userID = '$userID'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role'];
        
        if ($row['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../member/catalog.php");
        }
        exit();
    } else {
        setcookie('remember_userID', '', time() - 3600, '/');
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php
        include '../assets/header-guest.html';
        ?>
    </header>

    <main class="content">
        <div class="form-container" id="login-form">
            <h2>Login</h2>

            <?php
            if (isset($_SESSION['error'])) {
                echo '<div class="error" >' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }

            if (isset($_SESSION['success'])) {
                echo '<div class="success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>

            <form method="post" action="registration.php">
                <div class="form">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form2">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember Me</label>
                </div>
                
                <input type="submit" value="Login" class="btn" id="login" name="login">
                <p>Don't have an account? <a href="./register.php" class="here">Register Here</a></p>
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