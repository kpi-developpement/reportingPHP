<?php extract($attributes->props(['icon' => null, 'title', 'hint' => null, 'index' => null]), EXTR_SKIP); ?>
<div <?= e($attributes->merge(['class' => 'u-section-title'])) ?>>
    <h2 class="u-section-title__text">
        <?php if ($index): ?><span class="u-section-title__index"><?= e(str_pad($index, 2, '0', STR_PAD_LEFT)) ?></span><?php endif; ?>
        <?php if ($icon): ?><i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i><?php endif; ?>
        <span class="u-section-title__label"><?= e($title) ?></span>
    </h2>
    <span class="u-section-title__line" aria-hidden="true"></span>
    <?php if ($hint): ?><small class="u-section-title__hint"><?= e($hint) ?></small><?php endif; ?>
</div>
