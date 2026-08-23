<?php

session_start();

if(!isset($_SESSION["user_id"])){
    header("Location: ../login.php");
    exit;
}

require_once 'db_connection.php';

$db = new Db();
$conn = $db->connect();

$user_id = $_SESSION["user_id"];

$fullname = $_POST["fullname"];
$email = $_POST["email"];
/* get image */
$imageSql = "SELECT image FROM users WHERE id = ?";

$imageStmt = $conn->prepare($imageSql);
$imageStmt->execute([$user_id]);

$user = $imageStmt->fetch(PDO::FETCH_ASSOC);

$currentImage = $user["image"];

/* check if new image is uploaded */

if(isset($_FILES["image"]) && $_FILES["image"]["error"] === 0){
    $imageName = $_FILES["image"]["name"];
    $imageTmp = $_FILES["image"]["tmp_name"];
    $imageSize = $_FILES["image"]["size"];

    $extension = strtolower( pathinfo($imageName, PATHINFO_EXTENSION));

    $allowed = ["jpg", "jpeg", "png", "gif", "webp"];

    if(!in_array($extension, $allowed)){ die("Invalid image type.");}

    $newImageName = uniqid() . "." . $extension;

    $imagePath = "../images/" . $newImageName;

    if(!move_uploaded_file($imageTmp, $imagePath)){

        die("Failed to upload image.");

    }

    
    // =========================
    // UPDATE WITH NEW IMAGE
    // =========================

    $updateSql = "UPDATE users
                  SET fullname = ?, email = ?, image = ?
                  WHERE id = ?";

    $updateStmt = $conn->prepare($updateSql);

    $updateStmt->execute([
        $fullname,
        $email,
        $newImageName,
        $user_id
    ]);

}
else{

    // =========================
    // UPDATE WITHOUT IMAGE
    // =========================

    $updateSql = "UPDATE users
                  SET fullname = ?, email = ?
                  WHERE id = ?";

    $updateStmt = $conn->prepare($updateSql);

    $updateStmt->execute([
        $fullname,
        $email,
        $user_id
    ]);

}


// =========================
// GO BACK TO PROFILE
// =========================

header("Location: ../profile.php");
exit;

?>