<?php
/** @var \App\Models\Build[] $builds */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="catalog-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin-bottom: 0;">Moje zostavy</h1>
        <a href="<?= $link->url('build.create') ?>" class="btn btn-primary">+ Nová zostava</a>
    </div>

    <?php if (count($builds) === 0) : ?>
        <div class="catalog-empty-message">
            Zatiaľ nemáš žiadnu uloženú zostavu.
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