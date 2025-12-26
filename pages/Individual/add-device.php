<?php
session_start();
include "../../includes/config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['type']!=='individual'){
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];
$msg = '';

/* ===============================
   FETCH DEVICE HISTORY COUNT
================================ */
$stmt = $conn->prepare("SELECT COUNT(*) as total_devices FROM devices WHERE user_id=?");
$stmt->execute([$user_id]);
$total_devices = $stmt->fetch()['total_devices'];

/* ===============================
   FETCH ACTIVE DEVICE (only 1)
================================ */
$stmt = $conn->prepare("SELECT * FROM devices WHERE user_id=? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$device = $stmt->fetch();

/* ===============================
   ADD NEW DEVICE (only if none exists)
================================ */
if(isset($_POST['add_device'])){
    if($device){
        $msg = "<div class='alert alert-danger'>You already have an active device. Delete it first.</div>";
    } else {
        $device_name = trim($_POST['device_name']);
        if($device_name==''){
            $msg = "<div class='alert alert-danger'>Device name required</div>";
        } else {
            $device_id = uniqid("dev_");
            $stmt = $conn->prepare("INSERT INTO devices (user_id, device_name, device_id, status) VALUES (?, ?, ?, 'disconnected')");
            $stmt->execute([$user_id, $device_name, $device_id]);
            // Reload device info so we can show QR immediately
            header("Location: add-device.php");
            exit;
        }
    }
}

/* ===============================
   DELETE DEVICE
================================ */
if(isset($_GET['delete']) && $_GET['delete']>0){
    $del_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM devices WHERE id=? AND user_id=?");
    $stmt->execute([$del_id, $user_id]);
    header("Location: add-device.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    
<title>WhatsApp Device</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

h1 { color:#075E54; margin-bottom:20px; text-align:center; }
.qr-box{ border:2px dashed #ccc; padding:20px; text-align:center; border-radius:10px; position:relative; }
.status-dot{ width:12px; height:12px; border-radius:50%; display:inline-block; margin-right:5px; }
.connected{ background:green; }
.disconnected{ background:red; }
.timer{ position:absolute; top:10px; right:10px; font-weight:bold; color:#555; }
button{ border-radius:6px; margin-top:10px; }
#incomingMessages{ max-height:200px; overflow-y:auto; margin-top:15px; background:#fff; padding:10px; border-radius:8px; border:1px solid #ccc; }
#incomingMessages p{ margin:0 0 5px; font-size:14px; }
</style>
</head>
<?php include "./Individual-navbar/navbar.php"; ?>
<body>



<div class="container mt-4">
<h1>WhatsApp Bulk Message</h1>
<p>Total devices ever added: <strong><?= $total_devices ?></strong></p>
<?= $msg ?>

<!-- ADD DEVICE FORM -->
<?php if(!$device): ?>
<div class="card shadow p-4 mb-4">
<h5>Add New Device</h5>
<form method="POST">
<div class="row">
<div class="col-md-8">
<input type="text" name="device_name" class="form-control" placeholder="Device name">
</div>
<div class="col-md-4">
<button name="add_device" class="btn btn-primary w-100">Add Device</button>
</div>
</div>
</form>
</div>
<?php endif; ?>

<!-- ACTIVE DEVICE -->
<?php if($device): ?>
<div class="card shadow p-4 mb-4">
<h5>Device: <?= htmlspecialchars($device['device_name']) ?></h5>
<p>Status: <span class="status-dot <?= $device['status'] ?>" id="statusDot"></span> <span id="statusText"><?= ucfirst($device['status']) ?></span></p>

<?php if($device['status']=='disconnected'): ?>
<div class="qr-box" id="qrBox">
  <div class="timer" id="timer">Generating QR in 120s...</div>
  <h6>Scan QR Code</h6>
  <img id="qr" src="" width="250"/>
</div>
<?php endif; ?>

<div id="incomingMessages"></div>
<a href="?delete=<?= $device['id'] ?>" class="btn btn-danger mt-2">Delete Device</a>
</div>
<?php endif; ?>
</div>

<script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script>
<?php if($device): ?>
const qrBox = document.getElementById("qrBox");
const timerEl = document.getElementById("timer");
const qrImg = document.getElementById("qr");
const statusDot = document.getElementById("statusDot");
const statusText = document.getElementById("statusText");
const incomingDiv = document.getElementById("incomingMessages");

const socket = io("http://localhost:5000");

socket.on("connect", () => { console.log("Connected to WebSocket server"); });

// Countdown from server
socket.on("countdown", remaining => {
    if(timerEl) timerEl.innerText = `Generating QR in ${remaining}s...`;
});

// QR received from server
socket.on("qr", url => {
    if(qrImg) qrImg.src = url;
    if(timerEl) timerEl.style.display = 'none';
});

// Status update from server
socket.on("status", status => {
    if(statusDot && statusText){
        statusDot.className = "status-dot " + status;
        statusText.innerText = status.charAt(0).toUpperCase() + status.slice(1);
        if(status==='connected') qrBox.style.display='none';
        else qrBox.style.display='block';
    }
});

// Incoming WhatsApp messages
socket.on("incoming_message", msg => {
    const p = document.createElement("p");
    p.innerText = `[${new Date(msg.timestamp*1000).toLocaleTimeString()}] ${msg.from}: ${msg.body}`;
    incomingDiv.prepend(p);
});
<?php endif; ?>
</script>
</body>
</html>
