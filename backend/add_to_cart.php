<?php

session_start();
if(!isset($_SESSION["user_id"])){
    header("Location: ../login.html");
    exit;
}

require_once 'db_connection.php';

$db = new Db();
$conn = $db->connect();

$user_id = $_SESSION["user_id"];
$product_id = $_POST["product_id"];
/* ========================*/
// CHECK IF THE USER IS ALREADY HAVE THIS PRODUCT IN THE CART
$checkSql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?"; 
// PREPARE THE SQL QUERY
$checkStmt = $conn->prepare($checkSql);
// Put the user ID and product ID into the ? placeholders and run the query
$checkStmt->execute([$user_id, $product_id]);
// Get the matching cart row; returns false if the product is not in the cart
$existingProduct = $checkStmt->fetch(PDO::FETCH_ASSOC); 

/* ========================*/
if($existingProduct){
    //if the product is already exist in user add it in quantity
    $updateSql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?";

    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->execute([$user_id, $product_id]);
}else{
    // if not exist then add new Row
    $insertSql = "INSERT INTO cart(user_id, product_id, quantity) VALUES (?,?,?)";

    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->execute([$user_id, $product_id, 1]);
}


$countSql = "SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id = ?";
$countStmt = $conn->prepare($countSql);
$countStmt->execute([$user_id]);
$cartCount = $countStmt->fetchColumn();

echo $cartCount;

?>