<?php

declare(strict_types=1);

$demo = [
    'product' => 'Headless SEO Fallback Engine',
    'purpose' => 'PHP control plane for governing metadata fallback, canonical recovery, and preview-safe SEO output across headless WordPress routes.',
    'routes' => ['/', '/fallback-lane', '/metadata-contracts', '/verification', '/docs'],
    'priorities' => [
        'Find route families with thin title, canonical, or social fallback coverage',
        'Separate blocked, watch, and healthy metadata recovery lanes',
        'Keep preview SEO behavior isolated from the public metadata contract',
        'Turn headless SEO fallback policy into a measurable operator lane',
    ],
];

echo json_encode($demo, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL;
