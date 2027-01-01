<?php
/** @var \App\Models\Build $build */
/** @var \App\Models\Category[] $categories */
/** @var array<int, \App\Models\Component[]> $componentsByCategory */
/** @var array<int, int> $selected */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */

$isEdit = $build->getId() !== null;
?>
<div class="catalog-container">
    <h1 class="page-title"><?= $isEdit ? 'Upraviť zostavu' : 'Nová PC zostava' ?></h1>

    <?php if (count($errors) > 0) : ?>
        <div class="alert alert-danger" style="margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error) : ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $link->url('build.save') ?>" class="form-card">
        <input type="hidden" name="id" value="<?= (int)$build->getId() ?>">

        <div class="form-group" style="margin-bottom: 20px;">
            <label for="buildName">Názov zostavy</label>
            <input
                type="text"
                id="buildName"
                name="name"
                value="<?= e((string)$build->getName()) ?>"
                maxlength="150"
                required
                class="form-control"
            >
        </div>

        <?php foreach ($categories as $category) : ?>
            <?php
            $catId = $category->getId();
            $options = $componentsByCategory[$catId] ?? [];
            $selectedId = $selected[$catId] ?? 0;
            ?>
            <div class="form-group" style="margin-bottom: 16px;">
                <label for="cat-<?= $catId ?>"><?= e((string)$category->getName()) ?></label>
                <select id="cat-<?= $catId ?>" name="components[<?= $catId ?>]" class="form-control">
                    <option value="">-- Nevybrané --</option>
                    <?php foreach ($options as $component) : ?>
                        <option
                            value="<?= $component->getId() ?>"
                            <?= $selectedId === $component->getId() ? 'selected' : '' ?>
                        >
                            <?= e((string)$component->getName()) ?>
                            (<?= number_format((float)$component->getPrice(), 2, ',', ' ') ?> €)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">Uložiť zostavu</button>
            <a href="<?= $link->url($isEdit ? 'build.detail' : 'build.my', $isEdit ? ['id' => $build->getId()] : []) ?>" class="btn btn-secondary">
                Zrušiť
            </a>
        </div>
    </form>
</div>