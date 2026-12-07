<?php extract($attributes->props(['societe']), EXTR_SKIP); ?>
<?php
    $tag = $societe['allowed'] ? 'a' : 'div';
    $href = $societe['allowed'] ? route('exports.index', ['societe' => $societe['key']]) : null;
    $sum = $societe['summary'] ?? null;
    $pct = function ($v) { return number_format($v, 1, ',', ' '); }; ?>
<<?= e($tag) ?>
    <?php if ($societe['allowed']): ?> data-u-fill data-u-magnetic="0.04" <?php endif; ?>
    <?php if ($href): ?> href="<?= e($href) ?>" <?php else: ?> aria-disabled="true" title="Accès non autorisé" <?php endif; ?>
    <?= e($attributes->merge(['class' => 'u-card u-societe-card u-societe-card--'.$societe['key'].($societe['allowed'] ? '' : ' is-locked')])) ?>>
    <span class="u-societe-card__watermark" aria-hidden="true"><?= e($societe['label']) ?></span>
    <div class="u-societe-card__top">
        <span class="u-societe-card__icon" aria-hidden="true"><i class="fa-solid <?= e($societe['icon']) ?>"></i></span>
        <div class="u-societe-card__title">
            <h3 class="u-societe-card__name"><?= e($societe['label']) ?></h3>
            <?php if ($societe['allowed']): ?>
                <?php component_open('ui::text.badge', ['variant' => 'success', 'icon' => 'fa-circle-check']); ?>Accès autorisé<?= component_close() ?>
            <?php else: ?>
                <?php component_open('ui::text.badge', ['variant' => 'muted', 'icon' => 'fa-lock']); ?>Verrouillé<?= component_close() ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($sum): ?>
        <div class="u-societe-card__data">
            <div class="u-societe-card__figure">
                <span class="u-societe-card__figure-label">Total net <?= e($sum['year']) ?></span>
                <b class="u-num"><?= e(number_format($sum['net'], 2, ',', ' ')) ?> <small>€</small></b>
                <span class="u-societe-card__figure-note">
                    <?= e($sum['activeMonths']) ?> mois actifs <?php if ($sum['best']): ?> · meilleur mois <b><?= e($sum['best']) ?></b><?php endif; ?>
                </span>
            </div>
            <?= component('u::chart.mini-area', ['values' => $sum['months'], 'class' => 'u-societe-card__spark']) ?>
        </div>

        <div class="u-societe-card__split" role="img" aria-label="Répartition par type">
            <?php $__loops[] = isset($loop) ? $loop : null; $__it = $sum['shares']; $loop = new Loop($__it); foreach ($__it as $type => $share): $loop->tick(); ?>
                <span data-type="<?= e($type) ?>" style="--w: <?= e(round($share, 2)) ?>%; --i: <?= e($loop->index) ?>"></span>
            <?php endforeach; $loop = array_pop($__loops); ?>
        </div>
        <ul class="u-societe-card__legend">
            <?php $__loops[] = isset($loop) ? $loop : null; $__it = $sum['shares']; $loop = new Loop($__it); foreach ($__it as $type => $share): $loop->tick(); ?>
                <li data-type="<?= e($type) ?>"><span aria-hidden="true"></span><?= e($type) ?> <b class="u-num"><?= e($pct($share)) ?> %</b></li>
            <?php endforeach; $loop = array_pop($__loops); ?>
        </ul>
    <?php else: ?>
        <p class="u-societe-card__desc">
            <?php if ($societe['allowed']): ?>
                Aucun export importé pour l'instant : les totaux, courbes et contrôles qualité apparaîtront ici.
            <?php else: ?>
                Vous n'avez pas accès aux exports de cette société. Demandez l'accès à un administrateur.
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <div class="u-societe-card__foot">
        <span class="u-societe-card__last">
            <i class="fa-solid fa-file-import" aria-hidden="true"></i> <?= e($societe['imports']) ?> import(s) ·
            dernier le <b><?= e($societe['lastImport']) ?></b>
        </span>
        <span class="u-societe-card__cta">
            <?php if ($societe['allowed']): ?>
                Ouvrir le dashboard <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            <?php else: ?>
                Accès refusé <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <?php endif; ?>
        </span>
    </div>
</<?= e($tag) ?>>
