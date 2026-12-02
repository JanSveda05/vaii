<?php
/** @var string $name */
/** @var string $email */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="auth-page">
    <div class="auth-box">
        <h1>Registrácia</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form method="post" action="<?= $link->url('auth.register') ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Meno</label>
                <input type="text" id="name" name="name" class="form-control" value="<?= e($name) ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Heslo</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password_confirm" class="form-label">Potvrdenie hesla</label>
                <input type="password" id="password_confirm" name="password_confirm" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Zaregistrovať sa</button>
        </form>

        <div class="mt-3 text-center">
            <a href="<?= $link->url('auth.login') ?>">Už máte účet? Prihláste sa</a>
        </div>
    </div>
</div>