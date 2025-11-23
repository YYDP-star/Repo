<?php
session_start();
$usersFile = "users.txt";
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $confirm    = trim($_POST['confirm']);
    $phone      = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $isAdmin    = isset($_POST['isAdmin']) ? "1" : "0";

    if (!$username || !$password || !$confirm || !$phone || !$department) {
        $message = "All fields are required.";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {
        if (!file_exists($usersFile)) file_put_contents($usersFile, '');
        $lines = file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $exists = false;
        foreach ($lines as $line) {
            list($user,) = explode(":", $line, 2);
            if ($user === $username) { $exists = true; break; }
        }
        if ($exists) {
            $message = "Username already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            file_put_contents($usersFile, "$username:$hash:$phone:$department:$isAdmin\n", FILE_APPEND | LOCK_EX);
            $message = "User registered successfully. <a href='login.php'>Login here</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration</title>
<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
        /* 🌈 Gradient background */
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .register-container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        width: 350px;
        text-align: center;
    }
    .register-container h2 {
        margin-bottom: 20px;
        color: #333;
    }
    input[type=text], input[type=password], select {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px 0;
        border: 1px solid #ccc;
        border-radius: 6px;
    }
    button {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #324ff5, #5a67d8);
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }
    button:hover { background: linear-gradient(135deg, #253ecf, #434190); }
    .message { color: green; margin-bottom: 15px; }
    a { color: #324ff5; text-decoration: none; }
    a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="register-container">
    <h2>Register New User</h2>
    <?php if ($message) echo "<div class='message'>$message</div>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required>
        <input type="text" name="phone" placeholder="Office Phone Number" pattern="[0-9]{10}" maxlength="10" required>
        <select name="department" required>
            <option value="">--Select Department--</option>
            <option value="IT">IT</option>
            <option value="HR">HR</option>
            <option value="Finance">Finance</option>
            <option value="Marketing">Marketing</option>
        </select>
        <label>
            <input type="checkbox" name="isAdmin"> Admin User
        </label>
        <br><br>
        <button type="submit">Register</button>
    </form>
    <p style="margin-top:15px;">Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
