<?php
declare(strict_types=1);
/** @var array $service */
$slug = basename(current_path());
render_header($service['name'], $service['name'] . ' at Islamabad Medical Clinic Satwa, Dubai.');
page_hero(
    'Service',
    $service['name'],
    $service['summary'],
    [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => $service['name']],
    ],
    $service['hero'] ?? 'services'
);
?>
<section class="section">
  <div class="wrap wrap-default split">
    <div>
      <h2 class="h2">Overview</h2>
      <p class="muted"><?= e($service['name']) ?> is listed among the services at Islamabad Medical Clinic Satwa, Office No. 305, Back Side, Al Maya Building, Satwa, Dubai. Contact the clinic to confirm current availability. This page does not add prices, outcomes or other unverified details.</p>
      <div style="margin-top:2rem"><a class="btn btn-primary" href="<?= e(url('/book?service=' . $slug)) ?>">Request an Appointment</a></div>
    </div>
    <div class="photo-round"><img src="<?= e(url($service['image'])) ?>" alt="<?= e($service['alt']) ?>"></div>
  </div>
</section>
<section class="section section-cream">
  <div class="wrap wrap-default two-col">
    <div>
      <h2 class="h2">How to enquire</h2>
      <p class="bullet">Call <?= e(CLINIC_PHONE_DISPLAY) ?></p>
      <p class="bullet">WhatsApp <?= e(CLINIC_WHATSAPP_DISPLAY) ?></p>
      <p class="bullet">Email <?= e(CLINIC_EMAIL) ?></p>
    </div>
    <div>
      <h2 class="h2">Clinic hours</h2>
      <dl class="hours">
        <?php foreach (clinic_hours() as $row): ?>
          <dt><?= e($row['days']) ?></dt>
          <?php foreach ($row['slots'] as $slot): ?><dd><?= e($slot) ?></dd><?php endforeach; ?>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>
<?php
cta_section('Request a ' . strtolower($service['name']) . ' visit');
render_footer();
