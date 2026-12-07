<!DOCTYPE html>
<html lang="fr" data-tint="brand">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($code) ?> · Reporting</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: Inter, system-ui, sans-serif;
               background: #0b1f4d; color: #e6edff; text-align: center; padding: 24px; }
        b { display: block; font-size: 64px; font-weight: 800; letter-spacing: -2px; }
        p { margin: 8px 0 24px; color: #b9c6ec; }
        a { color: #fff; background: #2563eb; padding: 10px 18px; border-radius: 10px; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <main>
        <b><?= e($code) ?></b>
        <p><?= e($message) ?></p>
        <a href="<?= e(route('exports.choix')) ?>">Retour à l'accueil</a>
    </main>
</body>
</html>
