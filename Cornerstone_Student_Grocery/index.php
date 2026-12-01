
<?php
require __DIR__ . '/php/inc/layout.php';

page_start('Home', 'home');
$u = current_user();
?>

<section class="home-page">

    <!-- MEMBERSHIP HERO -->
    <section class="membership-hero">

        <div class="hero-copy">

            <span class="membership-kicker">
                🎓 Student Membership
            </span>

            <h1>
                Everyday groceries,
                <em>priced for students.</em>
            </h1>

            <p class="hero-intro">
                Join the Cornerstone student card<br>
                and save on every trip.
            </p>

            <div class="hero-actions">

                <?php if ($u): ?>
                    <a class="btn hero-join" href="account">
                        My account ›
                    </a>
                <?php else: ?>
                    <a class="btn hero-join" href="register">
                        JOIN NOW ›
                    </a>
                <?php endif; ?>

                <a class="btn hero-benefits"
                   href="#membership-benefits">
                    SEE MEMBERSHIP BENEFITS ›
                </a>

            </div>

            <span id="membership-benefits"
                  class="benefits-anchor"></span>

        </div>

        <!-- STUDENTS AND GROCERIES IMAGE -->
        <div class="hero-art">
            <img
                src="images/cornerstone-students-grocery-hero.jpg"
                alt="Three students carrying grocery bags"
                class="hero-foreground"
            >
        </div>

    </section>

    <!-- GROCERY CATEGORIES -->
    <nav class="category-strip">

        <div class="category-item">
            <span class="category-icon">🥩</span>
            <span>Meat</span>
        </div>

        <div class="category-item">
            <span class="category-icon">🥛</span>
            <span>Dairy &amp; Eggs</span>
        </div>

        <div class="category-item">
            <span class="category-icon">🍎</span>
            <span>Fruits &amp; Vegetables</span>
        </div>

        <div class="category-item">
            <span class="category-icon">🥖</span>
            <span>Bakery</span>
        </div>

        <div class="category-item">
            <span class="category-icon">🥤</span>
            <span>Beverages</span>
        </div>

        <div class="category-item">
            <span class="category-icon">🍿</span>
            <span>Snacks</span>
        </div>

        <div class="category-item">
            <span class="category-icon">🫙</span>
            <span>Pantry</span>
        </div>

        <div class="category-item">
            <span class="category-icon">❄️</span>
            <span>Frozen Foods</span>
        </div>

        <div class="category-item">
            <span class="category-icon">🍲</span>
            <span>Kitchenware</span>
        </div>

    </nav>

</section>

<!-- HOMEPAGE FOOTER -->
<footer class="home-footer">

    <div class="home-footer-main">

        <a class="footer-brand" href="index">
            <img src="images/logo.webp"
                 alt="Cornerstone"
                 class="footer-logo">

            <span>
                <strong>Cornerstone</strong>
                <em>Learn. Shop. Save.</em>
            </span>
        </a>

        <div class="footer-links">
            <strong>Quick Links</strong>
            <a href="index">Home</a>
            <a href="register">Register</a>
            <a href="login">Log-in</a>
        </div>

        <div class="footer-contact">
            <strong>Contact Us</strong>
            <span>☎ +63 912 345 6789</span>
            <span>✉ student@cornerstone.edu.ph</span>
        </div>

        <div class="footer-social">
            <strong>Follow Us</strong>
            <div>● &nbsp; ◎ &nbsp; ▶ &nbsp; 𝕏</div>
        </div>

    </div>

    <div class="home-footer-bottom">
        <span>© 2025 Cornerstone. All rights reserved.</span>

        <nav>
            <a href="privacy">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="privacy">Help</a>
        </nav>
    </div>

</footer>

<?php page_end([], false); ?>