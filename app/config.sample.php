<?php
/**
 * Configuration — copier ce fichier en app/config.php puis remplir.
 * Ne jamais envoyer app/config.php sur GitHub (il contient les mots de passe).
 */
return [
    // Base MySQL créée dans IONOS (Hébergement → Bases de données).
    'db_host' => 'dbXXXXXXXX.hosting-data.io',
    'db_port' => 3306,
    'db_name' => 'dbsXXXXXXXX',
    'db_user' => 'dbuXXXXXXXX',
    'db_password' => 'MOT_DE_PASSE_MYSQL',

    // Secret partagé avec le serveur interne (même valeur que IONOS_SYNC_SECRET là-bas).
    // Générer : php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
    'sync_secret' => '',

    // Fuseau horaire des dates (le même que l'application interne).
    'timezone' => 'UTC',
];
