<header class="myp-head">
<a href="<?= $_SESSION['domain'] ?>/home" class="logo"><img src="<?= $GLOBALS['config']['base_path'] ?>/assets/img/client-logo.webp"></a>
    <h1><span>my</span>Admin Panel</h1>
    <a href="<?= $_SESSION['domain'] ?>/admin" target="_blank" class="myp-head-url"><span><?= $_SERVER["HTTP_HOST"] ?></span></a>
    <?php if(isset($_SESSION['user'])): ?><a href="<?= $GLOBALS['config']['base_path'] ?>/logout" class="btn-logout"><i class="ri-close-circle-line"></i> <span>Odjavite se</span></a> <?php endif; ?>
</header>
<input type="hidden" id="main_project_location" value="<?= $GLOBALS['main_project_location'] ?>">
<input type="hidden" id="main_project_url" value="<?= $GLOBALS['main_project_url'] ?>">