<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
$maxFileSize = 5000000; // 5MB

// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  // Check if file is uploaded
  if(!isset($_FILES["fileToUpload"])) {
    echo "Please select a file to upload.";
    $uploadOk = 0;
  } else {
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check !== false) {
      echo "File is an image - " . $check["mime"] . ". ";
      $uploadOk = 1;
    } else {
      echo "File is not an image. ";
      $uploadOk = 0;
    }
  }
  
  // Check file size
  if($_FILES["fileToUpload"]["size"] > $maxFileSize) {
    echo "File is too large. ";
    $uploadOk = 0;
  }
  
  // Allow certain file formats
  $allowedTypes = array("jpg", "jpeg", "png", "gif");
  if(!in_array($imageFileType, $allowedTypes)) {
    echo "Only JPG, JPEG, PNG & GIF files are allowed. ";
    $uploadOk = 0;
  }
  
  // Check if $uploadOk is set to 0 by an error
  if($uploadOk == 0) {
    echo "Your file was not uploaded.";
  } else {
    // Create uploads directory if it doesn't exist
    if(!is_dir($target_dir)) {
      mkdir($target_dir, 0755, true);
    }
    
    // Try to upload file
    if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
      echo "The file " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded successfully.";
    } else {
      echo "Sorry, there was an error uploading your file.";
    }
  }
}
?>