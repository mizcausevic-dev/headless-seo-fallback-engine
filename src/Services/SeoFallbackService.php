<?php

declare(strict_types=1);

namespace HeadlessSeoFallbackEngine\Services;

final class SeoFallbackService
{
    private array $data;

    public function __construct()
    {
        /** @var array $data */
        $data = require __DIR__ . '/../Data/sample_fallbacks.php';
        $this->data = $data;
    }

    public function summary(): array
    {
        $routes = $this->fallbacks();
        $routeCount = count($routes);
        $blockedCount = count(array_filter($routes, static fn (array $route): bool => $route['status'] === 'blocked'));
        $watchCount = count(array_filter($routes, static fn (array $route): bool => $route['status'] === 'watch'));
        $healthyCount = count(array_filter($routes, static fn (array $route): bool => $route['status'] === 'healthy'));
        $averageCoverageScore = (int) round(array_sum(array_column($routes, 'coverageScore')) / max($routeCount, 1));

        return [
            'routeCount' => $routeCount,
            'blockedCount' => $blockedCount,
            'watchCount' => $watchCount,
            'healthyCount' => $healthyCount,
            'averageCoverageScore' => $averageCoverageScore,
            'leadRecommendation' => 'Fix thin title-template fallbacks and missing canonical recovery first, because those are the surfaces most likely to leak duplicate or under-described pages into search and answer engines.',
        ];
    }

    public function fallbacks(): array
    {
        $routes = $this->data['fallbacks'];
        usort(
            $routes,
            static fn (array $left, array $right): int => self::statusRank($left['status']) <=> self::statusRank($right['status']),
        );

        return $routes;
    }

    public function contracts(): array
    {
        return $this->data['contracts'];
    }

    public function verificationLanes(): array
    {
        return $this->data['verificationLanes'];
    }

    public function payload(): array
    {
        return [
            'summary' => $this->summary(),
            'fallbacks' => $this->fallbacks(),
            'contracts' => $this->contracts(),
            'verificationLanes' => $this->verificationLanes(),
        ];
    }

    private static function statusRank(string $status): int
    {
        return match ($status) {
            'blocked' => 0,
            'watch' => 1,
            default => 2,
        };
    }
}
