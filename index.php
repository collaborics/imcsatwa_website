<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/helpers.php';

$path = current_path();
$pages = [
    '/' => 'home',
    '/about' => 'about',
    '/services' => 'services',
    '/doctors' => 'doctors',
    '/health-packages' => 'health-packages',
    '/patient-information' => 'patient-information',
    '/reviews' => 'reviews',
    '/contact' => 'contact',
    '/book' => 'book',
    '/facilities' => 'facilities',
    '/privacy' => 'privacy',
    '/terms' => 'terms',
    '/cookies' => 'cookies',
];

$template = $pages[$path] ?? null;
$service = null;
$doctor = null;
$patient = null;

if (preg_match('#^/services/([a-z0-9-]+)$#', $path, $match)) {
    $service = clinic_services()[$match[1]] ?? null;
    $template = $service ? 'service' : null;
} elseif (preg_match('#^/doctors/([a-z0-9-]+)$#', $path, $match)) {
    $doctorName = clinic_doctors()[$match[1]] ?? null;
    if ($doctorName) {
        $doctor = ['slug' => $match[1], 'name' => $doctorName];
        $template = 'doctor';
    }
} elseif (preg_match('#^/patient-information/([a-z0-9-]+)$#', $path, $match)) {
    $patient = patient_pages()[$match[1]] ?? null;
    $template = $patient ? 'patient-page' : null;
}

if ($template === null) {
    http_response_code(404);
    $template = 'not-found';
}

require __DIR__ . '/pages/' . $template . '.php';