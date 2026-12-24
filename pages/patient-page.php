<?php
declare(strict_types=1);
/** @var array $patient */
$slug = basename(current_path());
render_header($patient['title'], $patient['summary']);
page_hero(
    $patient['eyebrow'],
    $patient['title'],
    $patient['summary'],
    [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Patient Information', 'href' => '/patient-information'],
        ['label' => $patient['title']],
    ],
    'patients'
);
?>
<section class="section">
  <div class="wrap wrap-narrow">
    <?php foreach ($patient['sections'] as $section): ?>
      <article style="margin-bottom:2.5rem">
        <h2 class="h2"><?= e($section['heading']) ?></h2>
        <p class="muted"><?= e($section['body']) ?></p>
        <?php if (!empty($section['items'])): ?>
          <ul class="list">
            <?php foreach ($section['items'] as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>

    <?php if ($slug === 'insurance'): ?>
      <div class="insure-grid">
        <?php foreach (clinic_insurance() as $item): ?>
          <img src="<?= e(url('/images/insurance/' . $item['file'])) ?>" alt="<?= e($item['alt']) ?>">
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($slug === 'faqs'): ?>
      <div class="faq">
        <?php foreach (clinic_faqs() as $item): ?>
          <details>
            <summary><?= e($item['q']) ?></summary>
            <p class="muted"><?= e($item['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php
cta_section();
render_footer();
