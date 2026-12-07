<!DOCTYPE html>
<?php $tint = $tint ?? 'brand'; ?>
<html lang="fr" data-tint="<?= e($tint) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="<?= e($tint === 'tesseo' ? '#022c22' : '#0b1f4d') ?>">
    <script>document.documentElement.classList.add('js')</script>
    <title><?= isset($__sections['title']) ? $__sections['title'] : e('Accueil') ?> · Reporting</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700;800&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <?= assets_tags() ?>
</head>
<body class="u-body" data-page="<?= isset($__sections['page']) ? $__sections['page'] : '' ?>">
    <?= component('ui::animation.scroll-progress', []) ?>
    <?= component('ui::animation.backdrop', []) ?>
    <?= component('ui::microinteraction.cursor', []) ?>

    <div class="u-shell">
        <div class="u-topbar-wrap">
            <?= component('u::navigation.topbar', ['access' => $access, 'active' => $active ?? null]) ?>
        </div>

        <main class="u-container" id="contenu">
            <?= isset($__sections['content']) ? $__sections['content'] : '' ?>
        </main>

        <footer class="u-footer">© <?= e(date('Y')) ?> · Reporting / Dashboard</footer>
    </div>

    <?= isset($__sections['page-data']) ? $__sections['page-data'] : '' ?>
</body>
</html>
