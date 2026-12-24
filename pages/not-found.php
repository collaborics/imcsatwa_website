<?php
declare(strict_types=1);
render_header('Page not found', 'The requested page could not be found.');
?>
<section class="not-found">
  <div class="wrap wrap-narrow">
    <p class="eyebrow">404</p>
    <h1 class="h1">We couldn’t find that page.</h1>
    <p class="lead">The page may have moved, or the link may be incomplete. You can return home, explore services, or request an appointment.</p>
    <div class="btn-row" style="justify-content:center;margin-top:2rem">
      <a class="btn btn-primary" href="<?= e(url('/')) ?>">Return Home</a>
      <a class="btn btn-secondary" href="<?= e(url('/services')) ?>">Explore Services</a>
      <a class="btn btn-secondary" href="<?= e(url('/book')) ?>">Book Appointment</a>
    </div>
  </div>
</section>
<?php render_footer(); ?>
