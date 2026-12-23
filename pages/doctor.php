<?php
declare(strict_types=1);
/** @var array $doctor */
render_header($doctor['name'], $doctor['name'] . ' at Islamabad Medical Clinic in Satwa, Dubai.');
page_hero(
    'Doctors',
    $doctor['name'],
    'This profile uses a placeholder label. A published name and biography will be added only when confirmed.',
    [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Doctors', 'href' => '/doctors'],
        ['label' => $doctor['name']],
    ],
    'doctors'
);
?>
<section class="section">
  <div class="wrap wrap-narrow">
    <div class="panel">
      <div class="doctor-avatar"><?= e(str_replace('Doctor ', '', $doctor['name'])) ?></div>
      <h2 class="h2"><?= e($doctor['name']) ?></h2>
      <p class="muted">Islamabad Medical Clinic, Satwa, Dubai.</p>
      <p><a class="btn btn-primary" href="<?= e(url('/book?doctor=' . $doctor['slug'])) ?>">Request an Appointment</a></p>
    </div>
  </div>
</section>
<?php
cta_section();
render_footer();
