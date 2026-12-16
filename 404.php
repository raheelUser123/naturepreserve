<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/includes/gtm-head.php'; ?>
<base href="/">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Page not found — Nature&rsquo;s Preserve Landscaping</title>
<meta name="robots" content="noindex">
<?php require __DIR__ . '/includes/icons.php'; ?>
<link rel="stylesheet" href="assets/css/styles.css?v=2">
</head>
<body>
<?php require __DIR__ . '/includes/gtm-body.php'; ?>
<main style="min-height:100vh;display:grid;place-items:center;padding:80px 24px;text-align:center;background:var(--c-bg)">
  <div style="max-width:560px">
    <img width="480" height="336" srcset="assets/img/logo-mark.webp" src="assets/img/logo-mark.png" alt="Nature&rsquo;s Preserve Landscaping" style="width:72px;height:72px;object-fit:contain;margin:0 auto 28px;display:block">
    <p class="eyebrow" style="margin-bottom:14px">Error 404</p>
    <h1 style="font:500 clamp(34px,5vw,52px)/1.1 var(--f-display);color:var(--c-ink);margin:0 0 16px">This path doesn&rsquo;t lead anywhere.</h1>
    <p style="color:var(--c-ink-2);font-size:17px;line-height:1.65;margin:0 0 32px">The page you were looking for may have been moved or renamed. Let&rsquo;s get you back to familiar ground.</p>
    <p style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a class="btn btn--primary" href="/">Back to Home</a>
      <a class="btn btn--ghost" href="/contact">Contact Us</a>
    </p>
  </div>
</main>
</body>
</html>
