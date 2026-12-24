<?php
declare(strict_types=1);
render_header('Health Packages', 'Health packages at Islamabad Medical Clinic Satwa. No unverified packages or prices are listed.');
page_hero(
    'Health packages',
    'Structured reviews, without invented prices.',
    'No health packages or prices have been confirmed for publication. Contact the clinic for current options.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Health Packages']],
    'packages'
);
?>
<section class="section">
  <div class="wrap wrap-default">
    <div class="empty">
      <h2 class="h2">Packages are not listed yet</h2>
      <p class="muted">Islamabad Medical Clinic Satwa has not supplied a verified package list for this website. Call <?= e(CLINIC_PHONE_DISPLAY) ?> or send a message if you want to ask about current reviews or tests.</p>
      <p><a class="btn btn-primary" href="<?= e(url('/contact')) ?>">Contact the clinic</a></p>
    </div>
  </div>
</section>
<?php
cta_section();
render_footer();
