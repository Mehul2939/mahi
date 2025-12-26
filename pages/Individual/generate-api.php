<?php
session_start();
include "../../includes/config.php";

/* ===============================
   AUTH CHECK
================================ */
if(!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'individual'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = '';

/* ===============================
   GENERATE API KEY
================================ */
function generateApiKey($length = 40){
    return bin2hex(random_bytes($length / 2));
}

if(isset($_POST['generate_key'])){
    $label = trim($_POST['label']);
    $api_key = generateApiKey(40);

    $stmt = $conn->prepare("
        INSERT INTO api_keys (user_id, api_key, label)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$user_id, $api_key, $label]);

    $msg = "<div class='alert alert-success'>API Key generated successfully</div>";
}

/* ===============================
   REVOKE API KEY
================================ */
if(isset($_GET['revoke'])){
    $key_id = intval($_GET['revoke']);

    $stmt = $conn->prepare("
        UPDATE api_keys 
        SET status='revoked'
        WHERE id=? AND user_id=?
    ");
    $stmt->execute([$key_id, $user_id]);

    header("Location: generate-api.php");
    exit;
}

/* ===============================
   FETCH USER KEYS
================================ */
$stmt = $conn->prepare("
    SELECT * FROM api_keys
    WHERE user_id=?
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$keys = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate API Key</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .copy-btn { cursor: pointer; }
    </style>
</head>
<body>

<?php include "./Individual-navbar/navbar.php"; ?>

<div class="container mt-4">
    <h3>API Key Management</h3>

    <?= $msg ?>

    <!-- Generate Key -->
    <div class="card shadow p-4 mb-4">
        <h5>Generate New API Key</h5>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="text" name="label" class="form-control" placeholder="Key label (optional)">
                </div>
                <div class="col-md-6">
                    <button name="generate_key" class="btn btn-primary w-100">
                        Generate API Key
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- API Keys List -->
    <div class="card shadow p-4">
        <h5>Your API Keys</h5>
        <hr>

        <?php if(count($keys) == 0): ?>
            <div class="alert alert-info">No API keys generated yet.</div>
        <?php else: ?>
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Label</th>
                        <th>API Key</th>
                        <th>Copy</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($keys as $i => $key): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($key['label'] ?? '-') ?></td>
                        <td>
                            <code id="key<?= $key['id'] ?>">
                                <?= htmlspecialchars($key['api_key']) ?>
                            </code>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"
                                    onclick="copyKey('key<?= $key['id'] ?>')">
                                Copy
                            </button>
                        </td>
                        <td>
                            <span class="badge bg-<?= $key['status']=='active'?'success':'danger' ?>">
                                <?= ucfirst($key['status']) ?>
                            </span>
                        </td>
                        <td><?= $key['created_at'] ?></td>
                        <td>
                            <?php if($key['status'] === 'active'): ?>
                                <a href="generate-api.php?revoke=<?= $key['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Revoke this API key?')">
                                   Revoke
                                </a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<div class="container mt-4 mb-5">

<h1 class="mb-4 text-center">📘 WhatsApp GET API – How to Use</h1>

<div class="alert alert-info">
    This page explains <strong>how to use WhatsApp GET API</strong> step-by-step.
    Even a beginner can understand and use it easily.
</div>

<!-- STEP 1 -->
<div class="step">
<h4>✅ Step 1: Generate API Key</h4>
<p>
Go to <strong>API Key Management</strong> page and generate your API key.
</p>
<ul>
<li>API key is required for authentication</li>
<li>Only <strong>active</strong> API keys will work</li>
</ul>
</div>

<!-- STEP 2 -->
<div class="step">
<h4>✅ Step 2: API Endpoint</h4>
<p>Use the following endpoint to send WhatsApp messages:</p>

<pre>GET http://localhost/mehul/wpbulk/pages/Individual/api-send-message.php</pre>
</div>

<!-- STEP 3 -->
<div class="step">
<h4>✅ Step 3: Required Parameters</h4>

<table class="table table-bordered">
<thead>
<tr>
<th>Parameter</th>
<th>Description</th>
<th>Required</th>
</tr>
</thead>
<tbody>
<tr>
<td><code>api_key</code></td>
<td>Your generated API key</td>
<td>Yes</td>
</tr>
<tr>
<td><code>contacts</code></td>
<td>Comma separated mobile numbers with country code</td>
<td>Yes</td>
</tr>
<tr>
<td><code>message</code></td>
<td>WhatsApp message text (URL encoded)</td>
<td>Yes</td>
</tr>
</tbody>
</table>
</div>

<!-- STEP 4 -->
<div class="step">
<h4>✅ Step 4: Example Request (Browser)</h4>

<pre>
http://localhost/mehul/wpbulk/pages/Individual/api-send-message.php?
api_key=YOUR_API_KEY
&contacts=918306023723,919876543210
&message=Hello%20from%20GET%20API
</pre>

<p>
👉 Just paste this URL in browser or use it in any software.
</p>
</div>

<!-- STEP 5 -->
<div class="step">
<h4>✅ Step 5: Success Response</h4>

<pre>
{
  "success": true,
  "contacts": [
    "918306023723",
    "919876543210"
  ],
  "message": "Bulk message request sent"
}
</pre>
</div>

<!-- STEP 6 -->
<div class="step">
<h4>❌ Error Responses</h4>

<strong>Missing Parameters</strong>
<pre>
{
  "success": false,
  "error": "Required: api_key, contacts, message"
}
</pre>

<strong>Invalid API Key</strong>
<pre>
{
  "success": false,
  "error": "Invalid API key"
}
</pre>
</div>

<!-- STEP 7 -->
<div class="step">
<h4>🧪 cURL Example</h4>

<pre>
curl "http://localhost/mehul/wpbulk/pages/Individual/api-send-message.php?api_key=YOUR_API_KEY&contacts=918306023723&message=Hello"
</pre>
</div>

<!-- STEP 8 -->
<div class="step">
<h4>📌 Important Notes</h4>
<ul>
<li>WhatsApp QR must be connected</li>
<li>Node WhatsApp server must be running on port <strong>5000</strong></li>
<li>Use country code in numbers (example: 91xxxxxxxxxx)</li>
<li>Multiple numbers allowed (comma separated)</li>
</ul>
</div>

<!-- STEP 9 -->
<div class="step">
<h4>🚀 What You Can Build Using This API</h4>
<ul>
<li>Bulk WhatsApp sender</li>
<li>OTP / Notification system</li>
<li>CRM WhatsApp alerts</li>
<li>Marketing automation</li>
</ul>
</div>

<div class="alert alert-success text-center">
    🎉 You are now ready to use WhatsApp GET API
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function copyKey(elementId){
    const text = document.getElementById(elementId).innerText;
    navigator.clipboard.writeText(text).then(() => {
        alert("API Key copied to clipboard");
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
