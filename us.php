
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

    <meta name="description" content="Visit My Coffee Shop in Surabaya. Discover our location, opening hours, and contact information.">

    <title>Visit Us | My Coffee Shop</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style/style.css">

    <!-- JAVASCRIPT -->
    <script src="script/script.js" defer></script>
</head>

<body>

    <!-- UTILITY BAR -->
    <div class="utility-bar">
        <div class="container utility-inner">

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
                <a href="manfaat.php">Manfaat</a>
                <a href="about.php">About</a>
                <a href="us.php" class="active" aria-current="page">Us</a>

                <?php if (!$isLoggedIn): ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php else: ?>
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

                <button
                    class="theme-toggle"
                    type="button"
                    data-theme-toggle
                    aria-label="Toggle dark mode">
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

            </div>

        </div>
    </header>

    <main>

        <!-- HERO -->
        <section class="page-hero visit-hero">
            <div class="container">
                <div class="visit-hero-content">

                    <span class="eyebrow">
                        WE WOULD LOVE TO SEE YOU
                    </span>

                    <h1>
                        Come In, <em>Stay A While.</em>
                    </h1>

                    <p>
                        Your favorite coffee, a cozy atmosphere, and
                        good moments are waiting for you.
                    </p>

                    <a href="#visit-information" class="btn">
                        Find Our Shop
                    </a>

                </div>
            </div>
        </section>

        <!-- VISIT INFORMATION -->
        <section class="section visit-information" id="visit-information">

            <div class="container">

                <div class="section-heading">

                    <span class="eyebrow">
                        PLAN YOUR VISIT
                    </span>

                    <h2>Find Your Way to Us</h2>

                    <p>
                        Whether you're stopping by for your morning coffee
                        or spending the afternoon with friends, you're welcome here.
                    </p>

                </div>

                <div class="visit-info-grid">

                    <!-- LOCATION -->
                    <article class="visit-info-card">

                        <span class="visit-icon">📍</span>

                        <h3>Our Location</h3>

                        <p>
                            Jl. Coffee No. 08,<br>
                            Surabaya, Indonesia
                        </p>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query=Jl.+Coffee+No.+08+Surabaya"
                            target="_blank"
                            rel="noopener noreferrer">
                            Get Directions →
                        </a>

                    </article>

                    <!-- OPENING HOURS -->
                    <article class="visit-info-card">

                        <span class="visit-icon">◷</span>

                        <h3>Opening Hours</h3>

                        <p>
                            Monday – Friday<br>
                            08:00 – 21:00
                        </p>

                        <p>
                            Saturday – Sunday<br>
                            09:00 – 22:00
                        </p>

                    </article>

                    <!-- CONTACT -->
                    <article class="visit-info-card">

                        <span class="visit-icon">✉</span>

                        <h3>Contact Us</h3>

                        <p>
                            Have a question or collaboration idea?
                            We'd love to hear from you.
                        </p>

                        <a href="mailto:hello@mycoffeeshop.id">
                            Send an Email →
                        </a>

                    </article>

                </div>
            </div>
        </section>

        <!-- LOCATION SECTION -->
        <section class="location-section">

            <div class="location-image">

                <img
                    src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=85"
                    alt="Cozy coffee shop interior">

            </div>

            <div class="location-content">

                <span class="eyebrow">
                    YOUR COZY CORNER
                </span>

                <h2>A Place to Pause and Enjoy.</h2>

                <p>
                    Take a break from your busy day. Enjoy freshly prepared
                    coffee, spend time with your favorite people, or simply
                    relax in a comfortable space.
                </p>

                <p>
                    At My Coffee Shop, every visit is an opportunity
                    to create a little moment worth remembering.
                </p>

                <a href="product.php" class="btn">
                    Explore Our Menu
                </a>

            </div>

        </section>

        <!-- CONTACT FORM -->
        <section class="section contact-section">

            <div class="container">

                <div class="contact-layout">

                    <div class="contact-copy">

                        <span class="eyebrow">
                            GET IN TOUCH
                        </span>

                        <h2>Let's Have a Conversation.</h2>

                        <p>
                            Have feedback, questions, or want to work with us?
                            Send us a message. We're always happy to connect.
                        </p>

                        <div class="contact-detail">

                            <strong>Email</strong>

                            <a href="mailto:hello@mycoffeeshop.id">
                                hello@mycoffeeshop.id
                            </a>

                        </div>

                        <div class="contact-detail">

                            <strong>Location</strong>

                            <span>Surabaya, Indonesia</span>

                        </div>

                    </div>

                    <!-- CONTACT FORM -->
                    <form class="contact-form" id="contactForm">

                        <h3>Send Us a Message</h3>

                        <label for="name">Your Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your name"
                            autocomplete="name"
                            required>

                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            autocomplete="email"
                            required>

                        <label for="subject">Subject</label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="What is this about?"
                            required>

                        <label for="message">Your Message</label>

                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            placeholder="Write your message here..."
                            required></textarea>

                        <button type="submit" class="btn">
                            Send Message →
                        </button>

                        <p class="form-note">
                            Your email application will open with your message.
                        </p>

                    </form>

                </div>
            </div>
        </section>

        <!-- CLOSING CTA -->
        <section class="visit-cta">

            <span class="eyebrow">
                A CUP OF COFFEE IS WAITING
            </span>

            <h2>See You at My Coffee Shop!</h2>

            <p>
                Good coffee tastes even better when shared.
                We can't wait to welcome you.
            </p>

            <a href="product.php" class="btn">
                Discover Our Coffee
            </a>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="site-footer">

        <div class="container">

            <div class="footer-inner">

                <div class="footer-brand">

                    <h3>☼ My Coffee Shop</h3>

                    <p>
                        Coffee, comfort, and community.
                        Making every coffee moment meaningful.
                    </p>

                </div>

                <div class="footer-nav">

                    <h4>Explore</h4>

                    <a href="index.php">Home</a>
                    <a href="product.php">Product</a>
                    <a href="promo.php">Promo</a>
                    <a href="manfaat.php">Manfaat</a>
                    <a href="about.php">About</a>
                    <a href="us.php">Us</a>

                </div>

                <div class="footer-nav">

                    <h4>Contact</h4>

                    <a href="mailto:hello@mycoffeeshop.id">
                        hello@mycoffeeshop.id
                    </a>

                    <p>Surabaya, Indonesia</p>

                </div>

            </div>

        </div>

        <div class="footer-bottom">
            © 2026 My Coffee Shop. All Rights Reserved.
        </div>

    </footer>

    <!-- CONTACT FORM SCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const contactForm =
                document.getElementById("contactForm");

            if (!contactForm) return;

            contactForm.addEventListener("submit", function (event) {

                event.preventDefault();

                const name =
                    document.getElementById("name").value.trim();

                const email =
                    document.getElementById("email").value.trim();

                const subject =
                    document.getElementById("subject").value.trim();

                const message =
                    document.getElementById("message").value.trim();

                if (!name || !email || !subject || !message) {
                    alert("Please complete all fields before sending.");
                    return;
                }

                const recipient = "hello@mycoffeeshop.id";

                const emailSubject =
                    encodeURIComponent(subject);

                const emailBody =
                    encodeURIComponent(
                        "Name: " + name +
                        "\nEmail: " + email +
                        "\n\nMessage:\n" + message
                    );

                window.location.href =
                    "mailto:" + recipient +
                    "?subject=" + emailSubject +
                    "&body=" + emailBody;

            });

        });
    </script>

</body>
</html>
