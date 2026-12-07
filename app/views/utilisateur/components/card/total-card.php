<?php extract($attributes->props(['total', 'delay' => 0, 'share' => 0]), EXTR_SKIP); ?>
<?php
    $ratio = $total['brut'] > 0 ? $total['net'] / $total['brut'] : 0; ?>
<article class="u-total u-reveal" data-type="<?= e($total['type']) ?>" data-u-total-card data-u-tilt data-u-dark style="--d: <?= e($delay) ?>ms">
    <div class="u-total__inner" data-u-total-inner>

                <div class="u-total__face u-total__face--front">
            <span class="u-total__mesh" aria-hidden="true"></span>
            <span class="u-total__pattern" aria-hidden="true"></span>
            <span class="u-glare" aria-hidden="true"></span>

            <header class="u-total__head">
                <span class="u-total__icon" aria-hidden="true"><i class="fa-solid <?= e($total['icon']) ?>"></i></span>
                <span class="u-total__name">
                    <b><?= e($total['type']) ?></b>
                    <small><?= e($total['label']) ?></small>
                </span>
                <span class="u-total__share u-num" data-u-total-share title="Part du total"><?= e(number_format($share, 1, ',', ' ')) ?> %</span>
            </header>

            <div class="u-total__label">Total net · <span data-u-total-period><?= e($total['periodLabel']) ?></span></div>
            <div class="u-total__amount">
                <?= component('ui::text.odometer', ['value' => $total['net'], 'data-u-total-net' => true]) ?>
            </div>
            <?= component('ui::text.trend', ['class' => 'u-trend--on-color', 'data-u-total-trend' => true]) ?>

            <?= component('u::chart.sparkline', ['type' => $total['type'], 'class' => 'u-total__spark']) ?>

            <button type="button" class="u-total__flip" data-u-flip aria-pressed="false" aria-label="Afficher le détail brut de <?= e($total['type']) ?>">
                <i class="fa-solid fa-rotate" aria-hidden="true"></i> Voir le brut
            </button>
        </div>

                <div class="u-total__face u-total__face--back" aria-hidden="true">
            <span class="u-total__mesh" aria-hidden="true"></span>
            <header class="u-total__head">
                <span class="u-total__icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                <span class="u-total__name"><b><?= e($total['type']) ?></b><small>Détail brut / net</small></span>
            </header>

            <div class="u-total__label">Total brut · <span data-u-total-period><?= e($total['periodLabel']) ?></span></div>
            <div class="u-total__amount u-total__amount--sm">
                <?= component('ui::text.odometer', ['value' => $total['brut'], 'data-u-total-brut' => true]) ?>
            </div>

            <dl class="u-total__details">
                <div><dt>Total net</dt><dd><?= component('ui::text.money', ['value' => $total['net'], 'data-u-total-net-plain' => true]) ?></dd></div>
                <div><dt>Écart brut − net</dt><dd><?= component('ui::text.money', ['value' => $total['brut'] - $total['net'], 'data-u-total-gap' => true]) ?></dd></div>
                <div class="u-total__ratio">
                    <dt>Taux net / brut</dt>
                    <dd><b class="u-num" data-u-total-ratio><?= e(number_format($ratio * 100, 1, ',', ' ')) ?> %</b></dd>
                    <span class="u-total__ratio-bar" aria-hidden="true"><span data-u-total-ratio-bar style="--p: <?= e(round($ratio, 4)) ?>"></span></span>
                </div>
            </dl>

            <button type="button" class="u-total__flip" data-u-flip aria-pressed="true" aria-label="Revenir au total net de <?= e($total['type']) ?>" tabindex="-1">
                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Retour au net
            </button>
        </div>
    </div>
</article>
