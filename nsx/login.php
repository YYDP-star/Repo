<?php
session_start();
$usersFile = "users.txt";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!file_exists($usersFile)) die("No users registered.");

    $lines = file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $found = false;
    foreach ($lines as $line) {
        list($user, $hash, $phone, $department, $isAdmin) = explode(":", $line);
        if ($user === $username && password_verify($password, $hash)) {
            $_SESSION['username'] = $username;
            $_SESSION['department'] = $department;
            $_SESSION['isAdmin'] = $isAdmin;
            $found = true;
            break;
        }
    }
    if ($found) {
        if ($isAdmin === "1") header("Location: admin.php");
        else header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Netstrix Car Way - Login</title>
<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #324ff5, #6fa1ff, #ff6f91);
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .login-container {
        background: rgba(255,255,255,0.95);
        padding: 30px 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        width: 350px;
        text-align: center;
        position: relative;
    }
    h1 {
        margin-bottom: 20px;
        color: #ff6f91;
        font-family: 'Verdana', sans-serif;
        text-shadow: 1px 1px 2px #fff;
    }
    h2 {
        margin-bottom: 15px;
        color: #324ff5;
    }
    input[type=text], input[type=password] {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        width: 100%;
        padding: 10px;
        background: #324ff5;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }
    button:hover { background: #253ecf; }
    .error {
        color: red;
        margin-bottom: 15px;
    }
    a { color: #324ff5; text-decoration: none; }
</style>
</head>
<body>
<div class="login-container">
    <h1>Netstrix Car Way</h1>
    <h2>Login</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p style="margin-top: 15px;">Don't have an account? <a href="register_user.php">Register here</a></p>
</div>
</body>
</html>
