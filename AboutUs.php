<?php

session_start();

$isLogin = isset($_SESSION["user_id"]);

require_once 'backend/db_connection.php';

$db = new Db();
$conn = $db->connect();

$sql = "SELECT * FROM about_us";

$stmt = $conn->prepare($sql);
$stmt->execute();
$aboutUs = $stmt->fetchAll(PDO:: FETCH_ASSOC);


?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABOUT US</title>
    <link rel="stylesheet" href="css/aboutUs.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>☕ABOUT US</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="AboutUs.php">About Us</a></li>
                    <li><a href="index.php#menu">Menu</a></li>
                    <li><a href="testimonials.php">Testimonial</a></li>
                    <li><a href="galary.php">Galary</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </header>
    </div>

        <main class="hero">
            <h1>This is Our Shop</h1>
            <div class="text">
                <p>Welcome to our coffee shop, where every cup is made to make your day
                a little better. We are a local coffee shop dedicated to serving delicious, 
                freshly prepared coffee and quality drinks in a warm and welcoming environment. 
                Whether you're starting your morning, taking a break from work or school, or simply 
                spending time with friends, we're here to make every visit enjoyable.
                We believe coffee is more than just a drink. It's a reason to slow down,
                connect with others, and enjoy the moment. That's why we carefully select our ingredients 
                and prepare every order with care. Good coffee. Great moments. Made for you. ☕</p>
            </div>
        </main>
    
        <section class="menu-section">

            <div class="aboutUs">
                <?php foreach($aboutUs as $about): ?>
                    <div class="aboutme" id="aboutUs">
                        <img src="images/<?php echo $about["image"]; ?>" alt="about us">

                        <h2><?php echo $about["name"]; ?></h2>
                        <p><?php echo $about["description"]; ?></p>
                    </div>
                    <?php endforeach; ?>
            </div>
        </section>
    
</body>

</html>