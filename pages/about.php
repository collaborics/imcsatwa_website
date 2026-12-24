<?php
declare(strict_types=1);
render_header('About', 'About Islamabad Medical Clinic Satwa, a walk-in clinic in Satwa, Dubai.');
page_hero(
    'About the clinic',
    'Convenient, quality walk-in care in Satwa.',
    'Islamabad Medical Clinic Satwa is a walk-in clinic in the heart of Dubai, open 7 days a week, weekends and evenings, most holidays.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'About']],
    'about'
);
?>
<section class="section">
  <div class="wrap wrap-default split">
    <div class="photo-round"><img src="<?= e(url('/images/lab.jpg')) ?>" alt="Laboratory work at a medical clinic"></div>
    <div>
      <p class="eyebrow">Story</p>
      <h2 class="h2">Locate nearby medical clinics and services.</h2>
      <p class="muted">Islamabad Medical Clinic Satwa is all set with Qualified, Professional and Competent Doctor and Nurses and Staff Providing a high quality and very affordable treatment to our Patients.</p>
      <p class="muted">Islamabad Medical Clinic Satwa has a team of highly competent and professional doctors and staff, providing affordable and cost-effective medical treatment in a caring and patient-focused environment.</p>
    </div>
  </div>
</section>
<section class="section section-cream">
  <div class="wrap wrap-default two-col">
    <div class="panel">
      <p class="eyebrow">Location</p>
      <p class="font-display" style="font-size:1.75rem;letter-spacing:-0.03em;margin:1rem 0 0"><?= e(CLINIC_ADDRESS) ?></p>
    </div>
    <div class="panel">
      <p class="eyebrow">Hours</p>
      <dl class="hours">
        <?php foreach (clinic_hours() as $row): ?>
          <dt><?= e($row['days']) ?></dt>
          <?php foreach ($row['slots'] as $slot): ?><dd><?= e($slot) ?></dd><?php endforeach; ?>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>
<section class="section">
  <div class="wrap wrap-default">
    <p class="eyebrow">Services</p>
    <h2 class="h2">Services listed by the clinic</h2>
    <div class="values-grid" style="margin-top:2rem">
      <?php foreach (clinic_services() as $item): ?>
        <div class="value-item"><h3 class="h3"><?= e($item['name']) ?></h3></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section section-cream">
  <div class="wrap wrap-default split">
    <div>
      <p class="eyebrow">Facilities</p>
      <h2 class="h2">Lab and radiology services</h2>
      <p class="muted">The clinic lists lab services, radiology services, X-ray and ultrasound. Photographs here are the clinic-site images used for those services.</p>
    </div>
    <div class="photo-round"><img src="<?= e(url('/images/xray.jpg')) ?>" alt="Clinician reviewing an X-ray"></div>
  </div>
</section>
<?php
cta_section();
render_footer();
