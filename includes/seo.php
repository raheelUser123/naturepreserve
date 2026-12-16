<?php
$root = 'https://naturespreservelandscaping.com/';
$brand = "Nature's Preserve Landscaping";
$url = $root . ($page === 'index' ? '' : $page);
$org = $root . '#organization';
$graph = [
    ['@type'=>'Organization', '@id'=>$org, 'name'=>$brand, 'url'=>$root, 'logo'=>$root.'assets/img/logo-full.png'],
    ['@type'=>'WebSite', '@id'=>$root.'#website', 'url'=>$root, 'name'=>$brand, 'publisher'=>['@id'=>$org]]
];
if ($page !== 'index') {
    $labels = ['about'=>'About Us','services'=>'Services','gallery'=>'Our Projects','contact'=>'Contact','quote'=>'Request a Quote','privacy'=>'Privacy, Terms & Accessibility'];
    $graph[] = ['@type'=>'BreadcrumbList','itemListElement'=>[
        ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>$root],
        ['@type'=>'ListItem','position'=>2,'name'=>$labels[$page],'item'=>$url]
    ]];
}
if ($page === 'services') {
    foreach ([
    "Lawn Mowing & Maintenance",
    "Planting & Installation",
    "Irrigation & Sprinklers",
    "Tree & Shrub Care",
    "Tree Removal",
    "Tree Trimming & Branch Removal",
    "Hardscaping",
    "Outdoor Lighting",
    "Sod, Turf & Artificial Turf",
    "Seasonal Cleanups",
    "Mulch, Rock & Gravel"
] as $service) {
        $graph[] = ['@type'=>'Service','name'=>$service,'serviceType'=>$service,'url'=>$url,
            'provider'=>['@id'=>$org],'areaServed'=>'Greater Austin, Texas'];
    }
}
$title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
?>
<title><?= $title ?></title>
<meta name="description" content="<?= $description ?>">
<link rel="canonical" href="<?= $url ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= htmlspecialchars($brand) ?>">
<meta property="og:title" content="<?= $title ?>">
<meta property="og:description" content="<?= $description ?>">
<meta property="og:url" content="<?= $url ?>">
<meta property="og:image" content="<?= $root.$image ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $title ?>">
<meta name="twitter:description" content="<?= $description ?>">
<meta name="twitter:image" content="<?= $root.$image ?>">
<script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@graph'=>$graph], JSON_UNESCAPED_SLASHES|JSON_HEX_TAG) ?></script>

