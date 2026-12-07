<?php extract($attributes->props(['societe' => 'kyntus']), EXTR_SKIP); ?>
<header <?= e($attributes->merge(['class' => 'u-band u-band--'.$societe])) ?> data-u-band>
    <div class="u-band__bg" aria-hidden="true">
        <span class="u-band__grid"></span>
        <span class="u-band__rings"></span>
        <span class="u-band__blob u-band__blob--1"></span>
        <span class="u-band__blob u-band__blob--2"></span>
        <span class="u-band__spot" data-u-band-spot><span class="u-band__spot-grid" data-u-band-spot-grid></span></span>
        <span class="u-band__shine"></span>
    </div>
    <div class="u-band__main"><?= e($slot) ?></div>
    <?php if (isset($aside)): ?>
        <div class="u-band__aside"><?= e($aside) ?></div>
    <?php endif; ?>
</header>
