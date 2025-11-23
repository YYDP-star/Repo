<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // if installed via Composer
// OR require 'PHPMailer/src/PHPMailer.php';
//    require 'PHPMailer/src/SMTP.php';
//    require 'PHPMailer/src/Exception.php';

if (!isset($_SESSION['username'])) {
    echo "Not logged in";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car = trim($_POST['car'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $startTime = trim($_POST['startTime'] ?? '');
    $endTime = trim($_POST['endTime'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    $suggestion = trim($_POST['suggestion'] ?? '');
    $user = $_SESSION['username'];

    if (!$car || !$date || !$startTime || !$endTime || !$reason) {
        echo "Missing data";
        exit();
    }

    // Load cars to get driver email
    $carsFile = "cars.txt";
    $cars = [];
    if (file_exists($carsFile)) {
        $lines = file($carsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $parts = explode("|", $line);
            if (count($parts) === 3) {
                $cars[trim($parts[0])] = [
                    'number' => trim($parts[1]),
                    'email'  => trim($parts[2])  // changed to email
                ];
            }
        }
    }

    if (!isset($cars[$car])) {
        echo "Car not found";
        exit();
    }
    $driverEmail = $cars[$car]['email'];

    // Load existing bookings
    $bookingsFile = "bookings.txt";
    $bookings = [];
    if (file_exists($bookingsFile)) {
        $bookings = json_decode(file_get_contents($bookingsFile), true);
        if (!is_array($bookings)) $bookings = [];
    }

    if (!isset($bookings[$date])) $bookings[$date] = [];
    if (!isset($bookings[$date][$car])) $bookings[$date][$car] = [];

    // Generate slots
    $slots = [];
    $start = strtotime($startTime);
    $end = strtotime($endTime);
    while ($start <= $end) {
        $slots[] = date("h:i A", $start);
        $start += 30 * 60;
    }

    // Check conflicts
    foreach ($slots as $s) {
        if (isset($bookings[$date][$car][$s])) {
            echo "This slot is already booked by another user!";
            exit();
        }
    }

    // Save booking
    foreach ($slots as $s) {
        $bookings[$date][$car][$s] = [
            'user' => $user,
            'reason' => $reason,
            'suggestion' => $suggestion
        ];
    }
    file_put_contents($bookingsFile, json_encode($bookings, JSON_PRETTY_PRINT));

    // --- Email Notification ---
    if ($driverEmail) {
        $subject = "🚗 Car Booking Alert - $car ({$cars[$car]['number']})";
        $body = "Hello,\n\nYour car has been booked.\n\n"
            . "Car: $car ({$cars[$car]['number']})\n"
            . "Date: $date\n"
            . "Time: $startTime - $endTime\n"
            . "Booked by: $user\n"
            . "Reason: $reason\n"
            . "Suggestion: $suggestion\n\n"
            . "Please prepare accordingly.\n\n-- Netstrix Car Way";

        $mail = new PHPMailer(true);
        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';   // use Gmail SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'yeyintdepar@gmail.com';  // your Gmail
            $mail->Password = 'pmkv yzwl myig tyro';    // app password (NOT Gmail login password)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender & recipient
            $mail->setFrom('yourgmail@gmail.com', 'Netstrix Car Way');
            $mail->addAddress($driverEmail);

            // Content
            $mail->isHTML(false);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
        } catch (Exception $e) {
            file_put_contents("email_log.txt", date("c") . " - Email failed: {$mail->ErrorInfo}\n", FILE_APPEND);
        }
    }

    echo "OK";
    exit();
}
?>
