<?php

declare(strict_types=1);

namespace HeadlessSeoFallbackEngine\Views;

use HeadlessSeoFallbackEngine\Services\SeoFallbackService;

function render_shell(string $active, string $title, string $intro, string $content): string
{
    $service = new SeoFallbackService();
    $summary = $service->summary();
    $links = [
        '/' => 'Overview',
        '/fallback-lane' => 'Fallback lane',
        '/metadata-contracts' => 'Metadata contracts',
        '/verification' => 'Verification',
        '/docs' => 'Docs',
    ];

    $nav = '';
    foreach ($links as $href => $label) {
        $class = $href === $active ? 'nav-link is-active' : 'nav-link';
        $nav .= sprintf('<a class="%s" href="%s">%s</a>', $class, $href, $label);
    }

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{$title}</title>
    <style>
      :root {
        color-scheme: light;
        --bg: #f3f6fb;
        --panel: rgba(255,255,255,0.88);
        --line: rgba(37,67,126,0.12);
        --text: #162239;
        --muted: #607393;
        --accent: #2b67f6;
        --blocked: #db5e76;
        --watch: #c79d49;
        --healthy: #28996c;
        --shadow: 0 24px 64px rgba(27,49,91,0.12);
      }
      * { box-sizing: border-box; }
      body {
        margin: 0;
        font-family: "IBM Plex Sans", Inter, "Segoe UI", sans-serif;
        color: var(--text);
        background:
          radial-gradient(circle at top center, rgba(113,176,255,0.16), transparent 32%),
          linear-gradient(180deg, #f7f9fe 0%, #eef3fa 100%);
      }
      a { color: inherit; text-decoration: none; }
      .page { max-width: 1480px; margin: 0 auto; padding: 28px 28px 42px; }
      .topbar {
        display: flex; justify-content: space-between; align-items: center; gap: 24px;
        padding: 18px 22px; border-radius: 30px; border: 1px solid var(--line);
        background: rgba(255,255,255,0.82); box-shadow: var(--shadow);
      }
      .brand { display: flex; align-items: center; gap: 16px; }
      .brand-mark {
        width: 52px; height: 52px; border-radius: 18px; display: grid; place-items: center;
        font-weight: 800; font-size: 20px; color: white;
        background: linear-gradient(135deg, var(--accent) 0%, #6c7cff 100%);
      }
      .brand-copy strong { display: block; font-size: 14px; }
      .brand-copy span {
        display: block; margin-top: 4px; color: var(--accent); font-size: 12px;
        text-transform: uppercase; letter-spacing: 0.18em;
      }
      .nav { display: flex; flex-wrap: wrap; gap: 12px; justify-content: flex-end; }
      .nav-link {
        padding: 14px 18px; border-radius: 18px; border: 1px solid var(--line);
        background: rgba(255,255,255,0.72); color: #31466d; font-weight: 700; font-size: 14px;
      }
      .nav-link.is-active { background: linear-gradient(135deg, #35a9ee 0%, #6576ff 100%); color: white; border-color: transparent; }
      .hero {
        margin-top: 22px; padding: 28px 28px 24px; border-radius: 32px; border: 1px solid var(--line);
        background: rgba(255,255,255,0.88); box-shadow: var(--shadow);
      }
      .eyebrow {
        margin: 0 0 12px; color: var(--accent); font-size: 13px; font-weight: 800;
        letter-spacing: 0.22em; text-transform: uppercase;
      }
      h1 {
        margin: 0; max-width: 14ch; font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(38px, 4.2vw, 68px); line-height: 0.97; letter-spacing: -0.042em;
      }
      .intro { max-width: 74ch; margin: 14px 0 0; color: var(--muted); font-size: 18px; line-height: 1.46; }
      .metrics { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-top: 24px; }
      .metric-card,.panel,.route-card,.contract-card,.lane-card,.subcard {
        border-radius: 24px; border: 1px solid var(--line); background: rgba(255,255,255,0.78);
      }
      .metric-card { min-height: 172px; padding: 18px 18px 16px; }
      .metric-card h2,.panel h2,.lane-card h2 {
        margin: 0; font-size: 12px; text-transform: uppercase; letter-spacing: 0.22em; color: var(--accent);
      }
      .metric-card strong { display: block; margin-top: 16px; font-size: 58px; line-height: 0.95; }
      .metric-card p { margin: 12px 0 0; color: var(--muted); font-size: 15px; line-height: 1.45; }
      .section-grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: 20px; margin-top: 22px; }
      .panel { padding: 22px; }
      .panel p { color: var(--muted); line-height: 1.55; }
      .route-list,.contract-list,.lane-list { display: grid; gap: 16px; margin-top: 16px; }
      .route-card,.contract-card,.lane-card { padding: 18px 18px 16px; }
      .route-top,.contract-top { display: flex; justify-content: space-between; align-items: start; gap: 16px; }
      .route-top strong,.contract-top strong { display: block; font-size: 28px; line-height: 1; }
      .meta { margin-top: 8px; color: var(--muted); font-size: 14px; }
      .badge {
        padding: 8px 12px; border-radius: 999px; font-size: 12px; text-transform: uppercase;
        letter-spacing: 0.16em; font-weight: 800;
      }
      .status-blocked { color: var(--blocked); background: rgba(219,94,118,0.12); }
      .status-watch { color: var(--watch); background: rgba(199,157,73,0.14); }
      .status-healthy { color: var(--healthy); background: rgba(40,153,108,0.12); }
      .card-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-top: 16px; }
      .subcard { padding: 18px; }
      .subcard h3 { margin: 0; font-size: 17px; }
      .subcard p,.subcard ul { color: var(--muted); line-height: 1.5; }
      .subcard ul { margin: 10px 0 0; padding-left: 18px; }
      .lane-card h3 { margin: 14px 0 6px; font-size: 26px; }
      .lane-meta { color: var(--muted); display: grid; gap: 6px; font-size: 14px; }
      .footer-note { display: flex; justify-content: space-between; gap: 16px; margin-top: 18px; color: var(--muted); font-size: 14px; }
      .footer-note strong { color: #1d2a46; }
      @media (max-width: 1120px) {
        .metrics,.section-grid,.card-grid { grid-template-columns: 1fr 1fr; }
        .topbar { flex-direction: column; align-items: start; }
      }
      @media (max-width: 820px) {
        .page { padding: 18px 14px 34px; }
        .metrics,.section-grid,.card-grid { grid-template-columns: 1fr; }
        .nav { width: 100%; justify-content: start; }
      }
    </style>
  </head>
  <body>
    <div class="page">
      <div class="topbar">
        <div class="brand">
          <div class="brand-mark">HF</div>
          <div class="brand-copy">
            <strong>Headless SEO Fallback Engine</strong>
            <span>metadata + canonical recovery control plane</span>
          </div>
        </div>
        <div class="nav">{$nav}</div>
      </div>
      <section class="hero">
        <p class="eyebrow">Headless SEO fallback governance</p>
        <h1>{$title}</h1>
        <p class="intro">{$intro}</p>
        <div class="metrics">
          <div class="metric-card">
            <h2>Audited routes</h2>
            <strong>{$summary['routeCount']}</strong>
            <p>Route families currently modeled for metadata fallback depth, canonical recovery, and social output safety.</p>
          </div>
          <div class="metric-card">
            <h2>Blocked lanes</h2>
            <strong>{$summary['blockedCount']}</strong>
            <p>Routes that should not rely on the current fallback stack until canonical or metadata recovery improves.</p>
          </div>
          <div class="metric-card">
            <h2>Watch lane</h2>
            <strong>{$summary['watchCount']}</strong>
            <p>Routes that are usable but still need tighter preview, social, or summary fallback discipline.</p>
          </div>
          <div class="metric-card">
            <h2>Avg coverage score</h2>
            <strong>{$summary['averageCoverageScore']}</strong>
            <p>The current average fallback coverage across the tracked headless SEO route stack.</p>
          </div>
        </div>
      </section>
      {$content}
    </div>
  </body>
</html>
HTML;
}

function render_overview(): string
{
    $service = new SeoFallbackService();
    $routes = array_slice($service->fallbacks(), 0, 3);
    $contracts = array_slice($service->contracts(), 0, 3);
    $summary = $service->summary();

    $routeCards = '';
    foreach ($routes as $route) {
        $fallbacksUsed = htmlspecialchars(implode(', ', $route['fallbacksUsed']), ENT_QUOTES);
        $routeCards .= <<<HTML
<article class="route-card">
  <div class="route-top">
    <div>
      <strong>{$route['route']}</strong>
      <div class="meta">{$route['surface']} · coverage {$route['coverageScore']} · canonical {$route['canonicalScore']}</div>
    </div>
    <span class="badge status-{$route['status']}">{$route['status']}</span>
  </div>
  <div class="card-grid">
    <div class="subcard">
      <h3>Lead issue</h3>
      <p>{$route['leadIssue']}</p>
    </div>
    <div class="subcard">
      <h3>Next action</h3>
      <p>{$route['nextAction']}</p>
    </div>
    <div class="subcard">
      <h3>Fallbacks used</h3>
      <p>{$fallbacksUsed}</p>
    </div>
    <div class="subcard">
      <h3>Social score</h3>
      <p>{$route['socialScore']}</p>
    </div>
  </div>
</article>
HTML;
    }

    $contractCards = '';
    foreach ($contracts as $contract) {
        $contractCards .= <<<HTML
<article class="contract-card">
  <div class="contract-top">
    <div>
      <strong>{$contract['lane']}</strong>
      <div class="meta">Score {$contract['score']}</div>
    </div>
  </div>
  <p>{$contract['note']}</p>
</article>
HTML;
    }

    $content = <<<HTML
<section class="section-grid">
  <div class="panel">
    <h2>Lead recommendation</h2>
    <p>{$summary['leadRecommendation']}</p>
    <div class="route-list">{$routeCards}</div>
  </div>
  <div class="panel">
    <h2>Metadata contract lane</h2>
    <p>These are the recovery policies that determine whether headless routes still emit safe titles, canonicals, and social metadata when the upstream content contract gets thin.</p>
    <div class="contract-list">{$contractCards}</div>
    <div class="footer-note">
      <span>Healthy routes: <strong>{$summary['healthyCount']}</strong></span>
      <span>Goal: make fallback behavior as deliberate as frontend routing.</span>
    </div>
  </div>
</section>
HTML;

    return render_shell(
        '/',
        'Contain weak headless SEO fallback posture before it leaks thin titles, broken canonicals, or unstable social metadata.',
        'This engine looks at headless route output the way a platform team should: title recovery, canonical synthesis, social fallback resilience, preview isolation, and safe default metadata when the content contract gets thin.',
        $content,
    );
}

function render_fallback_lane(): string
{
    $service = new SeoFallbackService();
    $routes = $service->fallbacks();

    $cards = '';
    foreach ($routes as $route) {
        $fallbacksUsed = htmlspecialchars(implode(', ', $route['fallbacksUsed']), ENT_QUOTES);
        $cards .= <<<HTML
<article class="route-card">
  <div class="route-top">
    <div>
      <strong>{$route['route']}</strong>
      <div class="meta">{$route['surface']} · social {$route['socialScore']} · canonical {$route['canonicalScore']}</div>
    </div>
    <span class="badge status-{$route['status']}">{$route['status']}</span>
  </div>
  <div class="card-grid">
    <div class="subcard">
      <h3>Lead issue</h3>
      <p>{$route['leadIssue']}</p>
    </div>
    <div class="subcard">
      <h3>Next action</h3>
      <p>{$route['nextAction']}</p>
    </div>
    <div class="subcard">
      <h3>Fallback stack</h3>
      <p>{$fallbacksUsed}</p>
    </div>
    <div class="subcard">
      <h3>Coverage score</h3>
      <p>{$route['coverageScore']}</p>
    </div>
  </div>
</article>
HTML;
    }

    return render_shell(
        '/fallback-lane',
        'See which headless routes are structurally safe and which ones still need stronger metadata fallback policy.',
        'The fallback lane keeps thin titles, missing canonicals, and preview-adjacent social leakage visible before they become permanent search debt across the frontend.',
        <<<HTML
<section class="panel" style="margin-top: 22px;">
  <h2>Fallback route lane</h2>
  <div class="route-list">{$cards}</div>
</section>
HTML,
    );
}

function render_metadata_contracts(): string
{
    $service = new SeoFallbackService();
    $contracts = $service->contracts();

    $cards = '';
    foreach ($contracts as $contract) {
        $cards .= <<<HTML
<article class="contract-card">
  <div class="contract-top">
    <div>
      <strong>{$contract['lane']}</strong>
      <div class="meta">Score {$contract['score']}</div>
    </div>
  </div>
  <p>{$contract['note']}</p>
</article>
HTML;
    }

    return render_shell(
        '/metadata-contracts',
        'Track whether title, canonical, and social fallback behavior is actually governed instead of improvised route by route.',
        'This lane focuses on the contracts most likely to drift: collection pages, support routes, preview surfaces, and any page family whose metadata is assembled from partial CMS fragments.',
        <<<HTML
<section class="section-grid">
  <div class="panel">
    <h2>Contract register</h2>
    <div class="contract-list">{$cards}</div>
  </div>
  <div class="panel">
    <h2>Why fallback contracts matter</h2>
    <div class="card-grid">
      <article class="subcard">
        <h3>Title recovery</h3>
        <p>Fallback titles need route-aware structure, not just a generic template, once pages split across collections, previews, and support flows.</p>
      </article>
      <article class="subcard">
        <h3>Canonical synthesis</h3>
        <p>Dynamic routes and filters need deterministic canonical logic so headless flexibility does not become index bloat.</p>
      </article>
      <article class="subcard">
        <h3>Social resilience</h3>
        <p>OG image and summary fallbacks should be strong enough to survive partial data without shipping confusing or unstable previews.</p>
      </article>
      <article class="subcard">
        <h3>Preview separation</h3>
        <p>Preview routes should never accidentally inherit public SEO behavior if the draft lane is still unstable or unsigned.</p>
      </article>
    </div>
  </div>
</section>
HTML,
    );
}

function render_verification(): string
{
    $service = new SeoFallbackService();
    $summary = $service->summary();
    $lanes = $service->verificationLanes();

    $cards = '';
    foreach ($lanes as $lane) {
        $cards .= <<<HTML
<article class="lane-card">
  <h2>{$lane['lane']}</h2>
  <h3>{$lane['score']}</h3>
  <div class="lane-meta">
    <span>{$lane['note']}</span>
  </div>
</article>
HTML;
    }

    return render_shell(
        '/verification',
        'See what the current fallback posture proves about route coverage, preview isolation, and canonical stability.',
        'The verification view condenses the fallback work into the signals that matter most before a platform team decides which route family needs metadata intervention next.',
        <<<HTML
<section class="section-grid">
  <div class="panel">
    <h2>Verification proof</h2>
    <div class="card-grid">
      <article class="subcard">
        <h3>Audited routes</h3>
        <p>{$summary['routeCount']} route families are currently modeled for metadata fallback, canonical recovery, and social resilience.</p>
      </article>
      <article class="subcard">
        <h3>Blocked surfaces</h3>
        <p>{$summary['blockedCount']} routes should be tightened before more search or social traffic depends on them.</p>
      </article>
      <article class="subcard">
        <h3>Healthy contracts</h3>
        <p>{$summary['healthyCount']} route lanes already show the stable fallback stack you want to repeat.</p>
      </article>
      <article class="subcard">
        <h3>Average coverage score</h3>
        <p>{$summary['averageCoverageScore']} suggests the engine is workable, but still uneven where previews and dynamic collections widen the route contract.</p>
      </article>
    </div>
  </div>
  <div class="panel">
    <h2>Verification lanes</h2>
    <div class="lane-list">{$cards}</div>
  </div>
</section>
HTML,
    );
}

function render_docs(): string
{
    return render_shell(
        '/docs',
        'Understand the routes, payloads, and plugin-facing surfaces modeled in the headless SEO fallback engine.',
        'The app ships both browser routes and JSON payloads so the fallback work can serve as an operator console and a WordPress-oriented metadata policy reference.',
        <<<HTML
<section class="section-grid">
  <div class="panel">
    <h2>HTML routes</h2>
    <div class="card-grid">
      <article class="subcard"><h3>/</h3><p>Overview of headless metadata fallback posture.</p></article>
      <article class="subcard"><h3>/fallback-lane</h3><p>Route-by-route fallback and metadata recovery lane.</p></article>
      <article class="subcard"><h3>/metadata-contracts</h3><p>Title, canonical, and social fallback contract view.</p></article>
      <article class="subcard"><h3>/verification</h3><p>Current proof posture across the fallback lanes.</p></article>
      <article class="subcard"><h3>/docs</h3><p>Route and payload reference.</p></article>
    </div>
  </div>
  <div class="panel">
    <h2>JSON routes</h2>
    <div class="card-grid">
      <article class="subcard"><h3>/api/dashboard/summary</h3><p>High-level route counts and lead recommendation.</p></article>
      <article class="subcard"><h3>/api/fallbacks</h3><p>Sorted route fallback records with score and output data.</p></article>
      <article class="subcard"><h3>/api/contracts</h3><p>Metadata contract lanes and operator notes.</p></article>
      <article class="subcard"><h3>/api/verification</h3><p>Verification lane scores and notes.</p></article>
      <article class="subcard"><h3>/api/sample</h3><p>Full sample payload in one response.</p></article>
    </div>
  </div>
</section>
HTML,
    );
}
