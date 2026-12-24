<?php
declare(strict_types=1);
render_header(CLINIC_NAME, 'Islamabad Medical Clinic Satwa, Dubai. Convenient, quality walk-in clinic. Open 7 days a week, weekends and evenings, most holidays.');
?>
<section class="hero">
  <div class="wrap wrap-wide hero-grid">
    <div>
      <p class="eyebrow">Quality health care</p>
      <?= wave_mark() ?>
      <h1 class="display">Convenient, Quality Walk-in Clinic in the Heart of Dubai</h1>
      <p class="lead">Open 7 days a week, weekends &amp; evening, most holidays.</p>
      <div class="btn-row" style="margin-top:2rem">
        <a class="btn btn-primary btn-lg" href="<?= e(url('/book')) ?>">Book an Appointment</a>
        <a class="btn btn-secondary btn-lg" href="<?= e(url('/services')) ?>">Explore Our Services</a>
      </div>
      <p class="caption" style="margin-top:2rem">Satwa, Dubai, United Arab Emirates</p>
    </div>
    <figure>
      <div class="hero-photo">
        <img class="hero-main" src="<?= e(url('/images/doctor-main.png')) ?>" alt="Doctor at Islamabad Medical Clinic Satwa" width="649" height="1080">
        <div class="hero-thumbs">
          <img src="<?= e(url('/images/xray.jpg')) ?>" alt="Clinician reviewing an X-ray">
          <img src="<?= e(url('/images/lab.jpg')) ?>" alt="Laboratory bench">
        </div>
      </div>
      <figcaption class="caption" style="margin-top:0.75rem">Walk-in care in Satwa, with lab and radiology services listed by the clinic.</figcaption>
    </figure>
  </div>
</section>

<section class="section section-cream border-y">
  <div class="wrap wrap-wide trust-grid">
    <div class="trust-item"><p class="caption" style="color:var(--secondary)">01</p><h2 class="h3">Walk-in clinic</h2><p>Convenient, quality walk-in care in the heart of Dubai.</p></div>
    <div class="trust-item"><p class="caption" style="color:var(--secondary)">02</p><h2 class="h3">Open 7 days</h2><p>Open weekends, evenings and most holidays.</p></div>
    <div class="trust-item"><p class="caption" style="color:var(--secondary)">03</p><h2 class="h3">Listed services</h2><p>General medicine, lab, radiology, wound care and related clinic services.</p></div>
    <div class="trust-item"><p class="caption" style="color:var(--secondary)">04</p><h2 class="h3">Satwa location</h2><p><?= e(CLINIC_ADDRESS) ?></p></div>
    <div class="trust-item"><p class="caption" style="color:var(--secondary)">05</p><h2 class="h3">Contact</h2><p><?= e(CLINIC_PHONE_DISPLAY) ?></p></div>
  </div>
</section>

<section class="section">
  <div class="wrap wrap-wide stats-grid">
    <?php foreach (clinic_stats() as $stat): ?>
      <div class="stat"><strong><?= e($stat['value']) ?></strong><span><?= e($stat['label']) ?></span></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <div class="wrap wrap-wide">
    <div class="heading-row">
      <div>
        <p class="eyebrow">Care under one roof</p>
        <h2 class="h2">Healthcare services in Dubai</h2>
        <p class="lead">Services listed by Islamabad Medical Clinic Satwa.</p>
      </div>
      <a class="btn btn-secondary" href="<?= e(url('/services')) ?>">Explore Services</a>
    </div>
    <div class="card-grid">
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
  </div>
</section>

<section class="section section-ink">
  <div class="wrap wrap-wide split">
    <div>
      <p class="eyebrow" style="color:var(--secondary-on-dark)">The clinic</p>
      <h2 class="h2">Quality health care in Satwa.</h2>
      <p>Islamabad Medical Clinic Satwa is all set with qualified, professional and competent doctors, nurses and staff, providing a high quality and very affordable treatment to patients.</p>
      <div style="margin-top:2rem"><a class="btn btn-inverse" href="<?= e(url('/about')) ?>">About the clinic</a></div>
    </div>
    <div class="photo-round"><img src="<?= e(url('/images/xray.jpg')) ?>" alt="Clinician reviewing an X-ray"></div>
  </div>
</section>

<section class="section section-cream">
  <div class="wrap wrap-wide">
    <p class="eyebrow">Our team</p>
    <h2 class="h2">Doctors</h2>
    <p class="lead">Doctor profiles are listed as Doctor One through Doctor Five until names are confirmed for publication.</p>
    <div class="doctor-grid">
      <?php foreach (clinic_doctors() as $slug => $name): ?>
        <a class="doctor-card" href="<?= e(url('/doctors/' . $slug)) ?>">
          <div class="doctor-avatar"><?= e(str_replace('Doctor ', '', $name)) ?></div>
          <h3 class="h3"><?= e($name) ?></h3>
          <p class="muted">Islamabad Medical Clinic Satwa</p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap wrap-wide">
    <p class="eyebrow">Insurance</p>
    <h2 class="h2">Partners shown on the current clinic site</h2>
    <p class="lead">Confirm your cover with the clinic before a visit.</p>
    <div class="insure-grid" style="margin-top:2rem">
      <?php foreach (clinic_insurance() as $item): ?>
        <img src="<?= e(url('/images/insurance/' . $item['file'])) ?>" alt="<?= e($item['alt']) ?>">
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
cta_section();
render_footer();
