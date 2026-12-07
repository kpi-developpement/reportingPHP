<?php extract($attributes->props(['value' => null, 'animate' => false, 'empty' => '—']), EXTR_SKIP); ?>
<?php if ($value === null): ?>
    <span <?= e($attributes->merge(['class' => 'u-money u-money--empty'])) ?>><?= e($empty) ?></span>
<?php else: ?>
    <span <?= e($attributes->merge(['class' => 'u-money u-num'])) ?>><span
        <?php if ($animate): ?> data-u-count="<?= e(round((float) $value, 2)) ?>" <?php endif; ?>
        data-u-money><?= e($animate ? '0,00' : number_format((float) $value, 2, ',', ' ')) ?></span><span class="u-money__currency">€</span></span>
<?php endif; ?>
