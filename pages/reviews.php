<?php
declare(strict_types=1);
render_header('Reviews', 'Reviews for Islamabad Medical Clinic Satwa, Dubai.');
page_hero(
    'Reviews',
    'Patient reviews',
    'Verified reviews have not been supplied for publication on this website.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Reviews']],
    'reviews'
);
?>
<section class="section">
  <div class="wrap wrap-default">
    <div class="empty">
      <h2 class="h2">No reviews published yet</h2>
      <p class="muted">Review text is added only when it has been verified. No testimonials have been invented for Islamabad Medical Clinic Satwa.</p>
    </div>
  </div>
</section>
<?php
cta_section();
render_footer();
