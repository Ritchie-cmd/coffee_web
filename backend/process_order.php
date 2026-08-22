<?php

session_start();

if(!isset($_SESSION["user_id"])){
    header("Location: login.html");
    exit;
}


// Only allow POST requests
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: checkout.php");
    exit;
}


require_once "db_connection.php";

$db = new Db();
$conn = $db->connect();

$user_id = $_SESSION["user_id"];


// ==============================
// GET THE USER'S CART
// ==============================

$cartSql = "SELECT
    cart.product_id,
    products.price,
    cart.quantity
FROM cart
JOIN products
    ON cart.product_id = products.id
WHERE cart.user_id = ?";

$cartStmt = $conn->prepare($cartSql);
$cartStmt->execute([$user_id]);

$cartItems = $cartStmt->fetchAll(PDO::FETCH_ASSOC);


// ==============================
// MAKE SURE CART IS NOT EMPTY
// ==============================

if(empty($cartItems)){
    header("Location: checkout.php");
    exit;
}


// ==============================
// CALCULATE TOTAL
// ==============================

$total = 0;

foreach($cartItems as $item){

    $subtotal = $item["price"] * $item["quantity"];

    $total += $subtotal;
}


// ==============================
// CREATE ORDER
// ==============================

$orderSql = "INSERT INTO orders
    (user_id, total, status)
    VALUES (?, ?, 'pending')";

$orderStmt = $conn->prepare($orderSql);

$orderStmt->execute([
    $user_id,
    $total
]);


// ==============================
// GET NEW ORDER ID
// ==============================

$order_id = $conn->lastInsertId();


// ==============================
// CREATE ORDER ITEMS
// ==============================

$itemSql = "INSERT INTO order_items
    (order_id, product_id, quantity, price)
    VALUES (?, ?, ?, ?)";

$itemStmt = $conn->prepare($itemSql);


foreach($cartItems as $item){

    $itemStmt->execute([
        $order_id,
        $item["product_id"],
        $item["quantity"],
        $item["price"]
    ]);
}


// ==============================
// CLEAR CART
// ==============================

$deleteSql = "DELETE FROM cart WHERE user_id = ?";

$deleteStmt = $conn->prepare($deleteSql);

$deleteStmt->execute([$user_id]);


// ==============================
// GO TO SUCCESS PAGE
// ==============================

header("Location: order_success.php?order_id=" . $order_id);
exit;

?>