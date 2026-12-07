<?php
/** Vérification de l'installation : PHP, configuration, base de données, table. */
require __DIR__ . '/app/bootstrap.php';
header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store');

$ok = true;
$line = function ($label, $good, $detail = '') use (&$ok) {
    $ok = $ok && $good;
    echo ($good ? '[OK]     ' : '[ERREUR] ') . $label . ($detail !== '' ? ' — ' . $detail : '') . "\n";
};

$line('PHP ' . PHP_VERSION, PHP_VERSION_ID >= 70000, PHP_VERSION_ID >= 70000 ? '' : 'PHP 7.0 minimum');
$line('Extension pdo_mysql', extension_loaded('pdo_mysql'));
$line('Secret de synchronisation', strlen((string) config('sync_secret', '')) >= 32, 'sync_secret dans app/config.php (32 caractères minimum)');
try {
    $n = db()->query('SELECT kind, COUNT(*) AS n FROM ' . DATA_TABLE . ' GROUP BY kind')->fetchAll(PDO::FETCH_KEY_PAIR);
    $line('Base de données et table ' . DATA_TABLE, true);
    $detail = [];
    foreach (DATA_KINDS as $k) {
        $detail[] = $k . ' : ' . (isset($n[$k]) ? $n[$k] : 0);
    }
    $line('Données reçues', !empty($n['compte']), implode(', ', $detail) . (empty($n['compte']) ? ' (lancer la première synchronisation)' : ''));
} catch (Exception $ex) {
    error_log('up.php : ' . $ex->getMessage());
    $line('Base de données', false, 'connexion ou table absente : vérifier app/config.php et l’import de database/schema.sql');
}
echo (is_writable(APP_DIR . '/storage') ? '[OK]     ' : '[INFO]   ')
    . "Dossier app/storage accessible en écriture — facultatif (limitation des essais de connexion)\n";

echo "\n" . ($ok ? 'Application up' : 'À corriger') . "\n";
