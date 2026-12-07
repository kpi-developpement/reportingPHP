<?php
/**
 * Accès MySQL (PDO) à la table unique `reporting_data`.
 *
 * Une ligne = une donnée affichée, reconnue par sa colonne `kind` :
 *   compte  : un compte de connexion (email, nom, mot_de_passe bcrypt, role, actif, acces_*)
 *   import  : un import d'export (societe, type, date_import) → compteurs et « mis à jour le »
 *   mois    : total net / brut d'un mois (societe, type, annee, mois, net, brut) → courbes, cartes
 *   qualite : dernier import d'un type (societe, type, net, materiel, cq, mt_facture, date_import)
 *   suivi   : MT validé VF du suivi mensuel (societe, type, annee, mois, mt_*, delta_*, etat)
 */

const DATA_TABLE = 'reporting_data';

const DATA_KINDS = ['compte', 'import', 'mois', 'qualite', 'suivi'];

/** Colonnes écrites par la synchronisation (en plus de id). */
const DATA_COLUMNS = [
    'kind', 'societe', 'type', 'annee', 'mois',
    'email', 'nom', 'mot_de_passe', 'role', 'actif', 'acces_kyntus', 'acces_tesseo',
    'net', 'brut', 'materiel', 'cq', 'mt_facture',
    'mt_attachement', 'montant_facture', 'delta_vf', 'delta_lie', 'delta_wsf', 'mt_valide_vf', 'etat',
    'date_import',
];

function db()
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            config('db_host', 'localhost'),
            (int) config('db_port', 3306),
            config('db_name', '')
        );
        $pdo = new PDO($dsn, config('db_user', ''), config('db_password', ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET time_zone = '+00:00'");
    }
    return $pdo;
}

/** Lignes d'un kind (et d'une société si donnée). */
function data_rows($kind, $societe = null)
{
    $sql = 'SELECT * FROM ' . DATA_TABLE . ' WHERE kind = ?';
    $args = [$kind];
    if ($societe !== null) {
        $sql .= ' AND societe = ?';
        $args[] = $societe;
    }
    $st = db()->prepare($sql . ' ORDER BY id');
    $st->execute($args);
    return $st->fetchAll();
}
