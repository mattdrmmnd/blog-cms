<?php
/** @var array $post */
// Prints one blog post: title, date, byline, featured image with caption, and body.
// Expects $post with the keys title, published_at, display_name, featured_image,
// featured_image_alt, featured_image_caption, and body. Any key may be null except title, published_at, and body.
// Needs BASE_URL (config.php) and post_markdown() (posts_view.inc.php), loaded by the page first.
?>

<section class="flex flex-col max-w-4xl mx-auto mt-10 px-5">
    <div class="mt-4 pb-17">
        <div>
            <h1 class="font-normal text-2xl sm:text-large text-xlight-purple tracking-wider">
                <?= htmlspecialchars($post["title"]) ?>
            </h1>
            <p class="text-sm mt-2 pb-1"><?= date('M j, Y', strtotime($post["published_at"])) ?></p>
            <p class="text-sm mt-2 pb-4">Written by <span class="text-xlight-purple"><?= htmlspecialchars($post["display_name"] ?? 'Matt The Dev') ?></span>.</p>
        </div>

        <?php if ($post["featured_image"]): ?>
            <img src="<?= BASE_URL ?>public/uploads/blog/<?= htmlspecialchars($post["featured_image"]) ?>" alt="<?= htmlspecialchars($post["featured_image_alt"] ?? '') ?>" class="rounded-lg mx-auto"/>

            <?php if ($post["featured_image_caption"]): ?>
                <p class="text-sm text-gray-400 mt-1 text-center">
                    <?= htmlspecialchars($post["featured_image_caption"]) ?>
                </p>
            <?php endif; ?>
            
        <?php endif; ?>

        <div class="post-body max-w-4xl text-xl mt-4 tracking-wider leading-10">
            <?php // No need for htmlspecialchars because the library does the escaping ?>
            <?= post_markdown($post["body"]) ?>
        </div>
    </div>
</section>