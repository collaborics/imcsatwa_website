<?php
declare(strict_types=1);
render_header('Services', 'Services listed by Islamabad Medical Clinic Satwa, Dubai.');
page_hero(
    'Services',
    'Healthcare services, clearly organised.',
    'These are the services listed for Islamabad Medical Clinic Satwa. Confirm current availability with the clinic.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Services']],
    'services'
);
?>
<section class="section">
  <div class="wrap wrap-default card-grid">
    <?php foreach (clinic_services() as $slug => $item): ?>
      <a class="service-card" href="<?= e(url('/services/' . $slug)) ?>">
        <div class="bar"></div>
        <img src="<?= e(url($item['image'])) ?>" alt="<?= e($item['alt']) ?>">
        <div class="body">
          <h3><?= e($item['name']) ?></h3>
          <p><?= e($item['summary']) ?></p>
          <span class="more">View service</span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php
cta_section('Not sure where to start?', 'Request a general medicine visit and the clinic can advise the next step.');
render_footer();
