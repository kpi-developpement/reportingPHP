<?php
/** Dashboard d'une société (?societe=kyntus|tesseo), lecture seule. */
require __DIR__ . '/app/bootstrap.php';
start_session();
$access = new UserAccess(require_login());

$societe = strtolower(trim(isset($_GET['societe']) ? (string) $_GET['societe'] : 'kyntus'));
if (!array_key_exists($societe, Societes::ALL)) {
    abort(404, 'Société invalide.');
}
if (!$access->can($societe)) {
    abort(403, 'Vous n’avez pas accès à cette société.');
}

send_page(view('utilisateur.pages.dashboard', array_merge(['access' => $access], dashboard_data($societe))));
