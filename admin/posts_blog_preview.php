<?php

require_once __DIR__ . '/../includes/auth.inc.php';
require_once __DIR__ . '/../includes/dbh.inc.php';
require_once __DIR__ . '/../includes/posts_model.inc.php';
require_once __DIR__ . '/../includes/posts_view.inc.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: ' . BASE_URL . 'admin/posts_blog.php');
    die();
}

if ($_POST === []) {
    http_response_code(413);
    die("The upload is too large (max 8 MB in total).");
}

csrf_verify();

$title = trim($_POST["title"] ?? '');

if  ($title === '') {
    $title = 'Untitled';
}

$body = trim($_POST["body"] ?? '');
$imageAlt = trim($_POST["featured_image_alt"] ?? '');
$imageCaption = trim($_POST["featured_image_caption"] ?? '');

$featuredImage = null;

$publishedAt = null;

if (isset($_GET["id"])) {
    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
    $savedPost = $id ? get_blog_post($pdo, $id) : null;

    if (!$savedPost) {
        http_response_code(404);
        die("No post was found.");
    }

    $publishedAt = $savedPost["published_at"];
    
    if (!isset($_POST["remove_image"])) {
       $featuredImage = $savedPost["featured_image"]; 
    }
}

$post = [
    "title" => $title,
    "body" => $body,
    "published_at" => $publishedAt ?? date('Y-m-d H:i:s'),
    "display_name" => get_display_name($pdo, $_SESSION["user_id"]),
    "featured_image" => $featuredImage,
    "featured_image_alt" => $imageAlt,
    "featured_image_caption" => $imageCaption,
];

$pageTitle = 'Preview: ' . $title;

$activePage = 'writing';

$ariaCurrent = 'true';

$bodyClass = 'flex flex-col min-h-screen font-instrument text-white';

require __DIR__ . '/../includes/head.php';

?>

<?php // Footer - flex-1 used in conjunction with body flex to push content downward ?>
<?php // footer must be under this div ?>
<div class="flex-1">

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <p role="status" class="max-w-4xl mx-auto mt-6 px-5 text-center text-orange-200 tracking-wider">
        Preview only. Nothing has been saved. A newly chosen image won't show here.
    </p>

    <?php require __DIR__ . '/../includes/post_article.php'; ?>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>