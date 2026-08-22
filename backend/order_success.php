<?php

$order_id = $_GET["order_id"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORDER SUCCESSFUL</title>
</head>
<body>
    
    <h1>Order Successful</h1>
    <p>Thank You For your Order</p>

    <p>Your Order Id is: <strong><?php echo $order_id; ?></strong></p>

    <a href="../index.php">Back to Coffee</a>
    
</body>
</html>