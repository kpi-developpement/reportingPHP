<?php extract($attributes->props(['access']), EXTR_SKIP); ?>
<?php $initial = mb_strtoupper(mb_substr($access->displayName, 0, 1)); ?>
<div <?= e($attributes->merge(['class' => 'u-user'])) ?> data-u-user>
    <button type="button" class="u-user__toggle" data-u-user-toggle aria-expanded="false" aria-controls="u-user-panel" aria-haspopup="true">
        <span class="u-user__avatar" aria-hidden="true"><span><?= e($initial) ?></span></span>
        <span class="u-user__who">
            <span class="u-user__name"><?= e($access->displayName) ?></span>
            <span class="u-user__role"><?= e($access->roleLabel) ?></span>
        </span>
        <i class="fa-solid fa-chevron-down u-user__chevron" aria-hidden="true"></i>
    </button>

    <div class="u-user__panel" id="u-user-panel" data-u-user-panel hidden>
        <div class="u-user__head">
            <span class="u-user__avatar u-user__avatar--lg" aria-hidden="true"><span><?= e($initial) ?></span></span>
            <div>
                <div class="u-user__panel-name"><?= e($access->displayName) ?></div>
                <?php component_open('ui::text.badge', ['variant' => 'neutral', 'icon' => 'fa-shield-halved']); ?><?= e($access->roleLabel) ?><?= component_close() ?>
            </div>
        </div>

        <div class="u-user__section">Vos accès</div>
        <ul class="u-user__access">
            <?php $__loops[] = isset($loop) ? $loop : null; $__it = Societes::ALL; $loop = new Loop($__it); foreach ($__it as $key => $meta): $loop->tick(); ?>
                <li class="<?= e($access->can($key) ? 'is-on' : 'is-off') ?>">
                    <i class="fa-solid <?= e($meta['icon']) ?>" aria-hidden="true"></i>
                    <span><?= e($meta['label']) ?></span>
                    <i class="fa-solid <?= e($access->can($key) ? 'fa-circle-check' : 'fa-lock') ?> u-user__state" aria-hidden="true"></i>
                </li>
            <?php endforeach; $loop = array_pop($__loops); ?>
        </ul>

        <form action="<?= e(route('logout')) ?>" method="POST" class="u-user__logout-form">
            <?= csrf_field() ?>
            <button type="submit" class="u-user__logout" data-u-ripple>
                <i class="fa-solid fa-power-off" aria-hidden="true"></i> Se déconnecter
            </button>
        </form>
    </div>
</div>
