<?php extract($attributes->props(['quality', 'delay' => 0]), EXTR_SKIP); ?>
<?php
    $q = $quality;
    $pct = function ($v) { return rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ','); };
    $cq = $q['available'] ? max(0, min(100, (float) $q['cq'])) : 0; ?>
<article class="u-quality u-reveal" data-type="<?= e($q['type']) ?>" data-u-spotlight data-u-border-glow style="--d: <?= e($delay) ?>ms">
    <span class="u-border-glow" aria-hidden="true"></span>
    <span class="u-quality__halo" aria-hidden="true"></span>

    <header class="u-quality__head">
        <span class="u-quality__icon" aria-hidden="true"><i class="fa-solid <?= e($q['icon']) ?>"></i></span>
        <span class="u-quality__name">
            <b><?= e($q['type']) ?></b>
            <small><?= e($q['label']) ?></small>
        </span>
        <?php if ($q['available'] && $q['showCq']): ?>
            <span class="u-quality__gauge" title="Taux de contrôle qualité : <?= e($pct($q['cq'])) ?> %" style="--p: <?= e($cq) ?>">
                <svg viewBox="0 0 44 44" aria-hidden="true">
                    <circle class="u-quality__gauge-track" cx="22" cy="22" r="18" pathLength="100" />
                    <circle class="u-quality__gauge-value" cx="22" cy="22" r="18" pathLength="100" />
                </svg>
                <span class="u-quality__gauge-text"><b class="u-num"><?= e($pct($q['cq'])) ?></b><small>% CQ</small></span>
            </span>
        <?php endif; ?>
    </header>

    <?php if ($q['available']): ?>
        <dl class="u-quality__rows">
            <div class="u-quality__row"><dt>Total</dt><dd><?= component('ui::text.money', ['value' => $q['total']]) ?></dd></div>
            <?php if ($q['showMateriel']): ?>
                <div class="u-quality__row"><dt>Matériel</dt><dd><?= component('ui::text.money', ['value' => $q['materiel']]) ?></dd></div>
                <div class="u-quality__row"><dt>Total − Matériel</dt><dd><?= component('ui::text.money', ['value' => $q['totalMinusMateriel']]) ?></dd></div>
            <?php endif; ?>
            <?php if ($q['showCq']): ?>
                <div class="u-quality__row"><dt>MT après CQ</dt><dd><?= component('ui::text.money', ['value' => $q['mtApresCq']]) ?></dd></div>
            <?php endif; ?>
            <div class="u-quality__row"><dt>MT facturé</dt><dd><?= component('ui::text.money', ['value' => $q['mtFacture']]) ?></dd></div>
        </dl>

        <?php
            $state = $q['delta'] === null ? 'empty' : ($q['delta'] < 0 ? 'negative' : 'positive');
            $icon = ['negative' => 'fa-arrow-trend-down', 'positive' => 'fa-arrow-trend-up', 'empty' => 'fa-minus'][$state];
            $hint = ['negative' => 'Facturé au-dessus du montant après CQ', 'positive' => 'Montant après CQ au-dessus du facturé', 'empty' => 'MT facturé non renseigné'][$state]; ?>
        <div class="u-quality__delta is-<?= e($state) ?>">
            <span class="u-quality__delta-icon" aria-hidden="true"><i class="fa-solid <?= e($icon) ?>"></i></span>
            <span class="u-quality__delta-text">
                <b>Delta</b>
                <small><?= e($hint) ?></small>
            </span>
            <?= component('ui::text.money', ['value' => $q['delta'], 'animate' => $q['delta'] !== null, 'class' => 'u-quality__delta-value']) ?>
        </div>
    <?php else: ?>
        <div class="u-quality__empty">
            <span class="u-quality__empty-icon" aria-hidden="true"><i class="fa-regular fa-folder-open"></i></span>
            <p>Aucun export <b><?= e($q['type']) ?></b> importé pour le calcul.</p>
        </div>
    <?php endif; ?>
</article>
