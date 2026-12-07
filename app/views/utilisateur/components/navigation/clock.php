<div <?= e($attributes->merge(['class' => 'u-clock'])) ?> data-u-clock title="Heure locale">
    <?= component('ui::microinteraction.live-dot', []) ?>
    <span class="u-clock__time u-num" data-u-clock-time><?= e(date('H:i')) ?></span>
    <span class="u-clock__date" data-u-clock-date><?= e(fr_short_date()) ?></span>
</div>
