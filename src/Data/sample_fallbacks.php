<?php

declare(strict_types=1);

return [
    'fallbacks' => [
        [
            'route' => '/blog/how-to-install-peel-and-stick-tile',
            'surface' => 'Article page',
            'status' => 'healthy',
            'coverageScore' => 87,
            'canonicalScore' => 90,
            'socialScore' => 82,
            'leadIssue' => 'The route already resolves title, description, OG image, and canonical values from a stable article contract.',
            'nextAction' => 'Keep the current fallback path pinned and only revisit when schema fragments expand.',
            'fallbacksUsed' => ['titleTemplate', 'excerptSummary', 'ogImageVariant', 'canonicalFromSlug'],
        ],
        [
            'route' => '/collections/renter-friendly-backsplash',
            'surface' => 'Collection page',
            'status' => 'blocked',
            'coverageScore' => 44,
            'canonicalScore' => 39,
            'socialScore' => 48,
            'leadIssue' => 'The collection fallback is collapsing to a generic title pattern and missing a stable canonical override when filters change.',
            'nextAction' => 'Add route-specific canonical synthesis and a richer collection-summary fallback before the page scales across indexable variants.',
            'fallbacksUsed' => ['titleTemplate', 'defaultMetaDescription'],
        ],
        [
            'route' => '/help/remove-backsplash-adhesive',
            'surface' => 'Help center article',
            'status' => 'watch',
            'coverageScore' => 72,
            'canonicalScore' => 76,
            'socialScore' => 65,
            'leadIssue' => 'Core metadata is present, but OG copy and summary fallbacks are shorter than the actual support intent.',
            'nextAction' => 'Expand summary synthesis to include outcome and caution text, not just the first paragraph.',
            'fallbacksUsed' => ['titleTemplate', 'supportSnippet', 'canonicalFromSlug'],
        ],
        [
            'route' => '/preview/draft-2049',
            'surface' => 'Preview route',
            'status' => 'blocked',
            'coverageScore' => 42,
            'canonicalScore' => 58,
            'socialScore' => 37,
            'leadIssue' => 'Preview metadata is too close to the public lane and risks surfacing unstable draft titles and images in shared previews.',
            'nextAction' => 'Split preview SEO output into a noindex-safe contract and suppress social fallbacks on unsigned preview tokens.',
            'fallbacksUsed' => ['draftTitle', 'previewOgImage', 'robotsNoindex'],
        ],
        [
            'route' => '/materials/glass-vs-ceramic-backsplash',
            'surface' => 'Comparison page',
            'status' => 'healthy',
            'coverageScore' => 84,
            'canonicalScore' => 80,
            'socialScore' => 86,
            'leadIssue' => 'The comparison route already produces a concise metadata chain with enough route context to stay search-safe.',
            'nextAction' => 'Preserve the current fallback stack and review only if new comparison dimensions expand the slug set.',
            'fallbacksUsed' => ['titleTemplate', 'comparisonSummary', 'ogImageVariant', 'canonicalFromSlug'],
        ],
    ],
    'contracts' => [
        [
            'lane' => 'Title fallback policy',
            'score' => 63,
            'note' => 'Most routes have a consistent title template, but collection and preview lanes still need stronger route-aware overrides.',
        ],
        [
            'lane' => 'Canonical recovery discipline',
            'score' => 61,
            'note' => 'Static pages are stable, but filtered collections and temporary preview routes still blur canonical ownership.',
        ],
        [
            'lane' => 'Social metadata resilience',
            'score' => 68,
            'note' => 'OG image and summary fallbacks work on article routes, but support and preview surfaces remain thinner than they should be.',
        ],
    ],
    'verificationLanes' => [
        [
            'lane' => 'Fallback coverage depth',
            'score' => 66,
            'note' => 'The engine covers the major route families, but variant-heavy collection pages still expose weak fallback posture.',
        ],
        [
            'lane' => 'Preview isolation',
            'score' => 54,
            'note' => 'Preview routes are still too close to public SEO behavior and need a stronger separation model.',
        ],
        [
            'lane' => 'Canonical stability',
            'score' => 64,
            'note' => 'Canonical generation is mostly predictable, but dynamic filters and temporary routes still need guardrails.',
        ],
    ],
];
