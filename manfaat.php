
<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['role'] ?? 'guest';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Discover the benefits of coffee, quality ingredients, and mindful coffee moments at My Coffee Shop.">

    <title>Benefits | My Coffee Shop</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style/style.css">

    <!-- JAVASCRIPT -->
    <script src="javascript/script.js" defer></script>
</head>

<body>

    <!-- TOP BAR -->
    <div class="utility-bar">
        <div class="container utility-inner">

            <div class="location-line">
                <span>⌖</span>
                Jl. Coffee No. 08, Surabaya, Indonesia
            </div>

            <div class="utility-links">
                <a href="about.php">Our Story</a>
                <a href="us.php">Visit Us</a>
                <a href="mailto:hello@mycoffeeshop.id">
                    hello@mycoffeeshop.id
                </a>
            </div>

        </div>
    </div>


    <!-- HEADER -->
    <header class="site-header">
        <div class="container header-inner">

            <a href="index.php" class="brand">
                <span class="brand-mark">☼</span>

                <span class="brand-name">
                    My Coffee Shop
                    <small>COFFEE · COMFORT · COMMUNITY</small>
                </span>
            </a>

            <nav class="main-nav" data-main-nav>
                <a href="index.php">Home</a>
                <a href="product.php">Product</a>
                <a href="promo.php">Promo</a>
                <a href="manfaat.php" aria-current="page">Manfaat</a>
                <a href="about.php">About</a>
                <a href="us.php">Us</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>

                <?php if ($isLoggedIn): ?>
                    <a href="auth/logout.php">Logout</a>
                <?php endif; ?>
            </nav>

            <div class="header-actions">

                <?php if ($isLoggedIn): ?>
                    <span>
                        Welcome,
                        <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>
                    </span>

                    <?php if ($userRole === 'admin'): ?>
                        <a href="admin/dashboard.php">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="guest/dashboard.php">My Account</a>
                    <?php endif; ?>

                <?php endif; ?>

                <button class="theme-toggle"
                    type="button"
                    data-theme-toggle
                    aria-label="Switch color theme">
                    ☾
                </button>

                <button class="menu-toggle"
                    type="button"
                    data-menu-toggle
                    aria-label="Open navigation"
                    aria-expanded="false">
                    ☰
                </button>

            </div>

        </div>
    </header>


    <main>

        <!-- HERO -->
        <section class="page-hero benefits-hero">
            <div class="container">
                <div class="eyebrow">
                    MORE THAN JUST A CUP
                </div>

                <h1>The Goodness of Coffee</h1>

                <p>
                    Discover how coffee can be part of your
                    daily routine, from its natural compounds
                    to the little moments of comfort it brings.
                </p>
            </div>
        </section>


        <!-- INTRODUCTION -->
        <section class="section">
            <div class="container benefits-intro">

                <div class="section-heading">
                    <div class="eyebrow">
                        A LITTLE KNOWLEDGE
                    </div>

                    <h2>
                        Why Do We Love Coffee?
                    </h2>

                    <p>
                        Coffee is more than a morning drink.
                        It is a combination of aroma, flavor,
                        craftsmanship, and moments worth enjoying.
                    </p>
                </div>

                <div class="benefits-feature-image">
                    <img
                        src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1400&q=85"
                        alt="Freshly brewed coffee">

                    <div class="benefits-image-caption">
                        <span>01 / THE COFFEE EXPERIENCE</span>
                        <h3>Every cup tells a story.</h3>
                    </div>
                </div>

            </div>
        </section>


        <!-- COFFEE BENEFITS -->
        <section class="section benefits-main">
            <div class="container">

                <div class="section-heading">
                    <div class="eyebrow">
                        SMALL SIP, BIG EXPERIENCE
                    </div>

                    <h2>
                        Benefits of Coffee
                    </h2>

                    <p>
                        When enjoyed in moderation, coffee
                        can offer several benefits as part
                        of a balanced lifestyle.
                    </p>
                </div>


                <div class="benefit-grid">

                    <!-- BENEFIT 1 -->
                    <article class="benefit-card">
                        <div class="benefit-icon">☕</div>
                        <span class="benefit-number">01</span>
                        <h3>Boosts Alertness</h3>
                        <p>
                            Caffeine can help increase alertness
                            and temporarily reduce feelings
                            of tiredness.
                        </p>
                    </article>


                    <!-- BENEFIT 2 -->
                    <article class="benefit-card">
                        <div class="benefit-icon">✦</div>
                        <span class="benefit-number">02</span>
                        <h3>Contains Antioxidants</h3>
                        <p>
                            Coffee naturally contains antioxidant
                            compounds, including polyphenols,
                            that help protect cells from oxidative stress.
                        </p>
                    </article>


                    <!-- BENEFIT 3 -->
                    <article class="benefit-card">
                        <div class="benefit-icon">◷</div>
                        <span class="benefit-number">03</span>
                        <h3>Supports Focus</h3>
                        <p>
                            Caffeine may temporarily improve
                            concentration and attention
                            during daily activities.
                        </p>
                    </article>


                    <!-- BENEFIT 4 -->
                    <article class="benefit-card">
                        <div class="benefit-icon">♡</div>
                        <span class="benefit-number">04</span>
                        <h3>Enjoyable Daily Ritual</h3>
                        <p>
                            Taking a mindful coffee break
                            can create an enjoyable moment
                            in a busy day.
                        </p>
                    </article>

                </div>

            </div>
        </section>


        <!-- INGREDIENTS -->
        <section class="ingredients-section">
            <div class="container ingredients-inner">

                <div class="ingredients-image">
                    <img
                        src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?auto=format&fit=crop&w=1000&q=85"
                        alt="Coffee beans">
                </div>

                <div class="ingredients-content">

                    <div class="eyebrow">
                        QUALITY IN EVERY BEAN
                    </div>

                    <h2>
                        Good Coffee Starts
                        with Good Ingredients.
                    </h2>

                    <p>
                        Every coffee experience begins
                        with carefully selected ingredients.
                        The quality of the beans, roasting
                        process, and brewing method all
                        contribute to the final flavor.
                    </p>

                    <div class="ingredient-item">
                        <span>01</span>
                        <div>
                            <h3>Selected Coffee Beans</h3>
                            <p>
                                Carefully chosen beans
                                for their aroma and flavor.
                            </p>
                        </div>
                    </div>

                    <div class="ingredient-item">
                        <span>02</span>
                        <div>
                            <h3>Thoughtful Roasting</h3>
                            <p>
                                Roasting helps develop
                                the coffee's unique character.
                            </p>
                        </div>
                    </div>

                    <div class="ingredient-item">
                        <span>03</span>
                        <div>
                            <h3>Fresh Brewing</h3>
                            <p>
                                Brewing methods help bring
                                out different flavor profiles.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </section>


        <!-- NON COFFEE -->
        <section class="section">
            <div class="container">

                <div class="section-heading">
                    <div class="eyebrow">
                        SOMETHING FOR EVERYONE
                    </div>

                    <h2>
                        Not a Coffee Person?
                    </h2>

                    <p>
                        No worries! We also have refreshing
                        non-coffee options for different tastes.
                    </p>
                </div>


                <div class="alternative-grid">

                    <article class="alternative-card">
                        <img
                            src="https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=800&q=85"
                            alt="Matcha drink">

                        <div>
                            <span>01 / NON-COFFEE</span>
                            <h3>Matcha Latte</h3>
                            <p>
                                A distinctive green tea drink
                                with an earthy and smooth flavor.
                            </p>
                        </div>
                    </article>


                    <article class="alternative-card">
                        <img
                            src="https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=800&q=85"
                            alt="Refreshing iced tea">

                        <div>
                            <span>02 / REFRESHING</span>
                            <h3>Fresh Iced Tea</h3>
                            <p>
                                A refreshing alternative
                                for a lighter drink experience.
                            </p>
                        </div>
                    </article>


                    <article class="alternative-card">
                        <img
                            src="https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&q=85"
                            alt="Fruit tea">

                        <div>
                            <span>03 / FRUITY</span>
                            <h3>Fruit Tea</h3>
                            <p>
                                A fruity combination for
                                a refreshing everyday moment.
                            </p>
                        </div>
                    </article>

                </div>

            </div>
        </section>


        <!-- RESPONSIBLE COFFEE -->
        <section class="responsible-section">
            <div class="container responsible-content">

                <div class="eyebrow">
                    ENJOY MINDFULLY
                </div>

                <h2>
                    Good Coffee Begins
                    with Balance.
                </h2>

                <p>
                    Coffee is best enjoyed according
                    to your own needs and tolerance.
                    Pay attention to caffeine intake,
                    sleep quality, and how your body responds.
                </p>

                <div class="responsible-points">

                    <div>
                        <strong>01</strong>
                        <span>Enjoy in moderation.</span>
                    </div>

                    <div>
                        <strong>02</strong>
                        <span>Stay hydrated throughout the day.</span>
                    </div>

                    <div>
                        <strong>03</strong>
                        <span>Choose drinks that suit your preferences.</span>
                    </div>

                </div>

                <a href="product.php" class="btn">
                    Explore Our Drinks →
                </a>

            </div>
        </section>


        <!-- CTA -->
        <section class="section">
            <div class="container">

                <div class="section-heading">
                    <div class="eyebrow">
                        YOUR COFFEE JOURNEY STARTS HERE
                    </div>

                    <h2>
                        Find Your Perfect Drink.
                    </h2>

                    <p>
                        Explore our menu and discover
                        something you will love.
                    </p>

                    <br>

                    <a href="product.php" class="btn">
                        Explore Our Products →
                    </a>
                </div>

            </div>
        </section>

    </main>


    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container footer-inner">

            <div>
                <a href="index.php" class="footer-brand">
                    My Coffee Shop
                </a>

                <p>
                    Good coffee, made for good moments.
                </p>
            </div>

            <nav class="footer-nav">
                <a href="index.php">Home</a>
                <a href="product.php">Product</a>
                <a href="promo.php">Promo</a>
                <a href="manfaat.php">Manfaat</a>
                <a href="about.php">About</a>
                <a href="us.php">Us</a>
            </nav>

            <p>
                © 2026 My Coffee Shop. All rights reserved.
            </p>

        </div>
    </footer>

</body>
</html>
