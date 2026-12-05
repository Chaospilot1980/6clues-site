<?php
/**
 * Translation guard and helpers.
 *
 *   php tools/i18n.php check                 – fails (exit 1) if anything is missing or out of date. Run by the pre-commit hook.
 *   php tools/i18n.php todo <lang>           – UI strings that still need a translation, as JSON
 *   php tools/i18n.php extract <lang> <slug> – a case's English text pieces still missing in <lang>, as JSON
 *   php tools/i18n.php stamp <lang> <slug>   – after translating: check the file and record the fingerprint of the English
 *   php tools/i18n.php status                – coverage per language
 *
 * What check enforces, for every language:
 *   - every t('…') / tn(…) string in the code has a translation (and the same {placeholders})
 *   - every translated case was made from the current English text (fingerprint), covers every text piece,
 *     keeps every number and time from the English (21:43, 400,000, room 12…) and every {{PLACEHOLDER}}.
 */
declare(strict_types=1);
$root = dirname(__DIR__);
function today(): string { return '9999-12-31'; }
function is_admin_session(): bool { return true; }
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function cfg(string $k, $d = null) { return $d; }
function url(string $p = '/'): string { return $p; }
require $root . '/app/i18n.php';

function all_mysteries_en(): array { global $root; static $a = null; return $a ??= (require $root . '/app/mysteries.php'); }
function mysteries_en(): array { return all_mysteries_en(); }
function mystery_en(string $slug): ?array { foreach (all_mysteries_en() as $m) if ($m['slug'] === $slug) return $m; return null; }

/** Every string literal passed to t() or tn() in the PHP code. */
function ui_strings(): array {
    global $root;
    $files = array_merge([$root . '/index.php'], glob($root . '/app/*.php'), glob($root . '/app/views/*.php'));
    $out = [];
    foreach ($files as $f) {
        if (str_ends_with($f, 'mysteries.php') || str_ends_with($f, 'config.php')) continue;
        $tok = token_get_all((string)file_get_contents($f));
        $n = count($tok);
        for ($i = 0; $i < $n; $i++) {
            if (!is_array($tok[$i]) || $tok[$i][0] !== T_STRING || !in_array($tok[$i][1], ['t', 'tn'], true)) continue;
            $prev = $i - 1; while ($prev >= 0 && is_array($tok[$prev]) && $tok[$prev][0] === T_WHITESPACE) $prev--;
            if ($prev >= 0 && (is_array($tok[$prev]) && in_array($tok[$prev][0], [T_FUNCTION, T_OBJECT_OPERATOR, T_DOUBLE_COLON], true))) continue;
            $j = $i + 1; while ($j < $n && is_array($tok[$j]) && $tok[$j][0] === T_WHITESPACE) $j++;
            if (($tok[$j] ?? null) !== '(') continue;
            // collect top-level literal arguments
            $depth = 0; $args = []; $cur = [];
            for ($k = $j; $k < $n; $k++) {
                $tk = $tok[$k];
                if ($tk === '(' || $tk === '[') { $depth++; if ($depth === 1) continue; }
                if ($tk === ')' || $tk === ']') { $depth--; if ($depth === 0) { $args[] = $cur; break; } }
                if ($tk === ',' && $depth === 1) { $args[] = $cur; $cur = []; continue; }
                if (!(is_array($tk) && $tk[0] === T_WHITESPACE)) $cur[] = $tk;
            }
            $lit = function ($a) { return (count($a) === 1 && is_array($a[0]) && $a[0][0] === T_CONSTANT_ENCAPSED_STRING) ? eval('return ' . $a[0][1] . ';') : null; };
            $line = is_array($tok[$i]) ? $tok[$i][2] : 0;
            $idx = $tok[$i][1] === 't' ? [0] : [1, 2];
            foreach ($idx as $a) {
                if (!isset($args[$a])) continue;
                $s = $lit($args[$a]);
                if ($s === null) { if ($tok[$i][1] === 't' && $args[$a] && !str_ends_with($f, '/i18n.php')) $out['__dynamic__'][] = basename($f) . ':' . $line; continue; }   // i18n.php defines t() itself
                $out[$s][] = basename($f) . ':' . $line;
            }
        }
    }
    return $out;
}
function placeholders(string $s): array { preg_match_all('/\{[a-z_]+\}/', $s, $m); $p = $m[0]; sort($p); return $p; }
function tags(string $s): array { preg_match_all('#</?([a-z]+)[^>]*>#i', $s, $m); $p = array_map('strtolower', $m[1]); sort($p); return $p; }
function numbers(string $s): array { preg_match_all('/\d+(?:[:.,]\d+)*/', $s, $m); return $m[0]; }
function digits_ok(string $en, string $tr): bool {
    // every number of the English must appear in the translation (decimal/thousand marks may change: compare digits only)
    $d = fn($x) => preg_replace('/\D/', '', $x);
    $have = array_map($d, numbers($tr));
    foreach (numbers($en) as $n) { $k = array_search($d($n), $have, true); if ($k === false) return false; unset($have[$k]); }
    return true;
}

function check_lang_ui(string $lang, array $ui, array &$err, array &$warn): void {
    $cat = i18n_catalog($lang);
    foreach ($ui as $s => $where) {
        if ($s === '__dynamic__') continue;
        if (!isset($cat[$s]) || trim($cat[$s]) === '') { $err[] = "[$lang] missing UI text: \"" . mb_substr($s, 0, 90) . '" (' . $where[0] . ')'; continue; }
        if (placeholders($s) !== placeholders($cat[$s])) $err[] = "[$lang] placeholders differ in: \"" . mb_substr($s, 0, 80) . '"';
        if (tags($s) !== tags($cat[$s])) $err[] = "[$lang] HTML tags differ in: \"" . mb_substr($s, 0, 80) . '"';
    }
    foreach (array_keys($cat) as $k) if (!isset($ui[$k])) $warn[] = "[$lang] unused catalog entry: \"" . mb_substr($k, 0, 70) . '"';
}
function check_mystery(string $lang, string $slug, array &$err): void {
    $m = mystery_en($slug);
    if (!$m) { $err[] = "[$lang] translation for a case that no longer exists: $slug"; return; }
    $tr = i18n_mystery_file($lang, $slug);
    if (!$tr) { $err[] = "[$lang] $slug: unreadable translation file"; return; }
    if ($tr['hash'] !== i18n_hash($m)) { $err[] = "[$lang] $slug: the English case has changed since it was translated – update the translation (php tools/i18n.php extract $lang $slug), then stamp it"; }
    foreach (array_keys(i18n_segments($m)) as $seg) {
        $t = $tr['t'][$seg] ?? '';
        if (trim($t) === '') { $err[] = "[$lang] $slug: missing text: \"" . mb_substr($seg, 0, 80) . '"'; continue; }
        if (!digits_ok($seg, $t)) $err[] = "[$lang] $slug: a number/time from the English is missing in: \"" . mb_substr($seg, 0, 70) . '" → "' . mb_substr($t, 0, 70) . '"';
    }
}

$cmd = $argv[1] ?? 'check';
$langs = array_keys(array_diff_key(LANGS, ['en' => 1]));

if ($cmd === 'check') {
    $err = []; $warn = [];
    $ui = ui_strings();
    if (!empty($ui['__dynamic__'])) foreach ($ui['__dynamic__'] as $w) $err[] = "t() must be given literal text (found a variable at $w)";
    foreach ($langs as $l) {
        check_lang_ui($l, $ui, $err, $warn);
        foreach (glob($root . "/app/i18n/$l/mysteries/*.json") ?: [] as $f) check_mystery($l, basename($f, '.json'), $err);
    }
    foreach ($warn as $w) fwrite(STDERR, "warning: $w\n");
    if ($err) { fwrite(STDERR, "\nTRANSLATION CHECK FAILED (" . count($err) . "):\n - " . implode("\n - ", array_slice($err, 0, 60)) . (count($err) > 60 ? "\n - … and " . (count($err) - 60) . " more" : '') . "\n"); exit(1); }
    echo "i18n check OK: " . (count($ui) - (isset($ui['__dynamic__']) ? 1 : 0)) . " UI texts × " . count($langs) . " language(s); " . implode(', ', array_map(fn($l) => $l . ' ' . count(glob($root . "/app/i18n/$l/mysteries/*.json") ?: []) . ' cases', $langs)) . "\n";
    exit(0);
}
if ($cmd === 'todo') {
    $l = $argv[2]; $cat = i18n_catalog($l); $o = [];
    foreach (ui_strings() as $s => $w) if ($s !== '__dynamic__' && (!isset($cat[$s]) || $cat[$s] === '')) $o[] = $s;
    echo json_encode($o, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n"; exit(0);
}
if ($cmd === 'extract') {
    [$l, $slug] = [$argv[2], $argv[3]]; $m = mystery_en($slug) or die("no case $slug\n");
    $tr = i18n_mystery_file($l, $slug); $have = $tr['t'] ?? [];
    $o = []; foreach (array_keys(i18n_segments($m)) as $seg) if (!isset($have[$seg]) || $have[$seg] === '') $o[] = $seg;
    echo json_encode($o, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n"; exit(0);
}
if ($cmd === 'stamp') {
    [$l, $slug] = [$argv[2], $argv[3]]; $m = mystery_en($slug) or die("no case $slug\n");
    $f = $root . "/app/i18n/$l/mysteries/$slug.json";
    $j = json_decode((string)@file_get_contents($f), true) ?: die("no file $f\n");
    $segs = array_keys(i18n_segments($m)); $miss = []; $bad = [];
    foreach ($segs as $s) { $t = $j['t'][$s] ?? ''; if (trim($t) === '') $miss[] = $s; elseif (!digits_ok($s, $t)) $bad[] = "$s → $t"; }
    if ($miss || $bad) { fwrite(STDERR, "Not stamped. Missing: " . count($miss) . "\n" . implode("\n", array_map(fn($x) => " - $x", array_slice($miss, 0, 30))) . ($bad ? "\nNumbers differ:\n - " . implode("\n - ", $bad) : '') . "\n"); exit(1); }
    $j['t'] = array_intersect_key($j['t'], array_flip($segs));       // drop pieces the English no longer has
    $j = ['hash' => i18n_hash($m), 'lang' => $l, 'slug' => $slug, 't' => $j['t']];
    file_put_contents($f, json_encode($j, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");
    echo "stamped $l/$slug (" . count($segs) . " pieces)\n"; exit(0);
}
if ($cmd === 'status') {
    $ui = ui_strings(); unset($ui['__dynamic__']);
    foreach ($langs as $l) { $cat = i18n_catalog($l); $done = count(array_filter(array_keys($ui), fn($s) => !empty($cat[$s])));
        echo "$l: UI $done/" . count($ui) . ", cases " . count(glob($root . "/app/i18n/$l/mysteries/*.json") ?: []) . '/' . count(all_mysteries_en()) . "\n"; }
    exit(0);
}
fwrite(STDERR, "usage: php tools/i18n.php check|todo <lang>|extract <lang> <slug>|stamp <lang> <slug>|status\n"); exit(2);
