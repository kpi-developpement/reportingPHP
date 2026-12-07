#!/usr/bin/env python3
"""Convertit le sous-ensemble Blade utilisé par l'espace utilisateur en templates PHP natifs (PHP 7.0+).

Usage : python3 tools/blade2php.py <dossier views Laravel> <dossier app/views>

Gère : {{ }}, {!! !!}, {{-- --}}, @if/@elseif/@else/@endif, @foreach (+ $loop), @for, @isset,
@php/@endphp, @props, @json, @selected, @csrf, @vite, @extends/@section/@yield/@push/@stack,
composants <x-u::…>, <x-ui::…> (attributs :expr, texte avec {{ }}, slots + <x-slot:nom>).
Les expressions PHP sont recopiées telles quelles : les syntaxes PHP ≥ 7.1 (fn, [...$a]) sont
corrigées à la main ensuite (le script les signale).
"""
import os
import re
import sys

DIRECTIVES_BLOCK_END = {
    'endif': '<?php endif; ?>',
    'else': '<?php else: ?>',
    'endfor': '<?php endfor; ?>',
    'endisset': '<?php endif; ?>',
    'endforeach': '<?php endforeach; $loop = array_pop($__loops); ?>',
    'csrf': '<?= csrf_field() ?>',
    'endsection': None,
    'endpush': None,
}


def match_paren(s, i):
    """s[i] == '(' ; renvoie l'index de la parenthèse fermante (gère chaînes)."""
    depth = 0
    q = None
    j = i
    while j < len(s):
        c = s[j]
        if q:
            if c == '\\':
                j += 2
                continue
            if c == q:
                q = None
        elif c in '\'"':
            q = c
        elif c in '([':
            depth += 1
        elif c in ')]':
            depth -= 1
            if depth == 0:
                return j
        j += 1
    raise ValueError('parenthèse non fermée : ' + s[i:i + 80])


def php_str(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"


def echo_expr_to_php(text):
    """Valeur d'attribut texte avec {{ }} → expression PHP concaténée."""
    parts = []
    pos = 0
    for m in re.finditer(r'\{\{\s*(.+?)\s*\}\}', text, re.S):
        if m.start() > pos:
            parts.append(php_str(text[pos:m.start()]))
        parts.append('e(' + m.group(1) + ')')
        pos = m.end()
    if pos < len(text):
        parts.append(php_str(text[pos:]))
    return '.'.join(parts) if parts else "''"


def camel(name):
    return re.sub(r'-([a-z])', lambda m: m.group(1).upper(), name)


def parse_attrs(src):
    """Attributs d'une balise composant → liste de (nom, expression PHP)."""
    out = []
    i = 0
    n = len(src)
    while i < n:
        while i < n and src[i].isspace():
            i += 1
        if i >= n:
            break
        m = re.match(r'(:?)([A-Za-z_][\w\-:.]*)', src[i:])
        if not m:
            raise ValueError('attribut illisible : ' + src[i:i + 40])
        bound, name = m.group(1), m.group(2)
        i += m.end()
        if i < n and src[i] == '=':
            q = src[i + 1]
            j = src.index(q, i + 2)
            # une expression peut contenir le même guillemet ? (pas dans ces vues)
            val = src[i + 2:j]
            i = j + 1
            expr = val.strip() if bound else echo_expr_to_php(val)
        else:
            expr = 'true'
        out.append((name, expr))
    return out


def find_tag_end(s, i):
    """Index du '>' qui ferme la balise ouverte en s[i] (respecte les guillemets)."""
    q = None
    j = i
    while j < len(s):
        c = s[j]
        if q:
            if c == q:
                q = None
        elif c in '"\'':
            q = c
        elif c == '>':
            return j
        j += 1
    raise ValueError('balise non fermée')


def convert_components(s):
    out = []
    i = 0
    tag_re = re.compile(r'<(/?)x-(slot:[\w-]+|(?:u|ui)::[\w.\-]+)')
    while True:
        m = tag_re.search(s, i)
        if not m:
            out.append(s[i:])
            break
        out.append(s[i:m.start()])
        closing, name = m.group(1), m.group(2)
        end = find_tag_end(s, m.end())
        if closing:
            if name.startswith('slot:'):
                out.append('<?php slot_close(); ?>')
            else:
                out.append('<?= component_close() ?>')
            i = end + 1
            continue
        inner = s[m.end():end]
        self_closing = inner.rstrip().endswith('/')
        if self_closing:
            inner = inner.rstrip()[:-1]
        if name.startswith('slot:'):
            out.append("<?php slot_open(%s); ?>" % php_str(name[5:]))
        else:
            attrs = parse_attrs(inner)
            arr = '[' + ', '.join('%s => %s' % (php_str(k), v) for k, v in attrs) + ']'
            if self_closing:
                out.append('<?= component(%s, %s) ?>' % (php_str(name), arr))
            else:
                out.append('<?php component_open(%s, %s); ?>' % (php_str(name), arr))
        i = end + 1
    return ''.join(out)


def convert_directives(s, state):
    out = []
    i = 0
    pat = re.compile(r'@(php|endphp|if|elseif|else|endif|foreach|endforeach|for|endfor|isset|endisset|'
                     r'props|json|selected|csrf|vite|extends|section|endsection|yield|push|endpush|stack)\b')
    while True:
        m = pat.search(s, i)
        if not m:
            out.append(s[i:])
            break
        out.append(s[i:m.start()])
        d = m.group(1)
        j = m.end()
        arg = None
        k = j
        while k < len(s) and s[k] == ' ':
            k += 1
        if k < len(s) and s[k] == '(' and d not in ('else', 'endif', 'endforeach', 'endfor', 'endisset',
                                                    'csrf', 'endsection', 'endpush', 'endphp'):
            close = match_paren(s, k)
            arg = s[k + 1:close]
            j = close + 1
        if d == 'php':
            if arg is not None:
                out.append('<?php ' + arg + '; ?>')
            else:
                endi = s.index('@endphp', j)
                out.append('<?php' + s[j:endi].rstrip() + ' ?>')
                j = endi + len('@endphp')
        elif d == 'if':
            out.append('<?php if (%s): ?>' % arg)
        elif d == 'elseif':
            out.append('<?php elseif (%s): ?>' % arg)
        elif d == 'isset':
            out.append('<?php if (isset(%s)): ?>' % arg)
        elif d == 'for':
            out.append('<?php for (%s): ?>' % arg)
        elif d == 'foreach':
            fm = re.match(r'\s*(.+?)\s+as\s+(.+?)\s*$', arg, re.S)
            out.append('<?php $__loops[] = isset($loop) ? $loop : null; $__it = %s; $loop = new Loop($__it); '
                       'foreach ($__it as %s): $loop->tick(); ?>' % (fm.group(1), fm.group(2)))
        elif d == 'props':
            out.append('<?php extract($attributes->props(%s), EXTR_SKIP); ?>' % arg)
        elif d == 'json':
            out.append('<?= json_html(%s) ?>' % arg)
        elif d == 'selected':
            out.append("<?= (%s) ? 'selected' : '' ?>" % arg)
        elif d == 'vite':
            out.append('<?= assets_tags() ?>')
        elif d == 'extends':
            a = [x.strip() for x in split_args(arg)]
            state['extends'] = (a[0], a[1] if len(a) > 1 else '[]')
        elif d == 'section':
            a = split_args(arg)
            if len(a) > 1:
                out.append('<?php $__sections[%s] = e(%s); ?>' % (a[0].strip(), a[1].strip()))
            else:
                out.append('<?php ob_start(); $__open[] = %s; ?>' % a[0].strip())
        elif d in ('push',):
            out.append('<?php ob_start(); $__open[] = %s; ?>' % arg.strip())
        elif d in ('endsection', 'endpush'):
            out.append('<?php $__k = array_pop($__open); $__sections[$__k] = (isset($__sections[$__k]) ? $__sections[$__k] : \'\') . ob_get_clean(); ?>')
        elif d in ('yield', 'stack'):
            a = split_args(arg)
            default = 'e(%s)' % a[1].strip() if len(a) > 1 else "''"
            out.append('<?= isset($__sections[%s]) ? $__sections[%s] : %s ?>' % (a[0].strip(), a[0].strip(), default))
        else:
            out.append(DIRECTIVES_BLOCK_END[d])
        i = j
    return ''.join(out)


def split_args(arg):
    """Découpe les arguments de premier niveau d'un appel (virgules hors parenthèses / chaînes)."""
    parts, depth, q, cur = [], 0, None, ''
    idx = 0
    while idx < len(arg):
        c = arg[idx]
        if q:
            cur += c
            if c == '\\':
                cur += arg[idx + 1]
                idx += 2
                continue
            if c == q:
                q = None
        elif c in '\'"':
            q = c
            cur += c
        elif c in '([':
            depth += 1
            cur += c
        elif c in ')]':
            depth -= 1
            cur += c
        elif c == ',' and depth == 0:
            parts.append(cur)
            cur = ''
        else:
            cur += c
        idx += 1
    if cur.strip():
        parts.append(cur)
    return parts


def convert(src):
    src = re.sub(r'\{\{--.*?--\}\}\n?', '', src, flags=re.S)
    state = {}
    # Les composants d'abord (leurs attributs contiennent des {{ }} propres à eux).
    src = convert_components(src)
    src = convert_directives(src, state)
    src = re.sub(r'\{!!\s*(.+?)\s*!!\}', lambda m: '<?= ' + m.group(1) + ' ?>', src, flags=re.S)
    src = re.sub(r'\{\{\s*(.+?)\s*\}\}', lambda m: '<?= e(' + m.group(1) + ') ?>', src, flags=re.S)
    if 'extends' in state:
        layout, data = state['extends']
        src = ('<?php $__sections = []; $__open = []; ?>\n' + src.strip() + '\n'
               '<?php echo view(%s, array_merge(get_defined_vars(), %s, [\'__sections\' => $__sections])); ?>\n' % (layout, data))
    return src


PHP71 = [
    (r'\bfn\s*\(', 'fonction fléchée (PHP 7.4)'),
    (r'\[\s*\.\.\.', 'spread de tableau (PHP 7.4)'),
    (r'\?->', 'nullsafe (PHP 8)'),
    (r'\bmatch\s*\(', 'match (PHP 8)'),
    (r'\?\?=', '??= (PHP 7.4)'),
    (r'collect\(', 'collect() Laravel'),
    (r'now\(\)', 'now() Laravel'),
]


def main():
    src_dir, dst_dir = sys.argv[1], sys.argv[2]
    for root, _, files in os.walk(src_dir):
        for f in files:
            if not f.endswith('.blade.php'):
                continue
            p = os.path.join(root, f)
            rel = os.path.relpath(p, src_dir)[:-len('.blade.php')] + '.php'
            dst = os.path.join(dst_dir, rel)
            os.makedirs(os.path.dirname(dst), exist_ok=True)
            out = convert(open(p, encoding='utf-8').read())
            open(dst, 'w', encoding='utf-8').write(out)
            for rx, label in PHP71:
                for ln, line in enumerate(out.split('\n'), 1):
                    if re.search(rx, line):
                        print('À corriger %s:%d  %s' % (rel, ln, label))


if __name__ == '__main__':
    main()
