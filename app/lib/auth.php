<?php
/**
 * Connexion (comptes synchronisés depuis l'application interne, mot de passe bcrypt),
 * jeton CSRF et limitation des essais.
 */

/** Rôles autorisés à se connecter (comme l'application interne). */
const LOGIN_ROLES = ['admin', 'viewer'];

const LOGIN_MAX_ATTEMPTS = 10;   // essais par minute et par adresse IP

function csrf_token()
{
    if (empty($_SESSION['_token'])) {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '" autocomplete="off">';
}

function csrf_check()
{
    $sent = isset($_POST['_token']) ? (string) $_POST['_token'] : '';
    return $sent !== '' && isset($_SESSION['_token']) && hash_equals($_SESSION['_token'], $sent);
}

/** Compte actif par email, ou null. */
function find_account($email)
{
    $st = db()->prepare('SELECT * FROM ' . DATA_TABLE . " WHERE kind = 'compte' AND email = ? LIMIT 1");
    $st->execute([$email]);
    $row = $st->fetch();
    return $row ?: null;
}

function account_allowed(array $acc)
{
    return (int) $acc['actif'] === 1 && in_array($acc['role'], LOGIN_ROLES, true);
}

/** Compte connecté (relu à chaque page : un compte désactivé par la synchro est déconnecté). */
function current_account()
{
    static $acc = false;
    if ($acc !== false) {
        return $acc;
    }
    $acc = null;
    if (!empty($_SESSION['email'])) {
        $row = find_account($_SESSION['email']);
        if ($row && account_allowed($row)) {
            $acc = $row;
        } else {
            logout_session();
        }
    }
    return $acc;
}

/** Page réservée aux comptes connectés. */
function require_login()
{
    $acc = current_account();
    if (!$acc) {
        redirect(route('login'));
    }
    return $acc;
}

function login_session(array $acc, $remember)
{
    session_regenerate_id(true);
    $_SESSION['email'] = $acc['email'];
    $_SESSION['_token'] = bin2hex(random_bytes(32));
    if ($remember) {
        // Cookie de session gardé 30 jours (sinon : jusqu'à la fermeture du navigateur).
        $params = session_get_cookie_params();
        setcookie(session_name(), session_id(), time() + 30 * 86400, $params['path'], $params['domain'], $params['secure'], true);
    }
}

function logout_session()
{
    $_SESSION = [];
    session_regenerate_id(true);
}

/** Droits d'accès du compte (mêmes règles que UserAccess dans l'application Laravel). */
final class UserAccess
{
    public $isAdmin;
    public $canKyntus;
    public $canTesseo;
    public $displayName;
    public $roleLabel;

    public function __construct(array $acc)
    {
        $labels = ['admin' => 'Administrateur', 'manager' => 'Manager'];
        $this->isAdmin = $acc['role'] === 'admin';
        $this->canKyntus = $this->isAdmin || (int) $acc['acces_kyntus'] === 1;
        $this->canTesseo = $this->isAdmin || (int) $acc['acces_tesseo'] === 1;
        $this->displayName = (string) ($acc['nom'] !== null && $acc['nom'] !== '' ? $acc['nom'] : 'Utilisateur');
        $this->roleLabel = isset($labels[$acc['role']]) ? $labels[$acc['role']] : 'Utilisateur';
    }

    public function can($societe)
    {
        if ($societe === 'kyntus') {
            return $this->canKyntus;
        }
        if ($societe === 'tesseo') {
            return $this->canTesseo;
        }
        return false;
    }

    public function accessibleCount()
    {
        return (int) $this->canKyntus + (int) $this->canTesseo;
    }
}

/* ---- Limitation des essais de connexion (fichiers dans app/storage, sinon session) ---- */

function throttle_file()
{
    $dir = APP_DIR . '/storage';
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'cli';
    return is_dir($dir) && is_writable($dir) ? $dir . '/login-' . sha1($ip) . '.json' : null;
}

function throttle_hits()
{
    $file = throttle_file();
    $hits = [];
    if ($file && is_file($file)) {
        $hits = json_decode((string) file_get_contents($file), true);
    } elseif (!$file && isset($_SESSION['_login_hits'])) {
        $hits = $_SESSION['_login_hits'];
    }
    $now = time();
    return array_values(array_filter(is_array($hits) ? $hits : [], function ($t) use ($now) {
        return $t > $now - 60;
    }));
}

function throttle_too_many()
{
    return count(throttle_hits()) >= LOGIN_MAX_ATTEMPTS;
}

function throttle_hit()
{
    $hits = throttle_hits();
    $hits[] = time();
    $file = throttle_file();
    if ($file) {
        file_put_contents($file, json_encode($hits), LOCK_EX);
    } else {
        $_SESSION['_login_hits'] = $hits;
    }
}

function throttle_clear()
{
    $file = throttle_file();
    if ($file && is_file($file)) {
        unlink($file);
    }
    unset($_SESSION['_login_hits']);
}
