<?php extract($attributes->props(['value' => 0, 'decimals' => 2, 'currency' => '€']), EXTR_SKIP); ?>
<?php
    $str = number_format((float) $value, $decimals, ',', ' ');
    $chars = preg_split('//u', $str, -1, PREG_SPLIT_NO_EMPTY);
    $digitCount = count(array_filter($chars, 'ctype_digit'));
    $i = 0; ?>
<span <?= e($attributes->merge(['class' => 'u-odo is-idle'])) ?> data-u-odometer data-value="<?= e(round((float) $value, $decimals)) ?>" data-decimals="<?= e($decimals) ?>" aria-label="<?= e($str) ?><?= e($currency ? ' '.$currency : '') ?>" role="text">
    <span class="u-odo__chars" aria-hidden="true"><?php $__loops[] = isset($loop) ? $loop : null; $__it = $chars; $loop = new Loop($__it); foreach ($__it as $c): $loop->tick(); ?><?php if (ctype_digit($c)): ?><span class="u-odo__digit" style="--d: <?= e($c) ?>; --i: <?= e($digitCount - (++$i)) ?>"><span class="u-odo__strip"><span>0</span><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span><span>8</span><span>9</span></span></span><?php else: ?><span class="u-odo__sep <?= e($c === ' ' ? 'is-space' : '') ?>"><?= e($c === ' ' ? ' ' : $c) ?></span><?php endif; ?> <?php endforeach; $loop = array_pop($__loops); ?></span><?php if ($currency): ?><span class="u-odo__currency" aria-hidden="true"><?= e($currency) ?></span><?php endif; ?>
</span>
