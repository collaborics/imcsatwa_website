<?php
declare(strict_types=1);
$selectedService = (string) ($_GET['service'] ?? '');
$selectedDoctor = (string) ($_GET['doctor'] ?? '');
$serviceNames = array_map(static fn(array $item): string => $item['name'], clinic_services());
$selectedServiceName = clinic_services()[$selectedService]['name'] ?? '';
$selectedDoctorName = clinic_doctors()[$selectedDoctor] ?? '';
render_header('Book an Appointment', 'Request an appointment at Islamabad Medical Clinic in Satwa, Dubai.');
page_hero(
    'Appointments',
    'Request a visit. We will confirm it.',
    'Tell us the department and doctor label, then your contact details. The clinic will contact you to confirm. Please do not include sensitive medical history.',
    [['label' => 'Home', 'href' => '/'], ['label' => 'Book an Appointment']],
    'book'
);
?>
<section class="section">
  <div class="wrap wrap-narrow">
    <form class="form panel" method="post" action="<?= e(url('/api/send-mail.php')) ?>" data-lead-form>
      <input type="hidden" name="form" value="appointment">
      <label class="hp">Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
      <label>Your name <input name="name" required></label>
      <label>Phone <input name="phone" type="tel" required></label>
      <label>Email <input name="email" type="email"></label>
      <label>Department
        <select name="department" required>
          <option value="" disabled <?= $selectedServiceName === '' ? 'selected' : '' ?>>Choose a Department</option>
          <?php foreach (clinic_services() as $item): ?>
            <option <?= $selectedServiceName === $item['name'] ? 'selected' : '' ?>><?= e($item['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Doctor
        <select name="doctor" required>
          <option value="" disabled <?= $selectedDoctorName === '' ? 'selected' : '' ?>>Choose a Doctor</option>
          <?php foreach (clinic_doctors() as $name): ?>
            <option <?= $selectedDoctorName === $name ? 'selected' : '' ?>><?= e($name) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Preferred date <input name="date" type="date"></label>
      <label>Message <textarea name="message" placeholder="Optional. Do not include medical history."></textarea></label>
      <button class="btn btn-primary" type="submit">Make an Appointment</button>
      <p class="form-status" data-status></p>
    </form>
  </div>
</section>
<?php
render_footer();
