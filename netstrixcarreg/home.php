<?php
// cars list
$cars = [
    "Suzuki Ertiga",
    "Suzuki R-4",
    "Toyota Vios",
    "Honda Civic",
    "Mitsubishi Xpander"
];

// Generate time slots
$startTime = strtotime("08:00");
$endTime = strtotime("17:00");
$interval = 30 * 60; // 30 minutes in seconds
$timeSlots = [];

for ($time = $startTime; $time <= $endTime; $time += $interval) {
    $timeSlots[] = date("h:i A", $time);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Car Registration Timeline</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; table-layout: fixed; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: center; font-size: 14px; }
        th { background: #f4f4f4; }
        .slot { background: #fdfdfd; cursor: pointer; }
        .slot:hover { background: #e2e2ff; }
        .booked { background: #ffcaca; color: #a00; cursor: not-allowed; }
        .car-name { font-weight: bold; background: #f9f9f9; }
        col.car-col { width: 100px; }
        col.slot-col { width: 50px; }
    </style>
</head>
<body>

<h2>Car Registration Timeline</h2>
<table>
    <colgroup>
        <col class="car-col">
        <?php foreach ($timeSlots as $slot): ?>
            <col class="slot-col">
        <?php endforeach; ?>
    </colgroup>

    <tr>
        <th>Car</th>
        <?php foreach ($timeSlots as $slot): ?>
            <th><?= $slot ?></th>
        <?php endforeach; ?>
    </tr>

    <?php foreach ($cars as $carIndex => $car): ?>
        <tr>
            <td class="car-name"><?= htmlspecialchars($car) ?></td>
            <?php foreach ($timeSlots as $timeIndex => $slot): ?>
                <td class="slot" 
                    data-car="<?= htmlspecialchars($car) ?>" 
                    data-time="<?= $slot ?>">
                    Available
                </td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
</table>

<script>
document.querySelectorAll('.slot').forEach(slot => {
    slot.addEventListener('click', function() {
        if (this.classList.contains('booked')) return; // already booked

        let car = this.dataset.car;
        let time = this.dataset.time;

        // Send booking request to server
        fetch('register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `car=${encodeURIComponent(car)}&time=${encodeURIComponent(time)}`
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === 'OK') {
                this.textContent = 'Booked';
                this.classList.add('booked');
            } else {
                alert('Booking failed: ' + data);
            }
        });
    });
});
</script>

</body>
</html>
