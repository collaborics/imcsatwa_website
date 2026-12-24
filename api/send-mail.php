<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false]);
    exit;
}

function field(string $key, int $max = 400): string
{
    $value = trim((string) ($_POST[$key] ?? ''));
    $value = str_replace(["\r", "\n"], ' ', $value);
    return substr($value, 0, $max);
}

if (field('website') !== '') {
    echo json_encode(['ok' => true]);
    exit;
}

$name = field('name', 120);
$phone = field('phone', 40);
$email = field('email', 120);
$type = field('form', 40) ?: 'enquiry';

if ($name === '' || $phone === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'missing']);
    exit;
}

$lines = [
    'Form: ' . $type,
    'Name: ' . $name,
    'Phone: ' . $phone,
    'Email: ' . $email,
    'Department: ' . field('department', 80),
    'Doctor: ' . field('doctor', 80),
    'Date: ' . field('date', 40),
    'Message: ' . field('message', 800),
];

$to = 'hr.imcsatwa@gmail.com';
$subject = 'Website ' . $type . ' from ' . $name;
$body = implode("\n", $lines);
$headers = [
    'From: Islamabad Medical Clinic Satwa <' . $to . '>',
    'Reply-To: ' . ($email !== '' ? $email : $to),
    'Content-Type: text/plain; charset=UTF-8',
];

$sent = @mail($to, $subject, $body, implode("\r\n", $headers));
if (!$sent) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'error' => 'mail']);
    exit;
}

echo json_encode(['ok' => true]);
