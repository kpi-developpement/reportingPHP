<?php $__sections = []; $__open = []; ?>
<?php $__sections['title'] = e('Accueil'); ?>
<?php $__sections['page'] = e('accueil'); ?>

<?php ob_start(); $__open[] = 'content'; ?>
    <header class="u-hero u-hero--split">
        <div class="u-hero__text">
            <?php component_open('ui::text.kicker', ['icon' => 'fa-hand-sparkles', 'class' => 'u-rise', 'style' => '--d: 40ms']); ?>Bienvenue<?= component_close() ?>
            <?= component('ui::text.page-title', ['text' => 'Bonjour, '.$access->displayName]) ?>
            <p class="u-hero__sub u-rise" style="--d: 320ms">Choisissez une société pour consulter ses exports, son contrôle qualité et son évolution mensuelle.</p>
            <div class="u-hero__actions u-rise" style="--d: 400ms">
                <?php $__loops[] = isset($loop) ? $loop : null; $__it = $societes; $loop = new Loop($__it); foreach ($__it as $societe): $loop->tick(); ?>
                    <?php if ($societe['allowed']): ?>
                        <a href="<?= e(route('exports.index', ['societe' => $societe['key']])) ?>" class="u-hero__cta u-hero__cta--<?= e($societe['key']) ?>" data-u-magnetic="0.25" data-u-ripple>
                            <i class="fa-solid <?= e($societe['icon']) ?>" aria-hidden="true"></i>
                            Ouvrir <?= e($societe['label']) ?>
                            <i class="fa-solid fa-arrow-right u-hero__cta-arrow" aria-hidden="true"></i>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $loop = array_pop($__loops); ?>
            </div>
        </div>
        <?= component('ui::animation.orb', ['class' => 'u-hero__visual u-rise', 'style' => '--d: 200ms', 'chips' => [
            ['value' => $stats[1]['value'], 'label' => 'Imports au total'],
            ['value' => $stats[2]['value'], 'label' => 'Ce mois-ci'],
            ['value' => $stats[0]['value'], 'label' => 'Société(s) accessible(s)'],
        ]]) ?>
    </header>

    <section class="u-grid-4" aria-label="Statistiques">
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $stats; $loop = new Loop($__it); foreach ($__it as $stat): $loop->tick(); ?>
            <?= component('u::card.stat-card', ['icon' => $stat['icon'], 'value' => $stat['value'], 'label' => $stat['label'], 'compact' => $stat['compact'] ?? false, 'class' => 'u-rise', 'style' => '--d: '.e(460 + $loop->index * 70).'ms']) ?>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </section>

    <?= component('ui::text.section-title', ['index' => '1', 'icon' => 'fa-building', 'title' => 'Vos sociétés', 'hint' => 'Survolez · cliquez pour ouvrir', 'class' => 'u-reveal']) ?>

    <section class="u-grid-2">
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $societes; $loop = new Loop($__it); foreach ($__it as $societe): $loop->tick(); ?>
            <?= component('u::card.societe-card', ['societe' => $societe, 'class' => 'u-reveal', 'style' => '--d: '.e($loop->index * 110).'ms']) ?>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </section>
<?php $__k = array_pop($__open); $__sections[$__k] = (isset($__sections[$__k]) ? $__sections[$__k] : '') . ob_get_clean(); ?>
<?php echo view('utilisateur.layouts.app', array_merge(get_defined_vars(), ['active' => 'home'], ['__sections' => $__sections])); ?>
