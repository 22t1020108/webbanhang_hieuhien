<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['isLoggedIn'] = true;
    $_SESSION['username'] = "Hiếu Hiền";
}
header(header: "Location: index.php");
exit();
?>