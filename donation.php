<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$data = sff_load_site_data();
$jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
$serverDataJson = json_encode($data, $jsonFlags) ?: '{}';
$isAdmin = sff_is_logged_in();
$csrf = $isAdmin ? sff_csrf_token() : '';

$html = (string)file_get_contents(__DIR__ . '/donation.html');
$injection = sprintf(
    "<script>window.SFF_PHP_MODE=true;window.SFF_IS_ADMIN=%s;window.SFF_CSRF_TOKEN=%s;window.SFF_SERVER_DATA=%s;</script>\n",
    $isAdmin ? 'true' : 'false',
    json_encode($csrf, $jsonFlags),
    $serverDataJson
);

echo str_replace('<script src="js/app.js"></script>', $injection . '    <script src="js/app.js"></script>', $html);
