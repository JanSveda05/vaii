<?php
/** @var \App\Models\Build $build */
/** @var array<int, array{component: \App\Models\Component, quantity: int}> $items */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>
<div class="catalog-container">
    <div style="margin-bottom: 20px;">
        <a href="<?= $link->url('build.index') ?>" class="btn btn-secondary">← Späť na zostavy</a>
    </div>

    <h1 class="page-title"><?= e((string)$build->getName()) ?></h1>
    <p class="component-name" style="margin-bottom: 20px;">
        Vytvorené: <?= date('j. n. Y H:i', strtotime((string)$build->getCreatedAt())) ?>
    </p>

    <?php if (count($items) === 0) : ?>
        <div class="catalog-empty-message">
            Táto zostava neobsahuje žiadne komponenty.
        </div>
    <?php else : ?>
        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
            <?php foreach ($items as $item) : ?>
                <?php
                $component = $item['component'];
                $quantity = $item['quantity'];
                $linePrice = (float)$component->getPrice() * $quantity;
                ?>
                <div class="product-card" style="flex-direction: row; align-items: center;">
                    <?php if ($component->getImage()) : ?>
                        <img
                            src="<?= $link->asset('uploads/' . $component->getImage()) ?>"
                            alt="<?= e((string)$component->getName()) ?>"
                            class="component-img"
                        >
                    <?php endif; ?>

                    <div class="component-info">
                        <h2><?= e((string)$component->getName()) ?></h2>
                        <div class="component-name">
                            <?= e((string)$component->getManufacturer()) ?>
                            <?php if ($quantity > 1) : ?>
                                · <?= $quantity ?> ks
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="price">
                        <?= number_format($linePrice, 2, ',', ' ') ?> €
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="summary-sidebar" style="max-width: 360px; margin-left: auto;">
        <div class="total-price-box" style="margin-bottom: 0;">
            <span>Celková cena:</span>
            <strong><?= number_format((float)$build->getPriceTotal(), 2, ',', ' ') ?> €</strong>
        </div>
    </div>
</div>