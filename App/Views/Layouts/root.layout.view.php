<?php
/** @var string $contentHTML */
/** @var Framework\Auth\AppUser $user */
/** @var Framework\Support\LinkGenerator $link */
?>

<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= App\Configuration::APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
</head>
<body>

<header class="main-header">
    <div class="logo-container">
        <a href="<?= $link->url('home.index') ?>">
            <img src="<?= $link->asset('images/logo.png') ?>" alt="Logo" class="site-logo">
        </a>
        <span class="site-title">PC Konfigurátor</span>
    </div>

    <input type="checkbox" id="menu-toggle" class="menu-toggle-checkbox">
    <label for="menu-toggle" class="menu-icon">&#9776;</label>

    <div class="header-right">
            <nav class="main-nav">
                <ul>
                    <li>
                        <a href="<?= $link->url('home.index') ?>"
                           class="<?= (!isset($_GET['c']) || $_GET['c'] === 'Home' || $_GET['c'] === 'home') ? 'active' : '' ?>">
                            Domov
                        </a>
                    </li>
                    <li>
                        <a href="<?= $link->url('configurator.index') ?>"
                           class="<?= (isset($_GET['c']) && strtolower($_GET['c']) === 'configurator') ? 'active' : '' ?>">
                            Konfigurátor
                        </a>
                    </li>
                    <li>
                        <a href="<?= $link->url('catalog.index') ?>"
                           class="<?= (isset($_GET['c']) && strtolower($_GET['c']) === 'catalog') ? 'active' : '' ?>">
                            Katalóg
                        </a>
                    </li>
                    <li><a href="#">Komunita</a></li>
                    <?php if ($user->isLoggedIn()): ?>
                        <li><a href="#">Profil</a></li>
                    <?php endif ?>
                </ul>
            </nav>

            <div class="header-auth">
                <?php if ($user->isLoggedIn()): ?>
                    <span class="auth-user-label">Prihlásený: <?= e($user->getName()) ?></span>
                    <form method="post" action="<?= $link->url('auth.logout') ?>" class="logout-form">
                        <button type="submit" class="btn btn-secondary btn-action">Odhlásiť sa</button>
                    </form>
                <?php else: ?>
                    <a href="<?= $link->url('auth.login') ?>" class="btn btn-secondary btn-action">Prihlásiť sa</a>
                <?php endif ?>
            </div>
        </div>
</header>

<?= $contentHTML ?>

<footer class="main-footer">
    <nav class="footer-nav">
        <ul>
            <li><a href="#">O aplikácii</a></li>
            <li><a href="#">Kontakt</a></li>
        </ul>
    </nav>
</footer>

</body>
</html>