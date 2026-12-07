<?php extract($attributes->props(['icon', 'value', 'label', 'compact' => false]), EXTR_SKIP); ?>
<div <?= e($attributes->merge(['class' => 'u-card u-stat-card'])) ?> data-u-fill tabindex="0">
    <span class="u-stat-card__icon" aria-hidden="true"><i class="fa-solid <?= e($icon) ?>"></i></span>
    <div class="u-stat-card__body">
        <b class="u-stat-card__value u-num <?= e($compact ? 'is-compact' : '') ?>"><?= e($value) ?></b>
        <span class="u-stat-card__label"><?= e($label) ?></span>
    </div>
    <i class="fa-solid fa-arrow-trend-up u-stat-card__deco" aria-hidden="true"></i>
</div>
