<?php
/**
 * Plugin Name: Headless SEO Fallback Engine
 * Description: Starter bridge for modeling metadata fallback, canonical recovery, and preview-safe SEO output in headless WordPress.
 * Version: 0.1.0
 * Author: Mirza Causevic
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_filter('wpseo_canonical', static function (?string $canonical): ?string {
    if ($canonical !== null && $canonical !== '') {
        return $canonical;
    }

    return home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
});
