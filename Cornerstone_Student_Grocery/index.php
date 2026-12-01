<?php

require __DIR__ . '/php/inc/layout.php';

page_start('Home', 'home');
$u = current_user();
?>

<section class="home-page">

    <!-- STUDENT MEMBERSHIP HERO -->
    <section class="membership-hero" aria-labelledby="membership-title">

        <div class="hero-copy">

            <span class="membership-kicker">
                <span aria-hidden="true">✦</span>
                Student Membership
            </span>

            <h1 id="membership-title">
                Everyday groceries,
                <em>priced for students.</em>
            </h1>

            <p class="hero-intro">
                Join the Cornerstone student card and save on every trip.
            </p>

            <div class="hero-actions">

                <?php if ($u): ?>
                    <a class="btn hero-join" href="account">
                        My account <span aria-hidden="true">›</span>
                    </a>
                <?php else: ?>
                    <a class="btn hero-join" href="register">
                        Join now <span aria-hidden="true">›</span>
                    </a>
                <?php endif; ?>

                <a class="btn hero-benefits" href="#membership-benefits">
                    See Membership Benefits
                    <span aria-hidden="true">›</span>
                </a>

            </div>

            <div class="benefits-inline" id="membership-benefits">

                <div>
                    <span class="benefit-symbol">％</span>
                    <span>
                        <b>Student-friendly prices</b>
                        <small>More value on everyday buys</small>
                    </span>
                </div>

                <div>
                    <span class="benefit-symbol">＋</span>
                    <span>
                        <b>Everyday essentials</b>
                        <small>Groceries for daily needs</small>
                    </span>
                </div>

                <div>
                    <span class="benefit-symbol">✓</span>
                    <span>
                        <b>Easy membership</b>
                        <small>Simple student sign-up</small>
                    </span>
                </div>

            </div>

        </div>

        <!-- STUDENTS REPLACE THE GROCERY PRODUCTS -->
        <div class="hero-art">
            <img
                src="images/3 college students.jpg"
                alt="Three college students shopping together"
                class="hero-foreground"
            >
        </div>

    </section>

    <!-- GROCERY CATEGORIES -->
    <nav class="category-strip" aria-label="Shop grocery categories">

        <div class="category-item">
            <span class="category-icon meat" aria-hidden="true">◆</span>
            <span>Meat</span>
        </div>

        <div class="category-item">
            <span class="category-icon dairy" aria-hidden="true">▣</span>
            <span>Dairy &amp; Eggs</span>
        </div>

        <div class="category-item">
            <span class="category-icon produce" aria-hidden="true">✿</span>
            <span>Fruits &amp; Vegetables</span>
        </div>

        <div class="category-item">
            <span class="category-icon bakery" aria-hidden="true">◒</span>
            <span>Bakery</span>
        </div>

        <div class="category-item">
            <span class="category-icon beverage" aria-hidden="true">♜</span>
            <span>Beverages</span>
        </div>

        <div class="category-item">
            <span class="category-icon snacks" aria-hidden="true">▤</span>
            <span>Snacks</span>
        </div>

        <div class="category-item">
            <span class="category-icon pantry" aria-hidden="true">▥</span>
            <span>Pantry</span>
        </div>

        <div class="category-item">
            <span class="category-icon frozen" aria-hidden="true">❄</span>
            <span>Frozen Foods</span>
        </div>

        <div class="category-item">
            <span class="category-icon kitchen" aria-hidden="true">♨</span>
            <span>Kitchenware</span>
        </div>

    </nav>

</section>

<?php page_end(); ?>
