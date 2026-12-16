<!doctype html>
<html lang="en">
<head>
<?php require __DIR__ . '/includes/gtm-head.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
$page = 'gallery';
$title = "Austin Landscaping Projects | Nature’s Preserve Landscaping";
$description = "Browse Greater Austin landscaping projects, from planted walkways and limestone patios to lawn installations and outdoor lighting.";
$image = 'assets/img/proj-01.jpg';
require __DIR__ . '/includes/seo.php';
?>
<?php require __DIR__ . '/includes/icons.php'; ?>



<link rel="stylesheet" href="assets/css/styles.css?v=2">
</head>
<body>
<?php require __DIR__ . '/includes/gtm-body.php'; ?>
<a class="skip-link" href="#main">Skip to content</a>

<div class="utility-bar">
  <div class="container">
    <span><span class="dot" aria-hidden="true"></span>&nbsp; Family owned &amp; operated &middot; Est. 2012</span>
    <ul>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg><a href="tel:+15127707949">(512) 770-7949</a></li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><a href="mailto:hello@naturespreserve.com">hello@naturespreserve.com</a></li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg>Mon&ndash;Sat &middot; 7am&ndash;6pm</li>
    </ul>
  </div>
</div>

<?php require __DIR__ . '/includes/header-3.php'; ?>

<nav class="mobile-nav" id="mobileNav" aria-label="Mobile">
  <a class="m-link" href="/"><span class="n">01</span>Home</a>
  <a class="m-link" href="/about"><span class="n">02</span>About Us</a>
  <a class="m-link" href="/services"><span class="n">03</span>Services</a>
  <a class="m-link" href="/gallery" aria-current="page"><span class="n">04</span>Our Projects</a>
  <a class="m-link" href="/contact"><span class="n">05</span>Contact</a>
  <div class="m-cta">
    <a class="btn btn--block" href="/quote">Request a Quote</a>
    <a class="btn btn--ghost btn--block" href="tel:+15127707949">Call (512) 770-7949</a>
  </div>
  <div class="m-meta"><span>Mon&ndash;Sat &middot; 7am&ndash;6pm</span><span>Free on-site estimates</span></div>
</nav>

<main id="main">

<section class="page-hero page-hero--photo">
  <div class="hero-media"><img width="1400" height="788" fetchpriority="high" src="assets/img/proj-01.jpg" alt="Completed limestone terrace and native plantings at golden hour" decoding="async"></div>
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="sep">/</span><span>Our Projects</span></nav>
    <span class="eyebrow" style="color:var(--c-bronze-lt)">Portfolio &middot; 2019&ndash;2026</span>
    <h1 class="h-display">The work speaks.<br>We just point at it.</h1>
    <p class="lede" style="margin-top:18px">A selection of landscaping projects and care programs across Greater Austin. Tap any image to view it full-size.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head-row">
      <div class="section-head reveal" style="margin-bottom:0">
        <span class="eyebrow">Browse by category</span>
        <h2 class="h-section">Recent projects</h2>
      </div>
      <div class="filters reveal" role="group" aria-label="Filter projects">
        <button class="chip is-active" data-filter="all" aria-pressed="true">All</button>
        <button class="chip" data-filter="residential" aria-pressed="false">Residential</button>
        <button class="chip" data-filter="commercial" aria-pressed="false">Commercial</button>
        <button class="chip" data-filter="hardscape" aria-pressed="false">Hardscape</button>
        <button class="chip" data-filter="planting" aria-pressed="false">Planting</button>
        <button class="chip" data-filter="lighting" aria-pressed="false">Lighting</button>
        <button class="chip" data-filter="lawn" aria-pressed="false">Lawn</button>
      </div>
    </div>

    <div class="masonry" style="margin-top:40px">
      <a class="proj-card reveal" href="assets/img/proj-01.jpg" data-lightbox data-cat="residential hardscape" data-title="Hill Country Terrace" data-sub="Barton Creek &middot; Landscape Installation, 2026"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-01-720.jpg 720w, assets/img/proj-01.jpg 1400w" width="1400" height="788" src="assets/img/proj-01.jpg" alt="Limestone terrace with outdoor seating overlooking native plantings at sunset" loading="lazy"><span class="cap"><span class="s">Barton Creek &middot; Landscape Installation</span><span class="t">Hill Country Terrace</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-03.jpg" data-lightbox data-cat="residential planting" data-title="Stepping-Stone Approach" data-sub="Mueller &middot; Planting &amp; Lawn, 2025"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-03-720.jpg 720w, assets/img/proj-03.jpg 1200w" width="1200" height="1440" src="assets/img/proj-03.jpg" alt="Modern front yard with stepping-stone path and layered ornamental planting" loading="lazy"><span class="cap"><span class="s">Mueller &middot; Planting &amp; Lawn</span><span class="t">Stepping-Stone Approach</span></span></a>
      <a class="proj-card reveal" href="assets/img/svc-lighting.jpg" data-lightbox data-cat="residential lighting" data-title="Evening Light Plan" data-sub="Lakeway &middot; Outdoor Lighting, 2025"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-lighting-720.jpg 720w, assets/img/svc-lighting.jpg 1000w" width="1000" height="558" src="assets/img/svc-lighting.jpg" alt="Warm low-voltage lighting washing a stone wall and walkway at dusk" loading="lazy"><span class="cap"><span class="s">Lakeway &middot; Lighting</span><span class="t">Evening Light Plan</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-02.jpg" data-lightbox data-cat="residential hardscape planting" data-title="Full Front-Yard Rebuild" data-sub="Circle C &middot; Landscape Installation, 2024"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-02-720.jpg 720w, assets/img/proj-02.jpg 1400w" width="1400" height="845" src="assets/img/proj-02.jpg" alt="Rebuilt front yard with new walkway, beds and lawn" loading="lazy"><span class="cap"><span class="s">Circle C &middot; Landscape Installation</span><span class="t">Full Front-Yard Rebuild</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-09.jpg" data-lightbox data-cat="residential planting" data-title="Shade Garden Refresh" data-sub="Tarrytown &middot; Planting &amp; Mulch, 2026"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-09-720.jpg 720w, assets/img/proj-09.jpg 1200w" width="1200" height="1600" src="assets/img/proj-09.jpg" alt="Shade garden bed with dark mulch and crisp stone border" loading="lazy"><span class="cap"><span class="s">Tarrytown &middot; Planting &amp; Mulch</span><span class="t">Shade Garden Refresh</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-commercial.jpg" data-lightbox data-cat="commercial planting" data-title="Office Entry Grounds" data-sub="The Domain &middot; Commercial Contract, 2025"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-commercial-720.jpg 720w, assets/img/proj-commercial.jpg 1400w" width="1400" height="788" src="assets/img/proj-commercial.jpg" alt="Commercial office entry with maintained ornamental grass beds" loading="lazy"><span class="cap"><span class="s">The Domain &middot; Commercial</span><span class="t">Office Entry Grounds</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-04.jpg" data-lightbox data-cat="residential hardscape" data-title="Limestone Patio &amp; Fire Table" data-sub="Bee Cave &middot; Hardscape, 2024"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-04-720.jpg 720w, assets/img/proj-04.jpg 1344w" width="1344" height="768" src="assets/img/proj-04.jpg" alt="Limestone patio with built-in seating and fire table" loading="lazy"><span class="cap"><span class="s">Bee Cave &middot; Hardscape</span><span class="t">Limestone Patio &amp; Fire Table</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-08.jpg" data-lightbox data-cat="residential lawn" data-title="Stripe-Perfect Lawn Program" data-sub="Allandale &middot; Maintenance Plan, 2026"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-08-720.jpg 720w, assets/img/proj-08.jpg 1260w" width="1260" height="720" src="assets/img/proj-08.jpg" alt="Dense green lawn with crisp mowing stripes" loading="lazy"><span class="cap"><span class="s">Allandale &middot; Maintenance</span><span class="t">Stripe-Perfect Lawn Program</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-05.jpg" data-lightbox data-cat="residential hardscape" data-title="Curved Walk &amp; Beds" data-sub="Westlake &middot; Hardscape, 2025"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-05-720.jpg 720w, assets/img/proj-05.jpg 1400w" width="1400" height="1050" src="assets/img/proj-05.jpg" alt="Curved natural stone walkway through refreshed beds" loading="lazy"><span class="cap"><span class="s">Westlake &middot; Hardscape</span><span class="t">Curved Walk &amp; Beds</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-06.jpg" data-lightbox data-cat="residential hardscape" data-title="Built-In Stone Seating" data-sub="Steiner Ranch &middot; Hardscape, 2023"><img width="683" height="1024" src="assets/img/proj-06.jpg" alt="Stone patio with built-in benches and cushions" loading="lazy"><span class="cap"><span class="s">Steiner Ranch &middot; Hardscape</span><span class="t">Built-In Stone Seating</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-07.jpg" data-lightbox data-cat="residential hardscape" data-title="Terrace &amp; Bench Detail" data-sub="Rollingwood &middot; Hardscape, 2024"><img width="683" height="1024" src="assets/img/proj-07.jpg" alt="Detail of limestone terrace edge and built-in bench" loading="lazy"><span class="cap"><span class="s">Rollingwood &middot; Hardscape</span><span class="t">Terrace &amp; Bench Detail</span></span></a>
      <a class="proj-card reveal" href="assets/img/proj-10.jpg" data-lightbox data-cat="residential planting lawn" data-title="Drought-Tolerant Front Yard" data-sub="Hyde Park &middot; Planting, 2026"><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-10-720.jpg 720w, assets/img/proj-10.jpg 1200w" width="1200" height="630" src="assets/img/proj-10.jpg" alt="Water-wise front yard with gravel paths and native plantings" loading="lazy"><span class="cap"><span class="s">Hyde Park &middot; Planting</span><span class="t">Drought-Tolerant Front Yard</span></span></a>
    </div>
  </div>
</section>

<!-- BEFORE / AFTER -->
<section class="section bg-2">
  <div class="container">
    <div class="section-head section-head--center reveal">
      <span class="eyebrow eyebrow--center">Featured transformation</span>
      <h2 class="h-section">Before &amp; after: an East Austin bungalow</h2>
      <p class="lede">Six weeks from overgrown to outdoor living room. Drag the handle to compare.</p>
    </div>
    <div class="ba reveal" style="--pos:50%">
      <img width="800" height="600" class="ba-before" src="assets/img/before.jpg" alt="Overgrown, weedy backyard before renovation" loading="lazy" decoding="async">
      <img sizes="100vw" srcset="assets/img/after-720.jpg 720w, assets/img/after.jpg 900w" width="900" height="1200" class="ba-after" src="assets/img/after.jpg" alt="Renovated backyard with new planting and clean beds after renovation" loading="lazy" decoding="async">
      <span class="ba-tag l">Before</span>
      <span class="ba-tag r">After</span>
      <span class="ba-line" aria-hidden="true"></span>
      <span class="ba-handle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 8-4 4 4 4M15 8l4 4-4 4"/></svg></span>
      <input type="range" min="0" max="100" value="50" aria-label="Compare before and after images">
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="media"><img sizes="100vw" srcset="assets/img/hero-720.jpg 720w, assets/img/hero.jpg 1376w" width="1376" height="768" src="assets/img/hero.jpg" alt="" aria-hidden="true" loading="lazy"></div>
  <div class="container">
    <div class="inner">
      <span class="eyebrow eyebrow--center" style="color:var(--c-bronze-lt)">Your property could be next</span>
      <h2>Let&rsquo;s create something worth photographing.</h2>
      <p>Every project here started with a twenty-minute walk-through and a honest conversation.</p>
      <div class="row"><a class="btn" href="/quote">Request a Quote</a><a class="btn btn--outline-light" href="/services">Explore Services</a></div>
    </div>
  </div>
</section>

</main>

<?php require __DIR__ . '/includes/footer-1.php'; ?>

<div class="sticky-cta" role="region" aria-label="Quick actions">
  <a class="btn btn--ghost btn--sm" href="tel:+15127707949"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>Call</a>
  <a class="btn btn--sm" href="/quote">Request a Quote</a>
</div>

<div class="lightbox" role="dialog" aria-modal="true" aria-label="Project image viewer">
  <button class="lb-btn lb-close" aria-label="Close viewer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
  <button class="lb-btn lb-prev" aria-label="Previous image"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m14 6-6 6 6 6"/></svg></button>
  <figure>
    <img alt="" loading="lazy" decoding="async">
    <figcaption><span class="t"></span><span class="s"></span></figcaption>
  </figure>
  <button class="lb-btn lb-next" aria-label="Next image"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m10 6 6 6-6 6"/></svg></button>
</div>

<script src="assets/js/main.js?v=3"></script>
</body>
</html>
