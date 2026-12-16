<!doctype html>
<html lang="en">
<head>
<?php require __DIR__ . '/includes/gtm-head.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
$page = 'quote';
$title = "Get a Landscaping Quote | Nature’s Preserve Landscaping";
$description = "Request a landscaping quote for your Greater Austin property. Choose a service, share project details and suggest a date for a visit.";
$image = 'assets/img/svc-hardscape.jpg';
require __DIR__ . '/includes/seo.php';
?>
<?php require __DIR__ . '/includes/icons.php'; ?>



<link rel="stylesheet" href="assets/css/styles.css?v=2">
</head>
<body>
<?php require __DIR__ . '/includes/gtm-body.php'; ?>
<a class="skip-link" href="#main">Skip to contentS</a>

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

<?php require __DIR__ . '/includes/header-5.php'; ?>

<nav class="mobile-nav" id="mobileNav" aria-label="Mobile">
  <a class="m-link" href="/"><span class="n">01</span>Home</a>
  <a class="m-link" href="/about"><span class="n">02</span>About Us</a>
  <a class="m-link" href="/services"><span class="n">03</span>Services</a>
  <a class="m-link" href="/gallery"><span class="n">04</span>Our Projects</a>
  <a class="m-link" href="/contact"><span class="n">05</span>Contact</a>
  <div class="m-cta">
    <a class="btn btn--block" href="/quote">Request a Quote</a>
    <a class="btn btn--ghost btn--block" href="tel:+15127707949">Call (512) 770-7949</a>
  </div>
  <div class="m-meta"><span>Mon&ndash;Sat &middot; 7am&ndash;6pm</span><span>Free on-site estimates</span></div>
</nav>

<main id="main">

<section class="page-hero page-hero--photo">
  <div class="hero-media"><img width="1344" height="768" fetchpriority="high" src="assets/img/proj-04.jpg" alt="Completed limestone patio and planting at a Nature's Preserve project" decoding="async"></div>
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="sep">/</span><span>Request a Quote</span></nav>
    <span class="eyebrow" style="color:var(--c-bronze-lt)">Free &middot; No obligation</span>
    <h1 class="h-display">Request a Quote</h1>
    <p class="lede" style="margin-top:18px">Tell us about your property and pick a time that suits you &mdash; we&rsquo;ll walk it, measure it, and bring you a clear, itemised plan and price.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="side-layout">

      <!-- ── FORM ── -->
      <div class="form-card reveal">
        <form data-form="quote" method="post" action="/form-handler" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="form_type" value="quote">
          <input type="hidden" name="loaded_at" value="0">
          <input type="text" name="website_trap" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
          <div class="form-grid">
            <div class="field">
              <label for="q-name">Full name <span class="req">*</span></label>
              <input class="control" id="q-name" name="full_name" type="text" autocomplete="name" placeholder="Jordan Avery" required>
              <span class="msg" data-err="Please enter your full name."></span>
            </div>
            <div class="field">
              <label for="q-phone">Phone number <span class="req">*</span></label>
              <input class="control" id="q-phone" name="phone" type="tel" autocomplete="tel" placeholder="(512) 555-0000" required>
              <span class="msg" data-err="Enter a valid 10-digit phone number."></span>
            </div>
            <div class="field span-2">
              <label for="q-email">Email address <span class="req">*</span></label>
              <input class="control" id="q-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
              <span class="msg" data-err="Enter a valid email address."></span>
            </div>

            <fieldset class="field span-2" style="border:0;padding:0;margin:0">
              <legend class="label" style="padding:0">Property type <span class="req">*</span></legend>
              <div class="segmented" role="radiogroup" aria-label="Property type">
                <input type="radio" id="q-res" name="property_type" value="Residential" checked>
                <label for="q-res">Residential</label>
                <input type="radio" id="q-com" name="property_type" value="Commercial">
                <label for="q-com">Commercial</label>
              </div>
            </fieldset>

            <div class="field span-2">
              <label for="q-service">Service required <span class="req">*</span></label>
              <select class="control" id="q-service" name="service" required>
                <option value="" selected>Choose a service&hellip;</option>
                <option>Lawn Mowing &amp; Maintenance</option>
                <option>Planting &amp; Installation</option>
                <option>Irrigation &amp; Sprinklers</option>
                <option>Tree &amp; Shrub Care</option>
                <option>Tree Removal</option>
                <option>Tree Trimming &amp; Branch Removal</option>
                <option>Hardscaping (Patios, Walkways, Walls)</option>
                <option>Outdoor Lighting</option>
                <option>Sod / Turf / Artificial Turf</option>
                <option>Seasonal Cleanups</option>
                <option>Mulch, Rock &amp; Gravel</option>
                <option>Multiple / Not sure yet</option>
              </select>
              <span class="msg" data-err="Please choose the service you need."></span>
            </div>

            <div class="field">
              <label for="q-addr">Property address <span class="req">*</span></label>
              <input class="control" id="q-addr" name="address" type="text" autocomplete="street-address" placeholder="1204 Barton Hills Dr" required>
              <span class="msg" data-err="Please enter the property address."></span>
            </div>
            <div class="field">
              <label for="q-zip">ZIP code <span class="req">*</span></label>
              <input class="control" id="q-zip" name="zip" inputmode="numeric" pattern="[0-9]{5}" placeholder="78704" required>
              <span class="msg" data-err="Enter a 5-digit ZIP."></span>
            </div>

            <div class="field span-2">
              <label for="q-desc">Project description</label>
              <textarea class="control" id="q-desc" name="description" placeholder="Tell us what you have in mind — the space, the problems, the dream. Rough is fine."></textarea>
              <span class="hint">A sentence or two helps us bring the right people and tools to the visit.</span>
            </div>

            <div class="field">
              <label for="q-date">Preferred site-visit date <span class="req">*</span></label>
              <input class="control" id="q-date" name="visit_date" type="date" required>
              <span class="msg" data-err="Pick a date for the site visit."></span>
            </div>
            <div class="field">
              <label for="q-time">Preferred time</label>
              <select class="control" id="q-time" name="visit_time">
                <option value="" selected>Any time</option>
                <option>Morning &middot; 7&ndash;10am</option>
                <option>Midday &middot; 10am&ndash;1pm</option>
                <option>Afternoon &middot; 1&ndash;4pm</option>
                <option>Evening &middot; 4&ndash;6pm</option>
              </select>
            </div>

            <div class="field span-2">
              <span class="label">Upload project photos <span class="hint">(optional but helpful)</span></span>
              <div class="dropzone" id="q-dz" tabindex="0" role="button" aria-label="Upload project photos">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m0 0 4 4m-4-4L8 8"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/></svg>
                <span class="dz-title">Drag photos here, or tap to browse</span>
                <span class="dz-sub">Up to 6 photos &middot; JPG or PNG &middot; 10&nbsp;MB each</span>
                <input type="file" id="q-photos" name="photos[]" accept="image/*" multiple hidden>
              </div>
              <div class="dz-files" data-list=".dz-files" aria-live="polite"></div>
            </div>

            <div class="field span-2">
              <label class="check" for="q-tips">
                <input type="checkbox" id="q-tips" name="tips">
                <span class="box" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5l5 5L20 6.5"/></svg></span>
                <span>Email me seasonal care tips for Austin landscapes (about one per month, unsubscribe anytime).</span>
              </label>
            </div>

            <div class="span-2">
              <button class="btn btn--block" type="submit">Send My Request</button>
              <p class="qq-note" style="margin-top:14px;justify-content:center">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></svg>
                Your details stay with us. We confirm every site visit within one business day.
              </p>
            </div>
          </div>
        </form>

        <div class="form-success" role="status">
          <div class="ring"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5l5 5L20 6.5"/></svg></div>
          <h2 class="h-card" style="font-size:1.7rem">Request received &mdash; thank you.</h2>
          <p class="lede" style="margin:14px auto 0">We&rsquo;ll confirm your site-visit date by phone or email within one business day. If it&rsquo;s urgent, call us at <a href="tel:+15127707949" style="color:var(--c-bronze-dk);font-weight:700">(512) 770-7949</a>.</p>
          <div style="margin-top:28px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn--ghost" href="/">Back to Home</a>
            <a class="btn" href="/gallery">Browse Our Work</a>
          </div>
        </div>
      </div>

      <!-- ── SIDEBAR ── -->
      <aside class="side-card reveal" data-delay="1">
        <h2>What happens next</h2>
        <ol class="steps">
          <li><span class="n">1</span><span><span class="t">We confirm your visit</span><span class="d">A real person calls or emails within one business day to lock in your date and time.</span></span></li>
          <li><span class="n">2</span><span><span class="t">We walk the property</span><span class="d">20&ndash;30 minutes on site. We listen, measure, and read the soil, slope and shade.</span></span></li>
          <li><span class="n">3</span><span><span class="t">You get a clear quote</span><span class="d">An itemised plan and price within 48 hours of the visit. No pressure, ever.</span></span></li>
        </ol>
        <div class="divider"></div>
        <div class="call-line">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span>
          <span><span class="num"><a href="tel:+15127707949">(512) 770-7949</a></span><br><span class="sub">Mon&ndash;Sat &middot; 7am&ndash;6pm</span></span>
        </div>
        <div class="divider"></div>
        <p style="font-size:13.5px;line-height:1.7;color:var(--c-ink-3)">Serving Austin, Westlake, Lakeway, Bee Cave, Dripping Springs, Round Rock, Cedar Park, Leander, Pflugerville &amp; Georgetown. Outside the circle? Ask anyway.</p>
      </aside>

    </div>
  </div>
</section>

<section class="cta-band">
  <div class="media"><img sizes="100vw" srcset="assets/img/svc-hardscape-720.jpg 720w, assets/img/svc-hardscape.jpg 1000w" width="1000" height="558" src="assets/img/svc-hardscape.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async"></div>
  <div class="container">
    <div class="inner">
      <span class="eyebrow eyebrow--center" style="color:var(--c-bronze-lt)">Not a form person?</span>
      <h2>Just call us. We like talking yards.</h2>
      <p>Twenty minutes on the phone often answers half your questions before we ever visit.</p>
      <div class="row"><a class="btn" href="tel:+15127707949">Call (512) 770-7949</a><a class="btn btn--outline-light" href="mailto:hello@naturespreserve.com">Email Instead</a></div>
    </div>
  </div>
</section>

</main>

<?php require __DIR__ . '/includes/footer-1.php'; ?>

<div class="sticky-cta" role="region" aria-label="Quick actions">
  <a class="btn btn--ghost btn--sm" href="tel:+15127707949"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>Call</a>
  <a class="btn btn--sm" href="/quote">Request a Quote</a>
</div>

<script src="assets/js/main.js?v=3"></script>
<script>
  /* dropzone opens file dialog on click / keyboard */
  (function(){
    var dz = document.getElementById('q-dz');
    var input = document.getElementById('q-photos');
    if (!dz || !input) return;
    dz.addEventListener('click', function(){ input.click(); });
    dz.addEventListener('keydown', function(e){ if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
    /* min date = today */
    var d = document.getElementById('q-date');
    if (d) d.min = new Date().toISOString().split('T')[0];
  })();
</script>
</body>
</html>
