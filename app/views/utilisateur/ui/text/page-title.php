<?php extract($attributes->props(['text']), EXTR_SKIP); ?>
<h1 <?= e($attributes->merge(['class' => 'u-page-title'])) ?>>
    <?php $__loops[] = isset($loop) ? $loop : null; $__it = preg_split('/\s+/', trim($text)); $loop = new Loop($__it); foreach ($__it as $word): $loop->tick(); ?>
        <span class="u-word" style="--w: <?= e($loop->index) ?>"><?= e($word) ?></span>
    <?php endforeach; $loop = array_pop($__loops); ?>
</h1>
