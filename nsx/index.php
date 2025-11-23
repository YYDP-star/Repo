<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Redirect non-admin HR users
if (isset($_SESSION['department']) && $_SESSION['department'] === "HR" && $_SESSION['isAdmin'] !== "1") {
    header("Location: hr.php");
    exit();
}

// Load cars dynamically from cars.txt
$carsFile = "cars.txt";
$cars = [];
if (file_exists($carsFile)) {
    $lines = file($carsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode("|", $line);
        if (count($parts) === 3) {
            $cars[trim($parts[0])] = [
                'number' => trim($parts[1]),
                'phone' => trim($parts[2])
            ];
        }
    }
}

// Generate time slots
$startTime = strtotime("08:00");
$endTime = strtotime("17:00");
$timeSlots = [];
for ($t=$startTime; $t <= $endTime; $t+=30*60) {
    $timeSlots[] = date("h:i A", $t);
}

// Selected date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Load bookings
$bookingsFile = "bookings.txt";
$bookings = [];
if (file_exists($bookingsFile)) {
    $bookings = json_decode(file_get_contents($bookingsFile), true);
}

// Date navigation
$prevDate = date('Y-m-d', strtotime($selectedDate . ' -1 day'));
$nextDate = date('Y-m-d', strtotime($selectedDate . ' +1 day'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Netstrix Car Way - Car Timeline</title>
<style>
body, html {margin:0; padding:0; font-family:'Comic Sans MS',cursive,sans-serif; background:linear-gradient(135deg,#ffecd2,#fcb69f); display:flex; flex-direction:column; align-items:center;}
h1{margin-top:20px; color:#ff6f91; text-shadow:1px 1px 2px #fff;}
.top-bar{width:95%; max-width:1200px; display:flex; justify-content:space-between; align-items:center; margin-top:10px;}
a.logout-btn{padding:8px 15px; background:#ff6f91; color:#fff; border-radius:10px; text-decoration:none; font-weight:bold;}
a.logout-btn:hover{background:#e55a7b;}
.controls{margin:20px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;}
.date-nav{display:flex; align-items:center; gap:10px;}
button.date-btn{padding:5px 10px; border:none; background:#ff6f91; color:#fff; border-radius:5px; cursor:pointer;}
button.date-btn:hover{background:#e55a7b;}
table{border-collapse:separate; border-spacing:5px; background:#fff9f9; border-radius:15px; width:95%; max-width:100%; table-layout:fixed; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
th, td{padding:8px;text-align:center; font-size:14px; border-radius:12px; word-wrap: break-word;}
th{background:#ff9a9e; color:#fff;}
td.slot.available{background:#fff0f5; cursor:pointer; transition:all 0.3s ease;}
td.slot.available:hover{background:#ffd1dc; transform:scale(1.03);}
td.slot.booked{background:#ffb6c1; color:#800; font-weight:bold;}
td.car-name{background:#ffdee9; font-weight:bold; text-align:left; padding-left:10px;}
.booking-note{font-size:12px; white-space:pre-wrap;}
.modal{display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5);}
.modal-content{background:#fff; margin:10% auto; padding:20px; border-radius:10px; width:400px; box-shadow:0 5px 10px rgba(0,0,0,0.3);}
.close{float:right; font-size:18px; font-weight:bold; cursor:pointer;}
.modal-content label{display:block; margin:10px 0 5px;}
.modal-content select, .modal-content textarea{width:100%; padding:5px;}
.modal-content button{margin-top:10px; padding:8px 12px; background:#ff6f91; color:#fff; border:none; border-radius:5px; cursor:pointer;}
.modal-content button:hover{background:#e55a7b;}
@media (max-width:768px){td,th{padding:5px;font-size:12px;}}
</style>
</head>
<body>

<h1>Netstrix Car Way - Car Timeline</h1>
<div class="top-bar">
<div>Logged in as: <b><?=htmlspecialchars($_SESSION['username'])?></b> (<?=htmlspecialchars($_SESSION['department'])?>)</div>
<a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="controls">
<div class="date-nav">
<button class="date-btn" onclick="changeDate('<?=$prevDate?>')">&larr;</button>
<input type="date" id="bookingDate" value="<?=htmlspecialchars($selectedDate)?>">
<button class="date-btn" onclick="changeDate('<?=$nextDate?>')">&rarr;</button>
</div>
<small style="color:#800;">*Booking allowed today or tomorrow only</small>
</div>

<table>
<tr>
<th>Car</th>
<?php foreach($timeSlots as $slot): ?>
<th><?=htmlspecialchars($slot)?></th>
<?php endforeach; ?>
</tr>

<?php foreach($cars as $car => $info): ?>
<tr>
<td class="car-name">
    <?=htmlspecialchars($car)?> (<?=htmlspecialchars($info['number'])?>)
</td>
<?php
$slotIndex=0;
while($slotIndex<count($timeSlots)){
    $slot=$timeSlots[$slotIndex];
    if(isset($bookings[$selectedDate][$car][$slot])){
        $user=$bookings[$selectedDate][$car][$slot]['user'];
        $reason=$bookings[$selectedDate][$car][$slot]['reason'];
        $span=1; $nextIndex=$slotIndex+1;
        while($nextIndex<count($timeSlots)
            && isset($bookings[$selectedDate][$car][$timeSlots[$nextIndex]])
            && $bookings[$selectedDate][$car][$timeSlots[$nextIndex]]['user']==$user
            && $bookings[$selectedDate][$car][$timeSlots[$nextIndex]]['reason']==$reason){
            $span++; $nextIndex++;
        }
        echo '<td class="slot booked" colspan="'.$span.'">🚗 '.htmlspecialchars($user).'<br><span class="booking-note">'.htmlspecialchars($reason).'</span></td>';
        $slotIndex+=$span;
    } else {
        echo '<td class="slot available" data-car="'.htmlspecialchars($car).'" data-time="'.$slot.'">Available</td>';
        $slotIndex++;
    }
}
?>
</tr>
<?php endforeach; ?>
</table>

<!-- Booking Modal -->
<div id="bookingModal" class="modal">
<div class="modal-content">
<span class="close">&times;</span>
<h3>Book Car Slot</h3>
<label>Car:</label>
<input type="text" id="modalCar" disabled>
<label>Date:</label>
<input type="text" id="modalDate" disabled>
<label>Start Time:</label>
<select id="modalStartTime"></select>
<label>End Time:</label>
<select id="modalEndTime"></select>
<label>Reason | Address:</label>
<textarea id="modalReason" rows="3" required></textarea>
<label>Suggestion:</label>
<textarea id="modalSuggestion" rows="3"></textarea>
<button id="confirmBooking">Book</button>
</div>
</div>

<script>
const slots=<?=json_encode($timeSlots)?>;
const bookingDate=document.getElementById('bookingDate');
const modal=document.getElementById('bookingModal');
const modalCar=document.getElementById('modalCar');
const modalDate=document.getElementById('modalDate');
const modalStartTime=document.getElementById('modalStartTime');
const modalEndTime=document.getElementById('modalEndTime');
const modalReason=document.getElementById('modalReason');
const modalSuggestion=document.getElementById('modalSuggestion');
const closeBtn=document.querySelector('.close');

const today=new Date();
const tomorrow=new Date();
tomorrow.setDate(today.getDate()+1);

function changeDate(newDate){
    const sel=new Date(newDate);
    if(sel.toDateString()!==today.toDateString() && sel.toDateString()!==tomorrow.toDateString()){
        alert("Booking allowed today or tomorrow only!"); return;
    }
    window.location.href="index.php?date="+encodeURIComponent(newDate);
}

bookingDate.addEventListener('change', function(){changeDate(this.value);});

document.querySelectorAll('td.slot.available').forEach(cell=>{
    cell.addEventListener('click', function(){
        modalCar.value=this.dataset.car;
        modalDate.value=bookingDate.value;

        modalStartTime.innerHTML='';
        slots.forEach(s=>{modalStartTime.innerHTML+='<option value="'+s+'">'+s+'</option>';});

        modalStartTime.onchange=function(){
            let startIdx=slots.indexOf(modalStartTime.value);
            let maxIdx=Math.min(startIdx+8, slots.length);
            modalEndTime.innerHTML='';
            for(let i=startIdx;i<maxIdx;i++){
                modalEndTime.innerHTML+='<option value="'+slots[i]+'">'+slots[i]+'</option>';
            }
        };
        modalStartTime.onchange();

        modalReason.value='';
        modalSuggestion.value='';
        modal.style.display='block';
    });
});

closeBtn.onclick=function(){modal.style.display='none';};
window.onclick=function(e){if(e.target==modal) modal.style.display='none';};

document.getElementById('confirmBooking').addEventListener('click', function(){
    const car=modalCar.value;
    const date=modalDate.value;
    const startTime=modalStartTime.value;
    const endTime=modalEndTime.value;
    const reason=modalReason.value.trim();
    const suggestion=modalSuggestion.value.trim();
    if(!reason){alert("Reason required."); return;}

    fetch('register.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`car=${encodeURIComponent(car)}&date=${encodeURIComponent(date)}&startTime=${encodeURIComponent(startTime)}&endTime=${encodeURIComponent(endTime)}&reason=${encodeURIComponent(reason)}&suggestion=${encodeURIComponent(suggestion)}`
    }).then(r=>r.text()).then(resp=>{
        if(resp.trim()=='OK') location.reload();
        else alert(resp);
    });
});
</script>

</body>
</html>
