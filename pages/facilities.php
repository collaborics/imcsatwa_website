<?php
declare(strict_types=1);
render_header('Facilities', 'Facilities related to services listed by Islamabad Medical Clinic in Satwa.');
page_hero(
    'Facilities',
    'Lab and radiology services',
    'The clinic lists lab services, radiology services, X-ray and ultrasound.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Facilities']],
    'facilities'
);
?>
<section class="section">
  <div class="wrap wrap-default two-col">
    <figure class="photo-round">
      <img src="<?= e(url('/images/lab.jpg')) ?>" alt="Laboratory work">
      <figcaption class="caption" style="padding:0.75rem 0">Lab services</figcaption>
    </figure>
    <figure class="photo-round">
      <img src="<?= e(url('/images/xray.jpg')) ?>" alt="Clinician reviewing an X-ray">
      <figcaption class="caption" style="padding:0.75rem 0">Radiology / X-ray</figcaption>
    </figure>
  </div>
</section>
<?php
cta_section();
render_footer();
