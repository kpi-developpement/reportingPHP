<?php $__sections = []; $__open = []; ?>
<?php $__sections['title'] = e('Exports '.$societeLabel); ?>
<?php $__sections['page'] = e('dashboard'); ?>

<?php ob_start(); $__open[] = 'content'; ?>
    <?php
        $grandNet = array_sum(array_column($totals, 'net'));
        $year = $defaultYear; ?>

    <?php component_open('u::layout.band', ['societe' => $societe]); ?>
        <nav class="u-band__crumbs u-rise" aria-label="Fil d'Ariane">
            <a href="<?= e(route('exports.choix')) ?>"><i class="fa-solid fa-house" aria-hidden="true"></i> Accueil</a>
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            <b><?= e($societeLabel) ?></b>
        </nav>
        <div class="u-band__title u-rise" style="--d: 120ms">
            <span class="u-band__emblem" aria-hidden="true"><i class="fa-solid <?= e($societeIcon) ?>"></i></span>
            <?= component('ui::text.page-title', ['text' => 'Exports '.$societeLabel]) ?>
        </div>
        <p class="u-band__sentence u-rise" style="--d: 260ms" data-u-headline>
            Sur l'année <?= e($year) ?>, <?= e($societeLabel) ?> totalise <b class="u-num"><?= e(number_format($grandNet, 2, ',', ' ')) ?> €</b> nets.
        </p>
        <div class="u-band__chips u-rise" style="--d: 340ms">
            <span class="u-band__chip">
                <?= component('ui::microinteraction.live-dot', []) ?>
                <?php if ($lastUpdated): ?>
                    Mis à jour le <b><?= e($lastUpdated->format('d/m/Y')) ?></b> à <b><?= e($lastUpdated->format('H:i')) ?></b>
                <?php else: ?>
                    Aucun export importé
                <?php endif; ?>
            </span>
            <span class="u-band__chip"><i class="fa-solid fa-file-import" aria-hidden="true"></i> <b><?= e($importCount) ?></b> import(s)</span>
            <span class="u-band__chip"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> <?= e(implode(' · ', $types)) ?></span>
        </div>

        <?php slot_open('aside'); ?>
            <div class="u-band__panel u-rise" style="--d: 220ms">
                <div class="u-band__panel-head">
                    <span class="u-band__aside-label">Période affichée</span>
                    <?= component('u::input.period-picker', ['options' => $periodOptions]) ?>
                </div>
                <?= component('u::chart.year-pulse', ['year' => $year]) ?>
            </div>
        <?php slot_close(); ?>
    <?= component_close() ?>

    <?php if (session('success')): ?><?= component('u::feedback.alert', ['type' => 'success', 'message' => session('success')]) ?><?php endif; ?>
    <?php if (session('error')): ?><?= component('u::feedback.alert', ['type' => 'error', 'message' => session('error')]) ?><?php endif; ?>
    <?php if ($errors->any()): ?><?= component('u::feedback.alert', ['type' => 'error', 'message' => $errors->first()]) ?><?php endif; ?>

        <section class="u-bento u-overlap" id="vue-ensemble" aria-label="Vue d'ensemble">
        <?= component('u::card.summary-band', ['totals' => $totals, 'months' => $monthTotals, 'year' => $year]) ?>
        <?= component('u::card.insight-card', ['delay' => 120]) ?>
    </section>

        <?= component('ui::text.section-title', ['index' => '2', 'icon' => 'fa-layer-group', 'title' => 'Détail par type d\'export', 'hint' => '« Voir le brut » retourne la carte', 'class' => 'u-reveal']) ?>
    <section class="u-grid-3" aria-label="Totaux par type d'export">
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $totals; $loop = new Loop($__it); foreach ($__it as $total): $loop->tick(); ?>
            <?= component('u::card.total-card', ['total' => $total, 'share' => $grandNet > 0 ? $total['net'] / $grandNet * 100 : 0, 'delay' => $loop->index * 90]) ?>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </section>

        <?= component('ui::text.section-title', ['index' => '3', 'icon' => 'fa-chart-area', 'title' => 'Évolution mensuelle', 'hint' => 'Survolez la courbe ou la carte de chaleur', 'class' => 'u-reveal']) ?>
    <?= component('u::chart.evolution-chart', ['types' => $types, 'years' => $chartYears, 'default-year' => $defaultYear, 'delay' => 80]) ?>
    <?= component('u::chart.heatmap', ['types' => $types, 'year' => $defaultYear, 'delay' => 120]) ?>

        <?= component('ui::text.section-title', ['index' => '4', 'icon' => 'fa-circle-check', 'title' => 'MT validé VF', 'hint' => 'Suivi mensuel · survolez un mois', 'class' => 'u-reveal']) ?>
    <?= component('u::card.validation-panel', ['validation' => $validation, 'delay' => 80]) ?>

        <?= component('ui::text.section-title', ['index' => '5', 'icon' => 'fa-shield-halved', 'title' => 'Contrôle qualité & Delta', 'hint' => 'Dernier import de chaque type', 'class' => 'u-reveal']) ?>
    <section class="u-grid-3" aria-label="Contrôle qualité">
        <?php $__loops[] = isset($loop) ? $loop : null; $__it = $quality; $loop = new Loop($__it); foreach ($__it as $q): $loop->tick(); ?>
            <?= component('u::card.quality-card', ['quality' => $q, 'delay' => $loop->index * 100]) ?>
        <?php endforeach; $loop = array_pop($__loops); ?>
    </section>
<?php $__k = array_pop($__open); $__sections[$__k] = (isset($__sections[$__k]) ? $__sections[$__k] : '') . ob_get_clean(); ?>

<?php ob_start(); $__open[] = 'page-data'; ?>
    <script type="application/json" id="u-page-data"><?= json_html($clientData) ?></script>
<?php $__k = array_pop($__open); $__sections[$__k] = (isset($__sections[$__k]) ? $__sections[$__k] : '') . ob_get_clean(); ?>
<?php echo view('utilisateur.layouts.app', array_merge(get_defined_vars(), ['active' => $societe, 'tint' => $societe], ['__sections' => $__sections])); ?>
