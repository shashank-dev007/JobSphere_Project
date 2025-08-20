<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = __DIR__ . '/uploads/resumes/';
    mkdir($targetDir, 0777, true);
    
    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetDir . $_FILES['file']['name'])) {
        echo "File uploaded successfully!";
    } else {
        echo "Error: " . $_FILES['file']['error'];
    }
    exit();
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Upload Test</button>
</form>