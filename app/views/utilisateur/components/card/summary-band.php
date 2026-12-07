<?php extract($attributes->props(['totals', 'months' => [], 'year' => null]), EXTR_SKIP); ?>
<?php
    $sum = array_sum(array_column($totals, 'net'));
    $sumBrut = array_sum(array_column($totals, 'brut')); ?>
<section <?= e($attributes->merge(['class' => 'u-kpi u-reveal'])) ?> data-u-summary data-u-border-glow aria-label="Résumé de la période">
    <span class="u-border-glow" aria-hidden="true"></span>
    <span class="u-kpi__orb u-kpi__orb--1" aria-hidden="true"></span>
    <span class="u-kpi__orb u-kpi__orb--2" aria-hidden="true"></span>

    <header class="u-kpi__head">
        <span class="u-kpi__eyebrow">
            <span class="u-kpi__eyebrow-icon" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></span>
            Total net cumulé · <span data-u-summary-period><?= e($totals[0]['periodLabel'] ?? '') ?></span>
        </span>
        <?= component('ui::text.trend', ['data-u-summary-trend' => true]) ?>
    </header>

    <div class="u-kpi__body">
        <div class="u-kpi__main">
                        <div class="u-kpi__amount" style="--n: <?= e(mb_strlen(number_format($sum, 2, ',', ' '))) ?>">
                <?= component('ui::text.odometer', ['value' => $sum, 'data-u-summary-net' => true]) ?>
            </div>
            <dl class="u-kpi__facts">
                <div><dt>Total brut</dt><dd><?= component('ui::text.money', ['value' => $sumBrut, 'data-u-summary-brut' => true]) ?></dd></div>
                <div><dt>Écart brut − net</dt><dd><?= component('ui::text.money', ['value' => $sumBrut - $sum, 'data-u-summary-gap' => true]) ?></dd></div>
                <div><dt>Taux net / brut</dt><dd class="u-num" data-u-summary-rate><?= e($sumBrut > 0 ? number_format($sum / $sumBrut * 100, 1, ',', ' ') : '0,0') ?> %</dd></div>
            </dl>
        </div>

        <div class="u-kpi__split">
            <?= component('u::chart.donut', ['items' => array_map(function ($t) { return ['type' => $t['type'], 'value' => $t['net']]; }, $totals)]) ?>
            <ul class="u-kpi__legend" aria-label="Part de chaque type">
                <?php $__loops[] = isset($loop) ? $loop : null; $__it = $totals; $loop = new Loop($__it); foreach ($__it as $t): $loop->tick(); ?>
                    <?php $pct = $sum > 0 ? $t['net'] / $sum * 100 : 0; ?>
                    <li class="u-kpi__chip" data-type="<?= e($t['type']) ?>" data-u-summary-row="<?= e($t['type']) ?>" tabindex="0" style="--w: <?= e(round($pct / 100, 4)) ?>">
                        <span class="u-kpi__chip-dot" aria-hidden="true"></span>
                        <b><?= e($t['type']) ?></b>
                        <span class="u-num" data-u-summary-pct="<?= e($t['type']) ?>"><?= e(number_format($pct, 1, ',', ' ')) ?> %</span>
                        <span class="u-kpi__chip-bar" aria-hidden="true"><i></i></span>
                    </li>
                <?php endforeach; $loop = array_pop($__loops); ?>
            </ul>
        </div>
    </div>

    <?= component('u::chart.month-bars', ['values' => $months, 'year' => $year]) ?>
</section>
