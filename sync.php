<?php
/**
 * Réception des données envoyées par l'application interne (serveur de l'entreprise).
 *
 *   POST sync.php   corps JSON {"rows": [ {kind, societe, type, …}, … ]}
 *   En-têtes : X-Sync-Timestamp (secondes Unix)
 *              X-Sync-Signature = hash_hmac('sha256', "{timestamp}.{corps}", sync_secret)
 *
 * Le contenu de la table est remplacé en une transaction : la table IONOS est une copie exacte.
 */
require __DIR__ . '/app/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

function reply($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(405, ['message' => 'POST attendu.']);
}

$secret = (string) config('sync_secret', '');
if (strlen($secret) < 32) {
    reply(503, ['message' => 'Synchronisation non configurée (sync_secret).']);
}

$body = (string) file_get_contents('php://input');
$ts = isset($_SERVER['HTTP_X_SYNC_TIMESTAMP']) ? (string) $_SERVER['HTTP_X_SYNC_TIMESTAMP'] : '';
$sig = isset($_SERVER['HTTP_X_SYNC_SIGNATURE']) ? (string) $_SERVER['HTTP_X_SYNC_SIGNATURE'] : '';

if (!ctype_digit($ts) || abs(time() - (int) $ts) > 300) {
    reply(401, ['message' => 'Horodatage invalide ou expiré.']);
}
if (!hash_equals(hash_hmac('sha256', $ts . '.' . $body, $secret), $sig)) {
    reply(401, ['message' => 'Signature invalide.']);
}

$payload = json_decode($body, true);
if (!is_array($payload) || !isset($payload['rows']) || !is_array($payload['rows'])) {
    reply(422, ['message' => 'Corps JSON invalide : clé "rows" attendue.']);
}

// Validation : kinds connus, colonnes connues, au moins un compte (protège contre un envoi vide).
$rows = [];
$counts = array_fill_keys(DATA_KINDS, 0);
foreach ($payload['rows'] as $i => $r) {
    if (!is_array($r) || !isset($r['kind']) || !in_array($r['kind'], DATA_KINDS, true)) {
        reply(422, ['message' => "Ligne $i : kind invalide."]);
    }
    if ($r['kind'] === 'compte' && (empty($r['email']) || empty($r['mot_de_passe']))) {
        reply(422, ['message' => "Ligne $i : compte sans email ou mot de passe."]);
    }
    $row = [];
    foreach (DATA_COLUMNS as $c) {
        $v = array_key_exists($c, $r) ? $r[$c] : null;
        if (is_bool($v)) {
            $v = $v ? 1 : 0;
        } elseif (is_array($v) || is_object($v)) {
            reply(422, ['message' => "Ligne $i : valeur invalide pour $c."]);
        }
        if ($c === 'email' && $v !== null) {
            $v = strtolower(trim((string) $v));
        }
        $row[] = $v;
    }
    $rows[] = $row;
    $counts[$r['kind']]++;
}
if ($counts['compte'] === 0) {
    reply(422, ['message' => 'Aucun compte dans l’envoi : rien n’a été modifié.']);
}

$pdo = db();
try {
    $pdo->beginTransaction();
    $pdo->exec('DELETE FROM ' . DATA_TABLE);
    $sql = 'INSERT INTO ' . DATA_TABLE . ' (' . implode(', ', DATA_COLUMNS) . ') VALUES ('
        . implode(', ', array_fill(0, count(DATA_COLUMNS), '?')) . ')';
    $st = $pdo->prepare($sql);
    foreach ($rows as $row) {
        $st->execute($row);
    }
    $pdo->commit();
} catch (Exception $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Synchronisation reporting : ' . $ex->getMessage());
    reply(500, ['message' => 'Erreur base de données, rien n’a été modifié.']);
}

reply(200, array_merge(['ok' => true], $counts));
