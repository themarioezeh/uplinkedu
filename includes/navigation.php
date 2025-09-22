<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo SITE_URL; ?>/dashboard.php"><?php echo APP_NAME; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (is_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo SITE_URL; ?>/dashboard.php"><?php echo _t('dashboard'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/scholars.php"><?php echo _t('scholars'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/parents.php"><?php echo _t('parents'); ?></a>
                    </li>
                    <?php if (get_current_user_role() === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/users.php"><?php echo _t('manage_users'); ?></a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <!-- Language Switcher -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownLang" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo $AVAILABLE_LANGS[CURRENT_LANG]; ?>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownLang">
                        <?php foreach ($AVAILABLE_LANGS as $lang_code => $lang_name): ?>
                            <li><a class="dropdown-item" href="?lang=<?php echo $lang_code; ?>"><?php echo $lang_name; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php if (is_logged_in()): ?>
                    <li class="nav-item">
                        <span class="navbar-text me-3"><?php echo _t('welcome') . ', ' . sanitize_output($_SESSION['username']); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/logout.php"><?php echo _t('logout'); ?></a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php"><?php echo _t('login'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/register.php"><?php echo _t('register'); ?></a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<?php
// Handle language switching
if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $AVAILABLE_LANGS)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('lang', $_GET['lang'], time() + (86400 * 30), "/"); // 30 days
    // Remove lang from query string and redirect to avoid resubmission on refresh
    $current_url = strtok($_SERVER["REQUEST_URI"], '?');
    $query_params = $_GET;
    unset($query_params['lang']);
    if (!empty($query_params)) {
        $current_url .= '?' . http_build_query($query_params);
    }
    header("Location: " . $current_url);
    exit;
}
?>