<?php
/** @var \App\Models\Component[] $components */
/** @var \Framework\Support\LinkGenerator $link */
/** @var bool $isAdmin */

use App\Configuration;

$categoriesList = [];
foreach ($components as $component) {
    $catName = $component->getCategory()?->getName();
    if ($catName && !in_array($catName, $categoriesList, true)) {
        $categoriesList[] = $catName;
    }
}
sort($categoriesList, SORT_NATURAL | SORT_FLAG_CASE);
?>
<div class="catalog-container">
    <div class="catalog-header-bar">
        <h1 class="page-title">Katalóg komponentov</h1>
        <div>
            <?php if ($isAdmin): ?>
                <a href="<?= $link->url('category.index') ?>" class="btn btn-secondary btn-catalog-add me-2">Spravovať kategórie</a>
                <a href="<?= $link->url('catalog.add') ?>" class="btn btn-primary btn-catalog-add">Pridať nový komponent</a>
            <?php endif; ?>
        </div>
    </div>

        <div class="catalog-filter-bar" id="catalogFilterBar">
            <div class="form-group">
                <label for="catalogSearch">Hľadať (názov alebo výrobca)</label>
                <input type="text" id="catalogSearch" class="form-control" placeholder="Napr. Ryzen, AMD, DDR5...">
            </div>

            <div class="form-group">
                <label for="catalogCategory">Kategória</label>
                <select id="catalogCategory" class="form-control">
                    <option value="">Všetky kategórie</option>
                    <?php foreach ($categoriesList as $catName): ?>
                        <option value="<?= e(mb_strtolower($catName)) ?>"><?= e($catName) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="catalogSort">Triedenie</label>
                <select id="catalogSort" class="form-control">
                    <option value="default">Predvolené poradie</option>
                    <option value="price-asc">Cena: od najnižšej</option>
                    <option value="price-desc">Cena: od najvyššej</option>
                    <option value="power-asc">Spotreba: od najnižšej (W)</option>
                    <option value="power-desc">Spotreba: od najvyššej (W)</option>
                    <option value="name-asc">Názov: A – Z</option>
                </select>
            </div>

            <div class="catalog-filter-meta">
                <span id="catalogCount">Zobrazených položiek: <?= count($components) ?></span>
                <button type="button" id="catalogReset" class="btn btn-secondary btn-action">Zrušiť filtre</button>
        </div>
    </div>

    <p id="catalogEmptyMessage" class="catalog-empty-message" hidden>
        Žiadne komponenty nezodpovedajú zadaným filtrom.
    </p>

    <div class="products-grid" id="catalogGrid">
        <?php foreach ($components as $index => $component): ?>
            <?php $categoryName = $component->getCategory()?->getName() ?? 'Nezaradené'; ?>
            <div class="product-card"
                data-order="<?= $index ?>"
                data-name="<?= e(mb_strtolower($component->getName())) ?>"
                data-manufacturer="<?= e(mb_strtolower($component->getManufacturer())) ?>"
                data-category="<?= e(mb_strtolower($categoryName)) ?>"
                data-price="<?= (float) $component->getPrice() ?>"
                data-power="<?= (int) $component->getPowerW() ?>">
                <div class="product-card-top">
                    <?php if ($component->getImage()): ?>
                        <img src="<?= $link->asset(Configuration::UPLOAD_URL . $component->getImage()) ?>" alt="<?= e($component->getName()) ?>" class="product-img">
                    <?php else: ?>
                        <div class="product-img product-img-placeholder">Bez foto</div>
                    <?php endif; ?>

                    <div class="product-info">
                        <div class="product-category"><?= e($component->getCategory()?->getName() ?? 'Nezaradené') ?></div>
                        <div class="product-title"><?= e($component->getName()) ?></div>
                        <div class="product-manufacturer"><?= e($component->getManufacturer()) ?> &bull; <?= e($component->getPowerW()) ?> W</div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="product-card-bottom">
                    <div class="product-price"><?= e($component->getPrice()) ?> €</div>

                    <?php if ($isAdmin): ?>
                    <div class="product-actions">
                        <a href="<?= $link->url('catalog.edit', ['id' => $component->getId()]) ?>" class="btn btn-secondary btn-action">Upraviť</a>

                        <form method="post" action="<?= $link->url('catalog.delete') ?>" class="d-inline" data-confirm="Naozaj chcete zmazať tento komponent?">
                            <input type="hidden" name="id" value="<?= $component->getId() ?>">
                            <button type="submit" class="btn btn-secondary btn-action btn-action-delete">Zmazať</button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="<?= $link->asset('js/catalog-filter.js') ?>" defer></script>