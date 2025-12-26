<?php
session_start();
include "../../includes/config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['type']!=='individual'){
    header("Location: login.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Send Bulk WhatsApp Message</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
h1 { color:#075E54; margin-bottom:20px; text-align:center; }
textarea, input { width:100%; padding:10px; border-radius:6px; border:1px solid #ccc; margin-bottom:10px; }
button { background:#25D366; color:#fff; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; }
button:hover { background:#128C7E; }
#statusList { margin-top:20px; max-height:300px; overflow-y:auto; background:#fff; padding:10px; border-radius:6px; border:1px solid #ccc; }
</style>
</head>

<body>
<?php include "./Individual-navbar/navbar.php"; ?>

<div class="container mt-4">
<h1>Send Bulk WhatsApp Message</h1>

<div class="card shadow p-4 mb-4">
<h5>Message Form</h5>

<form id="bulkForm" enctype="multipart/form-data">

    <label>Contacts (comma separated or one per line)</label>
    <textarea name="contacts" rows="4"
        placeholder="e.g. 919876543210, 918765432109"></textarea>

    <label>Message (optional if sending media)</label>
    <textarea name="message" rows="4"
        placeholder="Type your message here"></textarea>

    <!-- 🔥 IMPORTANT FIX: name WITHOUT [] -->
    <label>Images (Max 4)</label>
    <input type="file" name="images" multiple accept="image/*">

    <label>PDF Files (Max 2)</label>
    <input type="file" name="pdfs" multiple accept="application/pdf">

    <button type="submit">Send Message</button>
</form>
</div>

<div class="card shadow p-4">
<h5>Message Status</h5>
<div id="statusList"></div>
</div>
</div>

<script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script>
const socket = io("http://localhost:5000");
const form = document.getElementById("bulkForm");
const statusDiv = document.getElementById("statusList");

form.addEventListener("submit", async (e)=>{
    e.preventDefault();

    const formData = new FormData(form);
    const contactsRaw = formData.get("contacts");

    if(!contactsRaw){
        alert("Contacts required");
        return;
    }

    const contacts = contactsRaw
        .split(/[\s,]+/)
        .map(c => c.trim())
        .filter(c => c.length >= 10);

    if(contacts.length === 0){
        alert("Please enter valid contacts");
        return;
    }

    formData.set("contacts", JSON.stringify(contacts));

    // validation
    const images = document.querySelector('input[name="images"]').files;
    const pdfs   = document.querySelector('input[name="pdfs"]').files;

    if(images.length > 4){
        alert("Maximum 4 images allowed");
        return;
    }
    if(pdfs.length > 2){
        alert("Maximum 2 PDFs allowed");
        return;
    }

    try{
        const res = await fetch("http://localhost:5000/api/messages/send",{
            method:"POST",
            body: formData
        });

        const data = await res.json();

        if(data.success){
            statusDiv.innerHTML += `<p>Bulk message request sent...</p>`;
            form.reset();
        }else{
            statusDiv.innerHTML += `<p style="color:red;">${data.error || "Failed"}</p>`;
        }

    }catch(err){
        console.error(err);
        statusDiv.innerHTML += `<p style="color:red;">Server error</p>`;
    }
});

// live socket status
socket.on("sent", data=>{
    const p = document.createElement("p");
    p.innerText = `[${new Date().toLocaleTimeString()}] ${data.number} → ${data.status}`;
    statusDiv.prepend(p);
});
</script>
</body>
</html>
