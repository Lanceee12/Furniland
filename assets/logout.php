<?php
session_start();
if (isset($_COOKIE['remember_userID'])) {
    setcookie('remember_userID', '', time() - 3600, '/');
}
session_destroy();
header("Location: ../guest/index.php");
exit();
?>