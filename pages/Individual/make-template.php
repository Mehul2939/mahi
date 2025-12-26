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

/* ===============================
   AUTO CREATE UPLOAD FOLDERS
================================ */
$baseUploadPath = __DIR__ . "/../../uploads/templates";
$imagePath = $baseUploadPath . "/images";
$pdfPath   = $baseUploadPath . "/pdfs";

if (!is_dir($imagePath)) {
    mkdir($imagePath, 0777, true);
}
if (!is_dir($pdfPath)) {
    mkdir($pdfPath, 0777, true);
}

$msg = '';

/* ===============================
   SAVE TEMPLATE
================================ */
if(isset($_POST['save_template'])){

    $user_id = $_SESSION['user_id'];
    $template_name = trim($_POST['template_name']);
    $message = trim($_POST['message']);

    if($template_name == '' || $message == ''){
        $msg = "<div class='alert alert-danger'>Template name & message required</div>";
    } else {

        /* Insert template */
        $stmt = $conn->prepare("
            INSERT INTO message_templates (user_id, template_name, message)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$user_id, $template_name, $message]);
        $template_id = $conn->lastInsertId();

        /* Multiple file upload */
        if(!empty($_FILES['media']['name'][0])){

            foreach($_FILES['media']['name'] as $key => $fileName){

                $tmp  = $_FILES['media']['tmp_name'][$key];
                $ext  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $safeName = time().'_'.$key.'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $fileName);

                if(in_array($ext, ['jpg','jpeg','png'])){
                    $type = 'image';
                    $dest = $imagePath . "/" . $safeName;
                }
                elseif($ext === 'pdf'){
                    $type = 'pdf';
                    $dest = $pdfPath . "/" . $safeName;
                }
                else{
                    continue;
                }

                if(move_uploaded_file($tmp, $dest)){
                    $stmtMedia = $conn->prepare("
                        INSERT INTO template_media (template_id, media_type, media_file)
                        VALUES (?, ?, ?)
                    ");
                    $stmtMedia->execute([$template_id, $type, $safeName]);
                }
            }
        }

        $msg = "<div class='alert alert-success'>Template created successfully</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Make Template</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "./Individual-navbar/navbar.php"; ?>

<div class="container mt-4">
    <h3>Create WhatsApp Template</h3>

    <?= $msg ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label>Template Name</label>
                        <input type="text" name="template_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Message</label>
                        <textarea name="message" id="message" class="form-control" rows="5" onkeyup="previewTemplate()" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Upload Images / PDFs</label>
                        <input type="file" name="media[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf">
                    </div>

                    <button class="btn btn-primary" name="save_template">
                        Save Template
                    </button>
                </form>
            </div>
        </div>

        <!-- Preview -->
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h5>Template Preview</h5>
                <hr>
                <div class="border p-3">
                    <p id="previewText" class="text-muted mb-0">
                        Your message preview will appear here...
                    </p>
                </div>
                <small class="text-muted d-block mt-2">
                    * Media preview send page me show hoga
                </small>
            </div>
        </div>
    </div>
</div>

<script>
function previewTemplate(){
    const msg = document.getElementById("message").value;
    document.getElementById("previewText").innerText =
        msg || "Your message preview will appear here...";
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
