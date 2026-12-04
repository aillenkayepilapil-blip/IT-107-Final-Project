<?php
declare(strict_types=1);

// Public home content. index.php shows it as the page; modal_start() in layout.php shows it dimmed behind the pop-ups.
function home_view(?array $u): void
{
    $cats = [
        ['🥩', 'Meat'], ['🥛', 'Dairy & Eggs'], ['🍎', 'Fruits & Vegetables'],
        ['🥖', 'Bakery'], ['🥤', 'Beverages'], ['🍿', 'Snacks'],
        ['🫙', 'Pantry'], ['❄️', 'Frozen Foods'], ['🍲', 'Kitchenware'],
    ];
    ?>
<div class="cs-home">
  <section class="cs-hero" aria-labelledby="hero-title">
    <div class="cs-hero__copy">
      <span class="cs-kicker"><span aria-hidden="true">🎓</span> Student Membership</span>
      <h1 id="hero-title">Everyday groceries, <em>priced for students.</em></h1>
      <p class="cs-hero__intro">Join the Cornerstone student card<br>and save on every trip.</p>
      <div class="cs-actions">
        <?php if ($u): ?>
          <a class="cs-btn cs-btn--join" href="account">My account <span aria-hidden="true">›</span></a>
        <?php else: ?>
          <a class="cs-btn cs-btn--join" href="register">Join now <span aria-hidden="true">›</span></a>
        <?php endif; ?>
        <a class="cs-btn cs-btn--ghost" href="#membership-benefits">See membership benefits <span aria-hidden="true">›</span></a>
      </div>
    </div>
    <div class="cs-hero__art"><img src="images/hero-students.jpg" alt="Three students carrying grocery bags"></div>
  </section>

  <nav class="cs-cats" id="membership-benefits" aria-label="Grocery categories">
    <?php foreach ($cats as [$icon, $name]): ?>
      <div class="cs-cat"><span class="cs-cat__icon" aria-hidden="true"><?= $icon ?></span><span><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></span></div>
    <?php endforeach; ?>
  </nav>
</div>
<?php
}

function home_footer(): void
{
    ?>
<footer class="cs-footer">
  <div class="cs-footer__main">
    <a class="cs-footer__brand" href="index">
      <img src="images/logo.webp" alt="Cornerstone">
      <span><strong>Cornerstone</strong><em>Learn. Shop. Save.</em></span>
    </a>
    <div class="cs-footer__col">
      <strong>Quick Links</strong>
      <a href="index">Home</a><a href="register">Register</a><a href="login">Log-in</a>
    </div>
    <div class="cs-footer__col">
      <strong>Contact Us</strong>
      <span>☎ +63 912 345 6789</span><span>✉ student@cornerstone.edu.ph</span>
    </div>
    <div class="cs-footer__col">
      <strong>Follow Us</strong>
      <span>● &nbsp; ◎ &nbsp; ▶ &nbsp; 𝕏</span>
    </div>
  </div>
  <div class="cs-footer__bottom">
    <span>© 2026 Cornerstone. All rights reserved.</span>
    <nav><a href="privacy">Privacy Policy</a><a href="#">Terms of Service</a><a href="privacy">Help</a></nav>
  </div>
</footer>
<?php
}
