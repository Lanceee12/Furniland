<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
    <?php
    include '../assets/header-guest.html';
    ?>
    </header>

    <main class="content">
        <div class="form-container" id="register-form">
            <h2>Register</h2>
            
            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo '<div class="error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }

            if (isset($_SESSION['success'])) {
                echo '<div class="success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>

            <form method="post" action="registration.php" id="registerForm" onsubmit="return validatePassword()">
                <div class="form">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username">
                </div>

                <div class="form">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>

                <div class="form">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>

                <div class="form">
                    <label for="repassword">Confirm Password</label>
                    <input type="password" id="repassword" name="repassword">
                </div>
                
                <div class="form">
                    <label for="radio-gender">Gender</label>
                    <div class="form-gender">
                        <input type="radio" name="radio-gender" value="male" id="radio-male">
                        <label>Male</label>
                        <input type="radio" name="radio-gender" value="female" id="radio-female">
                        <label>Female</label>
                    </div>
                </div>

                <div class="form">
                    <label for="dob">Date of Birth</label>
                    <input type="date" name="dob" id="dob">
                </div>

                <input type="submit" value="Register" class="btn" id="register" name="register">
                
                <p>Already have an account? <a href="./login.php" class="here">Login Here</a></p>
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