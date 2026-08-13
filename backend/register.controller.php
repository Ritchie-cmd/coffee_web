<?php
require_once 'db_connection.php';

$fullname = trim($_POST["fullname"]);
$email = trim($_POST["email"]);
$password = trim($_POST["password"]);
$confirmPassword = trim($_POST["confirm-password"]);

if($password != $confirmPassword){
    die("Password did not match");
}

$password = password_hash($password, PASSWORD_DEFAULT);

$db = new Db();

$sql = "INSERT INTO users(fullname, email, password) VALUES (?,?,?)";
$stmt = $db->connect()->prepare($sql);
$stmt->execute([$fullname, $email, $password]);

header('Location: ../login.html');

?>