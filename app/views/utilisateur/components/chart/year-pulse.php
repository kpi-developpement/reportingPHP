<?php extract($attributes->props(['year' => null]), EXTR_SKIP); ?>
<?php $initials = ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D']; ?>
<div <?= e($attributes->merge(['class' => 'u-pulse'])) ?> data-u-pulse data-year="<?= e($year) ?>">
    <div class="u-pulse__stage" data-u-pulse-stage>
        <svg class="u-pulse__svg" viewBox="0 0 300 92" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="u-pulse-fill" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#fff" stop-opacity="0.34" />
                    <stop offset="1" stop-color="#fff" stop-opacity="0" />
                </linearGradient>
            </defs>
            <g class="u-pulse__rules">
                <line x1="0" x2="300" y1="23" y2="23" /><line x1="0" x2="300" y1="46" y2="46" /><line x1="0" x2="300" y1="69" y2="69" />
            </g>
            <path class="u-pulse__area" data-u-pulse-area fill="url(#u-pulse-fill)" d="" />
            <path class="u-pulse__glow" data-u-pulse-glow d="" />
            <path class="u-pulse__line" data-u-pulse-line d="" />
        </svg>
        <span class="u-pulse__cursor" data-u-pulse-cursor aria-hidden="true"><i></i></span>
        <span class="u-pulse__peak" data-u-pulse-peak aria-hidden="true"><i class="fa-solid fa-star"></i></span>
        <div class="u-pulse__hits" role="group" aria-label="Mois de <?= e($year) ?>">
            <?php $__loops[] = isset($loop) ? $loop : null; $__it = $initials; $loop = new Loop($__it); foreach ($__it as $i => $letter): $loop->tick(); ?>
                <button type="button" class="u-pulse__hit" data-i="<?= e($i) ?>" aria-label="<?= e(sprintf('M%02d', $i + 1)) ?>"></button>
            <?php endforeach; $loop = array_pop($__loops); ?>
        </div>
    </div>
    <div class="u-pulse__months" aria-hidden="true">
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $initials; $loop = new Loop($__it); foreach ($__it as $i => $letter): $loop->tick(); ?><span data-i="<?= e($i) ?>"><?= e($letter) ?></span><?php endforeach; $loop = array_pop($__loops); ?>
    </div>
    <div class="u-pulse__foot">
        <span class="u-pulse__readout"><small data-u-pulse-k>Pic</small> <b class="u-num" data-u-pulse-v>—</b></span>
        <span class="u-pulse__trend" data-u-pulse-trend></span>
    </div>
</div>
