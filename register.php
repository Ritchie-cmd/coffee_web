<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER</title>
    <link rel="stylesheet" href="css/register.css">
</head>

<body>

    <div class="container">
        <header>
            <h1>☕CREATE ACCOUNT</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="AboutUs.html">About Us</a></li>
                    <li><a href="testimonials.html">Testimonials</a></li>
                    <li><a href="galary.html">Galary</a></li>
                    <li><a href="coffee.html">Contact</a></li>
                    <li><a href="logout.html">LogOut</a></li>
                </ul>
            </nav>
        </header>


        <main>
            <section class="hero">
                <div class="hero-form">
                    <h1>WELCOME!☕</h1>
                    <p class="subtitle">
                        Create your account and enjoy the perfect cup of coffee with us.
                    </p>
                    <form action="backend/register.controller.php" method="POST" class="form-text">
                        <label for="fullname">FULL NAME</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Full name">
                        <label for="email">EMAIL</label>
                        <input type="email" id="email" name="email" placeholder="email">
                        <label for="password">PASSWORD</label>
                        <input type="password" id="password" name="password" placeholder="password">
                        <label for="confirm-password">CONFIRM PASSWORD</label>
                        <input type="password" id="confirm-password" name="confirm-password"
                            placeholder="confirm passowrd">
                        <button type="submit">CREATE ACCOUNT</button>
                    </form>
                    <p class="login-link">
                        ALREADY HAVE AN ACCOUNT
                        <a href="login.html">Log in</a>
                    </p>
                </div>

                <div class="coffee-image">
                    <img src="images/ChatGPT Image Jul 16, 2026, 08_52_05 PM.png" alt="Coffee image">
                </div>

            </section>
        </main>

        <footer>
            <p>@ 2026 Coffee Shop</p>
        </footer>

    </div>
</body>

</html>