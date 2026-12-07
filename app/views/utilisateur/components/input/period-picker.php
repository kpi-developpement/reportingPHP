<?php extract($attributes->props(['options']), EXTR_SKIP); ?>
<div <?= e($attributes->merge(['class' => 'u-period'])) ?> data-u-period>
    <button type="button" class="u-period__toggle u-press" data-u-period-toggle
            aria-expanded="false" aria-controls="u-period-menu" aria-haspopup="true">
        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
        <span data-u-period-current><?= e($options[0]['label'] ?? 'Période') ?></span>
        <i class="fa-solid fa-chevron-down u-period__chevron" aria-hidden="true"></i>
    </button>

    <div class="u-period__menu" id="u-period-menu" data-u-period-menu role="menu" hidden>
        <span class="u-period__title">Choisir une période</span>
        <div class="u-period__grid">
            <?php $__loops[] = isset($loop) ? $loop : null; $__it = $options; $loop = new Loop($__it); foreach ($__it as $option): $loop->tick(); ?>
                <button type="button" role="menuitemradio"
                        class="u-period__option <?= e($loop->first ? 'is-active is-year' : '') ?>"
                        aria-checked="<?= e($loop->first ? 'true' : 'false') ?>"
                        data-key="<?= e($option['key']) ?>"><?= e($option['label']) ?></button>
            <?php endforeach; $loop = array_pop($__loops); ?>
        </div>
    </div>
</div>
