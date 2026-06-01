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

if (isset($_GET['delete']) && isset($_GET['userID'])) {
    $userID = $_GET['userID'];
    $deleteQuery = "DELETE FROM users WHERE userID = '$userID'";
    
    if ($conn->query($deleteQuery) === TRUE) {
        $_SESSION['user-success'] = "User deleted successfully!";
        header("Location: user.php");
        exit();
    } else {
        $_SESSION['user-error'] = "Error deleting user: " . $conn->error;
        header("Location: user.php");
        exit();
    }
}


$currentUserEmail = isset($_SESSION['email']) ? $_SESSION['email'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage-Users</title>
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
            <h2 class= "admin-dash">Manage Users</h2>
        </div>
        
        <?php
        if (isset($_SESSION['user-success'])) {
            echo '<div class="success-manage">' . $_SESSION['user-success'] . '</div>';
            unset($_SESSION['user-success']);
        }
        if (isset($_SESSION['user-error'])) {
            echo '<div class="error-manage">' . $_SESSION['user-error'] . '</div>';
            unset($_SESSION['user-error']);
        }
        ?>
        
        <div>
            <table class ="table">
                <thead class= "table-head">
                    <tr>
                        <th class="inside-table">Username</th>
                        <th class="inside-table">Email</th>
                        <th class="inside-table">Gender</th>
                        <th class="inside-table">Date of Birth</th>
                        <th class="inside-table">Role</th>
                        <th class="inside-table">Actions</th>
                    </tr>
                </thead>
                <tbody class= "table-body">
                    <?php
                    $query = "SELECT * FROM users";
                    $result = $conn->query($query);
                    
                    if(!$result){
                        die("Query Failed: " . $conn->error);
                    }
                    
                    else {
                        while ($row = $result->fetch_assoc()){
                            $isCurrentAdmin = ($row['role'] == 'admin');
                            ?>
                            <tr>
                                <td class="inside-table" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo ($row['username']); ?></td>
                                <td class="inside-table" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo ($row['email']); ?></td>
                                <td class="inside-table" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo ($row['gender']); ?></td>
                                <td class="inside-table" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo ($row['dob']); ?></td>
                                <td class="inside-table" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo ($row['role']); ?></td>
                                <td class="inside-table" style="border-bottom: rgb(3, 51, 81) 1px solid">
                                    <?php
                                    if ($isCurrentAdmin) {
                                        echo '<span style="font-weight:bold; font-style:italic;">Current Admin</span>';
                                    } elseif ($row['role'] == 'member') {
                                        echo '<a href="?delete=1&userID=' . $row['userID'] . '" onclick="return confirm(\'Are you sure you want to delete this user?\');" class="delete">Delete</a>';
                                    } else {
                                        echo '-';
                                    }
                                    ?>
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
        <?php
        include '../assets/footer.html';
        ?>
    </footer>
</body>
</html>