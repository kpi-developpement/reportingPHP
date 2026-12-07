<?php extract($attributes->props(['icon' => null]), EXTR_SKIP); ?>
<span <?= e($attributes->merge(['class' => 'u-kicker'])) ?>>
    <?php if ($icon): ?><i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i><?php endif; ?>
    <?= e($slot) ?>
</span>
