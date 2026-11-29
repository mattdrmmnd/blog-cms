<?php
// Header for the logged-out admin pages (login, request access)
// Set $headerMessage before including this file: the note shown top right
require_once __DIR__ . '/config.php';

$headerMessage = $headerMessage ?? '';
?>
        <header class="max-w-5xl mx-auto px-5 py-3 w-full flex items-center justify-between gap-4">
            <a href="<?= BASE_URL ?>" class="bg-black/50 rounded-md"><img class="h-10 block transition hover:filter-[brightness(0)_saturate(100%)_invert(85%)_sepia(40%)_saturate(600%)_hue-rotate(320deg)]" src="<?= BASE_URL ?>public/images/logo.svg" alt="Matt The Dev Logo" /></a>

            <p class="mb-2 sm:mt-2 tracking-wider text-xs bg-black p-2 rounded-sm"><?= htmlspecialchars($headerMessage) ?></p>
        </header>
