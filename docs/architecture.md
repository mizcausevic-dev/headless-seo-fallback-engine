# Architecture

Headless SEO Fallback Engine is a PHP application served through the built-in PHP development server with a lightweight router.

## Surfaces

- HTML routes provide the operator-facing fallback governance experience
- JSON routes expose summary, route, contract, and verification data
- a WordPress plugin starter file gives the repo a clear metadata-oriented entry point

## Data model

The sample model separates:

- route fallback records
- metadata contract lanes
- verification lanes

That keeps the app focused on headless SEO recovery instead of generic reporting.

## Rendering

The UI is rendered server-side through shared view helpers and route-specific content sections. README proof assets are generated from real browser renders using headless Edge.
