<!doctype html>
<html lang="en">
<head>
<?php require __DIR__ . '/includes/gtm-head.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
$page = 'index';
$title = "Greater Austin Landscaping | Nature’s Preserve Landscaping";
$description = "Explore lawn care, planting, irrigation and hardscaping for homes and businesses across Greater Austin, Texas. Request a quote from our family-owned team.";
$image = 'assets/img/hero.jpg';
require __DIR__ . '/includes/seo.php';
?>
<?php require __DIR__ . '/includes/icons.php'; ?>



<link rel="stylesheet" href="assets/css/styles.css?v=2">
</head>
<body>
<?php require __DIR__ . '/includes/gtm-body.php'; ?>
<a class="skip-link" href="#main">Skip to content</a>

<!-- ══════════ UTILITY BAR ══════════ -->
<div class="utility-bar">
  <div class="container">
    <span><span class="dot" aria-hidden="true"></span>&nbsp; Family owned &amp; operated &middot; Est. 2012</span>
    <ul>
      <li>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
        <a href="tel:+15127707949">(512) 770-7949</a>
      </li>
      <li>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
        <a href="mailto:hello@naturespreserve.com">hello@naturespreserve.com</a>
      </li>
      <li>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg>
        Mon&ndash;Sat &middot; 7am&ndash;6pm
      </li>
    </ul>
  </div>
</div>

<!-- ══════════ HEADER ══════════ -->
<?php require __DIR__ . '/includes/header-4.php'; ?>

<!-- ══════════ MOBILE NAV ══════════ -->
<nav class="mobile-nav" id="mobileNav" aria-label="Mobile">
  <a class="m-link" href="/" aria-current="page"><span class="n">01</span>Home</a>
  <a class="m-link" href="/about"><span class="n">02</span>About Us</a>
  <a class="m-link" href="/services"><span class="n">03</span>Services</a>
  <a class="m-link" href="/gallery"><span class="n">04</span>Our Projects</a>
  <a class="m-link" href="/contact"><span class="n">05</span>Contact</a>
  <div class="m-cta">
    <a class="btn btn--block" href="/quote">Request a Quote</a>
    <a class="btn btn--ghost btn--block" href="tel:+15127707949">Call (512) 770-7949</a>
  </div>
  <div class="m-meta">
    <span>Mon&ndash;Sat &middot; 7am&ndash;6pm</span>
    <span>Free on-site estimates</span>
  </div>
</nav>

<main id="main">

<!-- ══════════ 1. HERO ══════════ -->
<section class="hero">
  <div class="hero-media"><img width="1376" height="768" fetchpriority="high" src="assets/img/hero.jpg" alt="Limestone terrace and native Hill Country plantings on a hillside at sunset"></div>
  <div class="container">
    <div class="hero-inner">
      <h1>Landscapes worth <em>coming home</em> to.</h1>
      <p class="hero-lede">Nature&rsquo;s Preserve builds and cares for outdoor spaces across Greater Austin &mdash; from Hill Country estates to neighbourhood lawns. One in-house crew, from first visit to final prune.</p>
      <div class="hero-ctas">
        <a class="btn" href="/quote">Start My Outdoor Project</a>
        <a class="btn btn--outline-light" href="/services">Explore Our Services</a>
      </div>
      <div class="hero-trust">
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></svg> Licensed &amp; Insured</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20C4 10 10 4 20 4c0 10-6 16-16 16z"/><path d="M4 20c4-6 8-10 12-12"/></svg> Family Owned</span>
        <span><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg> 4.9 on Google</span>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ 2. QUICK QUOTE ══════════ -->
<section class="quick-quote" aria-labelledby="qq-title">
  <div class="container">
    <div class="qq-card reveal">
      <div class="qq-intro">
        <span class="eyebrow">Free &amp; fast</span>
        <h2 id="qq-title">Get a quote in one business day</h2>
        <p>Tell us about your property and pick a day for our free on-site visit &mdash; we&rsquo;ll call you back to confirm. No obligation, no spam.</p>
      </div>
      <form class="qq-form" data-form="quick-quote" method="post" action="/form-handler" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="form_type" value="quick-quote">
          <input type="hidden" name="loaded_at" value="0">
          <input type="text" name="website_trap" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
        <div class="field">
          <label for="qq-type">Property type</label>
          <select class="control" id="qq-type" name="property_type" required>
            <option value="" selected>Select&hellip;</option>
            <option>Residential</option>
            <option>Commercial</option>
          </select>
          <span class="msg" data-err="Please choose a property type."></span>
        </div>
        <div class="field">
          <label for="qq-service">Service needed</label>
          <select class="control" id="qq-service" name="service" required>
            <option value="" selected>Select&hellip;</option>
            <option>Lawn Mowing &amp; Maintenance</option>
            <option>Planting &amp; Installation</option>
            <option>Irrigation &amp; Sprinklers</option>
            <option>Tree &amp; Shrub Care</option>
            <option>Tree Removal / Trimming</option>
            <option>Hardscaping</option>
            <option>Outdoor Lighting</option>
            <option>Sod / Turf</option>
            <option>Seasonal Cleanup</option>
            <option>Mulch, Rock &amp; Gravel</option>
            <option>Not sure yet</option>
          </select>
          <span class="msg" data-err="Please choose a service."></span>
        </div>
        <div class="field">
          <label for="qq-zip">ZIP code</label>
          <input class="control" id="qq-zip" name="zip" inputmode="numeric" pattern="[0-9]{5}" placeholder="78704" required>
          <span class="msg" data-err="Enter a 5-digit ZIP."></span>
        </div>
        <div class="field">
          <label for="qq-phone">Phone</label>
          <input class="control" id="qq-phone" name="phone" type="tel" placeholder="(512) 555-0000" required>
          <span class="msg" data-err="Enter a valid phone number."></span>
        </div>
        <div class="field">
          <label for="qq-date">Date we can visit</label>
          <input class="control" id="qq-date" name="visit_date" type="date" title="Pick a day for our free on-site visit">
        </div>
        <button class="btn" type="submit">Request My Quote</button>
        <p class="qq-note">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12.5l5 5L20 6.5"/></svg>
          We reply within one business day. Prefer to talk? Call <a href="tel:+15127707949"><strong>(512) 770-7949</strong></a>.
        </p>
      </form>
      <div class="form-success" role="status" style="padding:clamp(28px,4vw,48px);grid-column:1/-1">
        <div class="ring"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5l5 5L20 6.5"/></svg></div>
        <h2 class="h-card" style="font-size:1.5rem">Thanks &mdash; request received.</h2>
        <p style="margin-top:10px;font-size:14.5px;color:var(--c-ink-3)">We&rsquo;ll call you back within one business day to talk through your project.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ 3. TICKER ══════════ -->
<div class="ticker" aria-hidden="true">
  <div class="track">
    <div class="group">
      <span>Licensed &amp; Insured <i></i></span><span>Family Owned &amp; Operated <i></i></span><span>640+ Projects Completed <i></i></span><span>4.9&#9733; Average Rating <i></i></span><span>Free On-Site Estimates <i></i></span><span>Serving Greater Austin <i></i></span><span>Water-Wise Care <i></i></span>
    </div>
    <div class="group">
      <span>Licensed &amp; Insured <i></i></span><span>Family Owned &amp; Operated <i></i></span><span>640+ Projects Completed <i></i></span><span>4.9&#9733; Average Rating <i></i></span><span>Free On-Site Estimates <i></i></span><span>Serving Greater Austin <i></i></span><span>Water-Wise Care <i></i></span>
    </div>
  </div>
</div>

<!-- ══════════ 4. STATS ══════════ -->
<section class="section--tight section">
  <div class="container">
    <div class="stats">
      <div class="stat reveal"><div class="num"><span data-count="13">0</span><sup>+</sup></div><div class="lbl">Years serving Austin</div></div>
      <div class="stat reveal" data-delay="1"><div class="num"><span data-count="640">0</span><sup>+</sup></div><div class="lbl">Properties transformed</div></div>
      <div class="stat reveal" data-delay="2"><div class="num"><span data-count="4.9">0</span></div><div class="lbl">Average client rating</div></div>
      <div class="stat reveal" data-delay="3"><div class="num"><span data-count="92">0</span><sup>%</sup></div><div class="lbl">Referral &amp; repeat clients</div></div>
    </div>
  </div>
</section>

<!-- ══════════ 5. ABOUT INTRO ══════════ -->
<section class="section bg-2">
  <div class="container">
    <div class="split">
      <div class="copy reveal">
        <span class="eyebrow">Who we are</span>
        <h2 class="h-section">Rooted in Austin.<br>Built to <span class="italic-accent">last.</span></h2>
        <p><strong>Nature&rsquo;s Preserve Landscaping</strong> is a family-owned landscaping and care company serving Greater Austin since 2012. We pair Hill Country sensibility &mdash; native plantings, limestone, water-wise care &mdash; with the discipline of a crew that shows up when it says it will.</p>
        <p>From a single bed refresh to a full outdoor living build, the same in-house team walks your property, draws the plan and finishes the work. No hand-offs. No surprises.</p>
        <ul class="feature-list">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12.5l5 5L20 6.5"/></svg> In-house crews &mdash; designers, irrigators, masons &amp; arborists</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12.5l5 5L20 6.5"/></svg> Water-wise, Austin-climate planting palettes</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12.5l5 5L20 6.5"/></svg> Licensed, insured &amp; background-checked team</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12.5l5 5L20 6.5"/></svg> Site cleaned and swept every single evening</li>
        </ul>
        <a class="text-link" href="/about">More about our story
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
        </a>
      </div>
      <div class="photo-stack reveal" data-delay="1">
        <span class="ph-badge">Est. 2012</span>
        <img sizes="100vw" srcset="assets/img/about-crew-720.jpg 720w, assets/img/about-crew.jpg 1200w" width="1200" height="1600" class="ph-a" src="assets/img/about-crew.jpg" alt="Nature's Preserve crew installing a planting bed beside a limestone retaining wall" loading="lazy" decoding="async">
        <img sizes="100vw" srcset="assets/img/about-team-720.jpg 720w, assets/img/about-team.jpg 1200w" width="1200" height="1200" class="ph-b" src="assets/img/about-team.jpg" alt="Two Nature's Preserve crew members reviewing a landscape plan on site" loading="lazy" decoding="async">
      </div>
    </div>
  </div>
</section>

<!-- ══════════ 6. SERVICES ══════════ -->
<section class="section" id="services">
  <div class="container">
    <div class="section-head-row">
      <div class="section-head reveal">
        <span class="eyebrow">What we do</span>
        <h2 class="h-section">Full-service landscaping,<br>under one roof.</h2>
      </div>
      <a class="text-link reveal" href="/services">All services in detail
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
      </a>
    </div>

    <div class="svc-grid">
      <article class="svc-card reveal">
        <div class="thumb"><span class="tag">Maintenance</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-lawn-720.jpg 720w, assets/img/svc-lawn.jpg 1000w" width="1000" height="558" src="assets/img/svc-lawn.jpg" alt="Manicured lawn with crisp mowing stripes and a sharp edged border" loading="lazy"></div>
        <div class="body"><h3>Lawn Mowing &amp; Maintenance</h3><p>Weekly cut, edge, blow and feed with the same crew on the same day &mdash; the way good lawns are actually made.</p><a class="text-link" href="/services#lawn">Lawn care <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="1">
        <div class="thumb"><span class="tag">Install</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-planting-720.jpg 720w, assets/img/svc-planting.jpg 1000w" width="1000" height="558" src="assets/img/svc-planting.jpg" alt="Newly installed planting bed with shrubs, grasses and perennials" loading="lazy"></div>
        <div class="body"><h3>Planting &amp; Installation</h3><p>Native and adapted trees, shrubs and perennials, placed for Austin light, soil and water &mdash; and guaranteed to establish.</p><a class="text-link" href="/services#planting">Plant installation <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="2">
        <div class="thumb"><span class="tag">Water</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-irrigation-720.jpg 720w, assets/img/svc-irrigation.jpg 1000w" width="1000" height="558" src="assets/img/svc-irrigation.jpg" alt="Pop-up sprinkler head misting a lawn at sunrise" loading="lazy"></div>
        <div class="body"><h3>Irrigation &amp; Sprinklers</h3><p>Smart, water-wise sprinkler design, install and repair &mdash; plus audits and seasonal tune-ups that cut your water bill.</p><a class="text-link" href="/services#irrigation">Sprinkler services <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal">
        <div class="thumb"><span class="tag">Care</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-tree-care-720.jpg 720w, assets/img/svc-tree-care.jpg 1000w" width="1000" height="558" src="assets/img/svc-tree-care.jpg" alt="Healthy live oak canopy with neatly pruned branches" loading="lazy"></div>
        <div class="body"><h3>Tree &amp; Shrub Care</h3><p>Structural pruning, feeding and health checks that keep oaks, crape myrtles and foundation plantings thriving.</p><a class="text-link" href="/services#tree-care">Tree and shrub care <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="1">
        <div class="thumb"><span class="tag">Care</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-tree-removal-720.jpg 720w, assets/img/svc-tree-removal.jpg 1000w" width="1000" height="558" src="assets/img/svc-tree-removal.jpg" alt="Cleanly cut stump and stacked trunk sections after a safe tree removal" loading="lazy"></div>
        <div class="body"><h3>Tree Removal</h3><p>Safe, insured removal of dead, diseased or misplaced trees &mdash; with stump grinding and a spotless site left behind.</p><a class="text-link" href="/services#tree-removal">Tree removal <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="2">
        <div class="thumb"><span class="tag">Care</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-trimming-720.jpg 720w, assets/img/svc-trimming.jpg 1000w" width="1000" height="558" src="assets/img/svc-trimming.jpg" alt="Freshly trimmed hedge with clean lines and tidy cuttings" loading="lazy"></div>
        <div class="body"><h3>Tree Trimming &amp; Branch Removal</h3><p>Canopy lifting, storm-damage cleanup and deadwood removal &mdash; cleared from your property the same day.</p><a class="text-link" href="/services#trimming">Tree trimming <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="1">
        <div class="thumb"><span class="tag">Build</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-hardscape-720.jpg 720w, assets/img/svc-hardscape.jpg 1000w" width="1000" height="558" src="assets/img/svc-hardscape.jpg" alt="Natural stone walkway and dry-stacked limestone retaining wall" loading="lazy"></div>
        <div class="body"><h3>Hardscaping</h3><p>Patios, walkways, retaining walls and outdoor kitchens in limestone, flagstone and pavers &mdash; built by our own masons.</p><a class="text-link" href="/services#hardscaping">Hardscaping <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="2">
        <div class="thumb"><span class="tag">Build</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-lighting-720.jpg 720w, assets/img/svc-lighting.jpg 1000w" width="1000" height="558" src="assets/img/svc-lighting.jpg" alt="Warm low-voltage landscape lighting on a stone wall and walkway at dusk" loading="lazy"></div>
        <div class="body"><h3>Outdoor Lighting</h3><p>Low-voltage architectural and path lighting that makes your landscape usable &mdash; and beautiful &mdash; after sunset.</p><a class="text-link" href="/services#lighting">Outdoor lighting <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal">
        <div class="thumb"><span class="tag">Install</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-sod-720.jpg 720w, assets/img/svc-sod.jpg 1000w" width="1000" height="610" src="assets/img/svc-sod.jpg" alt="Fresh rolls of sod being laid on prepared soil" loading="lazy"></div>
        <div class="body"><h3>Sod, Turf &amp; Artificial Turf</h3><p>Soil prep, grading and premium sod installation &mdash; or low-water artificial turf for shade and high-traffic areas.</p><a class="text-link" href="/services#sod">Sod and turf <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="1">
        <div class="thumb"><span class="tag">Maintenance</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-cleanup-720.jpg 720w, assets/img/svc-cleanup.jpg 828w" width="828" height="611" src="assets/img/svc-cleanup.jpg" alt="Crew refreshing a garden bed with new rock and mulch" loading="lazy"></div>
        <div class="body"><h3>Seasonal Cleanups</h3><p>Spring and fall resets: leaf removal, bed refresh, pruning, fertilising and a property that looks finished again.</p><a class="text-link" href="/services#cleanups">Seasonal cleanups <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card reveal" data-delay="2">
        <div class="thumb"><span class="tag">Install</span><img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-mulch-720.jpg 720w, assets/img/svc-mulch.jpg 1000w" width="1000" height="1000" src="assets/img/svc-mulch.jpg" alt="Fresh dark mulch bed with a crisp gravel border and clean edging" loading="lazy"></div>
        <div class="body"><h3>Mulch, Rock &amp; Gravel</h3><p>Hardwood mulch, decorative rock, decomposed granite and gravel &mdash; installed with crisp, lasting edges.</p><a class="text-link" href="/services#mulch">Mulch and gravel <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a></div>
      </article>
      <article class="svc-card svc-card--ask reveal">
        <span class="eyebrow">Coming soon</span>
        <h3>Drainage Solutions</h3>
        <p>French drains, regrading and dry creeks are on our roadmap for this season. Tell us about standing water on your property and we&rsquo;ll add you to the first list.</p>
        <a class="text-link" href="/contact">Join the interest list
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
        </a>
      </article>
    </div>
  </div>
</section>

<!-- ══════════ 7. RESIDENTIAL / COMMERCIAL ══════════ -->
<section class="section--tight section bg-2">
  <div class="container">
    <div class="section-head section-head--center reveal">
      <span class="eyebrow eyebrow--center">Two kinds of properties, one standard</span>
      <h2 class="h-section">Residential &amp; commercial grounds</h2>
    </div>
    <div class="duo">
      <article class="duo-panel reveal">
        <img sizes="100vw" srcset="assets/img/proj-02-720.jpg 720w, assets/img/proj-02.jpg 1400w" width="1400" height="845" src="assets/img/proj-02.jpg" alt="Completed residential front yard with walkway and layered planting" loading="lazy">
        <div class="inner">
          <span class="eyebrow">For homeowners</span>
          <h3>Residential Landscaping</h3>
          <p>From curb-appeal refreshes to full backyard transformations, we treat your home like it&rsquo;s our own &mdash; because our name is on the lawn sign.</p>
          <ul><li>Landscape installation</li><li>Weekly care</li><li>Outdoor living</li><li>Irrigation</li><li>Lighting</li></ul>
          <a class="btn btn--light btn--sm" href="/quote">Plan My Yard</a>
        </div>
      </article>
      <article class="duo-panel reveal" data-delay="1">
        <img sizes="100vw" srcset="assets/img/proj-commercial-720.jpg 720w, assets/img/proj-commercial.jpg 1400w" width="1400" height="788" src="assets/img/proj-commercial.jpg" alt="Commercial office entrance with maintained ornamental grass beds" loading="lazy">
        <div class="inner">
          <span class="eyebrow">For businesses &amp; HOAs</span>
          <h3>Commercial Grounds Care</h3>
          <p>Offices, retail, restaurants and communities &mdash; one accountable crew, one monthly invoice, grounds that always look open for business.</p>
          <ul><li>Grounds contracts</li><li>Entry plantings</li><li>Irrigation management</li><li>Seasonal color</li></ul>
          <a class="btn btn--light btn--sm" href="/quote">Request a Proposal</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ══════════ 8. WHY CHOOSE US ══════════ -->
<section class="section">
  <div class="container">
    <div class="why">
      <div>
        <div class="section-head reveal">
          <span class="eyebrow">Why Nature&rsquo;s Preserve</span>
          <h2 class="h-section">Quietly the most requested crew in the county.</h2>
          <p class="lede">We earn work the slow way &mdash; by doing it right, cleaning up after ourselves, and answering the phone. Three quarters of our new clients arrive by referral.</p>
        </div>
        <ol class="why-list">
          <li class="reveal"><h3>One team, start to finish</h3><p>Irrigators, masons and crews all in-house. No subcontractors disappearing mid-project.</p></li>
          <li class="reveal"><h3>Honest, itemised pricing</h3><p>A clear quote on day one &mdash; plant by plant, hour by hour. Not a stack of change-orders later.</p></li>
          <li class="reveal"><h3>Licensed, insured, accountable</h3><p>Fully licensed and insured in the State of Texas. Pull our records &mdash; we&rsquo;ll wait.</p></li>
          <li class="reveal"><h3>Austin-native expertise</h3><p>Caliche soil, summer heat, winter snaps, water restrictions: we work with the climate we live in.</p></li>
        </ol>
      </div>
      <div class="why-side reveal" data-delay="1">
        <img sizes="100vw" srcset="assets/img/svc-hardscape-720.jpg 720w, assets/img/svc-hardscape.jpg 1000w" width="1000" height="558" src="assets/img/svc-hardscape.jpg" alt="Crafted limestone walkway and retaining wall by Nature's Preserve masons" loading="lazy">
        <div class="lic"><span>Fully Insured</span><span>BBB A+ Rated</span><span>Family Owned</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ 9. PROCESS ══════════ -->
<section class="section bg-ink">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">How it works</span>
      <h2 class="h-section">Four steps from first call<br>to finished landscape.</h2>
    </div>
    <div class="process">
      <div class="step reveal"><span class="n">01</span><h3>Walk the property</h3><p>We come out, listen, and read the soil, slope and shade. You get our honest view of what your yard needs &mdash; and what it doesn&rsquo;t.</p></div>
      <div class="step reveal" data-delay="1"><span class="n">02</span><h3>Site visit &amp; quote</h3><p>A clear plan with itemised pricing, and a site-visit date that suits your calendar. You see exactly what you&rsquo;re paying for.</p></div>
      <div class="step reveal" data-delay="2"><span class="n">03</span><h3>Install with care</h3><p>Crews arrive when we say. Materials arrive when we say. The site is cleaned and swept every single evening.</p></div>
      <div class="step reveal" data-delay="3"><span class="n">04</span><h3>Tend &amp; grow</h3><p>Optional care plans for the long haul. We watch your landscape mature and adjust with it, season by season.</p></div>
    </div>
  </div>
</section>

<!-- ══════════ 10. RECENT PROJECTS ══════════ -->
<section class="section">
  <div class="container">
    <div class="section-head-row">
      <div class="section-head reveal">
        <span class="eyebrow">Recent work</span>
        <h2 class="h-section">Projects we&rsquo;re proud of.</h2>
      </div>
      <a class="text-link reveal" href="/gallery">View full gallery
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
      </a>
    </div>
    <div class="proj-grid">
      <a class="proj-card c-7 reveal" href="/gallery" data-lightbox data-cat="residential hardscape" data-title="Hill Country Terrace" data-sub="Barton Creek &middot; Landscape Installation">
        <img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-01-720.jpg 720w, assets/img/proj-01.jpg 1400w" width="1400" height="788" src="assets/img/proj-01.jpg" alt="Limestone terrace with outdoor seating and native plantings at sunset" loading="lazy">
        <span class="cap"><span class="s">Barton Creek &middot; Landscape Installation</span><span class="t">Hill Country Terrace</span></span>
      </a>
      <a class="proj-card c-5 reveal" data-delay="1" href="/gallery" data-lightbox data-cat="residential planting" data-title="Mueller Front Yard" data-sub="Mueller &middot; Planting &amp; Lawn">
        <img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-03-720.jpg 720w, assets/img/proj-03.jpg 1200w" width="1200" height="1440" src="assets/img/proj-03.jpg" alt="Modern front yard with stepping-stone path and layered planting" loading="lazy">
        <span class="cap"><span class="s">Mueller &middot; Planting &amp; Lawn</span><span class="t">Stepping-Stone Approach</span></span>
      </a>
      <a class="proj-card c-4 reveal" href="/gallery" data-lightbox data-cat="residential hardscape" data-title="Limestone Walk &amp; Beds" data-sub="Westlake &middot; Hardscape">
        <img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-05-720.jpg 720w, assets/img/proj-05.jpg 1400w" width="1400" height="1050" src="assets/img/proj-05.jpg" alt="Curved stone walkway through refreshed planting beds" loading="lazy">
        <span class="cap"><span class="s">Westlake &middot; Hardscape</span><span class="t">Limestone Walk &amp; Beds</span></span>
      </a>
      <a class="proj-card c-4 reveal" data-delay="1" href="/gallery" data-lightbox data-cat="residential lighting" data-title="Evening Light Plan" data-sub="Lakeway &middot; Lighting">
        <img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/svc-lighting-720.jpg 720w, assets/img/svc-lighting.jpg 1000w" width="1000" height="558" src="assets/img/svc-lighting.jpg" alt="Warm landscape lighting washing a stone wall and walkway at dusk" loading="lazy">
        <span class="cap"><span class="s">Lakeway &middot; Lighting</span><span class="t">Evening Light Plan</span></span>
      </a>
      <a class="proj-card c-4 reveal" data-delay="2" href="/gallery" data-lightbox data-cat="residential planting" data-title="Shade Garden Refresh" data-sub="Tarrytown &middot; Planting &amp; Mulch">
        <img sizes="(max-width: 760px) 100vw, (max-width: 1100px) 50vw, 40vw" srcset="assets/img/proj-09-720.jpg 720w, assets/img/proj-09.jpg 1200w" width="1200" height="1600" src="assets/img/proj-09.jpg" alt="Shade garden bed with crisp mulch and stone border" loading="lazy">
        <span class="cap"><span class="s">Tarrytown &middot; Planting &amp; Mulch</span><span class="t">Shade Garden Refresh</span></span>
      </a>
    </div>
  </div>
</section>

<!-- ══════════ 11. REVIEWS ══════════ -->
<section class="section bg-2">
  <div class="container">
    <div class="section-head-row">
      <div class="section-head reveal">
        <span class="eyebrow">Client reviews</span>
        <h2 class="h-section">Word travels fast<br>in this town.</h2>
      </div>
      <span class="google-badge reveal"><span class="g">G</span> 4.9 &middot; 180+ Google reviews</span>
    </div>

    <div class="quotes reveal">
      <div class="quote-track">
        <div class="quote-slides">
          <div class="quote">
            <div class="stars" aria-label="5 out of 5 stars"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg></div>
            <blockquote>&ldquo;They rebuilt our entire backyard &mdash; patio, beds, lighting &mdash; and the site was cleaner every evening than when they arrived. Neighbours keep asking who did it.&rdquo;</blockquote>
            <div class="who"><span class="av">MH</span><span><span class="nm">Meredith H.</span><br><span class="mt">Barton Creek &middot; Full backyard build</span></span></div>
          </div>
          <div class="quote">
            <div class="stars" aria-label="5 out of 5 stars"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg></div>
            <blockquote>&ldquo;Fair quote on day one, no surprises on day ninety. The irrigation redesign cut our summer water bill by a third.&rdquo;</blockquote>
            <div class="who"><span class="av">DS</span><span><span class="nm">Daniel &amp; Priya S.</span><br><span class="mt">Mueller &middot; Irrigation &amp; lawn care</span></span></div>
          </div>
          <div class="quote">
            <div class="stars" aria-label="5 out of 5 stars"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg></div>
            <blockquote>&ldquo;They removed two dead oaks over our roof line without a single nervous moment, then sodded and mulched the whole area in a week.&rdquo;</blockquote>
            <div class="who"><span class="av">KL</span><span><span class="nm">Katherine L.</span><br><span class="mt">Westlake &middot; Tree removal &amp; sod</span></span></div>
          </div>
          <div class="quote">
            <div class="stars" aria-label="5 out of 5 stars"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7L2 9.3l7.1-.7z"/></svg></div>
            <blockquote>&ldquo;We manage four properties in Round Rock and Nature&rsquo;s Preserve handles them all. One call, one invoice, always on schedule.&rdquo;</blockquote>
            <div class="who"><span class="av">RT</span><span><span class="nm">Robert T.</span><br><span class="mt">Round Rock &middot; Commercial grounds contract</span></span></div>
          </div>
        </div>
      </div>
      <div class="quote-nav">
        <div class="dots" role="tablist" aria-label="Choose review">
          <button class="is-active" aria-label="Review 1"></button>
          <button aria-label="Review 2"></button>
          <button aria-label="Review 3"></button>
          <button aria-label="Review 4"></button>
        </div>
        <div class="arrows">
          <button class="icon-btn" data-dir="prev" aria-label="Previous review"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m14 6-6 6 6 6"/></svg></button>
          <button class="icon-btn" data-dir="next" aria-label="Next review"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m10 6 6 6-6 6"/></svg></button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ 12. SERVICE AREA ══════════ -->
<section class="section">
  <div class="container">
    <div class="area-grid">
      <div class="reveal">
        <span class="eyebrow">Service area</span>
        <h2 class="h-section" style="margin-top:18px">Rooted in Austin.<br>Reaching across the metro.</h2>
        <p class="lede" style="margin-top:18px">If you&rsquo;re inside our circle, we can be on your property this week. Outside it? Ask anyway &mdash; we travel for the right project.</p>
        <div style="margin-top:28px"><a class="btn btn--ghost" href="/quote">Check My Address</a></div>
      </div>
      <ul class="area-chips reveal" data-delay="1">
        <li>Austin</li><li>Westlake Hills</li><li>Lakeway</li><li>Bee Cave</li><li>Dripping Springs</li>
        <li>Round Rock</li><li>Cedar Park</li><li>Leander</li><li>Pflugerville</li><li>Georgetown</li>
        <li>Buda</li><li>Kyle</li><li>Manor</li><li>Elgin</li>
      </ul>
    </div>
  </div>
</section>

<!-- ══════════ 13. FINAL CTA ══════════ -->
<section class="cta-band">
  <div class="media"><img sizes="100vw" srcset="assets/img/svc-lighting-720.jpg 720w, assets/img/svc-lighting.jpg 1000w" width="1000" height="558" src="assets/img/svc-lighting.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async"></div>
  <div class="container">
    <div class="inner">
      <span class="eyebrow eyebrow--center" style="color:var(--c-bronze-lt)">Ready when you are</span>
      <h2>Start your outdoor project.</h2>
      <p>Tell us what you&rsquo;re dreaming about &mdash; a shade garden, a stone patio, a lawn that finally behaves. We&rsquo;ll walk the property and bring you a plan and a price.</p>
      <div class="row">
        <a class="btn" href="/quote">Request a Quote</a>
        <a class="btn btn--outline-light" href="tel:+15127707949">Call (512) 770-7949</a>
      </div>
      <p class="or">Prefer email? <a href="mailto:hello@naturespreserve.com">hello@naturespreserve.com</a> &mdash; we reply within one business day.</p>
    </div>
  </div>
</section>

</main>

<!-- ══════════ FOOTER ══════════ -->
<?php require __DIR__ . '/includes/footer-2.php'; ?>

<!-- ══════════ MOBILE STICKY CTA ══════════ -->
<div class="sticky-cta" role="region" aria-label="Quick actions">
  <a class="btn btn--ghost btn--sm" href="tel:+15127707949">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
    Call
  </a>
  <a class="btn btn--sm" href="/quote">Request a Quote</a>
</div>

<!-- ══════════ LIGHTBOX ══════════ -->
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
