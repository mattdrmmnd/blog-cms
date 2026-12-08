<?php
$bodyClass = 'flex flex-col min-h-screen font-instrument text-white';

$activePage = 'writing';
$ariaCurrent = 'true';

require_once __DIR__ . '/includes/dbh.inc.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/posts_model.inc.php';
require_once __DIR__ . '/includes/posts_view.inc.php';

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

$post = $id ? get_published_post($pdo, $id) : null;

if (!$post) {
      http_response_code(404);
      die("Post not found.");
}

$pageTitle = $post["title"] . ' - Matt The Dev';

$pageDescription = post_excerpt($post["body"], 155);

$ogImage = $post["featured_image"] ? SITE_URL . BASE_URL . 'public/uploads/blog/' . $post["featured_image"] : null;

$ogImageAlt = $post["featured_image_alt"];

$ogUrl = SITE_URL . BASE_URL . 'post_writing.php?id=' . $post["id"];

$morePosts = get_more_posts($pdo, $post["id"]);

require __DIR__ . '/includes/head.php';

?>

    <?php // Footer - flex-1 used in conjunction with body flex to push content downward ?>
    <?php // footer must be under this div ?>
    <div class="flex-1">

    <?php require __DIR__ . '/includes/header.php'; ?>
      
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

    <?php // Share Button ?>
    <section class="flex flex-col max-w-4xl mx-auto mt-3 pb-27 px-5">

      
      <div class="flex flex-row justify-end gap-2 items-center py-12 border-t-[0.25px] border-solid border-gray-800 tracking-wider">
        <p class="flex self-end">Share:</p>
        <button type="button" id="share-icon" aria-label="Share this post" class="flex pt-1 cursor-pointer rounded-sm transition hover:filter-[brightness(0)_saturate(100%)_invert(100%)_sepia(58%)_saturate(2717%)_hue-rotate(211deg)_brightness(105%)_contrast(107%)]">
          <img src="<?= BASE_URL ?>public/images/share_icon.svg" alt="" class="h-6" />
        </button>
      </div>

      <?php // Toast Message ?> 
      <div id="share-toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-orange-200 text-darkest-purple px-4 py-2 rounded-md opacity-0 pointer-events-none transition-opacity duration-300">
      </div>

      <?php if ($morePosts): ?>
        <h3 class="uppercase font-bold tracking-wider pb-6">More Posts</h3>
        <ul>
          
          <?php foreach ($morePosts as $morePost): ?>

            <li class="flex flex-col sm:flex-row justify-between border-b-[0.25px] border-solid border-gray-800 py-4">
              <a href="<?= BASE_URL ?>post_writing.php?id=<?= $morePost["id"] ?>">
                
                <p class="text-xlight-purple hover:text-light-purple text-xl">
                  <?= htmlspecialchars($morePost["title"]) ?>
                </p>
              
              </a>
              
              <p class="text-base"><?= date('M j, Y', strtotime($morePost["published_at"])) ?></p>
            </li>

          <?php endforeach; ?>

        </ul>
      <?php endif; ?>

    </section>
  </div>

    <script>
      const shareIcon = document.getElementById('share-icon');
      const toast = document.getElementById('share-toast');

      function showToast(message) {
        toast.textContent = message;
        toast.classList.remove('opacity-0');
        toast.classList.add('opacity-100');
        setTimeout(() => {
          toast.classList.remove('opacity-100');
          toast.classList.add('opacity-0');
        }, 2000);
      }

      shareIcon.addEventListener('click', async () => {
        const shareData = {
          title: document.title,
          url: window.location.href,
        };
        
        // If the browser supports the Web Share API
        if (navigator.share) { 

        // .share connects to the OS's default share options aka (Share Sheet).
        // .share is also called the Web Share API
          try {
            // Wait to see if user picks something or dismisses it
            await navigator.share(shareData);
          } catch (err) {
            // If the user cancels the share sheet, do nothing
            if (err.name !== 'AbortError') console.error(err);
          }
        } else {
          try {
            await navigator.clipboard.writeText(window.location.href);
            showToast('Link copied');
          } catch (err) {
            // Log error instead of letting it fail in silence
            console.error('Copy failed:', err);
          }
        }
      });
    </script>

<?php require __DIR__ . '/includes/footer.php'; ?>
