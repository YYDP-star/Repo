<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: captive_portal.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Access Granted</title>
</head>
<body>
    <h1 style="text-align:center; margin-top: 100px;">✅ You are now connected to the internet!</h1>
</body>
</html>
