<?php
declare(strict_types=1);
render_header('Patient Information', 'Practical guidance for visiting Islamabad Medical Clinic in Satwa, Dubai.');
page_hero(
    'Patient information',
    'Useful details, without the clutter.',
    'Start here if you are visiting the clinic, preparing for a test, or checking insurance.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Patient Information']],
    'patients'
);
?>
<section class="section">
  <div class="wrap wrap-default two-col">
    <?php foreach (patient_pages() as $slug => $page): ?>
      <a class="panel" href="<?= e(url('/patient-information/' . $slug)) ?>" style="text-decoration:none;color:inherit">
        <p class="eyebrow"><?= e($page['eyebrow']) ?></p>
        <h2 class="font-display" style="font-size:1.85rem;margin:0.75rem 0 0"><?= e($page['title']) ?></h2>
        <p class="muted"><?= e($page['summary']) ?></p>
        <p class="more">Read this guide</p>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php
cta_section();
render_footer();
