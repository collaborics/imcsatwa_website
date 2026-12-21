<?php
declare(strict_types=1);

// Shared PHP hosts look for index.php first. Serve the same homepage as index.html.
header('Content-Type: text/html; charset=utf-8');
readfile(__DIR__ . '/index.html');
