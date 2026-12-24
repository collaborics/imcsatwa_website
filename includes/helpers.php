<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_base(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $dir = str_replace('\\', '/', dirname($script));
    if ($dir === '/' || $dir === '.' || $dir === '\\' || $dir === '') {
        return '';
    }
    return rtrim($dir, '/');
}

function relative_prefix(): string
{
    $path = current_path();
    if ($path === '/') {
        return '';
    }
    $depth = substr_count(trim($path, '/'), '/');
    return str_repeat('../', $depth);
}

function url(string $path = '/'): string
{
    $query = '';
    $queryAt = strpos($path, '?');
    if ($queryAt !== false) {
        $query = substr($path, $queryAt);
        $path = substr($path, 0, $queryAt);
    }

    $prefix = relative_prefix();
    if ($path === '' || $path === '/') {
        return ($prefix === '' ? './' : $prefix) . ($query !== '' ? $query : '');
    }

    return $prefix . ltrim($path, '/') . $query;
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = site_base();
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base)) ?: '/';
    }
    $path = '/' . trim($path, '/');
    return $path === '/' ? '/' : rtrim($path, '/');
}

function is_active(string $href): bool
{
    $path = current_path();
    if ($href === '/') {
        return $path === '/';
    }
    return $path === $href || str_starts_with($path, $href . '/');
}

function whatsapp_href(string $text = ''): string
{
    $url = 'https://wa.me/' . CLINIC_WHATSAPP;
    if ($text !== '') {
        $url .= '?text=' . rawurlencode($text);
    }
    return $url;
}

function wave_mark(): string
{
    return '<svg class="wave" viewBox="0 0 52 18" fill="none" aria-hidden="true"><path d="M2 5c5-3.5 9 3.5 14 0s9 3.5 14 0 9 3.5 14 0 6 2 6 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M2 9c5-3.5 9 3.5 14 0s9 3.5 14 0 9 3.5 14 0 6 2 6 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M2 13c5-3.5 9 3.5 14 0s9 3.5 14 0 9 3.5 14 0 6 2 6 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>';
}

function hero_graphic(string $art): array
{
    $graphics = [
        'clinic' => ['src' => '/images/heroes/clinic.svg', 'alt' => 'Clinic graphic'],
        'about' => ['src' => '/images/heroes/clinic.svg', 'alt' => 'Clinic graphic'],
        'services' => ['src' => '/images/heroes/services.svg', 'alt' => 'Services graphic'],
        'doctors' => ['src' => '/images/heroes/doctors.svg', 'alt' => 'Doctors graphic'],
        'packages' => ['src' => '/images/heroes/packages.svg', 'alt' => 'Health packages graphic'],
        'patients' => ['src' => '/images/heroes/patients.svg', 'alt' => 'Patient information graphic'],
        'reviews' => ['src' => '/images/heroes/reviews.svg', 'alt' => 'Reviews graphic'],
        'contact' => ['src' => '/images/heroes/contact.svg', 'alt' => 'Contact graphic'],
        'book' => ['src' => '/images/heroes/book.svg', 'alt' => 'Appointment graphic'],
        'facilities' => ['src' => '/images/heroes/facilities.svg', 'alt' => 'Facilities graphic'],
        'legal' => ['src' => '/images/heroes/legal.svg', 'alt' => 'Website policy graphic'],
        'gp' => ['src' => '/images/heroes/gp.svg', 'alt' => 'General practitioner graphic'],
        'gyn' => ['src' => '/images/heroes/gyn.svg', 'alt' => 'Gynecologist graphic'],
        'dental' => ['src' => '/images/heroes/dental.svg', 'alt' => 'Dental graphic'],
        'radiology' => ['src' => '/images/heroes/radiology.svg', 'alt' => 'Radiology graphic'],
        'lab' => ['src' => '/images/lab.jpg', 'alt' => 'Laboratory work'],
        'xray' => ['src' => '/images/xray.jpg', 'alt' => 'Clinician reviewing an X-ray'],
        'procedure' => ['src' => '/images/heroes/procedure.svg', 'alt' => 'Clinic procedure graphic'],
    ];
    return $graphics[$art] ?? $graphics['clinic'];
}

function page_hero(string $eyebrow, string $title, string $description, array $crumbs, string $art = 'clinic'): void
{
    echo '<section class="page-hero"><div class="wrap wrap-default hero-grid">';
    echo '<div>';
    echo '<nav class="crumbs" aria-label="Breadcrumb">';
    foreach ($crumbs as $i => $crumb) {
        if ($i > 0) {
            echo '<span>/</span>';
        }
        if (!empty($crumb['href'])) {
            echo '<a href="' . e(url($crumb['href'])) . '">' . e($crumb['label']) . '</a>';
        } else {
            echo '<span>' . e($crumb['label']) . '</span>';
        }
    }
    echo '</nav>';
    if ($eyebrow !== '') {
        echo '<p class="eyebrow">' . e($eyebrow) . '</p>';
    }
    echo wave_mark();
    echo '<h1 class="h1">' . e($title) . '</h1>';
    if ($description !== '') {
        echo '<p class="lead">' . e($description) . '</p>';
    }
    echo '</div>';
    $hero = hero_graphic($art);
    echo '<div class="hero-art hero-art-' . e($art) . '">';
    echo '<img src="' . e(url($hero['src'])) . '" alt="' . e($hero['alt']) . '">';
    echo '</div>';
    echo '</div></section>';
}

function cta_section(string $title = 'When you are ready, we are here.', string $body = 'Request a visit and the clinic will confirm a time. Please do not include sensitive medical history in website forms.'): void
{
    echo '<section class="cta"><div class="wrap wrap-default cta-row">';
    echo '<div><h2 class="h2">' . e($title) . '</h2><p>' . e($body) . '</p></div>';
    echo '<div class="btn-row">';
    echo '<a class="btn btn-inverse" href="' . e(url('/book')) . '">Request an Appointment</a>';
    echo '<a class="btn btn-ghost-light" href="' . e(url('/contact')) . '">Contact the clinic</a>';
    echo '</div></div></section>';
}

function render_header(string $title, string $description): void
{
    $fullTitle = $title === CLINIC_NAME ? $title . ' | Dubai' : $title . ' | ' . CLINIC_NAME;
    $cssFile = dirname(__DIR__) . '/css/theme.css';
    $cssVersion = is_file($cssFile) ? (string) filemtime($cssFile) : '1';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= e($description) ?>">
  <meta name="theme-color" content="#2A6794">
  <title><?= e($fullTitle) ?></title>
  <link rel="icon" href="<?= e(url('/favicon/favicon.ico')) ?>">
  <link rel="apple-touch-icon" href="<?= e(url('/favicon/apple-touch-icon.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('/css/theme.css?v=' . $cssVersion)) ?>">
</head>
<body data-asset-prefix="<?= e(relative_prefix()) ?>">
  <a class="skip" href="#main">Skip to content</a>
  <header class="site-header" data-header>
    <div class="wrap wrap-wide header-row">
      <a class="logo" href="<?= e(url('/')) ?>" aria-label="<?= e(CLINIC_NAME) ?> home">
        <img src="<?= e(url('/images/logo.svg')) ?>" alt="" width="42" height="42">
        <span>Islamabad Medical Clinic <em>Satwa</em></span>
      </a>
      <nav class="nav-desktop" aria-label="Primary">
        <?php foreach (primary_nav() as $item): ?>
          <a class="<?= is_active($item['href']) ? 'is-active' : '' ?>" href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="header-actions">
        <a class="icon-btn hide-sm" href="tel:<?= e(CLINIC_PHONE_TEL) ?>" aria-label="Call the clinic"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.5-1.1a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.6A2 2 0 0 1 22 16.9z"/></svg></a>
        <a class="icon-btn hide-sm" href="<?= e(CLINIC_MAPS) ?>" aria-label="Find the clinic in Satwa"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></a>
        <a class="btn btn-primary btn-sm hide-xs" href="<?= e(url('/book')) ?>">Book an Appointment</a>
        <button class="icon-btn nav-toggle" type="button" data-open-menu aria-label="Open menu"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
      </div>
    </div>
  </header>
  <dialog class="menu-dialog" data-menu>
    <div class="menu-panel">
      <div class="menu-top">
        <a class="logo" href="<?= e(url('/')) ?>"><img src="<?= e(url('/images/logo.svg')) ?>" alt="" width="42" height="42"><span>Islamabad Medical Clinic <em>Satwa</em></span></a>
        <button class="icon-btn" type="button" data-close-menu aria-label="Close menu"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
      </div>
      <nav class="nav-mobile" aria-label="Mobile">
        <a href="<?= e(url('/')) ?>">Home</a>
        <?php foreach (primary_nav() as $item): ?>
          <a href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="menu-bottom">
        <a class="btn btn-primary" href="<?= e(url('/book')) ?>">Book an Appointment</a>
        <div class="btn-row">
          <a class="btn btn-secondary" href="tel:<?= e(CLINIC_PHONE_TEL) ?>">Call</a>
          <a class="btn btn-secondary" href="<?= e(whatsapp_href()) ?>">WhatsApp</a>
          <a class="btn btn-secondary" href="<?= e(CLINIC_MAPS) ?>">Location</a>
        </div>
      </div>
    </div>
  </dialog>
  <main id="main">
    <?php
}

function render_footer(): void
{
    ?>
  </main>
  <footer class="site-footer">
    <div class="wrap wrap-wide footer-grid">
      <div>
        <a class="logo logo-light" href="<?= e(url('/')) ?>">
          <img src="<?= e(url('/images/logo.svg')) ?>" alt="" width="42" height="42">
          <span>Islamabad Medical Clinic <em>Satwa</em></span>
        </a>
        <p>Convenient, quality walk-in clinic in the heart of Dubai.</p>
      </div>
      <div>
        <p class="eyebrow">Navigate</p>
        <ul>
          <?php foreach (footer_nav() as $item): ?>
            <li><a href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <p class="eyebrow">Patient</p>
        <ul>
          <?php foreach (patient_nav() as $item): ?>
            <li><a href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <p class="eyebrow">Contact</p>
        <ul class="contact-list">
          <li><a href="tel:<?= e(CLINIC_PHONE_TEL) ?>"><?= e(CLINIC_PHONE_DISPLAY) ?></a></li>
          <li><a href="<?= e(whatsapp_href()) ?>">WhatsApp <?= e(CLINIC_WHATSAPP_DISPLAY) ?></a></li>
          <li><a href="mailto:<?= e(CLINIC_EMAIL) ?>"><?= e(CLINIC_EMAIL) ?></a></li>
          <li><a href="<?= e(CLINIC_MAPS) ?>"><?= e(CLINIC_ADDRESS) ?></a></li>
        </ul>
      </div>
    </div>
    <div class="wrap wrap-wide footer-base">
      <p><?= e(CLINIC_COPYRIGHT) ?></p>
      <ul>
        <?php foreach (legal_nav() as $item): ?>
          <li><a href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </footer>
  <div class="float-bar">
    <a href="tel:<?= e(CLINIC_PHONE_TEL) ?>">Call</a>
    <a href="<?= e(whatsapp_href()) ?>">WhatsApp</a>
    <a class="float-book" href="<?= e(url('/book')) ?>">Book</a>
  </div>
  <script src="<?= e(url('/js/site.js')) ?>"></script>
</body>
</html>
    <?php
}
