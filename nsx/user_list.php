<?php
session_start();

// Only admin users
if(!isset($_SESSION['username']) || $_SESSION['isAdmin'] !== "1"){
    header("Location: login.php");
    exit();
}

$usersFile = "users.txt";

// Handle delete request
if(isset($_GET['delete'])){
    $deleteUser = $_GET['delete'];

    // Prevent admin from deleting themselves
    if($deleteUser === $_SESSION['username']){
        $error = "You cannot delete your own account!";
    } else {
        $lines = file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $newLines = [];
        foreach($lines as $line){
            list($username,) = explode(":", $line, 2);
            if($username !== $deleteUser){
                $newLines[] = $line;
            }
        }
        file_put_contents($usersFile, implode("\n", $newLines)."\n");
        $success = "User '$deleteUser' deleted successfully.";
    }
}

// Load users
$users = [];
if(file_exists($usersFile)){
    $lines = file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach($lines as $line){
        list($username, $hash, $phone, $department, $isAdmin) = explode(":", $line);
        $users[] = [
            "username" => $username,
            "phone" => $phone,
            "department" => $department,
            "isAdmin" => $isAdmin
        ];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Netstrix Car Way - User Management</title>
<style>
body, html { font-family: Arial, sans-serif; padding: 20px; background: linear-gradient(135deg,#324ff5,#6fa1ff,#ff6f91);}
h1{color:#fff; text-align:center; margin-bottom:20px; text-shadow:1px 1px 2px #000;}
table {width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden;}
th, td {border:1px solid #ccc; padding:8px; text-align:center;}
th {background:#324ff5; color:#fff;}
tr:nth-child(even){background:#f9f9f9;}
.top-bar {margin-bottom:20px; display:flex; justify-content:space-between; align-items:center;}
.logout-btn {padding:8px 15px; background:#ff6f91; color:#fff; border:none; border-radius:5px; text-decoration:none; font-weight:bold;}
.logout-btn:hover {background:#e55a7b;}
.delete-btn {padding:5px 10px; background:#ff4d4d; color:#fff; border:none; border-radius:5px; cursor:pointer;}
.delete-btn:hover {background:#cc0000;}
.message {text-align:center; margin-bottom:15px; font-weight:bold; color:yellow;}
</style>
</head>
<body>

<h1>Netstrix Car Way - User Management</h1>
<div class="top-bar">
    <div>Logged in as: <b><?=htmlspecialchars($_SESSION['username'])?></b> (Admin)</div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<?php if(isset($error)): ?>
<div class="message" style="color:red;"><?=htmlspecialchars($error)?></div>
<?php endif; ?>
<?php if(isset($success)): ?>
<div class="message" style="color:lightgreen;"><?=htmlspecialchars($success)?></div>
<?php endif; ?>

<?php if(!empty($users)): ?>
<table>
<tr>
<th>Username</th>
<th>Office Phone</th>
<th>Department</th>
<th>Role</th>
<th>Action</th>
</tr>
<?php foreach($users as $user): ?>
<tr>
<td><?=htmlspecialchars($user['username'])?></td>
<td><?=htmlspecialchars($user['phone'])?></td>
<td><?=htmlspecialchars($user['department'])?></td>
<td><?= $user['isAdmin'] === "1" ? "Admin" : "User" ?></td>
<td>
<?php if($user['username'] !== $_SESSION['username']): ?>
<a href="?delete=<?=urlencode($user['username'])?>" onclick="return confirm('Are you sure to delete <?=htmlspecialchars($user['username'])?>?');" class="delete-btn">Delete</a>
<?php else: ?>
-
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p style="text-align:center; color:#fff; margin-top:50px;">No users found.</p>
<?php endif; ?>

</body>
</html>
