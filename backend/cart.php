<?php

session_start();

if(!isset($_SESSION["user_id"])){ // if the user is not log in head to thhe log in page
    header("Location: login.html");
    exit;
}

require_once "db_connection.php";

$db = new Db();
$conn = $db->connect();

$user_id = $_SESSION["user_id"];

/*
JOIN is used to combine data from two different tables.

cart.product_id = products.id

Both have the same value, so SQL matches them together.

Example:

cart:
product_id = 3

products:
id = 3
name = Latte

Result:
Latte
*/
/* SELECT ONLY THIS 4 INFORMATION
    cart.product_id = products.id // MEANS: MATCH THE product_id IN THE CART TABLE WITH THE ID IN THE products TABLE
    // EXAMPLE: cart.product_id is 9 and the products.id is also 9 
*/

$cartSql = "SELECT
    products.name,
    products.price,
    products.image, 
    cart.quantity,
    cart.product_id
FROM cart JOIN products
    ON cart.product_id = products.id 
WHERE cart.user_id = ?";
$cartStmt = $conn->prepare($cartSql);
$cartStmt->execute(["$user_id"]);
$cartItems = $cartStmt->fetchAll(PDO::FETCH_ASSOC); // This means: "All the cart items are now stored inside $cartItems."

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device=width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="../css/cart.css">
</head>
<body>
    <div class="container">
        <header>
            <div>
                <h1>YOUR SHOPPING CART</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="../index.php">Back</a></li>
                </ul>
            </nav>
        </header>
    </div>
    
    <div class="cart-items">
        <?php $total = 0; ?>

    <?php foreach($cartItems as $item): ?>

    <?php
    $subtotal = $item["price"] * $item["quantity"];
    $total += $subtotal;
    ?>

    <div class="cart-item">

        <img src="../images/<?php echo $item["image"]; ?>" width="120">

        <h2><?php echo $item["name"]; ?></h2>

        <p>Price: $<?php echo $item["price"]; ?></p>

        <p>Quantity: <?php echo $item["quantity"]; ?></p>

        <form action="update_quantity.php" method="POST">

            <input
                type="hidden"
                name="product_id"
                value="<?php echo $item["product_id"]; ?>"
            >

            <button class="cart-btn" name="action" value="increase">+</button>

            <button class="cart-btn" name="action" value="decrease">-</button>

            <button name="action" value="delete">
                Remove all
            </button>

        </form>

        <p>Subtotal: $<?php echo $subtotal; ?></p>

        </div>
        <?php endforeach; ?>
    </div>
        <hr>
    <p>$Total: <?php echo $total; ?> </p>

    <form action="checkout.php" method="GET">
    <button class="checkout-btn" type="submit">Checkout</button>
</form>

</body>
</html>