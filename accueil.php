<?php
/** Accueil : choix de la société. */
require __DIR__ . '/app/bootstrap.php';
start_session();
$access = new UserAccess(require_login());

send_page(view('utilisateur.pages.accueil', array_merge(['access' => $access], accueil_data($access))));
