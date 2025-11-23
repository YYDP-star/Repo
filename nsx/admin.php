<?php
session_start();

// ✅ Only allow admin users
if (!isset($_SESSION['username']) || $_SESSION['isAdmin'] !== "1") {
    header("Location: login.php");
    exit();
}

// Cars list (driver contacts) → load from file instead of hardcoded
$carsFile = "cars.txt";
$cars = [];
if (file_exists($carsFile)) {
    $lines = file($carsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($carName, $phone) = explode("|", $line);
        $cars[trim($carName)] = trim($phone);
    }
}

// Load bookings
$bookingsFile = "bookings.txt";
$bookings = [];
if (file_exists($bookingsFile)) {
    $bookings = json_decode(file_get_contents($bookingsFile), true);
}

// 🔽 Flatten bookings into a single list for sorting
$flattened = [];
if (!empty($bookings)) {
    foreach ($bookings as $date => $carsData) {
        foreach ($carsData as $car => $slots) {
            foreach ($slots as $time => $info) {
                $flattened[] = [
                    'date' => $date,
                    'car' => $car,
                    'time' => $time,
                    'user' => $info['user'],
                    'department' => isset($info['department']) ? $info['department'] : 'N/A',
                    'reason' => $info['reason'],
                    'driver' => isset($cars[$car]) ? $cars[$car] : 'N/A'
                ];
            }
        }
    }

    // 🔽 Sort by datetime (latest first)
    usort($flattened, function ($a, $b) {
        $dateTimeA = strtotime($a['date'] . ' ' . $a['time']);
        $dateTimeB = strtotime($b['date'] . ' ' . $b['time']);
        return $dateTimeB <=> $dateTimeA;
    });
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Netstrix Car Way - Admin</title>
<style>
body, html {
    height: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #324ff5, #6fa1ff, #ff6f91);
    padding: 20px;
}
h1 {
    color: #fff;
    text-align: center;
    margin-bottom: 20px;
    text-shadow: 1px 1px 2px #000;
}
.top-bar {
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.nav-links a {
    padding: 8px 15px;
    margin-right: 10px;
    background: #ff6f91;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
}
.nav-links a:hover { background: #e55a7b; }
.logout-btn {
    padding: 8px 15px;
    background: #ff6f91;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    font-weight: bold;
}
.logout-btn:hover { background: #e55a7b; }
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
}
th, td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: center;
    font-size: 14px;
}
th {
    background: #324ff5;
    color: #fff;
}
tr:nth-child(even) { background: #f9f9f9; }
.no-data { text-align: center; color: #fff; margin-top: 50px; font-size: 18px; }
</style>
</head>
<body>

<h1>Netstrix Car Way - Admin Panel</h1>

<div class="top-bar">
    <div class="nav-links">
        <a href="index.php">Car Registration</a>
        <a href="user_list.php">User Management</a>
        <a href="cars.php">Manage Cars</a>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<?php if (!empty($flattened)): ?>
<table>
    <tr>
        <th>Date</th>
        <th>Car</th>
        <th>Time</th>
        <th>User</th>
        <th>Department</th>
        <th>Reason</th>
        <th>Driver Contact</th>
    </tr>
    <?php foreach ($flattened as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td><?= htmlspecialchars($row['car']) ?></td>
            <td><?= htmlspecialchars($row['time']) ?></td>
            <td><?= htmlspecialchars($row['user']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td><?= htmlspecialchars($row['reason']) ?></td>
            <td><?= htmlspecialchars($row['driver']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
<p class="no-data">No bookings found.</p>
<?php endif; ?>

</body>
</html>
