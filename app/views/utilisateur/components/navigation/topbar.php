<?php extract($attributes->props(['access', 'active' => null]), EXTR_SKIP); ?>
<?php
    $links = [['key' => 'home', 'label' => 'Accueil', 'icon' => 'fa-house', 'href' => route('exports.choix')]];
    foreach (Societes::ALL as $key => $meta) {
        if ($access->can($key)) {
            $links[] = ['key' => $key, 'label' => $meta['label'], 'icon' => $meta['icon'], 'href' => route('exports.index', ['societe' => $key])];
        }
    } ?>
<header class="u-topbar" data-u-topbar>
    <span class="u-topbar__beam" aria-hidden="true"></span>

    <?= component('u::navigation.brand', []) ?>

    <nav class="u-topbar__nav" aria-label="Navigation principale" data-u-nav>
        <span class="u-topbar__indicator" data-u-nav-indicator aria-hidden="true"></span>
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $links; $loop = new Loop($__it); foreach ($__it as $link): $loop->tick(); ?>
            <a href="<?= e($link['href']) ?>"
               class="u-topbar__link u-topbar__link--<?= e($link['key']) ?> <?= e($active === $link['key'] ? 'is-active' : '') ?>"
               <?php if ($active === $link['key']): ?> aria-current="page" <?php endif; ?>>
                <span class="u-topbar__icon" aria-hidden="true"><i class="fa-solid <?= e($link['icon']) ?>"></i></span>
                <span class="u-topbar__label"><?= e($link['label']) ?></span>
            </a>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </nav>

    <div class="u-topbar__right">
        <?= component('u::navigation.clock', []) ?>
        <?= component('u::navigation.user-menu', ['access' => $access]) ?>
    </div>
</header>
