<?php
/**
 * Moteur de vues minimal (PHP 7.0+) pour les templates de app/views.
 *   view('utilisateur.pages.accueil', $data)       → HTML d'une page
 *   component('u::card.total-card', $attributs)     → HTML d'un composant
 * « u:: » = app/views/utilisateur/components, « ui:: » = app/views/utilisateur/ui.
 */

interface Htmlable
{
    public function toHtml();
}

/** Texte déjà en HTML (slots) : jamais ré-échappé par e(). */
final class HtmlString implements Htmlable
{
    private $html;

    public function __construct($html)
    {
        $this->html = (string) $html;
    }

    public function toHtml()
    {
        return $this->html;
    }

    public function __toString()
    {
        return $this->html;
    }

    public function isEmpty()
    {
        return trim($this->html) === '';
    }
}

/** Attributs HTML passés à un composant (équivalent de $attributes dans Blade). */
final class Attributes implements Htmlable
{
    private $items;

    public function __construct(array $items = [])
    {
        $this->items = $items;
    }

    /** Sépare les props déclarées (@props) des autres attributs ; renvoie les props. */
    public function props(array $defs)
    {
        $out = [];
        foreach ($defs as $key => $default) {
            $hasDefault = !is_int($key);
            $name = $hasDefault ? $key : $default;
            $kebab = strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $name));
            if (array_key_exists($name, $this->items)) {
                $out[$name] = $this->items[$name];
            } elseif (array_key_exists($kebab, $this->items)) {
                $out[$name] = $this->items[$kebab];
            } elseif ($hasDefault) {
                $out[$name] = $default;
            }
            unset($this->items[$name], $this->items[$kebab]);
        }
        return $out;
    }

    /** class : valeurs par défaut + classes passées ; autres attributs : la valeur passée gagne. */
    public function merge(array $defaults = [])
    {
        $items = $this->items;
        foreach ($defaults as $key => $value) {
            if ($key === 'class' && isset($items['class']) && $items['class'] !== '') {
                $items['class'] = trim($value . ' ' . $items['class']);
            } elseif ($key === 'style' && isset($items['style']) && $items['style'] !== '') {
                $items['style'] = rtrim(trim($value), ';') . '; ' . $items['style'];
            } elseif (!array_key_exists($key, $items)) {
                $items[$key] = $value;
            }
        }
        // Ordre de Blade : d'abord les attributs par défaut, puis les autres.
        $ordered = [];
        foreach ($defaults as $key => $unused) {
            $ordered[$key] = $items[$key];
        }
        return new self($ordered + $items);
    }

    public function get($key, $default = null)
    {
        return array_key_exists($key, $this->items) ? $this->items[$key] : $default;
    }

    public function has($key)
    {
        return array_key_exists($key, $this->items);
    }

    public function toHtml()
    {
        $out = [];
        foreach ($this->items as $key => $value) {
            if ($value === false || $value === null) {
                continue;
            }
            if ($value === true) {
                $value = $key;
            }
            if ($value instanceof Htmlable) {
                $value = $value->toHtml();
            }
            $out[] = $key . '="' . htmlspecialchars(trim((string) $value), ENT_QUOTES, 'UTF-8', false) . '"';
        }
        return implode(' ', $out);
    }

    public function __toString()
    {
        return $this->toHtml();
    }
}

/** $loop de Blade (index, iteration, first, last, count). */
final class Loop
{
    public $index = -1;
    public $iteration = 0;
    public $count;
    public $first = false;
    public $last = false;

    public function __construct($items)
    {
        $this->count = is_array($items) || $items instanceof Countable ? count($items) : 0;
    }

    public function tick()
    {
        $this->index++;
        $this->iteration++;
        $this->first = $this->index === 0;
        $this->last = $this->iteration === $this->count;
    }
}

/** Échappe pour le HTML (les Htmlable passent tels quels). */
function e($value)
{
    if ($value instanceof Htmlable) {
        return $value->toHtml();
    }
    if (is_bool($value)) {
        $value = $value ? '1' : '';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8', true);
}

/** JSON sûr dans une balise <script> (mêmes options que @json de Blade). */
function json_html($value)
{
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
}

function view_path($name)
{
    if (strpos($name, 'u::') === 0) {
        $name = 'utilisateur.components.' . substr($name, 3);
    } elseif (strpos($name, 'ui::') === 0) {
        $name = 'utilisateur.ui.' . substr($name, 4);
    }
    $file = APP_DIR . '/views/' . str_replace('.', '/', $name) . '.php';
    if (!is_file($file)) {
        throw new RuntimeException('Vue introuvable : ' . $name);
    }
    return $file;
}

/** Rend un template avec ses variables. */
function view($__name, array $__data = [])
{
    $__file = view_path($__name);
    if (!isset($__data['errors'])) {
        $__data['errors'] = errors();
    }
    $__level = ob_get_level();
    ob_start();
    try {
        extract($__data, EXTR_SKIP);
        unset($__name, $__data);
        include $__file;
    } catch (Exception $ex) {
        while (ob_get_level() > $__level) {
            ob_end_clean();
        }
        throw $ex;
    } catch (Error $ex) {
        while (ob_get_level() > $__level) {
            ob_end_clean();
        }
        throw $ex;
    }
    return ob_get_clean();
}

/** Rend un composant : attributs (props + reste) et slots. */
function component($name, array $attrs = [], array $slots = [])
{
    $data = $slots;
    $data['attributes'] = new Attributes($attrs);
    if (!isset($data['slot'])) {
        $data['slot'] = new HtmlString('');
    }
    return view($name, $data);
}

/** Composant avec contenu : component_open(...) … [slot_open('x') … slot_close()] … component_close(). */
function component_open($name, array $attrs = [])
{
    $GLOBALS['__components'][] = ['name' => $name, 'attrs' => $attrs, 'slots' => []];
    ob_start();
}

function slot_open($name)
{
    $GLOBALS['__slots'][] = $name;
    ob_start();
}

function slot_close()
{
    $html = ob_get_clean();
    $name = array_pop($GLOBALS['__slots']);
    $i = count($GLOBALS['__components']) - 1;
    $GLOBALS['__components'][$i]['slots'][$name] = new HtmlString(trim($html));
}

function component_close()
{
    $html = ob_get_clean();
    $c = array_pop($GLOBALS['__components']);
    $c['slots']['slot'] = new HtmlString(trim($html));
    return component($c['name'], $c['attrs'], $c['slots']);
}

/** Balises CSS + JS compilés (dossier assets/, version = date du fichier pour le cache). */
function assets_tags()
{
    $css = 'assets/utilisateur.css';
    $js = 'assets/utilisateur.js';
    $v = function ($f) {
        $p = BASE_DIR . '/' . $f;
        return is_file($p) ? filemtime($p) : 0;
    };
    return '<link rel="stylesheet" href="' . e(url($css) . '?v=' . $v($css)) . '" />'
        . '<script type="module" src="' . e(url($js) . '?v=' . $v($js)) . '"></script>';
}

/** « lun. 7 déc. » — date courte en français (comme Carbon isoFormat('ddd D MMM')). */
function fr_short_date($ts = null)
{
    $ts = $ts === null ? time() : $ts;
    $days = ['dim.', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.'];
    $months = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    return $days[(int) date('w', $ts)] . ' ' . date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1];
}
