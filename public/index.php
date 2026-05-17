<?php

declare(strict_types=1);

use HeadlessSeoFallbackEngine\Services\SeoFallbackService;

require __DIR__ . '/../src/Services/SeoFallbackService.php';
require __DIR__ . '/../src/Views/render.php';

$service = new SeoFallbackService();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (str_starts_with($path, '/api/')) {
    header('Content-Type: application/json; charset=utf-8');

    $payload = match ($path) {
        '/api/dashboard/summary' => $service->summary(),
        '/api/fallbacks' => $service->fallbacks(),
        '/api/contracts' => $service->contracts(),
        '/api/verification' => $service->verificationLanes(),
        '/api/sample' => $service->payload(),
        default => ['error' => 'Not found'],
    };

    if ($payload === ['error' => 'Not found']) {
        http_response_code(404);
    }

    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return;
}

$html = match ($path) {
    '/' => HeadlessSeoFallbackEngine\Views\render_overview(),
    '/fallback-lane' => HeadlessSeoFallbackEngine\Views\render_fallback_lane(),
    '/metadata-contracts' => HeadlessSeoFallbackEngine\Views\render_metadata_contracts(),
    '/verification' => HeadlessSeoFallbackEngine\Views\render_verification(),
    '/docs' => HeadlessSeoFallbackEngine\Views\render_docs(),
    default => null,
};

if ($html === null) {
    http_response_code(404);
    echo 'Not found';
    return;
}

header('Content-Type: text/html; charset=utf-8');
echo $html;
