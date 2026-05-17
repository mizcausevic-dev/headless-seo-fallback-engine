# Headless SEO Fallback Engine

Headless SEO Fallback Engine is a PHP control plane for governing metadata fallback, canonical recovery, and preview-safe SEO output across headless WordPress routes.

It focuses on the real headless SEO problem:
- which route families still rely on thin or generic title fallbacks
- which collection and preview surfaces need stronger canonical recovery
- which social metadata defaults are too weak for public sharing
- which fallback contracts are stable enough to repeat across the frontend

## Routes

- `/` overview dashboard
- `/fallback-lane` route-by-route fallback posture
- `/metadata-contracts` title, canonical, and social contract lane
- `/verification` proof posture
- `/docs` route and payload reference

## What this repo proves

- headless SEO fallback behavior can be treated as an operator system, not just template glue
- canonical recovery matters as much as metadata generation once a WordPress site goes headless
- preview isolation, route-level fallback depth, and social output safety are easier to reason about when they share one control surface
- PHP can still ship clean metadata-governance tooling in a modern WordPress portfolio context

## Screenshots

![Overview](./screenshots/01-overview-proof.png)
![Fallback lane](./screenshots/02-fallback-lane-proof.png)
![Metadata contracts](./screenshots/03-metadata-contracts-proof.png)
![Verification](./screenshots/04-verification-proof.png)

## Local development

```powershell
cd headless-seo-fallback-engine
php -S 127.0.0.1:5198 router.php
```

## Validation

- `php -l public/index.php`
- `php -l src/Services/SeoFallbackService.php`
- `php scripts/run_demo.php`
- `powershell -ExecutionPolicy Bypass -File .\scripts\smoke_check.ps1`
- `powershell -ExecutionPolicy Bypass -File .\scripts\render_readme_assets.ps1`

## Plugin starter

- [plugin/headless-seo-fallback-engine.php](./plugin/headless-seo-fallback-engine.php)

## More detail

- [docs/architecture.md](./docs/architecture.md)
- [docs/ORIGIN.md](./docs/ORIGIN.md)
