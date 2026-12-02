<?php
/** @var string $email */
/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="auth-page">
    <div class="auth-box">
        <h1>Prihlásenie</h1>

        <?php if ($message !== null): ?>
            <div class="alert alert-danger"><?= e($message) ?></div>
        <?php endif ?>

        <form method="post" action="<?= $link->url('auth.login') ?>">
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Heslo</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Prihlásiť sa</button>

            <div class="mt-3 text-center">
                <a href="<?= $link->url('auth.register') ?>">Nemáte účet? Zaregistrujte sa</a>
            </div>
        </form>

        <div class="mt-3 text-center">
            <a href="<?= $link->url('home.index') ?>">Späť na hlavnú stránku</a>
        </div>
    </div>
</div>