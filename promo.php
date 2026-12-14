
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

    <meta name="description"
        content="Discover seasonal promotions and special coffee offers at My Coffee Shop.">

    <meta name="theme-color" content="#f8f5ef">

    <title>Special Offers | My Coffee Shop</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style/style.css">

    <!-- JAVASCRIPT -->
    <script src="script/script.js" defer></script>

</head>

<body>

    <!-- ================================= -->
    <!-- TOP BAR -->
    <!-- ================================= -->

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


    <!-- ================================= -->
    <!-- HEADER / NAVIGATION -->
    <!-- ================================= -->

    <header class="site-header">

        <div class="container header-inner">

            <a href="index.php" class="brand">

                <span class="brand-mark">☼</span>

                <span class="brand-name">

                    My Coffee Shop

                    <small>
                        COFFEE · COMFORT · COMMUNITY
                    </small>

                </span>

            </a>


            <nav class="main-nav" data-main-nav>

                <a href="index.php">Home</a>

                <a href="product.php">Product</a>

                <a href="promo.php" aria-current="page">Promo</a>

                <a href="manfaat.php">Manfaat</a>

                <a href="about.php">About</a>

                <a href="us.php">Us</a>

            </nav>


            <div class="header-actions">

                <button
                    class="theme-toggle"
                    type="button"
                    data-theme-toggle
                    aria-label="Switch color theme">

                    ☾

                </button>


                <button
                    class="menu-toggle"
                    type="button"
                    data-menu-toggle
                    aria-label="Open navigation"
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

                        <a href="admin/dashboard.php">
                            Dashboard
                        </a>

                    <?php endif; ?>

                    <a href="auth/logout.php">
                        Logout
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </header>


    <!-- ================================= -->
    <!-- MAIN CONTENT -->
    <!-- ================================= -->

    <main>


        <!-- ================================= -->
        <!-- PROMO HERO -->
        <!-- ================================= -->

        <section class="page-hero promo-hero">

            <div class="container">

                <div class="eyebrow">
                    SOMETHING SPECIAL IS BREWING
                </div>

                <h1>
                    Special Offers & Promotions
                </h1>

                <p>
                    A little something extra to make your
                    coffee moments even sweeter. Discover
                    our latest deals and seasonal treats.
                </p>

            </div>

        </section>


        <!-- ================================= -->
        <!-- HOLIDAY CAMPAIGN -->
        <!-- ================================= -->

        <section class="holiday-section">

            <div class="container">

                <div class="holiday-banner">

                    <div class="holiday-content">

                        <span class="holiday-label">
                            ✦ LIMITED SEASONAL OFFER ✦
                        </span>

                        <h2>
                            The Holiday<br>
                            Coffee Season
                        </h2>

                        <p>
                            Celebrate the most wonderful time
                            of the year with your favorite coffee.
                            Enjoy special seasonal treats and
                            exclusive holiday savings.
                        </p>

                        <div class="holiday-discount">

                            <strong>25%</strong>

                            <span>
                                OFF SELECTED DRINKS
                            </span>

                        </div>

                        <a href="product.php" class="btn">
                            Explore Holiday Menu →
                        </a>

                    </div>


                    <div class="holiday-image">

                        <img
                            src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1000&q=85"
                            alt="Warm festive coffee"
                            loading="lazy">

                        <div class="image-caption">
                            A season full of warmth and coffee.
                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ================================= -->
        <!-- COUNTDOWN TIMER -->
        <!-- ================================= -->

        <section class="countdown-section">

            <div class="container countdown-container">

                <div class="countdown-heading">

                    <div class="eyebrow">
                        THE HOLIDAY OFFER ENDS SOON
                    </div>

                    <h2>
                        Don't Miss the Moment!
                    </h2>

                    <p>
                        Enjoy this special offer before
                        the holiday season comes to an end.
                    </p>

                </div>


                <div
                    class="countdown"
                    id="holidayCountdown"
                    data-end="2026-12-31T23:59:59+07:00">

                    <div class="time-box">

                        <strong id="days">00</strong>

                        <span>DAYS</span>

                    </div>


                    <div class="time-separator">:</div>


                    <div class="time-box">

                        <strong id="hours">00</strong>

                        <span>HOURS</span>

                    </div>


                    <div class="time-separator">:</div>


                    <div class="time-box">

                        <strong id="minutes">00</strong>

                        <span>MINUTES</span>

                    </div>


                    <div class="time-separator">:</div>


                    <div class="time-box">

                        <strong id="seconds">00</strong>

                        <span>SECONDS</span>

                    </div>

                </div>


                <p
                    class="countdown-note"
                    id="countdownMessage"
                    aria-live="polite">

                    Limited time only · Terms and conditions apply.

                </p>

            </div>

        </section>


        <!-- ================================= -->
        <!-- PROMOTION CARDS -->
        <!-- ================================= -->

        <section class="section promo-list-section">

            <div class="container">

                <div class="section-heading">

                    <div class="eyebrow">
                        GOOD DEALS, GOOD MOMENTS
                    </div>

                    <h2>
                        More Ways to Enjoy Coffee
                    </h2>

                    <p>
                        Find something special for every
                        mood, occasion, and coffee break.
                    </p>

                </div>


                <div class="promo-grid">


                    <!-- PROMO 1 -->

                    <article class="promo-card">

                        <img
                            src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85"
                            alt="Iced latte coffee"
                            loading="lazy">

                        <div class="card-body">

                            <span class="promo-label">
                                BUY 2 GET 1
                            </span>

                            <h3>
                                Share the Coffee Love
                            </h3>

                            <p>
                                Buy two selected coffee drinks
                                and get one classic coffee for free.
                            </p>

                            <div class="promo-bottom">

                                <span>Every Weekend</span>

                                <a href="product.php" class="text-link">
                                    View Menu →
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- PROMO 2 -->

                    <article class="promo-card">

                        <img
                            src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=85"
                            alt="Coffee and breakfast"
                            loading="lazy">

                        <div class="card-body">

                            <span class="promo-label">
                                20% OFF
                            </span>

                            <h3>
                                Morning Coffee Ritual
                            </h3>

                            <p>
                                Start your morning right with
                                20% off selected coffee drinks.
                            </p>

                            <div class="promo-bottom">

                                <span>08:00 AM – 11:00 AM</span>

                                <a href="product.php" class="text-link">
                                    View Menu →
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- PROMO 3 -->

                    <article class="promo-card">

                        <img
                            src="https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=900&q=85"
                            alt="Special coffee drink"
                            loading="lazy">

                        <div class="card-body">

                            <span class="promo-label">
                                SPECIAL PRICE
                            </span>

                            <h3>
                                Signature Coffee Day
                            </h3>

                            <p>
                                Enjoy our signature coffee collection
                                at a special price every Friday.
                            </p>

                            <div class="promo-bottom">

                                <span>Every Friday</span>

                                <a href="product.php" class="text-link">
                                    View Menu →
                                </a>

                            </div>

                        </div>

                    </article>


                </div>

            </div>

        </section>


        <!-- ================================= -->
        <!-- SEASONAL COLLECTION -->
        <!-- ================================= -->

        <section class="season-section">

            <div class="container season-inner">

                <div class="season-image">

                    <img
                        src="https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=1000&q=85"
                        alt="Freshly brewed seasonal coffee"
                        loading="lazy">

                </div>


                <div class="season-content">

                    <div class="eyebrow">
                        MADE FOR THE SEASON
                    </div>

                    <h2>
                        A Warmer Season,
                        A Better Cup.
                    </h2>

                    <p>
                        Discover seasonal flavors crafted
                        to bring warmth and comfort to
                        your everyday coffee experience.
                    </p>


                    <ul class="season-list">

                        <li>
                            ✦ Carefully selected coffee beans
                        </li>

                        <li>
                            ✦ Special seasonal recipes
                        </li>

                        <li>
                            ✦ Limited-time menu selections
                        </li>

                    </ul>


                    <a href="product.php" class="btn">
                        Discover Our Menu →
                    </a>

                </div>

            </div>

        </section>


        <!-- ================================= -->
        <!-- TERMS AND CONDITIONS -->
        <!-- ================================= -->

        <section class="section">

            <div class="container terms-box">

                <div>

                    <div class="eyebrow">
                        A LITTLE REMINDER
                    </div>

                    <h2>
                        Promotion Information
                    </h2>

                    <p>
                        Promotions are available for selected
                        products and may vary by date.
                        Offers cannot be combined unless stated
                        otherwise. Please check with our staff
                        for complete promotion details.
                    </p>

                </div>


                <a href="us.php" class="text-link">
                    Contact Us →
                </a>

            </div>

        </section>


        <!-- ================================= -->
        <!-- FINAL CTA -->
        <!-- ================================= -->

        <section class="quote-band">

            <div class="eyebrow">
                GOOD COFFEE, GOOD DEALS
            </div>

            <h2>
                Your Next Favorite Cup Awaits.
            </h2>

            <p>
                Visit My Coffee Shop and make
                your everyday moments a little more special.
            </p>

            <br>

            <a href="us.php" class="btn">
                Visit Our Coffee Shop →
            </a>

        </section>


    </main>


    <!-- ================================= -->
    <!-- FOOTER -->
    <!-- ================================= -->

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
                © <span data-footer-year>2026</span>
                My Coffee Shop. All rights reserved.
            </p>

        </div>

    </footer>


    <!-- ================================= -->
    <!-- PROMO COUNTDOWN SCRIPT -->
    <!-- ================================= -->

    <script>

        document.addEventListener("DOMContentLoaded", function () {

            const countdown = document.getElementById(
                "holidayCountdown"
            );

            if (!countdown) return;

            const endDate = new Date(
                countdown.dataset.end
            ).getTime();

            const daysElement = document.getElementById("days");

            const hoursElement = document.getElementById("hours");

            const minutesElement = document.getElementById("minutes");

            const secondsElement = document.getElementById("seconds");

            const message = document.getElementById(
                "countdownMessage"
            );


            function updateCountdown() {

                const now = Date.now();

                const distance = endDate - now;


                if (distance <= 0) {

                    countdown.innerHTML = `
                        <div class="offer-ended">
                            HOLIDAY OFFER HAS ENDED
                        </div>
                    `;

                    message.textContent =
                        "Thank you for celebrating the holiday season with us!";

                    clearInterval(timerInterval);

                    return;

                }


                const days = Math.floor(
                    distance / (1000 * 60 * 60 * 24)
                );

                const hours = Math.floor(
                    (distance % (1000 * 60 * 60 * 24)) /
                    (1000 * 60 * 60)
                );

                const minutes = Math.floor(
                    (distance % (1000 * 60 * 60)) /
                    (1000 * 60)
                );

                const seconds = Math.floor(
                    (distance % (1000 * 60)) / 1000
                );


                daysElement.textContent =
                    String(days).padStart(2, "0");

                hoursElement.textContent =
                    String(hours).padStart(2, "0");

                minutesElement.textContent =
                    String(minutes).padStart(2, "0");

                secondsElement.textContent =
                    String(seconds).padStart(2, "0");

            }


            updateCountdown();

            const timerInterval = setInterval(
                updateCountdown,
                1000
            );

        });

    </script>


</body>

</html>
