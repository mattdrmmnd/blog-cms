<?php

// True on XAMPP (http://localhost/blog-cms/), false on the live site
// ?? '' gives an empty string instead of a warning if the key is missing
// The parentheses matter: === runs before ?? without them
$isLocal = ($_SERVER["HTTP_HOST"] ?? '') === 'localhost';

// The path the site is served from: /blog-cms/ locally, / on the live site (domain root)
// Build every link and asset path from it so they work from any folder, e.g. admin/
define('BASE_URL', $isLocal ? '/blog-cms/' : '/');

// The scheme and host, no trailing slash. Full URL = SITE_URL . BASE_URL . 'path'
// Only for full addresses an outside service needs (the og: tags in head.php)
// Never built from HTTP_HOST, because the browser controls that value
define('SITE_URL', $isLocal ? 'http://localhost' : 'https://matt-the.dev');
