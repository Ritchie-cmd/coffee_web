<?php

session_start();

require_once 'backend/db_connection.php';

$db = new Db();
$conn = $db->connect();

$gallary = "SELECT image, description, upload_at FROM gallery";

$gallaryStmt = $conn->prepare($gallary);
$gallaryStmt->execute();

$galary = $gallaryStmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale= 1.0">
    <link rel="stylesheet" href="css/galarry.css">
</head>

<body>
    <div class="☕container">
        <header>
            <h1>Galary</h1>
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
                    <form action="backend/process_galary.php" method="POST" enctype="multipart/form-data">
                        <label for="description">Describe:</label>
                        <textarea name="description" id="description" placeholder="Say something"></textarea>
                        <label for="image">Upload Image:</label>
                        <input type="file" name="image" id="image" accept="image/*" required>
                        <button type="submit">Upload</button>
                    </form>
                </div>
            </section>
        </main>

        <section class="galary">
            <div class="text">
                <?php foreach($galary as $images): ?>
                    <div class="display-galary">
                        <img src="<?php echo $images["image"]; ?>" alt="images">
                        <p>Description: <?php echo $images["description"]; ?></p>
                        <p>Uploaded at: <?php echo $images["upload_at"]; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</body>

</html>