<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
page_start('Home', 'home');
$u = current_user();
?>
<section class="hero">
  <div class="copy">
    <span class="badge">Student membership</span>
    <h1>Everyday groceries, <em>priced for students.</em></h1>
    <p>Join the Cornerstone student card and save on every trip.</p>
    <div class="actions">
      <?php if ($u): ?>
        <a class="btn" href="account">My account</a>
      <?php else: ?>
        <a class="btn" href="register">Join now</a>
        <a class="btn ghost" href="login">Log-in</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="panel"><p class="tagline">Best Deals Right <span>around the Corner!</span></p></div>
</section>
<?php page_end(); ?>
