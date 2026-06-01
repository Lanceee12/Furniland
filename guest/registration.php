<?php 
session_start();
include 'connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $repassword = isset($_POST['repassword']) ? $_POST['repassword'] : '';
    $gender = isset($_POST['radio-gender']) ? $_POST['radio-gender'] : '';
    $dob = isset($_POST['dob']) ? $_POST['dob'] : '';   

    if (empty($username) || empty($email) || empty($password) || empty($repassword) || empty($dob)) {
        $_SESSION['error'] = "Please fill in all required fields!";
        header("Location: register.php");
        exit();
    }

    if (strlen($username) < 4 || strlen($username) > 20) {
        $_SESSION['error'] = "Username must be 4 to 20 characters or less!";
        header("Location: register.php");
        exit();
    }

    if (strlen($email) > 20) {
        $_SESSION['error'] = "Email must be 20 characters or less!";
        header("Location: register.php");
        exit();
    }

    if (substr($email, -10) !== '@gmail.com') {
        $_SESSION['error'] = "Email must end with @gmail.com!";
        header("Location: register.php");
        exit();
    }

    if (strlen($password) < 8) {
        $_SESSION['error'] = "Password must be at least 8 characters long!";
        header("Location: register.php");
        exit();
    }

    if ($password !== $repassword) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    if (($gender !== 'male' && $gender !== 'female')) {
        $_SESSION['error'] = "Please select your gender!";
        header("Location: register.php");
        exit();
    }

    $dobTimestamp = strtotime($dob);

    if ($dobTimestamp > time()) {
        $_SESSION['error'] = "Date of birth cannot be in the future!";
        header("Location: register.php");
        exit();
    }

    $checkUsername = "SELECT * FROM users WHERE username = '$username'";
    $resultUsername = $conn->query($checkUsername);
    
    if (!$resultUsername) {
        $_SESSION['error'] = "Error checking username: " . $conn->error;
        header("Location: register.php");
        exit();
    }
    
    if ($resultUsername->num_rows > 0) {
        $_SESSION['error'] = "Username already exists!";
        header("Location: register.php");
        exit();
    }

    $checkEmail = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($checkEmail);
    
    if (!$result) {
        $_SESSION['error'] = "Error checking email: " . $conn->error;
        header("Location: register.php");
        exit();
    }
    
    if ($result->num_rows > 0) {
        $_SESSION['error'] = "Email Address already exists!";
        header("Location: register.php");
        exit();
    } 

    else {
        $role = 'member';
        $insertQuery = "INSERT INTO users (username, email, password, gender, dob, role) VALUES ('$username', '$email', '$password', '$gender', '$dob', '$role')";
        if ($conn->query($insertQuery) == TRUE){
            $_SESSION['success'] = "Registration successful! You can login now.";
            header("Location: login.php");
            exit();
        }

        else {
            $_SESSION['error'] = "Error: " . $conn->error;
            header("Location: register.php");
            exit();
        }
    }
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and Password must not be empty!";
        header("Location: login.php");
        exit();
    }

    $sql = "SELECT * FROM users WHERE email = '$email' and password = '$password'";
    $result = $conn->query($sql);
    
    if (!$result) {
        $_SESSION['error'] = "Error: " . $conn->error;
        header("Location: login.php");
        exit();
    }
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role'];
        
        if (isset($_POST['remember']) && $_POST['remember'] == 'on') {
            $userID = $row['userID'];
            setcookie('remember_userID', $userID, time() + (7 * 24 * 60 * 60), '/');
        }
        
        if ($row['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../member/catalog.php");
        }
        exit();
    } 
    
    else {
        $_SESSION['error'] = "Invalid email or password!";
        header("Location: login.php");
        exit();
    }
}
?>