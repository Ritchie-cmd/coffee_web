<?php

session_start();

if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}

require_once 'backend/db_connection.php';

$db = new Db();
$conn = $db->connect();

$user_id = $_SESSION["user_id"];

$userSql = "SELECT fullname, email, image FROM users WHERE id = ?";

$userStmt = $conn->prepare($userSql);
$userStmt->execute([$user_id]);

$user = $userStmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/edit_profile.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>☕MENU</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="AboutUs.php">About Us</a></li>
                    <li><a href="Menu.php">Menu</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="galary.php">Galary</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="edit-profile">
                <h1>EDIT PROFILE</h1>
                <div class="profile-card">
                    <?php if(!empty($user["image"])): ?>
                        <img  src="images/<?php echo $user["image"]; ?>"alt="Profile">
                    <?php else: ?>

                        <div class="no-image">
                            ☕
                        </div>

                    <?php endif; ?>
                    <form action="backend/process_edit_profile.php" method="POST" enctype="multipart/form-data">
                        <label for="fullname">Full Name</label>
                        <input type="text" name="fullname" id="fullname" value="<?php echo $user["fullname"]; ?>"required>

                        <label for="email">Email</label>

                        <input type="email" name="email" id="email" value="<?php echo $user["email"]; ?>" required>


                        <label for="image"> Profile Image</label>

                        <input type="file" name="image"id="image"accept="image/*">

                        <button type="submit">Save Changes</button>

                    </form>


                <!-- BACK TO PROFILE -->

                <a
                    href="profile.php"
                    class="back-btn"
                >
                    Back to Profile
                </a>
                    </form>
                </div>
            </section>
        </main>
    </div>
</body>
</html>