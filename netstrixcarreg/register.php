<?php
// Simulated database file
$file = 'bookings.txt';

// Get booking details
$car = $_POST['car'] ?? '';
$time = $_POST['time'] ?? '';

if (!$car || !$time) {
    echo "Invalid data";
    exit;
}

// Save to file (append)
$entry = "$car - $time\n";
file_put_contents($file, $entry, FILE_APPEND);

// Respond to frontend
echo "OK";
