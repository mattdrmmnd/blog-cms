<?php
declare(strict_types=1);

$pageTitle = 'ADMIN - Login';
$bodyClass = 'home flex flex-col min-h-screen bg-cover bg-center bg-fixed font-instrument text-white';
$headerMessage = 'LOGIN to get started !';

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/config.session.inc.php';
require_once __DIR__ . '/../includes/login_view.inc.php';

if (isset($_SESSION["user_id"])) {
    
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
    }   

require __DIR__ . '/../includes/head.php';
?>

     <?php // To Top Gradient for background ?>
    <div class="fixed inset-0 top-[30vh] bg-linear-to-t from-[#0C0C0C] from-50% to-transparent to-100%"></div>


    <?php // Footer - flex-1 used in conjunction with body flex to push content downward ?>
    <?php // footer must be under this div ?>
    <?php // flex flex-col lets the section's my-auto center it between the header and the footer ?>
    <div class="flex-1 relative z-10 flex flex-col">

        <?php require __DIR__ . '/../includes/auth_header.php'; ?>

        <section class="w-full max-w-sm mx-auto my-auto p-5">
        <div class="min-h-full bg-black/50 rounded-4xl p-7">

            <div class="flex flex-col gap-3 items-center">
                <h1 class="font-normal text-lg sm:text-lg tracking-wider">ADMIN Login</h1>

                <form action="<?= BASE_URL ?>admin/login_handler.php" method="post" class="flex flex-col gap-4 pb-3 tracking-wider">
                    
                    <?php csrf_field(); ?>

                    <div class="flex flex-col gap-2">
                      <label for="username" class="text-xlight-purple text-sm tracking-wider">Username</label>
                      <input type="text" id="username" name="username" placeholder="username" autocomplete="username" required class="border border-amber-50 bg-white text-gray-500 p-1 rounded-sm">

                      <label for="password" class="text-xlight-purple text-sm tracking-wider mt-4">Password</label>
                      <div class="relative">
                        <input type="password" id="password" name="pwd" placeholder="password" autocomplete="current-password" required class="w-full border border-amber-50 bg-white text-gray-500 p-1 pr-14 rounded-sm [&::-ms-reveal]:hidden">
                        <button type="button" data-password-toggle aria-controls="password" aria-label="Show password" class="absolute right-1 top-1/2 -translate-y-1/2 px-2 text-sm font-semibold text-gray-500 hover:text-light-purple transition-colors cursor-pointer">Show</button>
                      </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <a href="mailto:info@optmzd.net?subject=Admin%20login%20help" class="self-start text-gray-500 text-sm hover:text-white transition-colors tracking-wider">Need help?</a>

                        <div>
                            <label class="flex flex-row items-center gap-2 text-sm tracking-wider cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="h-5 w-5 shrink-0 appearance-none rounded-sm border border-white bg-white bg-center bg-no-repeat bg-contain checked:bg-light-purple cursor-pointer checked:border-0 checked:bg-check focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-xlight-purple"
                                >
                                Keep me logged in
                            </label>
                        </div>

                    </div>
                    
                    <button class="bg-dark-purple hover:bg-xlight-purple transition-colors w-full p-2 pb-3 rounded-full cursor-pointer">Login</button>

                    <?php // Hidden until request_access.php saves requests. Change false to true to show it again ?>
                    <?php if (false): ?>
                    <div class="flex flex-row items-center gap-3" aria-hidden="true">
                        <span class="h-px flex-1 bg-gray-400/40"></span>
                        <span class="test-sm text-gray-400 tracking-wider">or</span>
                        <span class="h-px flex-1 bg-gray-400/40"></span>
                    </div>

                    <a href="<?= BASE_URL ?>admin/request_access.php" class="flex flex-row m-auto text-sm tracking-wider mt-2 hover:text-light-purple">Request access</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="text-center text-xlight-purple font-semibold text-xl tracking-wider">
                <?php
                    check_login_errors();
                ?>
            </div>

        </div>
        </section>
    </div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
