<?php
declare(strict_types=1);
render_header('Privacy Policy', 'How the Islamabad Medical Clinic Satwa website handles personal information.');
page_hero('Legal', 'Privacy Policy', 'A conservative statement of how this website handles the limited personal information it collects.', [['label' => 'Home', 'href' => '/'], ['label' => 'Privacy Policy']], 'legal');
?>
<section class="section">
  <div class="wrap wrap-narrow">
    <p class="muted">Islamabad Medical Clinic Satwa LLC (Br.) operates this website from Dubai, United Arab Emirates. This policy explains what the website collects.</p>
    <h2 class="h3">Information we collect</h2>
    <p class="muted">Appointment and contact forms collect name, phone, email, preferred visit details and any optional message you type. Please do not send diagnoses, test results or other sensitive medical history through the website.</p>
    <h2 class="h3">How it is used</h2>
    <p class="muted">Form submissions are used only to respond to your request. If email delivery is unavailable, the form opens WhatsApp with the same details so you can send them to the clinic.</p>
    <h2 class="h3">Contact</h2>
    <p class="muted">Privacy questions can be sent to <?= e(CLINIC_EMAIL) ?>.</p>
  </div>
</section>
<?php render_footer(); ?>
