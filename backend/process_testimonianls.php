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

$ratings = $_POST["ratings"];
$message = $_POST["message"];

$testimonialsql = "INSERT INTO testimonials (user_id, rating, message) VALUES (?,?,?)";

$testimonialStmt = $conn->prepare($testimonialsql);
$testimonialStmt->execute([$user_id, $ratings, $message]);

header("Location: ../testimonials.php");
exit;


?>