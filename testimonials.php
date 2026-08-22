<?php

    session_start();

require_once 'backend/db_connection.php';

    $db = new Db();
    $conn = $db->connect();

    $testimonial = "SELECT
        testimonials.rating,
        testimonials.message,
        testimonials.created_at,
        users.fullname
        FROM testimonials
        JOIN users
        ON testimonials.user_id = users.id";


    $testimonialStmt = $conn->prepare($testimonial);
    $testimonialStmt->execute();

    $testimonials = $testimonialStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/testimonials.css">
    </head>
    <body>
        <div class="container">
            <header>
                <h1>☕Testimonials</h1>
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
                        <h1>Welcome</h1>
                        <p>we are thankfull to your feedback</p>

                        <form action="backend/process_testimonianls.php" method ="POST">
                            <label for="ratings">Ratings:</label>
                            <input type="number" name="ratings" id="ratings" placeholder="Ratings">
                            <label for="message">Message:</label>
                            <textarea name="message" id="message"></textarea>
                            <button type="submit">Submit</button>
                        </form>
                    </div>
                </section>
            </main>

            <section class="testimonial">
                <div class="text">
                    <?php foreach($testimonials as $testi): ?>
                        <div class="display-text">
                            <p>DATE:<?php echo $testi["created_at"]; ?></p>
                            <p>From: <?php echo $testi["fullname"]; ?></p>
                            <p>Rating:<?php echo $testi["rating"]; ?></p>
                            <p><?php echo $testi["message"]; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </body>
</html>