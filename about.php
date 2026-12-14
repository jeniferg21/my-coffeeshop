
<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['role'] ?? 'guest';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | My Coffee Shop</title>

    <!-- CSS -->
    <link rel="stylesheet" href="style/style.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- =================================
         TOP BAR
    ================================== -->
    <div class="utility-bar">
        <div class="utility-inner">

            <div class="location-line">
                <span>📍</span>
                Jl. Coffee No. 08, Surabaya, Indonesia
            </div>

            <div class="utility-links">
                <a href="about.php">Our Story</a>
                <a href="us.php">Visit Us</a>
                <a href="mailto:hello@mycoffeeshop.id">Contact</a>
            </div>

        </div>
    </div>


    <!-- =================================
         HEADER
    ================================== -->
    <header class="site-header">
        <div class="header-inner">

            <!-- Brand -->
            <a href="index.php" class="brand">

                <span class="brand-mark">☼</span>

                <span class="brand-name">
                    My Coffee Shop
                    <small>COFFEE · COMFORT · COMMUNITY</small>
                </span>

            </a>

            <!-- Navigation -->
            <nav class="main-nav" data-main-nav>

                <a href="index.php">Home</a>
                <a href="product.php">Product</a>
                <a href="promo.php">Promo</a>
                <a href="manfaat.php">Manfaat</a>
                <a href="about.php" class="active">About</a>
                <a href="us.php">Us</a>

            </nav>

            <!-- Header Actions -->
            <div class="header-actions">

                <button
                    class="theme-toggle"
                    data-theme-toggle
                    aria-label="Toggle dark mode">
                    ☾
                </button>

                <button
                    class="menu-toggle"
                    data-menu-toggle
                    aria-label="Toggle navigation"
                    aria-expanded="false">
                    ☰
                </button>

                <?php if (!$isLoggedIn): ?>

                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>

                <?php else: ?>

                    <span>
                        Welcome,
                        <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <?php if ($userRole === 'admin'): ?>
                        <a href="admin/dashboard.php">Dashboard</a>
                    <?php endif; ?>

                    <a href="auth/logout.php">Logout</a>

                <?php endif; ?>

            </div>

        </div>
    </header>


    <!-- =================================
         MAIN CONTENT
    ================================== -->
    <main>

        <!-- HERO SECTION -->
        <section class="page-hero about-page-hero">

            <div class="about-hero-content">

                <span class="eyebrow">
                    GET TO KNOW US
                </span>

                <h1>
                    More Than Just
                    <em>A Cup of Coffee</em>
                </h1>

                <p>
                    Every cup has a story, every visit creates a memory.
                    Welcome to a place where coffee meets comfort
                    and meaningful connections.
                </p>

                <a href="#our-story" class="btn">
                    Discover Our Story
                </a>

            </div>

        </section>


        <!-- OUR STORY -->
        <section class="section" id="our-story">

            <div class="split">

                <div class="photo-frame">

                    <img
                        src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1000&q=85"
                        alt="Freshly brewed coffee">

                </div>

                <div class="copy">

                    <span class="eyebrow">
                        OUR STORY
                    </span>

                    <h2>
                        A Little Place with
                        a Big Love for Coffee
                    </h2>

                    <p>
                        My Coffee Shop was created from a simple idea:
                        coffee should be more than just a drink.
                        It should be an experience that brings comfort,
                        happiness, and people together.
                    </p>

                    <p>
                        Inspired by the warmth of a neighborhood coffee
                        shop, we wanted to create a welcoming space where
                        everyone could slow down, enjoy their favorite
                        drink, and feel at home.
                    </p>

                    <p>
                        From carefully selected coffee beans to every
                        freshly prepared cup, we believe that the little
                        details make every coffee moment special.
                    </p>

                </div>

            </div>

        </section>


        <!-- MISSION & VISION -->
        <section class="section about-mission">

            <div class="section-heading">

                <span class="eyebrow">
                    WHAT WE BELIEVE IN
                </span>

                <h2>
                    Our Mission & Vision
                </h2>

                <p>
                    Building meaningful moments, one cup at a time.
                </p>

            </div>

            <div class="feature-grid about-mission-grid">

                <article class="feature-card">

                    <div class="feature-icon">
                        ☕
                    </div>

                    <h3>
                        Our Mission
                    </h3>

                    <p>
                        To serve enjoyable coffee and quality beverages
                        while creating a comfortable environment where
                        everyone feels welcome.
                    </p>

                </article>

                <article class="feature-card">

                    <div class="feature-icon">
                        ✦
                    </div>

                    <h3>
                        Our Vision
                    </h3>

                    <p>
                        To become a favorite neighborhood coffee shop
                        known for meaningful connections, warm hospitality,
                        and memorable coffee experiences.
                    </p>

                </article>

            </div>

        </section>


        <!-- OUR VALUES -->
        <section class="section about-values">

            <div class="section-heading">

                <span class="eyebrow">
                    OUR PROMISE
                </span>

                <h2>
                    The Values Behind Every Cup
                </h2>

                <p>
                    The things that make My Coffee Shop what it is.
                </p>

            </div>

            <div class="feature-grid about-values-grid">

                <article class="feature-card">

                    <div class="feature-icon">01</div>

                    <h3>Quality</h3>

                    <p>
                        We care about ingredients, preparation,
                        and the quality of every drink we serve.
                    </p>

                </article>

                <article class="feature-card">

                    <div class="feature-icon">02</div>

                    <h3>Comfort</h3>

                    <p>
                        We want every guest to enjoy a relaxing
                        atmosphere and feel at home.
                    </p>

                </article>

                <article class="feature-card">

                    <div class="feature-icon">03</div>

                    <h3>Connection</h3>

                    <p>
                        Coffee brings people together.
                        We celebrate conversations, friendships,
                        and shared moments.
                    </p>

                </article>

                <article class="feature-card">

                    <div class="feature-icon">04</div>

                    <h3>Passion</h3>

                    <p>
                        Every cup is prepared with care and a genuine
                        appreciation for coffee.
                    </p>

                </article>

            </div>

        </section>


        <!-- COFFEE EXPERIENCE -->
        <section class="section about-experience">

            <div class="split">

                <div class="photo-frame">

                    <img
                        src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1000&q=85"
                        alt="Coffee preparation">

                </div>

                <div class="copy">

                    <span class="eyebrow">
                        THE COFFEE EXPERIENCE
                    </span>

                    <h2>
                        Made with Care,
                        Served with Heart.
                    </h2>

                    <p>
                        Whether you need a little energy in the morning,
                        a peaceful afternoon break, or a place to catch
                        up with friends, we are here to make your
                        coffee moment a little more special.
                    </p>

                    <p>
                        We believe that great coffee is not only about
                        taste. It is also about the atmosphere,
                        the people, and the memories created along the way.
                    </p>

                    <a href="product.php" class="text-link">
                        Explore Our Menu →
                    </a>

                </div>

            </div>

        </section>


        <!-- BRAND QUOTE -->
        <section class="quote-band about-quote">

            <p>
                "Good coffee. Warm moments.
                Beautiful memories."
            </p>

            <span>
                MY COFFEE SHOP
            </span>

        </section>


        <!-- CALL TO ACTION -->
        <section class="section about-cta">

            <div class="section-heading">

                <span class="eyebrow">
                    COME SAY HELLO
                </span>

                <h2>
                    Your Coffee Moment Starts Here.
                </h2>

                <p>
                    We would love to welcome you.
                    Come for the coffee, stay for the comfort.
                </p>

                <a href="us.php" class="btn">
                    Visit Our Shop
                </a>

            </div>

        </section>

    </main>


    <!-- =================================
         FOOTER
    ================================== -->
    <footer class="site-footer">

        <div class="footer-inner">

            <div class="footer-brand">

                <h3>
                    ☼ My Coffee Shop
                </h3>

                <p>
                    Coffee, comfort, and community.
                    Making every coffee moment meaningful.
                </p>

            </div>


            <!-- Explore -->
            <div class="footer-nav">

                <h4>Explore</h4>

                <a href="index.php">Home</a>
                <a href="product.php">Product</a>
                <a href="promo.php">Promo</a>
                <a href="manfaat.php">Manfaat</a>
                <a href="about.php">About</a>
                <a href="us.php">Us</a>

            </div>


            <!-- Contact -->
            <div class="footer-nav">

                <h4>Contact</h4>

                <a href="mailto:hello@mycoffeeshop.id">
                    hello@mycoffeeshop.id
                </a>

                <p>
                    Surabaya, Indonesia
                </p>

            </div>

        </div>


        <!-- Copyright -->
        <div class="footer-bottom">

            © <span data-footer-year>2026</span>
            My Coffee Shop. All Rights Reserved.

        </div>

    </footer>


    <!-- =================================
         JAVASCRIPT
    ================================== -->
    <script src="javascript/script.js"></script>

</body>
</html>
