<?php
/** Connexion : comptes envoyés par l'application interne (mot de passe déjà hashé bcrypt). */
require __DIR__ . '/app/bootstrap.php';
start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (current_account()) {
        redirect(route('exports.choix'));
    }
    send_page(view('auth.login'));
    exit;
}

$email = strtolower(trim(isset($_POST['email']) ? (string) $_POST['email'] : ''));
$password = isset($_POST['password']) ? (string) $_POST['password'] : '';

$fail = function ($message) use ($email) {
    flash('errors', ['email' => $message]);
    flash('old', ['email' => $email]);
    redirect(route('login'));
};

if (!csrf_check()) {
    $fail('La page a expiré, merci de réessayer.');
}
if (throttle_too_many()) {
    $fail('Trop de tentatives. Réessayez dans une minute.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    $fail('Email ou mot de passe incorrect.');
}

throttle_hit();
$acc = find_account($email);
if (!$acc || !password_verify($password, (string) $acc['mot_de_passe'])) {
    $fail('Email ou mot de passe incorrect.');
}
if (!account_allowed($acc)) {
    $fail('Compte désactivé ou non autorisé.');
}

throttle_clear();
login_session($acc, !empty($_POST['remember']));
redirect(route('exports.choix'));
