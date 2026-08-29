<?php
/* MY UNDDERSTANDING 
        $_SESSION["user_id"]; - THE user_id get the value from the log in examp the value id 12 
        SO $_SESSION["user_id"] = 12 SO SESSION REMEMER THIS ID NOW 
        isset IS JUST TRUE OR FALSE MEANING IF THE $_SESSION HAS A VALUE ITS TRUE AND IF EMPTY FALSE
        THEN THE $isLogin IS A VARIABLE THAT ALSO CONTAIN TRUE OR FALSE DEPEND OF THE isset

*/

session_start();

$isLogin = isset($_SESSION["user_id"]);

require_once 'backend/db_connection.php';

$db = new Db();
$conn = $db->connect();

$sql = "SELECT * FROM products";

$stmt = $conn->prepare($sql);
$stmt->execute(); 
$products =$stmt->fetchAll(PDO::FETCH_ASSOC);

// count cart 
// make sure first the user is log in because it will have error finding the id of the user 
// since we are gonna count annd find the row that base on user id
$cartCount = 0;// let initialize it incase the user is not log in
if($isLogin){
    $cartsql = "SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id = ?";
    /*
    SELECT = GET SOMETHING FROM DATA
    COUNT(*) = COUNTING THE NUMBER OF ROWS
    FROM cart = from cart table
    WHERE user_id = ? == COUNT THE ROW ONLY THAT BELONG TO LOG IN USER
    */
    $cartStmt = $conn->prepare($cartsql);
    $cartStmt->execute([$_SESSION["user_id"]]);// when user log in it get the user id
    $cartCount = $cartStmt->FetchColumn();// GET THE RESULT
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COFFEE WEB</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="container">
        <header>
            <div class="logo">
                <h1>☕COFFEE</h1>
            </div>
            
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="AboutUs.php">About Us</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="galary.php">Galary</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>

            <div class="header-right">

            <div class="search-bar">
                <input type="text" placeholder="search coffee">
            </div>

            <div class="profile">
                <?php if($isLogin): ?>
                <div class="cart">
                    <a href="backend/cart.php">🛒Cart (<span id="cart-count"><?php echo $cartCount; ?></span>)</a>
                </div>

                <a href="profile.php">👨‍💼profile</a>

                <?php else: ?>

                    <a href="login.php">Log in</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>

            <div class="logout">
                <nav>
                    <ul>
                        <li><a href="backend/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>

            </div>
        </header>

            <main>
            <section class="hero">
                <div class="hero-text">
                    <h1>BREW BETTER</h1>
                    <p>Every cup is brewed with passion to brighten your day.</p>
                    <p>Relax, recharge, and create unforgettable moments with every sip.</p>

                    <div class="button">
                        
                        <a href="index.php#menu" class="btn-register">View Menu</a>
                    </div>
                </div>


                <div class="coffee-image">
                    <img src="images/ChatGPT Image Jul 16, 2026, 08_52_05 PM.png" alt="COFFEE">
                </div>
            </section>
        </main>


        <section id="menu" class="menu-section">
            <h1>Our Coffee</h1>
            <p>Freshly brewed every day with premium beans.</p>
            <div class="products">
            
            <?php 
            /*
            $products contains all products from the database.

            foreach loops through them one at a time.
            Each loop stores one product in $product.

            echo prints the value into the HTML.

            Example:
            $product["name"]  -> Latte
            $product["price"] -> 20
            */
            ?>
            <?PHP foreach($products as $product): ?>
            <div class="product" id="products">
                <img src="images/<?php echo $product["image"]; ?>" alt ="coffees-images">

                <h2><?php echo $product["name"]; ?></h2>
                <p><?php echo $product["description"]; ?></p>
                <p>$<?php echo $product["price"]; ?></p>
                <?php if($isLogin): ?>

                <form action="backend/add_to_cart.php" method="POST" class="add-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
                    <button type="submit" class="buy-btn">🛒 Add to Cart</button>
                </form>

                <form action="backend/buy_now.php" method="POST" class="buy-now-form">
                    <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
                    <button type="submit" class="buy-btn">Buy Now</button>
                </form>

                <?php else: ?>
                <a href="login.php"class="cart-btn">🛒Add to Cart</a>
                <a href="login.php"class="buy-btn">Buy Now</a>
                
                <?php endif; ?>
                
                <!--<a href="loading.php" class="buy-btn">Buy now</a>-->
            </div>

            <?php endforeach; ?>

            </div>
        </section>    
        <footer>
            <p>@ 2026 Coffee Shop</p>
        </footer>
    </div>



</body>

<script>
    const cartForms = document.querySelectorAll(".add-cart-form");// this line find all the element that have the class ".add-cart-form"
    cartForms.forEach(function(form){// foreach()
    form.addEventListener("submit",function(event){//when this form is submitted, run this function
        event.preventDefault();
        const formData = new FormData(form);// this take informaation from your form [ So FormData essentially prepares: product_id = 3]
        fetch("backend/add_to_cart.php",{// this mean send a request to add_to_cart.php
            method: "POST",             // we are suing methos post because php expect product id
            body: formData
        })
        .then(response => response.text()) // take the PHP response then convert it into text
        .then(data => {                     // means did php say success
            data = data.trim();
            document.querySelector("#cart-count").textContent = data;
        })
            .catch(error => {
                console.error(error);
            });
    });
    }); 

    const buyForm = document.querySelectorAll(".buy-now-form");
    buyForm.forEach(function(form){
        form.addEventListener("submit",function(event){
            event.preventDefault();
            const formData = new FormData(form);
            fetch("backend/buy_now.php",{
                method: "POST",
                body:formData
            })
            .then(response => response.text())
            .then(data => {
                data = data.trim();
                if(data = "success"){
                    window.location.href = "backend/cart.php";
                }
            })
            .catch(error => {
                console.error(error);
            });
        });
    });
</script>

</html>