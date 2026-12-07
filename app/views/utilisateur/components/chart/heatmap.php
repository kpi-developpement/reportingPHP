<?php extract($attributes->props(['types', 'year', 'delay' => 0]), EXTR_SKIP); ?>
<section <?= e($attributes->merge(['class' => 'u-heat u-reveal'])) ?> data-u-heatmap style="--d: <?= e($delay) ?>ms" aria-labelledby="u-heat-title">
    <header class="u-heat__head">
        <span class="u-heat__icon" aria-hidden="true"><i class="fa-solid fa-table-cells"></i></span>
        <div class="u-heat__heading">
            <h3 id="u-heat-title">Carte de chaleur mensuelle</h3>
            <p data-u-heat-caption>Total net · <?= e($year) ?> — plus la case est foncée, plus le mois est fort.</p>
        </div>
        <div class="u-heat__scale" aria-hidden="true">
            <span>Faible</span><span class="u-heat__ramp"></span><span>Fort</span>
        </div>
    </header>

    <div class="u-heat__scroll">
        <table class="u-heat__table">
            <thead>
                <tr>
                    <th scope="col" class="u-heat__corner">Type</th>
                    <?php for ($i = 0; $i < 12; $i++): ?>
                        <th scope="col" data-u-heat-col="<?= e($i) ?>"><?= e(sprintf('M%02d', $i + 1)) ?></th>
                    <?php endfor; ?>
                    <th scope="col" class="u-heat__sumhead">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $__loops[] = isset($loop) ? $loop : null; $__it = array_merge($types, ['TOTAL']); $loop = new Loop($__it); foreach ($__it as $r => $t): $loop->tick(); ?>
                    <tr data-u-heat-row="<?= e($t) ?>" <?php if ($t !== 'TOTAL'): ?> data-type="<?= e($t) ?>" <?php else: ?> class="u-heat__totalrow" <?php endif; ?>>
                        <th scope="row"><span class="u-heat__dot" aria-hidden="true"></span><?= e($t === 'TOTAL' ? 'Total' : $t) ?></th>
                        <?php for ($i = 0; $i < 12; $i++): ?>
                            <td data-u-heat-cell="<?= e($i) ?>" style="--i: <?= e($i + $r * 3) ?>"><span class="u-heat__cell"><b>—</b></span></td>
                        <?php endfor; ?>
                        <td class="u-heat__sum"><b data-u-heat-sum>—</b></td>
                    </tr>
                <?php endforeach; $loop = array_pop($__loops); ?>
            </tbody>
        </table>
    </div>
</section>
