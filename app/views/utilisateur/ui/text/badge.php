<?php extract($attributes->props(['variant' => 'neutral', 'icon' => null, 'type' => null]), EXTR_SKIP); ?>
<span <?= e($attributes->merge(['class' => "u-badge u-badge--{$variant}"])) ?> <?php if ($type): ?> data-type="<?= e($type) ?>" <?php endif; ?>>
    <?php if ($variant === 'type'): ?><span class="u-badge__dot" aria-hidden="true"></span><?php endif; ?>
    <?php if ($icon): ?><i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i><?php endif; ?>
    <?= e($slot) ?>
</span>
