<?php
/**
 * Démarrage commun à toutes les pages (PHP 7.0+, aucune librairie).
 * Configuration : app/config.php (copie de app/config.sample.php).
 */

define('APP_DIR', __DIR__);
define('BASE_DIR', dirname(__DIR__));

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (!is_file(APP_DIR . '/config.php')) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Configuration manquante : copier app/config.sample.php en app/config.php puis le remplir.";
    exit;
}

$GLOBALS['config'] = require APP_DIR . '/config.php';
date_default_timezone_set(config('timezone', 'UTC'));

require APP_DIR . '/lib/view.php';
require APP_DIR . '/lib/db.php';
require APP_DIR . '/lib/auth.php';
require APP_DIR . '/lib/data.php';

/** Valeur de app/config.php. */
function config($key, $default = null)
{
    return isset($GLOBALS['config'][$key]) ? $GLOBALS['config'][$key] : $default;
}

/** Vrai si la requête arrive en HTTPS (y compris derrière le proxy IONOS). */
function is_https()
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    return isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443;
}

/** Dossier web de l'application (fonctionne à la racine du domaine ou dans un sous-dossier). */
function base_path()
{
    $dir = str_replace('\\', '/', dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/'));
    return rtrim($dir, '/') . '/';
}

function url($path = '')
{
    return base_path() . ltrim($path, '/');
}

/** Adresses des pages (mêmes noms que dans l'application Laravel). */
function route($name, array $params = [])
{
    $map = [
        'exports.choix' => 'accueil.php',
        'exports.index' => 'dashboard.php',
        'dashboard' => 'accueil.php',
        'login' => 'login.php',
        'login.submit' => 'login.php',
        'logout' => 'logout.php',
    ];
    $u = url(isset($map[$name]) ? $map[$name] : $name);
    return $params ? $u . '?' . http_build_query($params) : $u;
}

function redirect($to)
{
    header('Location: ' . $to, true, 302);
    exit;
}

/** Message flash (lu une seule fois). */
function session($key, $default = null)
{
    return isset($_SESSION['_flash'][$key]) ? $_SESSION['_flash'][$key] : $default;
}

function flash($key, $value)
{
    $_SESSION['_flash_next'][$key] = $value;
}

final class Errors
{
    private $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function any()
    {
        return count($this->items) > 0;
    }

    public function has($key)
    {
        return isset($this->items[$key]);
    }

    public function first()
    {
        return $this->items ? reset($this->items) : '';
    }
}

function errors()
{
    return new Errors((array) session('errors', []));
}

function old($key, $default = '')
{
    $old = (array) session('old', []);
    return isset($old[$key]) ? $old[$key] : $default;
}

function abort($code, $message)
{
    http_response_code($code);
    echo view('utilisateur.pages.erreur', ['code' => $code, 'message' => $message]);
    exit;
}

/** Page HTML avec en-têtes de sécurité. */
function send_page($html)
{
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store, private');
    echo $html;
}

/** Session PHP (cookie HttpOnly, SameSite=Lax, Secure en HTTPS). */
function start_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('reporting_session');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) (30 * 86400));
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params(['lifetime' => 0, 'path' => base_path(), 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax']);
    } else {
        // PHP < 7.3 n'a pas d'option samesite : astuce du chemin.
        session_set_cookie_params(0, base_path() . '; samesite=Lax', '', is_https(), true);
    }
    session_start();

    // Messages flash : ceux de la requête précédente deviennent lisibles, puis sont oubliés.
    $_SESSION['_flash'] = isset($_SESSION['_flash_next']) ? $_SESSION['_flash_next'] : [];
    unset($_SESSION['_flash_next']);
}
