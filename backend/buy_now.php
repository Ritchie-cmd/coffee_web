<?php

session_start();

// Check if the user is logged in
if(!isset($_SESSION["user_id"])){
    header("Location: ../login.html");
    exit;
}

// Connect to database
require_once "db_connection.php";

$db = new Db();
$conn = $db->connect();

// Get the logged-in user's ID
$user_id = $_SESSION["user_id"];

// Get the product ID sent from index.php
$product_id = $_POST["product_id"];


// CHECK IF THE PRODUCT IS ALREADY IN THE CART
$checkSql = "SELECT * FROM cart 
             WHERE user_id = ? AND product_id = ?";

$checkStmt = $conn->prepare($checkSql);

$checkStmt->execute([$user_id, $product_id]);

$existingProduct = $checkStmt->fetch(PDO::FETCH_ASSOC);


// IF PRODUCT ALREADY EXISTS
if($existingProduct){

    // Do nothing to the quantity.
    // The product is already in the cart.

}else{

    // Product does not exist,
    // so add it with quantity 1.

    $insertSql = "INSERT INTO cart(user_id, product_id, quantity)
                  VALUES (?, ?, ?)";

    $insertStmt = $conn->prepare($insertSql);

    $insertStmt->execute([
        $user_id,
        $product_id,
        1
    ]);
}


// Go to cart
header("Location: ../backend/cart.php");
exit;

?>