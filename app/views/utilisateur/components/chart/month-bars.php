<?php extract($attributes->props(['values' => [], 'year' => null, 'title' => 'Total net par mois']), EXTR_SKIP); ?>
<?php
    $values = array_pad(array_map('floatval', $values), 12, 0.0);
    $max = max(1.0, ...$values);
    $active = array_filter($values, function ($v) { return $v > 0; });
    // Moyenne seulement s'il y a au moins 2 mois (avec 1 seul mois elle vaut ce mois : inutile).
    $avg = count($active) > 1 ? array_sum($active) / count($active) : 0;
    $compact = function (float $n): string {
        $fmt = function ($v) { return rtrim(rtrim(number_format($v, 1, ',', ' '), '0'), ','); };
        return $n >= 1e6 ? $fmt($n / 1e6).' M€' : ($n >= 1e3 ? $fmt($n / 1e3).' k€' : number_format($n, 0, ',', ' ').' €');
    }; ?>
<div <?= e($attributes->merge(['class' => 'u-mbars'])) ?> data-u-mbars data-year="<?= e($year) ?>">
    <div class="u-mbars__head">
        <span class="u-mbars__title"><?= e($title) ?> · <?= e($year) ?></span>
        <span class="u-mbars__meta">
            <?php if ($avg > 0): ?>
                <span class="u-mbars__avgchip"><i class="u-mbars__dash" aria-hidden="true"></i>Moyenne <b class="u-num"><?= e($compact($avg)) ?></b></span>
            <?php endif; ?>
            <span class="u-mbars__hint"><i class="fa-regular fa-hand-pointer" aria-hidden="true"></i> Cliquez un mois</span>
        </span>
    </div>
    <div class="u-mbars__plot" role="group" aria-label="<?= e($title) ?> <?= e($year) ?>">
        <?php if ($avg > 0): ?>
            <span class="u-mbars__avg" style="--y: <?= e(round($avg / $max, 4)) ?>" aria-hidden="true"></span>
        <?php endif; ?>
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $values; $loop = new Loop($__it); foreach ($__it as $i => $v): $loop->tick(); ?>
            <?php $m = sprintf('M%02d', $i + 1); ?>
            <button type="button" class="u-mbars__bar<?= e($v > 0 ? '' : ' is-empty') ?><?= e($v == $max && $v > 0 ? ' is-peak' : '') ?>"
                    data-key="M-<?= e($year) ?>-<?= e($i + 1) ?>" aria-pressed="false"
                    aria-label="<?= e($m) ?> : <?= e(number_format($v, 2, ',', ' ')) ?> €"
                    style="--h: <?= e(round($v / $max, 4)) ?>; --i: <?= e($i) ?>">
                <span class="u-mbars__col"><span class="u-mbars__fill"></span></span>
                <span class="u-mbars__tip u-num"><?= e($compact($v)) ?></span>
                <span class="u-mbars__label"><?= e($m) ?></span>
            </button>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </div>
</div>
