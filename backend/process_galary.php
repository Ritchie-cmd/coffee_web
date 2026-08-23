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
$description = $_POST["description"];


$fileName = $_FILES["image"]["name"];
$targetPath = "../images/" .$fileName;
move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);

$imagePath = "images/" .$fileName;

$gallery = "INSERT INTO gallery (image, description) VALUES (?,?)";
$stmt = $conn->prepare($gallery);
$stmt->execute([$imagePath, $description]);

header("Location: ../galary.php");
exit;

?>