<?php

session_start();

if(!isset($_SESSION["user_id"])){
    header("Location: login.html");
    exit;
}

require_once 'backend/db_connection.php';

$db = new Db();
$conn = $db->connect();

$user_id = $_SESSION["user_id"];

$user = "SELECT fullname, email, image FROM users WHERE id = ?";

$userStmt = $conn->prepare($user);
$userStmt->execute([$user_id]);

$users = $userStmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>COFFEE SHOP</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="AboutUs.php">About Us</a></li>
                    <li><a href="index.php#menu">Menu</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="galary.php">Galary</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section>
                <div>
                    <h1>MY PROFILE</h1>
                        <div>
                            <img src="images/<?php echo $users["image"]; ?>" alt="profile">
                            <p>Name: <?php echo $users["fullname"]; ?></p>
                            <p>Email: <?php echo $users["email"]; ?></p>

                            <a href="edit_profile.php" class="profile-btn">Edit Profile</a>
                            <a href="backend/cart.php" class="cart-btn">My Orders</a>
                            <a href="backend/logout.php" class="logout-btn">Log Out</a>
                        </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>