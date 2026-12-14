
<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? 'Guest';
$userRole = $_SESSION['role'] ?? 'guest';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="My Coffee Shop - Discover your favorite coffee and enjoy every moment.">
    <title>My Coffee Shop | Home</title>

    <link rel="stylesheet" href="style/style.css">

    <style>
        :root {
            --coffee: #6f4e37;
            --coffee-dark: #3e2b23;
            --cream: #f8f3eb;
            --white: #ffffff;
            --text: #33251f;
            --muted: #806f64;
            --card: #ffffff;
            --border: #e8ded3;
        }

        body.dark-mode {
            --cream: #171412;
            --white: #211c19;
            --text: #f5ede5;
            --muted: #c0aea0;
            --card: #29221e;
            --border: #44372f;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
            transition: 0.3s;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            cursor: pointer;
            font-family: inherit;
        }

        /* NAVBAR */

        .navbar {
            width: 100%;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            color: var(--coffee);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            list-style: none;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--coffee);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .theme-btn,
        .menu-btn {
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--text);
            padding: 9px 12px;
            border-radius: 8px;
        }

        .login-btn,
        .register-btn,
        .logout-btn,
        .dashboard-btn {
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 13px;
        }

        .login-btn {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--coffee);
        }

        .register-btn,
        .dashboard-btn {
            background: var(--coffee);
            color: white;
        }

        .logout-btn {
            background: #a94442;
            color: white;
        }

        .menu-btn {
            display: none;
            font-size: 18px;
        }

        /* HERO */

        .hero {
            min-height: 620px;
            padding: 80px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            background:
                linear-gradient(
                    90deg,
                    rgba(30, 19, 13, 0.88),
                    rgba(30, 19, 13, 0.35)
                ),
                url("images/coffee-hero.jpg") center/cover no-repeat;
            color: white;
        }

        .hero-content {
            max-width: 580px;
        }

        .hero-label {
            color: #e2b98b;
            font-size: 14px;
            letter-spacing: 3px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(38px, 6vw, 65px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.8;
            color: #eee0d2;
            margin-bottom: 30px;
        }

        .hero-btn {
            display: inline-block;
            background: #a77b52;
            color: white;
            padding: 15px 28px;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .hero-btn:hover {
            background: #805735;
            transform: translateY(-3px);
        }

        /* SECTION */

        .section {
            padding: 80px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading span {
            color: var(--coffee);
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-size: 34px;
            margin-top: 12px;
        }

        .section-heading p {
            color: var(--muted);
            margin-top: 12px;
            line-height: 1.7;
        }

        /* FEATURES */

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
        }

        .feature-icon {
            font-size: 38px;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        /* ABOUT */

        .about-section {
            background: var(--white);
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 50px;
        }

        .about-image {
            width: 100%;
            height: 360px;
            object-fit: cover;
            border-radius: 12px;
        }

        .about-content h2 {
            font-size: 35px;
            margin-bottom: 20px;
        }

        .about-content p {
            color: var(--muted);
            line-height: 1.9;
            margin-bottom: 25px;
        }

        /* CTA */

        .cta {
            padding: 75px 7%;
            text-align: center;
            background: var(--coffee-dark);
            color: white;
        }

        .cta h2 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #e0d0c3;
            margin-bottom: 25px;
        }

        /* FOOTER */

        footer {
            background: #211812;
            color: white;
            padding: 45px 7% 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 35px;
            margin-bottom: 30px;
        }

        .footer-content h3 {
            margin-bottom: 15px;
        }

        .footer-content p,
        .footer-content a {
            color: #cbbcaf;
            font-size: 14px;
            line-height: 2;
        }

        .footer-links {
            list-style: none;
        }

        .copyright {
            border-top: 1px solid #514239;
            padding-top: 20px;
            text-align: center;
            color: #cbbcaf;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .navbar {
                padding: 18px 4%;
            }
        }

        @media (max-width: 800px) {
            .menu-btn {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background: var(--white);
                padding: 25px;
                flex-direction: column;
                align-items: flex-start;
                border-bottom: 1px solid var(--border);
            }

            .nav-links.show {
                display: flex;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .about-section {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: 530px;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 18px;
            }

            .nav-actions {
                gap: 5px;
            }

            .login-btn,
            .register-btn,
            .logout-btn,
            .dashboard-btn {
                padding: 8px 10px;
                font-size: 11px;
            }

            .section {
                padding: 60px 6%;
            }

            .hero {
                padding: 60px 6%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <a href="index.php" class="logo">
            My Coffee Shop
        </a>

        <nav>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="product.php">Product</a></li>
                <li><a href="promo.php">Promo</a></li>
                <li><a href="manfaat.php">Manfaat</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="us.php">Us</a></li>
            </ul>
        </nav>

        <div class="nav-actions">

            <button class="theme-btn" id="themeToggle"
                aria-label="Toggle dark mode">
                ☾
            </button>

            <?php if (!$isLoggedIn): ?>

                <!-- GUEST -->

                <div id="guestMenu">
                    <a href="login.php">
                        <button class="login-btn">Login</button>
                    </a>

                    <a href="register.php">
                        <button class="register-btn">Register</button>
                    </a>
                </div>

            <?php else: ?>

                <!-- USER LOGIN -->

                <div id="userMenu">

                    <span id="welcomeUser">
                        Welcome, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <?php if ($userRole === 'admin'): ?>

                        <a href="admin/dashboard.php">
                            <button class="dashboard-btn">
                                Dashboard
                            </button>
                        </a>

                    <?php endif; ?>

                    <a href="auth/logout.php">
                        <button class="logout-btn">
                            Logout
                        </button>
                    </a>

                </div>

            <?php endif; ?>

            <button class="menu-btn" id="menuToggle"
                aria-label="Open navigation">
                ☰
            </button>

        </div>

    </header>


    <!-- HERO -->

    <section class="hero">

        <div class="hero-content">

            <div class="hero-label">
                Welcome to My Coffee Shop
            </div>

            <h1>
                Every Cup Has
                Its Own Story.
            </h1>

            <p>
                Discover your favorite coffee and enjoy
                every moment with our carefully selected
                coffee collections.
                Make every day a little more special.
            </p>

            <a href="product.php" class="hero-btn">
                Explore Our Coffee
            </a>

        </div>

    </section>


    <!-- FEATURES -->

    <section class="section">

        <div class="section-heading">

            <span>Why Choose Us</span>

            <h2>Experience Better Coffee</h2>

            <p>
                More than just coffee, we bring you
                comfort, quality, and memorable moments.
            </p>

        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">☕</div>

                <h3>Quality Coffee</h3>

                <p>
                    Enjoy carefully selected coffee
                    with rich flavor and satisfying aroma.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">♡</div>

                <h3>Made With Care</h3>

                <p>
                    Every cup is prepared with attention
                    to quality and customer satisfaction.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">✦</div>

                <h3>Special Experience</h3>

                <p>
                    Find your favorite drink and make
                    every coffee break meaningful.
                </p>
            </div>

        </div>

    </section>


    <!-- ABOUT -->

    <section class="section about-section">

        <div>
            <img
                src="images/coffee-about.jpg"
                alt="Freshly brewed coffee"
                class="about-image"
                onerror="this.style.display='none'"
            >
        </div>

        <div class="about-content">

            <div class="section-heading"
                style="text-align:left; margin-bottom:20px;">

                <span>Our Story</span>

            </div>

            <h2>More Than Just A Cup Of Coffee</h2>

            <p>
                My Coffee Shop was created to bring
                coffee lovers a comfortable place to
                discover and enjoy their favorite drinks.
                We believe every cup has a story and
                every moment deserves something special.
            </p>

            <a href="about.php" class="hero-btn">
                Learn More
            </a>

        </div>

    </section>


    <!-- CTA -->

    <section class="cta">

        <h2>Find Your Perfect Coffee</h2>

        <p>
            Explore our collection and discover
            the coffee that matches your taste.
        </p>

        <a href="product.php" class="hero-btn">
            View Products
        </a>

    </section>


    <!-- FOOTER -->

    <footer>

        <div class="footer-content">

            <div>
                <h3>My Coffee Shop</h3>

                <p>
                    Your everyday coffee companion.
                    Discover quality coffee and enjoy
                    every moment with us.
                </p>
            </div>

            <div>
                <h3>Quick Links</h3>

                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php">Product</a></li>
                    <li><a href="promo.php">Promo</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </div>

            <div>
                <h3>Account</h3>

                <ul class="footer-links">
                    <?php if (!$isLoggedIn): ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php else: ?>
                        <li>
                            <a href="auth/logout.php">Logout</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>

        <div class="copyright">
            © <span id="currentYear"></span>
            My Coffee Shop. All Rights Reserved.
        </div>

    </footer>


    <!-- JAVASCRIPT -->

    <script src="script/script.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // MOBILE NAVIGATION

            const menuToggle =
                document.getElementById("menuToggle");

            const navLinks =
                document.getElementById("navLinks");

            menuToggle.addEventListener("click", function () {
                navLinks.classList.toggle("show");
            });


            // DARK MODE

            const themeToggle =
                document.getElementById("themeToggle");

            const savedTheme =
                localStorage.getItem("coffeeShopTheme");

            if (savedTheme === "dark") {
                document.body.classList.add("dark-mode");
                themeToggle.textContent = "☀";
            }

            themeToggle.addEventListener("click", function () {

                document.body.classList.toggle("dark-mode");

                const isDark =
                    document.body.classList.contains("dark-mode");

                localStorage.setItem(
                    "coffeeShopTheme",
                    isDark ? "dark" : "light"
                );

                themeToggle.textContent =
                    isDark ? "☀" : "☾";

            });


            // FOOTER YEAR

            document.getElementById("currentYear")
                .textContent = new Date().getFullYear();

        });
    </script>

</body>
</html>
