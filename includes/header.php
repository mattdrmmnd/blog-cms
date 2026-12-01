<?php require_once __DIR__ . '/config.php'; ?>
    <header class="max-w-3xl mx-auto px-5 py-3 sm:min-h-40 grid grid-cols-[auto_1fr] items-center gap-y-8 sm:grid-rows-[auto_1fr] sm:gap-y-2">

      <div class="col-start-2 row-start-1 justify-self-end flex items-center gap-2 mb-2 sm:mt-2">

      <?php if (isset($_SESSION["user_id"])) { ?>

        <a class="tracking-wider text-xs hover:text-xlight-purple transition-colors" href="<?= BASE_URL ?>admin/dashboard.php">Admin</a>

        <form action="<?= BASE_URL ?>admin/logout.php" method="post">

          <?php csrf_field(); ?>

          <button type="submit" class="uppercase tracking-wider text-xs bg-black p-2 rounded-sm hover:bg-dark-purple transition-colors">Logout, <span class="text-orange-200 font-semibold"><?= htmlspecialchars($_SESSION["user_username"]) ?></span></button>
        </form>

      <?php } else { ?>

        <a href="<?= BASE_URL ?>admin/login.php" class="uppercase tracking-wider text-xs bg-black p-2 rounded-sm hover:bg-dark-purple transition-colors">Login</a>

      <?php } ?>

      </div>

      <div class="col-start-1 row-start-1 sm:row-start-2 flex">
        <a href="<?= BASE_URL ?>" class="inline-block bg-black/50 rounded-md">
          <img class="h-10 block transition hover:filter-[brightness(0)_saturate(100%)_invert(85%)_sepia(40%)_saturate(600%)_hue-rotate(320deg)]" src="<?= BASE_URL ?>public/images/logo.svg" alt="Matt The Dev Logo" />
        </a>
      </div>

      <?php $ariaCurrent = $ariaCurrent ?? 'page'; ?>
      <nav class="col-span-2 row-start-2 justify-self-center sm:col-span-1 sm:col-start-2 sm:justify-self-end">
        <ul class="tracking-wider flex gap-x-6 gap-y-5 justify-center sm:justify-between flex-wrap">
          <li>
            <a href="<?= BASE_URL ?>post_previews_writing.php" <?= ($activePage ?? '') === 'writing' ? 'aria-current="' . $ariaCurrent . '"' : '' ?> class="hover:text-orange-200 transition-colors p-2 rounded-sm font-semibold aria-[current]:text-orange-200">
             What I'm Writing
            </a>
          </li>

          <li>
            <a href="<?= BASE_URL ?>post_previews_reading.php" <?= ($activePage ?? '') === 'reading' ? 'aria-current="' . $ariaCurrent . '"' : '' ?> class="hover:text-orange-200 transition-colors p-2 rounded-sm font-semibold aria-[current]:text-orange-200">
             What I'm Reading
            </a>
          </li>
        </ul>
      </nav>
    </header>
