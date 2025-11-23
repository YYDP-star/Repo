<?php
session_start();

// Only admin
if (!isset($_SESSION['username']) || $_SESSION['isAdmin'] !== "1") {
    header("Location: login.php");
    exit();
}

// Load cars
$carsFile = "cars.txt";
$cars = [];
if (file_exists($carsFile)) {
    $lines = file($carsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($carName, $carNumber) = explode("|", $line);
        $cars[] = ["name" => trim($carName), "number" => trim($carNumber)];
    }
}

// Add or update car
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carName = trim($_POST['car_name']);
    $carNumber = trim($_POST['car_number']);
    $editId = isset($_POST['edit_id']) ? intval($_POST['edit_id']) : -1;

    if ($carName && $carNumber) {
        if ($editId >= 0 && isset($cars[$editId])) {
            $cars[$editId] = ["name"=>$carName,"number"=>$carNumber];
        } else {
            $cars[] = ["name"=>$carName,"number"=>$carNumber];
        }

        $out = "";
        foreach ($cars as $c) {
            $out .= $c['name']."|".$c['number']."\n";
        }
        file_put_contents($carsFile, $out);
        header("Location: cars.php");
        exit();
    }
}

// Delete
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    if (isset($cars[$deleteId])) unset($cars[$deleteId]);
    $out = "";
    foreach ($cars as $c) $out .= $c['name']."|".$c['number']."\n";
    file_put_contents($carsFile, $out);
    header("Location: cars.php");
    exit();
}

// Edit
$editCar = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    if (isset($cars[$editId])) $editCar = $cars[$editId];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Cars</title>
<style>
body {font-family:Arial,sans-serif; background:#f0f0f0; margin:0; padding:20px;}
h1{text-align:center; color:#333;}
.top-bar {display:flex; justify-content:center; gap:20px; margin-bottom:20px;}
.top-bar a {padding:10px 15px; background:#ff6f91; color:#fff; text-decoration:none; border-radius:5px;}
.top-bar a:hover{background:#e55a7b;}
form {background:#fff; padding:15px; border-radius:8px; max-width:400px; margin:0 auto 20px;}
input[type=text]{width:100%; padding:8px; margin:5px 0 10px; border:1px solid #ccc; border-radius:5px;}
button {padding:8px 15px; background:#324ff5; color:#fff; border:none; border-radius:5px; cursor:pointer;}
button:hover {background:#253ecf;}
table{width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden;}
th,td{padding:8px; text-align:center; border:1px solid #ccc;}
th{background:#324ff5; color:#fff;}
a.action-btn {padding:5px 10px; border-radius:5px; text-decoration:none; color:#fff;}
.edit-btn{background:#ffb347;}
.delete-btn{background:#ff6f91;}
a.action-btn:hover{opacity:0.8;}
</style>
</head>
<body>

<h1>Manage Cars</h1>

<div class="top-bar">
<a href="cars.php">Car Registration</a>
<a href="users.php">User Management</a>
</div>

<form method="post">
<h3><?= $editCar ? "Edit Car" : "Add New Car" ?></h3>
<input type="text" name="car_name" placeholder="Car Name" value="<?= $editCar ? htmlspecialchars($editCar['name']) : '' ?>" required>
<input type="text" name="car_number" placeholder="Car Number" value="<?= $editCar ? htmlspecialchars($editCar['number']) : '' ?>" required>
<?php if($editCar): ?>
<input type="hidden" name="edit_id" value="<?= $_GET['edit'] ?>">
<?php endif; ?>
<button type="submit"><?= $editCar ? "Update" : "Add" ?></button>
</form>

<table>
<tr>
<th>#</th>
<th>Car Name</th>
<th>Car Number</th>
<th>Actions</th>
</tr>
<?php foreach($cars as $id=>$car): ?>
<tr>
<td><?= $id+1 ?></td>
<td><?= htmlspecialchars($car['name']) ?></td>
<td><?= htmlspecialchars($car['number']) ?></td>
<td>
<a href="cars.php?edit=<?= $id ?>" class="action-btn edit-btn">Edit</a>
<a href="cars.php?delete=<?= $id ?>" class="action-btn delete-btn" onclick="return confirm('Delete this car?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
