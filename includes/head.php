<?php
// Opens the page: doctype, <head> and the <body> tag
// Set these before including this file:
//   $pageTitle        the <title> text
//   $bodyClass        classes for the <body> tag
//   $pageDescription  optional: the meta description (and og:description)
// Optional, for social cards (post pages only), full URLs built with SITE_URL:
//   $ogUrl            the page's own address; prints the og: tags when set
//   $ogImage          the featured image; adds og:image when set
//   $ogImageAlt       the image's alt text

require_once __DIR__ . '/config.php';

// Defaults for anything the page didn't set (?? also turns null into the default)
$pageTitle = $pageTitle ?? 'Matt The Dev';
$pageDescription = $pageDescription ?? ''; // Google will write the fallback
$ogUrl = $ogUrl ?? '';
$ogImage = $ogImage ?? '';
$ogImageAlt = $ogImageAlt ?? '';
$bodyClass = $bodyClass ?? 'flex flex-col min-h-screen font-instrument text-white';

// Resumes a session only when the browser has one

if (isset($_COOKIE[session_name()])) //PHPSESSID
  {
  require_once __DIR__ . '/../includes/config.session.inc.php';
  }

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>public/favicon.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="darkreader-lock">
    <meta name="color-scheme" content="dark">

    <?php // Social card (Open Graph) tags, set by post pages ?>
    <?php if ($ogUrl !== ''): ?>
      <meta name="twitter:card" content="summary_large_image">
      <meta property="og:type" content="article">
      <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
      <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
      <meta property="og:url" content="<?= htmlspecialchars($ogUrl) ?>">
      
      <?php if ($ogImage !== ''): ?>
        <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
        <meta property="og:image:alt" content="<?= htmlspecialchars($ogImageAlt) ?>">
      <?php endif; ?>
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <?php // Material Symbols: add new icon names to icon_names, comma-separated and in alphabetical order ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=call_made,keep" />

    <?php // Built by Vite: npm run build or npm run watch ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>build/main.css?v=<?= filemtime(__DIR__ . '/../build/main.css') ?>">
    <script type="module" src="<?= BASE_URL ?>build/main.js"></script>

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <?php if ($pageDescription !== ''): ?>
      <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <?php endif; ?>

  </head>
  <body class="<?= htmlspecialchars($bodyClass) ?>">
