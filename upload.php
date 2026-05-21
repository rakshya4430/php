<?php
$target_dir = "upload";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$allowedTypes = ['jpg','jpeg','png','gif','pdf','txt'];
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
if (!in_array($fileType, $allowedTypes)) {
    echo "Only JPG, PNG, GIF, PDF, TXT allowed.";
    $uploadOk = 0;
}
if ($uploadOk == 1) {
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "File uploaded successfully: " . basename($_FILES["fileToUpload"]["name"]);
    } else {
        echo "Error uploading file.";
    }
}
?>