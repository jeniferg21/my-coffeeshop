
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
    <meta name="description" content="Explore the coffee menu at My Coffee Shop. Discover your favorite coffee and signature drinks.">

    <title>Our Products | My Coffee Shop</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style/style.css">
    <script src="script/script.js" defer></script>

    <style>
        /* PRODUCT STOCK LABEL */
        .stock-label {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            margin-top: 10px;
        }

        .stock-available {
            background: #e1f5e8;
            color: #18743a;
        }

        .stock-low {
            background: #fff0d5;
            color: #a45b00;
        }

        .stock-sold {
            background: #ffe0e0;
            color: #b42318;
        }

        .product-image {
            position: relative;
        }

        .product-image img {
            width: 100%;
            display: block;
        }

        .product-image img.sold-out-image {
            filter: grayscale(100%);
            opacity: 0.55;
        }

        .sold-out-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.25);
            color: white;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .sale-tag {
            background: #b83d32;
            color: white;
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 800;
        }

        .old-price {
            text-decoration: line-through;
            color: #999;
            font-size: 13px;
            margin-right: 6px;
        }

        .new-price {
            color: #b83d32;
            font-weight: 800;
        }

        .product-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 15px;
        }

        .add-cart-btn {
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            background: #263b30;
            color: white;
            cursor: pointer;
            font-weight: 700;
        }

        .add-cart-btn:hover {
            opacity: 0.85;
        }

        .add-cart-btn:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .cart-toggle {
            border: none;
            background: #263b30;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
        }

        .cart-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #d8a45d;
            color: #222;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            margin-left: 5px;
            font-size: 12px;
        }

        /* CART MODAL */
        .cart-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.6);
            padding: 20px;
            align-items: center;
            justify-content: center;
        }

        .cart-modal.show {
            display: flex;
        }

        .cart-content {
            background: white;
            color: #222;
            width: 100%;
            max-width: 550px;
            max-height: 85vh;
            overflow-y: auto;
            padding: 25px;
            border-radius: 12px;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .cart-close {
            border: none;
            background: none;
            font-size: 25px;
            cursor: pointer;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-info strong {
            display: block;
        }

        .cart-item-info small {
            color: #666;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quantity-controls button {
            width: 28px;
            height: 28px;
            border: none;
            background: #eee;
            cursor: pointer;
            border-radius: 4px;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            font-weight: 800;
            font-size: 18px;
            margin: 20px 0;
        }

        .checkout-btn {
            width: 100%;
            border: none;
            padding: 14px;
            background: #263b30;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 800;
        }

        .checkout-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .empty-cart {
            text-align: center;
            padding: 30px 10px;
            color: #777;
        }

        .marketing-message {
            text-align: center;
            margin: 25px auto;
            padding: 18px;
            border-radius: 8px;
            background: #f5eee4;
            color: #513d2b;
        }

        .product-order {
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .cart-content {
                padding: 18px;
            }

            .product-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .add-cart-btn {
                width: 100%;
            }
        }
    </style>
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
                <a href="mailto:hello@mycoffeeshop.id">Contact</a>
            </div>
        </div>
    </div>

    <!-- NAVIGATION -->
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
                <a href="product.php" aria-current="page">Product</a>
                <a href="promo.php">Promo</a>
                <a href="manfaat.php">Manfaat</a>
                <a href="about.php">About</a>
                <a href="us.php">Us</a>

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

                <button class="cart-toggle" id="openCart" type="button">
                    Cart
                    <span class="cart-count" id="cartCount">0</span>
                </button>
            </div>

        </div>
    </header>

    <main>

        <!-- HERO -->
        <section class="page-hero">
            <div class="container">
                <div class="eyebrow">FRESHLY BREWED WITH LOVE</div>

                <h1>Our Coffee Collection</h1>

                <p>
                    Every cup has its own character.
                    Discover your favorite blend and find
                    the perfect drink for every moment.
                </p>
            </div>
        </section>

        <!-- PRODUCT SECTION -->
        <section class="section">
            <div class="container">

                <div class="section-heading">
                    <div class="eyebrow">MADE FOR YOUR MOMENTS</div>

                    <h2>Find Your Perfect Cup</h2>

                    <p>
                        From bold espresso to refreshing iced drinks,
                        discover carefully prepared flavors for every moment.
                    </p>
                </div>

                <div class="marketing-message">
                    <strong>Good coffee, good moments!</strong>
                    <p>Discover today's favorites before they run out.</p>
                </div>

                <!-- FILTER -->
                <div class="category-filter">
                    <button class="category-btn active" data-filter="all" type="button">
                        All Products
                    </button>

                    <button class="category-btn" data-filter="coffee" type="button">
                        Coffee
                    </button>

                    <button class="category-btn" data-filter="signature" type="button">
                        Signature
                    </button>

                    <button class="category-btn" data-filter="noncoffee" type="button">
                        Non-Coffee
                    </button>
                </div>

                <!-- PRODUCTS WILL BE RENDERED BY JAVASCRIPT -->
                <div class="product-grid" id="productGrid"></div>

            </div>
        </section>

        <!-- FEATURE BANNER -->
        <section class="quote-band">
            <div class="eyebrow">A CUP FULL OF COMFORT</div>

            <h2>
                Your Favorite Coffee,
                Your Favorite Moment.
            </h2>

            <p>
                Take a break, enjoy the little things,
                and let every sip bring you closer to your happy place.
            </p>
        </section>

        <!-- CTA -->
        <section class="section">
            <div class="container">
                <div class="section-heading">

                    <div class="eyebrow">WE ARE WAITING FOR YOU</div>

                    <h2>Ready for Your Next Coffee?</h2>

                    <p>
                        Visit our coffee shop and discover
                        your new favorite drink.
                    </p>

                    <br>

                    <a href="us.php" class="btn">
                        Visit Our Coffee Shop →
                    </a>

                </div>
            </div>
        </section>

    </main>

    <!-- SHOPPING CART MODAL -->
    <div class="cart-modal" id="cartModal">
        <div class="cart-content">

            <div class="cart-header">
                <h2>Your Shopping Cart</h2>

                <button class="cart-close" id="closeCart" type="button"
                    aria-label="Close cart">
                    &times;
                </button>
            </div>

            <div id="cartItems"></div>

            <div class="cart-total">
                <span>Total</span>
                <span id="cartTotal">Rp 0</span>
            </div>

            <button class="checkout-btn" id="checkoutBtn" type="button">
                Confirm Purchase
            </button>

            <p class="form-note">
                Demo checkout: no real payment will be processed.
            </p>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container footer-inner">

            <div>
                <a href="index.php" class="footer-brand">
                    My Coffee Shop
                </a>

                <p>Good coffee, made for good moments.</p>
            </div>

            <nav class="footer-nav">
                <a href="index.php">Home</a>
                <a href="product.php">Product</a>
                <a href="promo.php">Promo</a>
                <a href="manfaat.php">Manfaat</a>
                <a href="about.php">About</a>
                <a href="us.php">Us</a>
            </nav>

            <p>© 2026 My Coffee Shop. All rights reserved.</p>

        </div>
    </footer>

    <!-- PRODUCT, STOCK AND CART SYSTEM -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // =====================================
            // 1. PRODUCT DATA
            // =====================================

            const products = [
                {
                    id: 1,
                    name: "Classic Espresso",
                    category: "coffee",
                    description: "A rich and bold espresso shot with a smooth, balanced finish.",
                    price: 22000,
                    stock: 10,
                    image: "https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=85",
                    tag: "BEST SELLER"
                },
                {
                    id: 2,
                    name: "Iced Latte",
                    category: "coffee",
                    description: "Espresso and chilled milk served over refreshing ice.",
                    price: 28000,
                    stock: 3,
                    image: "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85",
                    tag: ""
                },
                {
                    id: 3,
                    name: "Velvet Cappuccino",
                    category: "coffee",
                    description: "Espresso combined with steamed milk and delicate creamy foam.",
                    price: 27000,
                    stock: 0,
                    image: "https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?auto=format&fit=crop&w=900&q=85",
                    tag: "FAVORITE"
                },
                {
                    id: 4,
                    name: "Slow Pour Over",
                    category: "signature",
                    description: "Carefully brewed coffee that highlights its natural aroma.",
                    price: 30000,
                    stock: 8,
                    image: "https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=85",
                    tag: "SIGNATURE"
                },
                {
                    id: 5,
                    name: "Caramel Cloud",
                    category: "signature",
                    description: "A smooth coffee creation with a sweet caramel touch.",
                    price: 32000,
                    oldPrice: 35000,
                    stock: 5,
                    image: "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85",
                    tag: "SPECIAL OFFER"
                },
                {
                    id: 6,
                    name: "Matcha Latte",
                    category: "noncoffee",
                    description: "Japanese-style matcha with a delicate earthy flavor.",
                    price: 29000,
                    stock: 12,
                    image: "https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=85",
                    tag: ""
                },
                {
                    id: 7,
                    name: "Peach Iced Tea",
                    category: "noncoffee",
                    description: "Refreshing tea with a fruity and naturally sweet character.",
                    price: 24000,
                    stock: 7,
                    image: "https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=85",
                    tag: ""
                },
                {
                    id: 8,
                    name: "Brown Sugar Latte",
                    category: "signature",
                    description: "Espresso with a warm brown sugar sweetness and smooth finish.",
                    price: 31000,
                    stock: 2,
                    image: "https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=900&q=85",
                    tag: "LOW STOCK"
                }
            ];

            // =====================================
            // 2. LOAD STOCK FROM LOCAL STORAGE
            // =====================================

            const STOCK_KEY = "myCoffeeShopStockV1";
            const CART_KEY = "myCoffeeShopCartV1";

            let savedStock = JSON.parse(
                localStorage.getItem(STOCK_KEY) || "null"
            );

            if (!savedStock) {
                savedStock = {};

                products.forEach(product => {
                    savedStock[product.id] = product.stock;
                });

                localStorage.setItem(
                    STOCK_KEY,
                    JSON.stringify(savedStock)
                );
            }

            products.forEach(product => {
                if (Number.isInteger(savedStock[product.id]) &&
                    savedStock[product.id] >= 0) {
                    product.stock = savedStock[product.id];
                }
            });

            let cart = JSON.parse(
                localStorage.getItem(CART_KEY) || "[]"
            );

            // Remove invalid or outdated cart entries.
            cart = cart.filter(item => {
                const product = products.find(p => p.id === item.id);

                return product &&
                    Number.isInteger(item.quantity) &&
                    item.quantity > 0;
            });

            function saveStock() {
                const stockData = {};

                products.forEach(product => {
                    stockData[product.id] = product.stock;
                });

                localStorage.setItem(
                    STOCK_KEY,
                    JSON.stringify(stockData)
                );
            }

            function saveCart() {
                localStorage.setItem(
                    CART_KEY,
                    JSON.stringify(cart)
                );
            }

            // =====================================
            // 3. PRICE FORMAT
            // =====================================

            function formatPrice(price) {
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR",
                    maximumFractionDigits: 0
                }).format(price);
            }

            // =====================================
            // 4. STOCK STATUS
            // =====================================

            function getStockStatus(stock) {

                if (stock <= 0) {
                    return {
                        label: "SOLD OUT",
                        className: "stock-sold"
                    };
                }

                if (stock <= 3) {
                    return {
                        label: "LOW STOCK · " + stock + " LEFT",
                        className: "stock-low"
                    };
                }

                return {
                    label: "AVAILABLE · " + stock + " IN STOCK",
                    className: "stock-available"
                };
            }

            // =====================================
            // 5. RENDER PRODUCTS
            // =====================================

            const productGrid =
                document.getElementById("productGrid");

            function renderProducts(filter = "all") {

                productGrid.innerHTML = "";

                const filteredProducts = products.filter(product => {
                    return filter === "all" ||
                        product.category === filter;
                });

                filteredProducts.forEach(product => {

                    const status = getStockStatus(product.stock);
                    const soldOut = product.stock <= 0;

                    const card = document.createElement("article");
                    card.className = "product-card";

                    const image = document.createElement("img");
                    image.src = product.image;
                    image.alt = product.name;
                    image.loading = "lazy";

                    if (soldOut) {
                        image.classList.add("sold-out-image");
                    }

                    const imageContainer =
                        document.createElement("div");

                    imageContainer.className = "product-image";
                    imageContainer.appendChild(image);

                    if (product.tag) {
                        const tag = document.createElement("span");
                        tag.className = "product-tag";
                        tag.textContent = product.tag;
                        imageContainer.appendChild(tag);
                    }

                    if (soldOut) {
                        const overlay = document.createElement("div");
                        overlay.className = "sold-out-overlay";
                        overlay.textContent = "SOLD OUT";
                        imageContainer.appendChild(overlay);
                    }

                    const body = document.createElement("div");
                    body.className = "card-body";

                    const category = document.createElement("span");
                    category.className = "product-category";
                    category.textContent = product.category.toUpperCase();

                    const title = document.createElement("h3");
                    title.textContent = product.name;

                    const description = document.createElement("p");
                    description.textContent = product.description;

                    const stockLabel = document.createElement("span");
                    stockLabel.className =
                        "stock-label " + status.className;
                    stockLabel.textContent = status.label;

                    const price = document.createElement("div");
                    price.className = "price";

                    if (product.oldPrice) {
                        price.innerHTML =
                            '<span class="old-price">' +
                            formatPrice(product.oldPrice) +
                            '</span> ' +
                            '<span class="new-price">' +
                            formatPrice(product.price) +
                            '</span>';
                    } else {
                        price.textContent = formatPrice(product.price);
                    }

                    const actions = document.createElement("div");
                    actions.className = "product-actions";

                    const orderButton =
                        document.createElement("button");

                    orderButton.className = "add-cart-btn";
                    orderButton.type = "button";
                    orderButton.textContent =
                        soldOut ? "Unavailable" : "Add to Cart";

                    orderButton.disabled = soldOut;

                    orderButton.addEventListener("click", function () {
                        addToCart(product.id);
                    });

                    actions.appendChild(price);
                    actions.appendChild(orderButton);

                    body.appendChild(category);
                    body.appendChild(title);
                    body.appendChild(description);
                    body.appendChild(stockLabel);
                    body.appendChild(actions);

                    card.appendChild(imageContainer);
                    card.appendChild(body);

                    productGrid.appendChild(card);
                });

                if (filteredProducts.length === 0) {
                    productGrid.textContent = "No products found.";
                }
            }

            // =====================================
            // 6. PRODUCT FILTER
            // =====================================

            const filterButtons =
                document.querySelectorAll(".category-btn");

            filterButtons.forEach(button => {

                button.addEventListener("click", function () {

                    filterButtons.forEach(btn => {
                        btn.classList.remove("active");
                    });

                    this.classList.add("active");

                    renderProducts(this.dataset.filter);
                });

            });

            // =====================================
            // 7. ADD TO CART
            // =====================================

            function addToCart(productId) {

                const product =
                    products.find(p => p.id === productId);

                if (!product || product.stock <= 0) {
                    alert("Sorry! This product is sold out.");
                    return;
                }

                const existingItem =
                    cart.find(item => item.id === productId);

                const currentQuantity =
                    existingItem ? existingItem.quantity : 0;

                if (currentQuantity >= product.stock) {
                    alert("Sorry! There is not enough stock.");
                    return;
                }

                if (existingItem) {
                    existingItem.quantity++;
                } else {
                    cart.push({
                        id: productId,
                        quantity: 1
                    });
                }

                saveCart();
                renderCart();

                alert(product.name + " added to your cart!");
            }

            // =====================================
            // 8. CART ELEMENTS
            // =====================================

            const cartModal =
                document.getElementById("cartModal");

            const cartItems =
                document.getElementById("cartItems");

            const cartCount =
                document.getElementById("cartCount");

            const cartTotal =
                document.getElementById("cartTotal");

            const checkoutBtn =
                document.getElementById("checkoutBtn");

            function renderCart() {

                cartItems.innerHTML = "";

                let total = 0;
                let totalQuantity = 0;

                if (cart.length === 0) {

                    cartItems.innerHTML =
                        '<div class="empty-cart">' +
                        '<h3>Your cart is empty</h3>' +
                        '<p>Discover your favorite coffee!</p>' +
                        '</div>';

                }

                cart.forEach(item => {

                    const product =
                        products.find(p => p.id === item.id);

                    if (!product) return;

                    const subtotal =
                        product.price * item.quantity;

                    total += subtotal;
                    totalQuantity += item.quantity;

                    const row = document.createElement("div");
                    row.className = "cart-item";

                    const info = document.createElement("div");
                    info.className = "cart-item-info";

                    const name = document.createElement("strong");
                    name.textContent = product.name;

                    const price = document.createElement("small");
                    price.textContent =
                        formatPrice(product.price) +
                        " each · " +
                        formatPrice(subtotal);

                    info.appendChild(name);
                    info.appendChild(price);

                    const controls =
                        document.createElement("div");

                    controls.className = "quantity-controls";

                    const minus = document.createElement("button");
                    minus.type = "button";
                    minus.textContent = "−";
                    minus.setAttribute("aria-label", "Decrease quantity");

                    minus.addEventListener("click", function () {
                        changeQuantity(product.id, -1);
                    });

                    const quantity =
                        document.createElement("span");

                    quantity.textContent = item.quantity;

                    const plus = document.createElement("button");
                    plus.type = "button";
                    plus.textContent = "+";
                    plus.setAttribute("aria-label", "Increase quantity");

                    plus.addEventListener("click", function () {
                        changeQuantity(product.id, 1);
                    });

                    controls.appendChild(minus);
                    controls.appendChild(quantity);
                    controls.appendChild(plus);

                    row.appendChild(info);
                    row.appendChild(controls);

                    cartItems.appendChild(row);
                });

                cartCount.textContent = totalQuantity;
                cartTotal.textContent = formatPrice(total);

                checkoutBtn.disabled = cart.length === 0;

                saveCart();
            }

            // =====================================
            // 9. CHANGE CART QUANTITY
            // =====================================

            function changeQuantity(productId, amount) {

                const item =
                    cart.find(i => i.id === productId);

                const product =
                    products.find(p => p.id === productId);

                if (!item || !product) return;

                const newQuantity = item.quantity + amount;

                if (newQuantity <= 0) {
                    cart = cart.filter(i => i.id !== productId);
                } else if (newQuantity > product.stock) {
                    alert("Sorry! Available stock is only " +
                        product.stock + ".");
                    return;
                } else {
                    item.quantity = newQuantity;
                }

                renderCart();
            }

            // =====================================
            // 10. OPEN AND CLOSE CART
            // =====================================

            document.getElementById("openCart")
                .addEventListener("click", function () {
                    renderCart();
                    cartModal.classList.add("show");
                });

            document.getElementById("closeCart")
                .addEventListener("click", function () {
                    cartModal.classList.remove("show");
                });

            cartModal.addEventListener("click", function (event) {
                if (event.target === cartModal) {
                    cartModal.classList.remove("show");
                }
            });

            // =====================================
            // 11. CHECKOUT / PURCHASE
            // =====================================

            checkoutBtn.addEventListener("click", function () {

                if (cart.length === 0) return;

                // Validate stock again before purchase.
                for (const item of cart) {

                    const product =
                        products.find(p => p.id === item.id);

                    if (!product || item.quantity > product.stock) {
                        alert("Stock changed. Please review your cart.");
                        renderProducts(
                            document.querySelector(".category-btn.active")
                                .dataset.filter
                        );
                        return;
                    }
                }

                let orderSummary = "";
                let total = 0;

                cart.forEach(item => {

                    const product =
                        products.find(p => p.id === item.id);

                    const subtotal =
                        product.price * item.quantity;

                    total += subtotal;

                    orderSummary +=
                        product.name +
                        " x " + item.quantity +
                        " = " + formatPrice(subtotal) + "\n";
                });

                const confirmed = confirm(
                    "CONFIRM YOUR PURCHASE\n\n" +
                    orderSummary +
                    "\nTotal: " + formatPrice(total) +
                    "\n\nThis is a demo transaction. Continue?"
                );

                if (!confirmed) return;

                // Reduce stock after confirmed demo purchase.
                cart.forEach(item => {

                    const product =
                        products.find(p => p.id === item.id);

                    product.stock -= item.quantity;
                });

                saveStock();

                cart = [];
                saveCart();

                renderProducts(
                    document.querySelector(".category-btn.active")
                        .dataset.filter
                );

                renderCart();

                cartModal.classList.remove("show");

                alert(
                    "Thank you for your purchase!\n" +
                    "Your demo order has been completed."
                );

            });

            // =====================================
            // 12. INITIAL DISPLAY
            // =====================================

            renderProducts();
            renderCart();

        });
    </script>

</body>
</html>
