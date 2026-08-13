<?php

session_start();

if(!isset($_SESSION["user_id"])){
    header("Location: ../login.html");
    exit;
}

require_once "db_connection.php";

$db = new Db();
$conn = $db->connect();

$user_id = $_SESSION["user_id"];// GET THE LOG IN USER ID FROM THE SESSION AND STORE IT IN $user_id
$product_id = $_POST["product_id"]; // GET THE PRODUCT ID THAT WAS SENT FROM THE FORM [ <input type="hidden" name="product_id" value="<?php echo $item["product_id"];"]
// THIS LINE PHP WILL KNOW WHAT QUANTITY of Product need to update and WHO is the Owner of the product [user_id]

    $checkSql = "SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?";

    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([$user_id, $product_id]);
    $existingProduct = $checkStmt->fetch(PDO::FETCH_ASSOC);// THIS 4 LINE IS TO GET THE QUANTITY CURRENT VALUE


    $action = $_POST["action"];

    if($action == "increase"){
        $updateSql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?";

        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->execute([$user_id, $product_id]);

        header("Location: cart.php");
        exit;
    }else if($action == "decrease"){

        if($existingProduct["quantity"] == 1){
            $updateSql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";

            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->execute([$user_id, $product_id]);
        }else{
            $updateSql  = "UPDATE cart SET quantity = quantity - 1 WHERE user_id = ? AND product_id = ?";

            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->execute([$user_id , $product_id]);
        }

        header("Location: cart.php");
        exit;
    }else if($action == "delete"){
        $deleteSql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";

        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->execute([$user_id, $product_id]);

        header("Location: cart.php");
        exit;
    }
    


?>