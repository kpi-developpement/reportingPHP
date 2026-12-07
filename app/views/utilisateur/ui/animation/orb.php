<?php extract($attributes->props(['chips' => []]), EXTR_SKIP); ?>
<div <?= e($attributes->merge(['class' => 'u-orb'])) ?> aria-hidden="true">
    <div class="u-orb__ring u-orb__ring--1"><span class="u-orb__sat"></span></div>
    <div class="u-orb__ring u-orb__ring--2"><span class="u-orb__sat"></span></div>
    <div class="u-orb__ring u-orb__ring--3"><span class="u-orb__sat"></span></div>
    <div class="u-orb__core">
        <svg viewBox="0 0 120 60" class="u-orb__chart">
            <path d="M4 50 C 20 44, 26 30, 40 34 S 62 18, 74 24 S 96 6, 116 10" />
        </svg>
    </div>
    <?php $__loops[] = isset($loop) ? $loop : null; $__it = $chips; $loop = new Loop($__it); foreach ($__it as $i => $chip): $loop->tick(); ?>
        <span class="u-orb__chip u-orb__chip--<?= e($i + 1) ?>"><b><?= e($chip['value']) ?></b><?= e($chip['label']) ?></span>
    <?php endforeach; $loop = array_pop($__loops); ?>
</div>
