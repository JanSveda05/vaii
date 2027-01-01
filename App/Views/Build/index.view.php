<?php
/** @var \App\Models\Build[] $builds */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>
<div class="catalog-container">
    <h1 class="page-title">PC zostavy</h1>

    <?php if (count($builds) === 0) : ?>
        <div class="catalog-empty-message">
            Zatiaľ nebola vytvorená žiadna zostava.
        </div>
    <?php else : ?>
        <div class="products-grid">
            <?php foreach ($builds as $build) : ?>
                <div class="product-card">
                    <div class="product-info">
                        <div class="product-category">
                            <?= date('j. n. Y H:i', strtotime((string)$build->getCreatedAt())) ?>
                        </div>
                        <div class="product-title">
                            <?= e((string)$build->getName()) ?>
                        </div>
                    </div>
                    <div class="product-card-bottom">
                        <div class="product-price">
                            <?= number_format((float)$build->getPriceTotal(), 2, ',', ' ') ?> €
                        </div>
                        <a href="<?= $link->url('build.detail', ['id' => $build->getId()]) ?>" class="btn btn-secondary">
                            Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>