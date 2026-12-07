<?php
/** Déconnexion (POST + jeton CSRF, comme le menu utilisateur). */
require __DIR__ . '/app/bootstrap.php';
start_session();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    logout_session();
}
redirect(route('login'));
