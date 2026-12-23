<?php
declare(strict_types=1);
render_header('Doctors', 'Doctors at Islamabad Medical Clinic in Satwa, listed as Doctor One through Doctor Five.');
page_hero(
    'Doctors',
    'Doctor One through Doctor Five',
    'Named clinician profiles are not published here. Booking uses Doctor One through Doctor Five.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Doctors']],
    'doctors'
);
?>
<section class="section">
  <div class="wrap wrap-default doctor-grid">
    <?php foreach (clinic_doctors() as $slug => $name): ?>
      <a class="doctor-card" href="<?= e(url('/doctors/' . $slug)) ?>">
        <div class="doctor-avatar"><?= e(str_replace('Doctor ', '', $name)) ?></div>
        <h2 class="h3"><?= e($name) ?></h2>
        <p class="muted">Islamabad Medical Clinic, Satwa</p>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php
cta_section();
render_footer();
