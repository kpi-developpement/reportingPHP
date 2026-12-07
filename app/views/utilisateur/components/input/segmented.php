<?php extract($attributes->props(['options', 'selected' => null, 'name', 'tone' => 'dark', 'label' => null]), EXTR_SKIP); ?>
<div <?= e($attributes->merge(['class' => "u-segmented u-segmented--{$tone}"])) ?>
     role="group" <?php if ($label): ?> aria-label="<?= e($label) ?>" <?php endif; ?>
     data-u-segmented="<?= e($name) ?>">
    <?php $__loops[] = isset($loop) ? $loop : null; $__it = $options; $loop = new Loop($__it); foreach ($__it as $option): $loop->tick(); ?>
        <?php $isOn = (string) $option['value'] === (string) ($selected ?? $options[0]['value']); ?>
        <button type="button"
                class="u-segmented__item u-press <?= e($isOn ? 'is-active' : '') ?>"
                data-value="<?= e($option['value']) ?>"
                aria-pressed="<?= e($isOn ? 'true' : 'false') ?>">
            <?php if (isset($option['icon'])): ?><i class="fa-solid <?= e($option['icon']) ?>" aria-hidden="true"></i><?php endif; ?>
            <?php if (isset($option['swatch'])): ?><span class="u-segmented__swatch" style="background: <?= e($option['swatch']) ?>" aria-hidden="true"></span><?php endif; ?>
            <?= e($option['label']) ?>
        </button>
    <?php endforeach; $loop = array_pop($__loops); ?>
</div>
