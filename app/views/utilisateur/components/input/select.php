<?php extract($attributes->props(['options', 'selected' => null, 'tone' => 'dark', 'label']), EXTR_SKIP); ?>
<label class="u-select u-select--<?= e($tone) ?>">
    <span class="u-sr-only"><?= e($label) ?></span>
    <select <?= e($attributes->merge(['class' => 'u-select__field'])) ?>>
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $options; $loop = new Loop($__it); foreach ($__it as $value => $text): $loop->tick(); ?>
            <option value="<?= e($value) ?>" <?= ((string) $value === (string) $selected) ? 'selected' : '' ?>><?= e($text) ?></option>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </select>
    <i class="fa-solid fa-chevron-down u-select__chevron" aria-hidden="true"></i>
</label>
