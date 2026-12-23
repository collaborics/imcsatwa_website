<?php
declare(strict_types=1);
render_header('Contact', 'Contact Islamabad Medical Clinic in Satwa, Dubai.');
page_hero(
    'Contact',
    'Find the clinic, or start a conversation.',
    'Use the appointment form if you already know you would like a visit. Use this page for general questions, directions and clinic details.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Contact']],
    'contact'
);
?>
<section class="section">
  <div class="wrap wrap-default contact-layout">
    <div>
      <div class="panel">
        <p class="eyebrow">Location</p>
        <h2 class="font-display" style="font-size:1.85rem;margin:0.75rem 0">Visit us in Satwa</h2>
        <p><?= e(CLINIC_ADDRESS) ?></p>
        <p><a class="btn btn-secondary" href="<?= e(CLINIC_MAPS) ?>">Get directions</a></p>
      </div>
      <div class="panel" style="margin-top:1.25rem">
        <p class="eyebrow">Reach us</p>
        <p><a href="tel:<?= e(CLINIC_PHONE_TEL) ?>"><?= e(CLINIC_PHONE_DISPLAY) ?></a></p>
        <p><a href="<?= e(whatsapp_href()) ?>">WhatsApp <?= e(CLINIC_WHATSAPP_DISPLAY) ?></a></p>
        <p><a href="mailto:<?= e(CLINIC_EMAIL) ?>"><?= e(CLINIC_EMAIL) ?></a></p>
      </div>
      <div class="panel" style="margin-top:1.25rem">
        <p class="eyebrow">Hours</p>
        <dl class="hours">
          <?php foreach (clinic_hours() as $row): ?>
            <dt><?= e($row['days']) ?></dt>
            <?php foreach ($row['slots'] as $slot): ?><dd><?= e($slot) ?></dd><?php endforeach; ?>
          <?php endforeach; ?>
        </dl>
      </div>
      <p style="margin-top:1.25rem"><a class="btn btn-primary" href="<?= e(url('/book')) ?>">Request an Appointment</a></p>
    </div>
    <div>
      <iframe class="map" title="Islamabad Medical Clinic Satwa location map" src="<?= e(CLINIC_MAP_EMBED) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      <div class="panel">
        <h2 class="font-display" style="font-size:1.85rem;margin:0 0 0.75rem">Send a message</h2>
        <p class="muted">Please do not include sensitive medical history.</p>
        <form class="form" method="post" action="<?= e(url('/api/send-mail.php')) ?>" data-lead-form>
          <input type="hidden" name="form" value="contact">
          <label class="hp">Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
          <label>Your name <input name="name" required></label>
          <label>Phone <input name="phone" type="tel" required></label>
          <label>Email <input name="email" type="email"></label>
          <label>Message <textarea name="message" required></textarea></label>
          <button class="btn btn-primary" type="submit">Submit</button>
          <p class="form-status" data-status></p>
        </form>
      </div>
    </div>
  </div>
</section>
<?php
render_footer();
