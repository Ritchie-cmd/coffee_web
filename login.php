<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOG IN</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>☕LOG IN</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="AboutUs.php">About Us</a></li>
                    <li><a href="testimonials.html">Testimonials</a></li>
                    <li><a href="galary.html">Galary</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="logout.html">LogOut</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="hero">
                <div class="hero-form">
                    <h1>☕WELCOME!</h1>
                    <p class="subtitles">Create your account and enjoy the perfect cup of coffee with us.</p>

                    <form action="backend/login.controller.php" method="POST" class="form-text">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Email">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" placeholder="Password">
                        <button type="submit">Log in</button>
                    </form>
                    <p class="register-link">
                        You dont have account yet?
                        <a href="register.html">Register</a>
                    </p>
                </div>

                <div class="coffee-image">
                    <img src="images/ChatGPT Image Jul 16, 2026, 08_52_05 PM.png" alt="coffee-image">
                </div>
            </section>
        </main>

        <footer>
            <p>@ 2026 Coffee Shop</p>
        </footer>

    </div>
</body>
</html>