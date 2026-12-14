
document.addEventListener("DOMContentLoaded", function () {

    // =================================
    // 1. DARK MODE / LIGHT MODE
    // =================================

    const themeToggle = document.querySelector("[data-theme-toggle]");
    const body = document.body;

    const savedTheme = localStorage.getItem("coffeeShopTheme");

    if (savedTheme === "dark" || savedTheme === "light") {
        body.setAttribute("data-theme", savedTheme);
    } else {
        body.setAttribute("data-theme", "light");
    }

    function updateThemeIcon() {
        if (!themeToggle) return;

        const currentTheme = body.getAttribute("data-theme");

        themeToggle.textContent =
            currentTheme === "dark" ? "☀" : "☾";
    }

    updateThemeIcon();

    if (themeToggle) {
        themeToggle.addEventListener("click", function () {

            const currentTheme = body.getAttribute("data-theme");

            const newTheme =
                currentTheme === "dark" ? "light" : "dark";

            body.setAttribute("data-theme", newTheme);

            localStorage.setItem("coffeeShopTheme", newTheme);

            updateThemeIcon();
        });
    }


    // =================================
    // 2. MOBILE NAVIGATION
    // =================================

    const menuToggle = document.querySelector("[data-menu-toggle]");
    const mainNav = document.querySelector("[data-main-nav]");

    if (menuToggle && mainNav) {

        menuToggle.addEventListener("click", function () {

            mainNav.classList.toggle("is-open");

            const isOpen = mainNav.classList.contains("is-open");

            menuToggle.textContent = isOpen ? "✕" : "☰";

            menuToggle.setAttribute("aria-expanded", isOpen);
        });

        const navLinks = mainNav.querySelectorAll("a");

        navLinks.forEach(function (link) {

            link.addEventListener("click", function () {

                mainNav.classList.remove("is-open");

                menuToggle.textContent = "☰";

                menuToggle.setAttribute("aria-expanded", "false");
            });
        });
    }


    // =================================
    // 3. ACTIVE NAVIGATION
    // =================================

    const currentPage =
        window.location.pathname.split("/").pop() || "index.html";

    const allNavLinks = document.querySelectorAll(".main-nav a");

    allNavLinks.forEach(function (link) {

        const linkPage = link.getAttribute("href");

        if (linkPage === currentPage) {
            link.classList.add("active");
        } else {
            link.classList.remove("active");
        }
    });


    // =================================
    // 4. PRODUCT CAROUSEL
    // =================================

    const carouselTrack = document.querySelector(".carousel-track");
    const prevButton = document.querySelector("[data-carousel-prev]");
    const nextButton = document.querySelector("[data-carousel-next]");

    if (carouselTrack && prevButton && nextButton) {

        const scrollAmount = function () {
            return carouselTrack.clientWidth * 0.8;
        };

        nextButton.addEventListener("click", function () {

            carouselTrack.scrollBy({
                left: scrollAmount(),
                behavior: "smooth"
            });
        });

        prevButton.addEventListener("click", function () {

            carouselTrack.scrollBy({
                left: -scrollAmount(),
                behavior: "smooth"
            });
        });
    }


    // =================================
    // 5. BACK TO TOP
    // =================================

    const backToTop = document.querySelector("[data-back-to-top]");

    if (backToTop) {

        window.addEventListener("scroll", function () {

            if (window.scrollY > 400) {
                backToTop.classList.add("show");
            } else {
                backToTop.classList.remove("show");
            }
        });

        backToTop.addEventListener("click", function () {

            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    }


    // =================================
    // 6. SMOOTH SCROLL
    // =================================

    document.querySelectorAll('a[href^="#"]').forEach(function (link) {

        link.addEventListener("click", function (event) {

            const targetId = link.getAttribute("href");

            if (targetId === "#") return;

            const targetElement = document.querySelector(targetId);

            if (targetElement) {

                event.preventDefault();

                targetElement.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            }
        });
    });


    // =================================
    // 7. FOOTER YEAR
    // =================================

    const footerYear = document.querySelector("[data-footer-year]");

    if (footerYear) {
        footerYear.textContent = new Date().getFullYear();
    }


    // =================================
    // 8. AI COFFEE ASSISTANT
    // =================================

    const AI_API_URL =
        "https://my-coffeeshop-ai.jenifer-g21.workers.dev";

    // Add AI chat styling
    const aiStyle = document.createElement("style");

    aiStyle.textContent = `
        .coffee-ai-button {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 62px;
            height: 62px;
            border: none;
            border-radius: 50%;
            background: #6f4e37;
            color: white;
            font-size: 27px;
            cursor: pointer;
            z-index: 9998;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .coffee-ai-button:hover {
            transform: translateY(-4px);
            background: #543824;
        }

        .coffee-ai-panel {
            position: fixed;
            right: 25px;
            bottom: 100px;
            width: 350px;
            max-width: calc(100vw - 30px);
            height: 470px;
            max-height: calc(100vh - 130px);
            background: #fff;
            color: #30251f;
            border-radius: 18px;
            box-shadow: 0 8px 35px rgba(0,0,0,0.2);
            z-index: 9999;
            display: none;
            flex-direction: column;
            overflow: hidden;
            font-family: Arial, sans-serif;
            border: 1px solid #eadfd5;
        }

        .coffee-ai-panel.open {
            display: flex;
        }

        .coffee-ai-header {
            background: #6f4e37;
            color: white;
            padding: 17px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .coffee-ai-header h3 {
            margin: 0;
            font-size: 17px;
        }

        .coffee-ai-header p {
            margin: 5px 0 0;
            font-size: 12px;
            opacity: 0.85;
        }

        .coffee-ai-close {
            background: transparent;
            color: white;
            border: none;
            font-size: 23px;
            cursor: pointer;
        }

        .coffee-ai-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #faf7f3;
        }

        .coffee-ai-message {
            padding: 11px 13px;
            border-radius: 13px;
            max-width: 85%;
            font-size: 13px;
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .coffee-ai-message.bot {
            background: #eee3d8;
            align-self: flex-start;
        }

        .coffee-ai-message.user {
            background: #6f4e37;
            color: white;
            align-self: flex-end;
        }

        .coffee-ai-input-area {
            padding: 12px;
            display: flex;
            gap: 8px;
            border-top: 1px solid #eee;
            background: white;
        }

        .coffee-ai-input {
            flex: 1;
            min-width: 0;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
            font-size: 13px;
        }

        .coffee-ai-send {
            border: none;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            background: #6f4e37;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .coffee-ai-send:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        @media (max-width: 480px) {
            .coffee-ai-button {
                right: 16px;
                bottom: 16px;
            }

            .coffee-ai-panel {
                right: 15px;
                bottom: 90px;
                width: calc(100vw - 30px);
            }
        }
    `;

    document.head.appendChild(aiStyle);


    // Create chat button
    const aiButton = document.createElement("button");

    aiButton.className = "coffee-ai-button";
    aiButton.type = "button";
    aiButton.textContent = "☕";
    aiButton.setAttribute("aria-label", "Open AI Coffee Assistant");

    document.body.appendChild(aiButton);


    // Create chat panel
    const aiPanel = document.createElement("section");

    aiPanel.className = "coffee-ai-panel";

    aiPanel.innerHTML = `
        <div class="coffee-ai-header">
            <div>
                <h3>☕ Coffee Assistant</h3>
                <p>Ask anything about coffee!</p>
            </div>

            <button
                class="coffee-ai-close"
                type="button"
                aria-label="Close chat">
                ×
            </button>
        </div>

        <div class="coffee-ai-messages">
            <div class="coffee-ai-message bot">
                Hello! Welcome to My Coffee Shop.

                I'm your AI Coffee Assistant.
                What kind of coffee are you looking for today?
            </div>
        </div>

        <div class="coffee-ai-input-area">
            <input
                class="coffee-ai-input"
                type="text"
                placeholder="Ask about coffee..."
                maxlength="2000"
                aria-label="Your message">

            <button
                class="coffee-ai-send"
                type="button"
                aria-label="Send message">
                ➤
            </button>
        </div>
    `;

    document.body.appendChild(aiPanel);


    // Chat elements
    const aiClose = aiPanel.querySelector(".coffee-ai-close");
    const aiMessages = aiPanel.querySelector(".coffee-ai-messages");
    const aiInput = aiPanel.querySelector(".coffee-ai-input");
    const aiSend = aiPanel.querySelector(".coffee-ai-send");


    // Open chat
    aiButton.addEventListener("click", function () {

        aiPanel.classList.toggle("open");

        if (aiPanel.classList.contains("open")) {
            aiInput.focus();
        }
    });


    // Close chat
    aiClose.addEventListener("click", function () {
        aiPanel.classList.remove("open");
    });


    // Add chat message
    function addAIMessage(message, sender) {

        const messageElement = document.createElement("div");

        messageElement.className =
            "coffee-ai-message " + sender;

        messageElement.textContent = message;

        aiMessages.appendChild(messageElement);

        aiMessages.scrollTop = aiMessages.scrollHeight;

        return messageElement;
    }


    // Send message to Gemini through Cloudflare
    async function sendAIMessage() {

        const message = aiInput.value.trim();

        if (!message || aiSend.disabled) return;

        addAIMessage(message, "user");

        aiInput.value = "";

        aiSend.disabled = true;

        const loadingMessage =
            addAIMessage("Thinking...", "bot");

        try {

            const response = await fetch(AI_API_URL, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    message: message
                })
            });

            const result = await response.json();

            loadingMessage.remove();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || "AI service is unavailable."
                );
            }

            addAIMessage(result.reply, "bot");

        } catch (error) {

            loadingMessage.remove();

            console.error("Coffee AI Error:", error);

            addAIMessage(
                "Sorry! I couldn't connect to the AI assistant. Please try again later.",
                "bot"
            );

        } finally {

            aiSend.disabled = false;

            aiInput.focus();
        }
    }


    // Send button
    aiSend.addEventListener("click", sendAIMessage);


    // Enter key
    aiInput.addEventListener("keydown", function (event) {

        if (event.key === "Enter") {
            event.preventDefault();
            sendAIMessage();
        }
    });


    // =================================
    // 9. CONSOLE MESSAGE
    // =================================

    console.log("Welcome to My Coffee Shop!");
    console.log("AI Coffee Assistant initialized!");

});
