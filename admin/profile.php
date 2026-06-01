<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email'])) {
    header('Location: ../guest/login.php');
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../guest/login.php');
    exit();
}

$msg = '';
$err = '';

$currentEmail = $_SESSION['email'];
$stmt = $conn->prepare('SELECT userID, username, email, gender, dob, password, role FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $currentEmail);
$stmt->execute();
$result = $stmt->get_result();
$sessionUser = $result->fetch_assoc();
$stmt->close();

if (!$sessionUser) {
    session_destroy();
    header('Location: ../guest/login.php');
    exit();
}

$targetUserID = $sessionUser['userID'];

if (isset($_GET['userID'])) {
    $targetUserID = (int) $_GET['userID'];
}

$stmt = $conn->prepare('SELECT userID, username, email, gender, dob, password FROM users WHERE userID = ? LIMIT 1');
$stmt->bind_param('i', $targetUserID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    header('Location: ../admin/dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update-profile'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $gender = $_POST['gender'] ?? '';
        $dob = $_POST['dob'] ?? '';

        if ($username === '' || $email === '' || $dob === '') {
            $err = 'Please fill required fields.';
        } 

        if (strlen($username) > 20 || (strlen($username) )< 4) {
            $err = 'Username must be 4-20 characters!';
        }

        if (strlen($email) < 4 || strlen($email) > 20) {
            $err = 'Email must be 4 to 20 characters!';
        }

        if (substr($email, -10) !== '@gmail.com') {
            $err = 'Email must ends with @gmail.com!';
        }

        if ($gender == '') {
            $err = 'Please select your gender!';
        }

        if (empty($err)) {
            $check = $conn->prepare('SELECT userID FROM users WHERE (username = ? OR email = ?) AND userID != ? LIMIT 1');
            $check->bind_param('ssi', $username, $email, $user['userID']);
            $check->execute();
            $res = $check->get_result();

            if ($res && $res->num_rows > 0) {
                $err = 'Username or email already in use.';
            } else {
                $update = $conn->prepare('UPDATE users SET username = ?, email = ?, gender = ?, dob = ? WHERE userID = ?');
                $update->bind_param('ssssi', $username, $email, $gender, $dob, $user['userID']);

                if ($update->execute()) {
                    if ($sessionUser['userID'] === $user['userID']) {
                        $_SESSION['email'] = $email;
                    }
                    $msg = 'Profile updated successfully.';
                } else {
                    $err = 'Failed to update profile: ' . $conn->error;
                }
                $update->close();
            }
            $check->close();
        }
    }

    if (isset($_POST['update-password'])) {
        $current = $_POST['current-password'] ?? '';
        $new = $_POST['new-password'] ?? '';
        $confirm = $_POST['confirm-password'] ?? '';

        $isEditingOther = ($sessionUser['userID'] !== $user['userID']);

        if (!$isEditingOther && ($current === '' || $new === '' || $confirm === '')) {
            $err = 'Please fill all password fields.';
        } 

        if (strlen($new) < 8) {
            $err = 'Password must be at least 8 characters long!';
        }

        elseif ($new !== $confirm) {
            $err = 'New passwords do not match.';
        } 

        else {
            if (!$isEditingOther && $current !== $user['password']) {
                $err = 'Current password is incorrect.';
            } 
            
            else {
                $update = $conn->prepare('UPDATE users SET password = ? WHERE userID = ?');
                $update->bind_param('si', $new, $user['userID']);

                if ($update->execute()) {
                    $msg = 'Password updated successfully.';
                } 
                
                else {
                    $err = 'Failed to update password: ' . $conn->error;
                }

                $update->close();
            }
        }
    }

    if (isset($_POST['delete-account'])) {
        $confirm = $_POST['confirm-password'] ?? '';
        $isEditingOther = ($sessionUser['userID'] !== $user['userID']);

        if (!$isEditingOther && $confirm === '') {
            $err = 'Please enter your password to confirm.';
        } elseif (!$isEditingOther && $confirm !== $user['password']) {
            $err = 'Password incorrect.';
        } else {
            $del = $conn->prepare('DELETE FROM users WHERE userID = ?');
            $del->bind_param('i', $user['userID']);
            if ($del->execute()) {
                if ($isEditingOther) {
                    $_SESSION['success'] = 'User deleted successfully.';
                    header('Location: ../admin/dashboard.php');
                    exit();
                } else {
                    session_unset();
                    session_destroy();
                    header('Location: ../guest/index.php');
                    exit();
                }
            } else {
                $err = 'Failed to delete account: ' . $conn->error;
            }
            $del->close();
        }
    }

    $stmt = $conn->prepare('SELECT userID, username, email, gender, dob, password FROM users WHERE userID = ? LIMIT 1');
    $stmt->bind_param('i', $user['userID']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
}

function esc($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Your Profile</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php
        include '../assets/header-admin.php';
        ?>
    </header>

    <main class="content">
        <div class="opening"><h2>Your Profile</h2></div>

        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success-manage">' . $_SESSION['success']. '</div>';
            unset($_SESSION['success']);
        } elseif ($msg) {
            echo '<div class="success-manage">' . esc($msg) . '</div>';
        }

        if (isset($_SESSION['error'])) {
            echo '<div class="error-manage">' . $_SESSION['error']. '</div>';
            unset($_SESSION['error']);
        } elseif ($err) {
            echo '<div class="error-manage">' . esc($err) . '</div>';
        }
        ?>

        <div class="profile-grid">
            <div class="form-container">
                <form method="post">
                    <h3>Update Profile Information</h3>
                    <div class="form"><label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo esc($user['username']); ?>"></div>

                    <div class="form"><label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo esc($user['email']); ?>"></div>

                    <div class="form"><label for="gender">Gender</label>
                    <select id="gender" name="gender">
                        <option value="">Select Gender</option>
                        <option value="male" <?php if($user['gender']==='male') echo 'selected'; ?>>Male</option>
                        <option value="female" <?php if($user['gender']==='female') echo 'selected'; ?>>Female</option>
                    </select></div>

                    <div class="form"><label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" value="<?php echo esc($user['dob']); ?>"></div>

                    <input type="submit" name="update-profile" value="Save Changes" class="btn">
                </form>
            </div>

            <div>
                <div class="form-container">
                    <form method="post">
                        <h3>Change Password</h3>
                        <div class="form">
                            <label for="current-password">Current Password</label>
                            <input type="password" id="current-password" name="current-password">
                        </div>

                        <div class="form">
                            <label for="new-password">New Password</label>
                            <input type="password" id="new-password" name="new-password">
                        </div>

                        <div class="form">
                            <label for="confirm-password">Confirm New Password</label>
                            <input type="password" id="confirm-password" name="confirm-password">
                        </div>

                        <input type="submit" name="update-password" value="Update Password" class="btn">
                    </form>
                </div>

                <div class="form-container" style="color: red; outline: rgba(163, 17, 17, 1) 1px solid">
                    <form method="post" onsubmit="return confirm('Are you sure you want to delete your account? This cannot be undone.');">
                        <h3>Delete Account</h3>
                        <p style="color:rgba(163, 17, 17, 1)">Once deleted, your account cannot be recovered.</p>
                        
                        <div class="form">
                            <label for="confirm-password-del" style="color:white">Confirm Password</label>
                            <input type="password" id="confirm-password-del" name="confirm-password">
                        </div>

                        <input type="submit" name="delete-account" value="Delete Account" class="btn" style="background-color:red">
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <?php include '../assets/footer.html'; ?>
    </footer>
</body>
</html>