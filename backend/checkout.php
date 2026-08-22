<?php

session_start();

if(!isset($_SESSION["user_id"])){
    header("Location: login.html");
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
    products.name,
    products.price,
    products.image,
    cart.quantity
FROM cart
JOIN products
    ON cart.product_id = products.id
WHERE cart.user_id = ?";

$cartStmt = $conn->prepare($cartSql);
$cartStmt->execute([$user_id]);

$cartItems = $cartStmt->fetchAll(PDO::FETCH_ASSOC);


// ==============================
// CALCULATE TOTAL
// ==============================

$total = 0;

foreach($cartItems as $item){

    $subtotal = $item["price"] * $item["quantity"];

    $total += $subtotal;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
</head>

<body>

    <h1>CHECKOUT</h1>

    <?php foreach($cartItems as $item): ?>

        <div>
            <img src="../images/<?php echo $item["image"]; ?>" alt=" coffee">

            <h2>
                <?php echo $item["name"]; ?>
            </h2>

            <p>
                Price:
                $<?php echo $item["price"]; ?>
            </p>

            <p>
                Quantity:
                <?php echo $item["quantity"]; ?>
            </p>

            <p>
                Subtotal:
                $<?php echo $item["price"] * $item["quantity"]; ?>
            </p>

            <hr>

        </div>

    <?php endforeach; ?>

    <h2>
        Total: $<?php echo $total; ?>
    </h2>


    <!-- ONLY WHEN THIS BUTTON IS CLICKED
         WILL process_order.php RUN -->

    <form action="process_order.php" method="POST">

        <button type="submit">
            Place Order
        </button>

    </form>

</body>

</html>