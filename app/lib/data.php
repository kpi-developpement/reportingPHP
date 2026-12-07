<?php
/**
 * Données des pages (accueil, dashboard) calculées depuis la table unique.
 * Mêmes calculs que app/Services/Utilisateur/* de l'application Laravel.
 */

if (!function_exists('mb_strtoupper')) {
    function mb_strtoupper($s) { return strtoupper($s); }
    function mb_substr($s, $start, $len = null) { return $len === null ? substr($s, $start) : substr($s, $start, $len); }
}

final class Societes
{
    const ALL = [
        'kyntus' => ['label' => 'Kyntus', 'icon' => 'fa-building'],
        'tesseo' => ['label' => 'Tisseo', 'icon' => 'fa-city'],
    ];

    public static function label($key)
    {
        return array_key_exists($key, self::ALL) ? self::ALL[$key]['label'] : ucfirst($key);
    }

    public static function icon($key)
    {
        return array_key_exists($key, self::ALL) ? self::ALL[$key]['icon'] : 'fa-building';
    }
}

final class ExportTypes
{
    const ALL = [
        'RACC' => ['label' => 'Raccordement', 'icon' => 'fa-plug-circle-bolt'],
        'SAV' => ['label' => 'Service après-vente', 'icon' => 'fa-screwdriver-wrench'],
        'PRESTA' => ['label' => 'Prestations', 'icon' => 'fa-briefcase'],
    ];

    public static function label($type)
    {
        return array_key_exists($type, self::ALL) ? self::ALL[$type]['label'] : $type;
    }

    public static function icon($type)
    {
        return array_key_exists($type, self::ALL) ? self::ALL[$type]['icon'] : 'fa-file-invoice';
    }
}

/** Types affichés dans le dashboard. */
const DASHBOARD_TYPES = ['RACC', 'SAV', 'PRESTA'];

/** Types du suivi « MT validé VF » par société (Tisseo n'a pas de B2B SAV). */
const VALIDATION_TYPES = [
    'kyntus' => ['RACC', 'SAV', 'B2B RACC', 'B2B SAV'],
    'tesseo' => ['RACC', 'SAV', 'B2B RACC'],
];

const VALIDATION_META = [
    'RACC' => ['label' => 'Raccordement', 'icon' => 'fa-plug-circle-bolt', 'b2b' => false],
    'SAV' => ['label' => 'Service après-vente', 'icon' => 'fa-screwdriver-wrench', 'b2b' => false],
    'B2B RACC' => ['label' => 'B2B Raccordement', 'icon' => 'fa-briefcase', 'b2b' => true],
    'B2B SAV' => ['label' => 'B2B Service après-vente', 'icon' => 'fa-briefcase', 'b2b' => true],
];

function num($v)
{
    return $v === null ? null : (float) $v;
}

function first_key(array $a)
{
    foreach ($a as $k => $unused) {
        return $k;
    }
    return null;
}

/** [année => [type => ['total' => float[12], 'brut' => float[12]]]], année la plus récente d'abord. */
function chart_data($societe, array $types)
{
    $byYear = [];
    foreach (data_rows('mois', $societe) as $r) {
        if (!in_array($r['type'], $types, true)) {
            continue;
        }
        $m = (int) $r['mois'];
        if ($m >= 1 && $m <= 12) {
            $byYear[(int) $r['annee']][$r['type']][$m] = ['total' => (float) $r['net'], 'brut' => (float) $r['brut']];
        }
    }
    if (!$byYear) {
        $byYear[(int) date('Y')] = [];
    }
    krsort($byYear);
    $payload = [];
    foreach ($byYear as $year => $byType) {
        foreach ($types as $type) {
            $net = [];
            $brut = [];
            for ($m = 1; $m <= 12; $m++) {
                $net[] = isset($byType[$type][$m]) ? $byType[$type][$m]['total'] : 0;
                $brut[] = isset($byType[$type][$m]) ? $byType[$type][$m]['brut'] : 0;
            }
            $payload[$year][$type] = ['total' => $net, 'brut' => $brut];
        }
    }
    return $payload;
}

/** Options du sélecteur de période (Année + M01…M12) et totaux par période. */
function period_data(array $chart, array $types)
{
    $year = first_key($chart);
    if ($year === null) {
        $year = (int) date('Y');
    }
    $options = [['key' => 'Y-' . $year, 'label' => 'Année ' . $year]];
    for ($m = 1; $m <= 12; $m++) {
        $options[] = ['key' => "M-{$year}-{$m}", 'label' => sprintf('M%02d', $m)];
    }
    $data = [];
    foreach ($chart as $yr => $byType) {
        foreach ($types as $type) {
            $data['Y-' . $yr][$type] = [
                'net' => array_sum($byType[$type]['total']),
                'brut' => array_sum($byType[$type]['brut']),
            ];
        }
        for ($m = 1; $m <= 12; $m++) {
            foreach ($types as $type) {
                $data["M-{$yr}-{$m}"][$type] = [
                    'net' => $byType[$type]['total'][$m - 1],
                    'brut' => $byType[$type]['brut'][$m - 1],
                ];
            }
        }
    }
    return ['options' => $options, 'data' => $data];
}

/** « Contrôle qualité & Delta » du dernier import d'un type. */
function quality_for($type, $row)
{
    if (!$row) {
        return ['type' => $type, 'label' => ExportTypes::label($type), 'icon' => ExportTypes::icon($type), 'available' => false];
    }
    $total = (float) $row['net'];
    $materiel = (float) ($row['materiel'] !== null ? $row['materiel'] : 0);
    $cq = (float) ($row['cq'] !== null ? $row['cq'] : 100);
    $mtFacture = $row['mt_facture'] !== null ? (float) $row['mt_facture'] : null;
    if ($type === 'RACC') {
        $mtApresCq = (($total - $materiel) * ($cq / 100)) + $materiel;
    } elseif ($type === 'SAV') {
        $mtApresCq = $total * ($cq / 100);
    } else {
        $mtApresCq = $total;
    }
    return [
        'type' => $type,
        'label' => ExportTypes::label($type),
        'icon' => ExportTypes::icon($type),
        'available' => true,
        'total' => $total,
        'materiel' => $materiel,
        'totalMinusMateriel' => $total - $materiel,
        'cq' => $cq,
        'mtApresCq' => $mtApresCq,
        'mtFacture' => $mtFacture,
        'delta' => $mtFacture !== null ? $mtApresCq - $mtFacture : null,
        'showMateriel' => $type === 'RACC',
        'showCq' => $type !== 'PRESTA',
    ];
}

/** Bloc « MT validé VF » : [année][type] = 12 mois (null ou {att, val, mf, dv, lie, wsf, etat}). */
function validation_data($societe, $preferredYear)
{
    $rows = data_rows('suivi', $societe);
    usort($rows, function ($a, $b) {
        return [(int) $a['annee'], (int) $a['mois']] <=> [(int) $b['annee'], (int) $b['mois']];
    });
    $byCompany = VALIDATION_TYPES;
    $meta = VALIDATION_META;
    $typeKeys = isset($byCompany[$societe]) ? $byCompany[$societe] : array_keys($meta);
    foreach ($rows as $r) {
        if (isset($meta[$r['type']]) && !in_array($r['type'], $typeKeys, true)) {
            $typeKeys[] = $r['type'];
        }
    }
    $data = [];
    foreach ($rows as $r) {
        $m = (int) $r['mois'];
        if (!in_array($r['type'], $typeKeys, true) || $m < 1 || $m > 12) {
            continue;
        }
        $y = (int) $r['annee'];
        if (!isset($data[$y])) {
            $data[$y] = array_fill_keys($typeKeys, array_fill(0, 12, null));
        }
        $data[$y][$r['type']][$m - 1] = [
            'att' => num($r['mt_attachement']),
            'val' => num($r['mt_valide_vf']),
            'mf' => num($r['montant_facture']),
            'dv' => num($r['delta_vf']),
            'lie' => num($r['delta_lie']),
            'wsf' => num($r['delta_wsf']),
            'etat' => $r['etat'],
        ];
    }
    krsort($data);
    $years = array_keys($data);
    $types = array_map(function ($t) use ($meta) {
        return array_merge(['key' => $t], $meta[$t]);
    }, $typeKeys);
    return [
        'types' => $types,
        'years' => $years,
        'data' => $data,
        'defaultYear' => in_array($preferredYear, $years, true) ? $preferredYear : ($years ? $years[0] : $preferredYear),
        'hasData' => $years !== [],
    ];
}

/** Imports d'une société, le plus récent d'abord. */
function imports_of($societe)
{
    $rows = data_rows('import', $societe);
    usort($rows, function ($a, $b) {
        return strcmp((string) $b['date_import'], (string) $a['date_import']);
    });
    return $rows;
}

/** Toutes les données du dashboard d'une société. */
function dashboard_data($societe)
{
    $types = DASHBOARD_TYPES;
    $imports = imports_of($societe);
    $latest = [];
    foreach (data_rows('qualite', $societe) as $r) {
        $latest[$r['type']] = $r;
    }

    $chart = chart_data($societe, $types);
    $periods = period_data($chart, $types);
    $initialKey = $periods['options'][0]['key'];
    $initialLabel = $periods['options'][0]['label'];

    $totals = [];
    $quality = [];
    foreach ($types as $type) {
        $initial = isset($periods['data'][$initialKey][$type]) ? $periods['data'][$initialKey][$type] : ['net' => 0, 'brut' => 0];
        $totals[] = [
            'type' => $type,
            'label' => ExportTypes::label($type),
            'icon' => ExportTypes::icon($type),
            'net' => (float) $initial['net'],
            'brut' => (float) $initial['brut'],
            'periodLabel' => $initialLabel,
        ];
        $quality[] = quality_for($type, isset($latest[$type]) ? $latest[$type] : null);
    }

    $years = array_keys($chart);
    $validation = validation_data($societe, (int) $years[0]);

    $monthTotals = [];
    for ($m = 0; $m < 12; $m++) {
        $sum = 0.0;
        foreach ($types as $t) {
            $sum += (float) $chart[$years[0]][$t]['total'][$m];
        }
        $monthTotals[] = $sum;
    }

    return [
        'societe' => $societe,
        'societeLabel' => Societes::label($societe),
        'societeIcon' => Societes::icon($societe),
        'lastUpdated' => $imports ? new DateTime($imports[0]['date_import']) : null,
        'importCount' => count($imports),
        'monthTotals' => $monthTotals,
        'types' => $types,
        'totals' => $totals,
        'quality' => $quality,
        'periodOptions' => $periods['options'],
        'chartYears' => $years,
        'defaultYear' => $years[0],
        'validation' => $validation,
        'clientData' => [
            'societeLabel' => Societes::label($societe),
            'types' => $types,
            'periods' => $periods['data'],
            'chart' => $chart,
            'defaultYear' => $years[0],
            'initialPeriod' => ['key' => $initialKey, 'label' => $initialLabel],
            'validation' => $validation,
        ],
    ];
}

/** Statistiques + cartes sociétés de l'accueil. */
function accueil_data(UserAccess $access)
{
    $last = array_fill_keys(array_keys(Societes::ALL), null);
    $count = array_fill_keys(array_keys(Societes::ALL), 0);
    $monthStart = date('Y-m-01 00:00:00');
    $monthCount = 0;
    foreach (data_rows('import') as $r) {
        $key = strtolower((string) $r['societe']);
        if (array_key_exists($key, $last)) {
            $count[$key]++;
            if ($last[$key] === null || strcmp($r['date_import'], $last[$key]) > 0) {
                $last[$key] = $r['date_import'];
            }
        }
        if ($r['date_import'] !== null && strcmp($r['date_import'], $monthStart) >= 0) {
            $monthCount++;
        }
    }
    $dates = array_filter($last);
    sort($dates);
    $lastAny = $dates ? end($dates) : null;

    $societes = [];
    foreach (Societes::ALL as $key => $meta) {
        $societes[] = [
            'key' => $key,
            'label' => $meta['label'],
            'icon' => $meta['icon'],
            'allowed' => $access->can($key),
            'imports' => $count[$key],
            'lastImport' => format_date($last[$key]),
            'summary' => $access->can($key) && $count[$key] > 0 ? societe_summary($key) : null,
        ];
    }

    return [
        'stats' => [
            ['icon' => 'fa-building-circle-check', 'value' => $access->accessibleCount(), 'label' => 'Société(s) accessible(s)'],
            ['icon' => 'fa-file-import', 'value' => array_sum($count), 'label' => 'Imports au total'],
            ['icon' => 'fa-calendar-check', 'value' => $monthCount, 'label' => 'Imports ce mois-ci'],
            ['icon' => 'fa-clock-rotate-left', 'value' => format_date($lastAny), 'label' => 'Dernier import', 'compact' => true],
        ],
        'societes' => $societes,
    ];
}

/** Aperçu d'une société : total net de la dernière année, 12 mois, part de chaque type. */
function societe_summary($societe)
{
    $types = DASHBOARD_TYPES;
    $chart = chart_data($societe, $types);
    $year = first_key($chart);
    $months = [];
    for ($m = 0; $m < 12; $m++) {
        $sum = 0.0;
        foreach ($types as $t) {
            $sum += (float) $chart[$year][$t]['total'][$m];
        }
        $months[] = $sum;
    }
    $byType = [];
    foreach ($types as $t) {
        $byType[$t] = array_sum($chart[$year][$t]['total']);
    }
    $net = array_sum($byType);
    $active = array_filter($months, function ($v) {
        return $v > 0;
    });
    $best = $active ? array_search(max($active), $months, true) : null;

    return [
        'year' => $year,
        'net' => $net,
        'months' => $months,
        'activeMonths' => count($active),
        'best' => $best !== null && $best !== false ? sprintf('M%02d', $best + 1) : null,
        'shares' => array_map(function ($v) use ($net) {
            return $net > 0 ? $v / $net * 100 : 0;
        }, $byType),
    ];
}

function format_date($date)
{
    return $date ? date('d/m/Y à H:i', strtotime($date)) : '—';
}
