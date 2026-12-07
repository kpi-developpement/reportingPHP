<?php extract($attributes->props(['items']), EXTR_SKIP); ?>
<?php
    $sum = array_sum(array_column($items, 'value'));
    $offset = 0;
    $gap = count(array_filter($items, function ($i) { return $i['value'] > 0; })) > 1 ? 1.2 : 0; ?>
<div <?= e($attributes->merge(['class' => 'u-donut'])) ?> data-u-donut>
    <svg class="u-donut__svg" viewBox="0 0 120 120" role="img" aria-label="Répartition par type">
        <circle class="u-donut__track" cx="60" cy="60" r="48" pathLength="100" />
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $items; $loop = new Loop($__it); foreach ($__it as $item): $loop->tick(); ?>
            <?php $pct = $sum > 0 ? $item['value'] / $sum * 100 : 0; ?>
            <circle class="u-donut__seg<?= e($pct <= 0 ? ' is-zero' : '') ?>" data-type="<?= e($item['type']) ?>" data-u-donut-seg="<?= e($item['type']) ?>"
                    cx="60" cy="60" r="48" pathLength="100"
                    style="--len: <?= e(max(0, round($pct - $gap, 3))) ?>; --off: <?= e(round(-$offset, 3)) ?>" />
            <?php $offset += $pct; ?>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </svg>
    <div class="u-donut__center" aria-hidden="true">
        <span class="u-donut__center-label" data-u-donut-label>Répartition</span>
        <b class="u-donut__center-value" data-u-donut-value><?= e(count($items)) ?> types</b>
    </div>
</div>
