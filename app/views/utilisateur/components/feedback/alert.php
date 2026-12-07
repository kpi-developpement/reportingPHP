<?php extract($attributes->props(['type' => 'success', 'message']), EXTR_SKIP); ?>
<div <?= e($attributes->merge(['class' => "u-alert u-alert--{$type}"])) ?> role="<?= e($type === 'error' ? 'alert' : 'status') ?>" data-u-alert>
    <span class="u-alert__text">
        <i class="fa-solid <?= e($type === 'error' ? 'fa-triangle-exclamation' : 'fa-circle-check') ?>" aria-hidden="true"></i>
        <?= e($message) ?>
    </span>
    <button type="button" class="u-alert__close" data-u-alert-close aria-label="Fermer le message">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
</div>
