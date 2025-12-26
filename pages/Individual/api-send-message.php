<?php
header("Content-Type: application/json");
include "../../includes/config.php";

/* ===============================
   GET PARAMS
================================ */
$api_key  = $_GET['api_key'] ?? '';
$contacts = $_GET['contacts'] ?? '';
$message  = $_GET['message'] ?? '';

if(!$api_key || !$contacts || !$message){
    echo json_encode([
        "success" => false,
        "error"   => "Required: api_key, contacts, message"
    ]);
    exit;
}

/* ===============================
   VALIDATE API KEY
================================ */
$stmt = $conn->prepare("
    SELECT user_id 
    FROM api_keys 
    WHERE api_key=? AND status='active'
");
$stmt->execute([$api_key]);
$key = $stmt->fetch();

if(!$key){
    echo json_encode([
        "success" => false,
        "error"   => "Invalid API key"
    ]);
    exit;
}

/* ===============================
   PREPARE CONTACTS ARRAY
================================ */
$numbers = preg_split('/[\s,]+/', $contacts);
$cleanContacts = [];

foreach($numbers as $num){
    $num = preg_replace('/\D/', '', $num);
    if($num) $cleanContacts[] = $num;
}

if(count($cleanContacts) === 0){
    echo json_encode([
        "success" => false,
        "error"   => "No valid contacts found"
    ]);
    exit;
}

/* ===============================
   SEND TO NODE (SAME AS BULK FORM)
================================ */
$payload = json_encode([
    "contacts" => $cleanContacts,
    "message"  => $message
]);

$ch = curl_init("http://localhost:5000/api/messages/send");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 15
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if($error){
    echo json_encode([
        "success" => false,
        "error" => "WhatsApp server not reachable"
    ]);
    exit;
}

/* ===============================
   SUCCESS RESPONSE
================================ */
echo json_encode([
    "success"  => true,
    "contacts" => $cleanContacts,
    "message"  => "Bulk message request sent"
]);
