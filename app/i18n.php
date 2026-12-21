<?php
/**
 * Languages. English is the source; every other language lives under a URL prefix (/es/…).
 *
 * The rules that keep translations honest (enforced in code, not by memory):
 *  1. UI text is written as t('English text'). A language's catalog (app/i18n/<lang>.php) maps English → translation.
 *     tools/i18n.php check fails (and the pre-commit hook blocks the commit) if any t() string lacks a translation.
 *  2. A translated mystery stores a fingerprint of the English text it was made from. If the English case is edited,
 *     the fingerprint no longer matches: the translation is hidden on the site at once (the visitor gets English)
 *     and the commit is blocked until the translation is updated.
 *  3. Only pages listed in I18N_ROUTES exist in another language; anything else redirects to the English page.
 */

const LANGS = ['en' => 'English', 'es' => 'Español', 'de' => 'Deutsch', 'fr' => 'Français'];
const LANG_LOCALE = ['en' => 'en', 'es' => 'es', 'de' => 'de', 'fr' => 'fr'];
const LANG_OG = ['en' => 'en_GB', 'es' => 'es_ES', 'de' => 'de_DE', 'fr' => 'fr_FR'];
/** Route handlers that are fully translated (everything they print goes through t() or translated content). */
const I18N_ROUTES = ['home', 'library', 'show', 'play', 'answer', 'daily_redirect', 'challenge_page', 'challenge_card', 'login', 'auth_email', 'auth_verify'];

$GLOBALS['LANG'] = 'en';
function lang(): string { return $GLOBALS['LANG']; }
function is_en(): bool { return $GLOBALS['LANG'] === 'en'; }

/** Strip a language prefix from the request path and remember the language. POSTs and JSON calls inherit it from the page they came from. */
function i18n_boot(string $path): string {
    if (preg_match('#^/(' . implode('|', array_keys(array_diff_key(LANGS, ['en' => 1]))) . ')(/.*)?$#', $path, $m)) {
        $GLOBALS['LANG'] = $m[1];
        return ($m[2] ?? '') !== '' ? $m[2] : '/';
    }
    $ref = (string)parse_url((string)($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_PATH);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' && preg_match('#^/([a-z]{2})(/|$)#', $ref, $m) && isset(LANGS[$m[1]]) && $m[1] !== 'en') $GLOBALS['LANG'] = $m[1];
    return $path;
}

/** Path in the current (or given) language. */
function lpath(string $path, ?string $lang = null): string {
    $lang = $lang ?? lang();
    if ($lang === 'en' || $path === '' || $path[0] !== '/' || str_starts_with($path, '//')) return $path;
    if (preg_match('~^/' . $lang . '(/|$|[?#])~', $path)) return $path;
    $bare = preg_replace('#[?\#].*$#', '', $path);
    if (!i18n_path_ok($bare, $lang)) return $path;           // not translated: link to the English page
    return '/' . $lang . ($path === '/' ? '' : $path);
}
/** Does this page exist in that language? (route translated, and for a case: a complete, current translation) */
/** A language goes live only once it has enough translated cases to be worth visiting. */
const LANG_MIN_CASES = 6;
function lang_live(string $lang): bool { return $lang === 'en' || count(i18n_mystery_slugs($lang)) >= LANG_MIN_CASES; }
function i18n_path_ok(string $path, string $lang): bool {
    if ($lang === 'en') return true;
    if (!lang_live($lang)) return false;
    static $c = [];
    $k = $lang . $path;
    if (isset($c[$k])) return $c[$k];
    if (function_exists('landing_i18n_ok') && landing_i18n_ok($path, $lang)) return $c[$k] = true;
    $fn = null;
    foreach ($GLOBALS['routes'] ?? [] as $re => $f) if (preg_match($re, $path)) { $fn = $f; break; }
    $ok = $fn !== null && in_array($fn, I18N_ROUTES, true);
    if ($ok && preg_match('#^/(?:mysteries|answer)/([a-z0-9\-]+)#', $path, $m)) $ok = i18n_mystery_ok($lang, $m[1]);
    return $c[$k] = $ok;
}
function i18n_mystery_ok(string $lang, string $slug): bool {
    if (!isset(i18n_mystery_slugs($lang)[$slug])) return false;
    foreach (mysteries_en() as $m) if ($m['slug'] === $slug) return i18n_mystery_for($m, $lang) !== null;
    return false;
}

function i18n_catalog(string $lang): array {
    static $c = [];
    if (!isset($c[$lang])) { $f = __DIR__ . '/i18n/' . $lang . '.php'; $c[$lang] = is_file($f) ? (require $f) : []; }
    return $c[$lang];
}

/** Translate UI text. {name} placeholders are filled from $vars (values are inserted as given – escape them first if needed). */
function t(string $s, array $vars = []): string {
    $l = lang();
    if ($l !== 'en') { $cat = i18n_catalog($l); if (isset($cat[$s]) && $cat[$s] !== '') $s = $cat[$s]; }
    foreach ($vars as $k => $v) $s = str_replace('{' . $k . '}', (string)$v, $s);
    return $s;
}
/** Singular/plural helper: tn(n, '1 clue', '{n} clues'). */
function tn(int $n, string $one, string $many): string { return tx($n === 1 ? $one : $many, ['n' => $n]); }
/** Translate text held in a variable (a heading passed in, a flash message). The text itself must appear as t('…') somewhere, so the check sees it. */
function tx(string $s, array $vars = []): string { return t($s, $vars); }

/** Is the current route available in this language? Otherwise send the visitor to the English page. */
function i18n_route_guard(string $fn, string $path): void {
    i18n_auto($path);
    if (is_en() || i18n_path_ok($path, lang())) return;
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') { header('Location: ' . $path . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''), true, 302); exit; }
    $GLOBALS['LANG'] = 'en';
}

/** Rewrites internal links in the finished page so they stay in the visitor's language. */
function i18n_output(string $html): string {
    if (is_en()) return $html;
    return preg_replace_callback('#<(a|form)\b[^>]*>#', function ($tag) {
        if (str_contains($tag[0], 'data-nolang')) return $tag[0];
        return preg_replace_callback('#\b(href|action)="(/[^"]*)"#', fn($m) => $m[1] . '="' . e(lpath(html_entity_decode($m[2], ENT_QUOTES))) . '"', $tag[0]);
    }, $html);
}

// ---------------------------------------------------------------- mysteries
/** Text pieces of a mystery that need translating, in a fixed order. Names, ids and dates are not text. */
// Names are translated too (Mr → Sr.); the culprit and the suspect list use the same map, so answers still match.
const I18N_SKIP_KEYS = ['slug', 'level', 'public', 'daily', 'added', 'answer'];
function i18n_segments($v, string $key = '', array &$out = []): array {
    if (is_array($v)) { foreach ($v as $k => $x) if (!in_array((string)$k, I18N_SKIP_KEYS, true) || is_int($k)) i18n_segments($x, (string)$k, $out); return $out; }
    if (!is_string($v) || $v === '') return $out;
    foreach (preg_split('#(<[^>]*>|\{\{[^}]*\}\})#', $v, -1, PREG_SPLIT_NO_EMPTY) as $piece) {
        if ($piece[0] === '<' || str_starts_with($piece, '{{')) continue;
        $tx = trim($piece);
        if ($tx === '' || !preg_match('/\p{L}/u', $tx)) continue;
        $out[$tx] = true;
    }
    return $out;
}
/** Fingerprint of the English text a translation was made from. */
function i18n_hash(array $m): string { return md5(implode("\n", array_keys(i18n_segments($m)))); }
/** Apply a segment map to one string, keeping tags, placeholders and surrounding whitespace. */
function i18n_apply_str(string $v, array $map): string {
    return implode('', array_map(function ($piece) use ($map) {
        if ($piece === '' || $piece[0] === '<' || str_starts_with($piece, '{{')) return $piece;
        $tx = trim($piece);
        if ($tx === '' || !isset($map[$tx])) return $piece;
        $lead = substr($piece, 0, strlen($piece) - strlen(ltrim($piece))); $trail = substr($piece, strlen(rtrim($piece)));
        return $lead . $map[$tx] . $trail;
    }, preg_split('#(<[^>]*>|\{\{[^}]*\}\})#', $v, -1, PREG_SPLIT_DELIM_CAPTURE)));
}
function i18n_apply($v, array $map, string $key = '') {
    if (is_array($v)) { foreach ($v as $k => $x) if (!in_array((string)$k, I18N_SKIP_KEYS, true) || is_int($k)) $v[$k] = i18n_apply($x, $map, (string)$k); return $v; }
    return is_string($v) && $v !== '' ? i18n_apply_str($v, $map) : $v;
}
/** The translation file of a mystery: ['hash' => fingerprint of the English, 't' => [English segment => translation]]. */
function i18n_mystery_file(string $lang, string $slug): ?array {
    $f = __DIR__ . '/i18n/' . $lang . '/mysteries/' . $slug . '.json';
    if (!is_file($f)) return null;
    $j = json_decode((string)file_get_contents($f), true);
    return is_array($j) && isset($j['hash'], $j['t']) ? $j : null;
}
/** The mystery in the current language, or null if it has no complete, up-to-date translation. */
function i18n_mystery(array $m): ?array { return is_en() ? $m : i18n_mystery_for($m, lang()); }
function i18n_mystery_for(array $m, string $lang): ?array {
    if ($lang === 'en') return $m;
    static $cache = [];
    $k = $lang . ':' . $m['slug'];
    if (array_key_exists($k, $cache)) return $cache[$k];
    $tr = i18n_mystery_file($lang, $m['slug']);
    if (!$tr || $tr['hash'] !== i18n_hash($m)) return $cache[$k] = null;   // missing or made from older English: never shown
    foreach (array_keys(i18n_segments($m)) as $seg) if (!isset($tr['t'][$seg]) || $tr['t'][$seg] === '') return $cache[$k] = null;
    return $cache[$k] = i18n_apply($m, $tr['t']);
}
/** Slugs translated into a language (cheap: file list only). */
function i18n_mystery_slugs(string $lang): array {
    static $c = [];
    if (!isset($c[$lang])) { $c[$lang] = []; foreach (glob(__DIR__ . '/i18n/' . $lang . '/mysteries/*.json') ?: [] as $f) $c[$lang][basename($f, '.json')] = true; }
    return $c[$lang];
}

/** <link rel=alternate> tags for a page that exists in every language listed. */
function hreflang_tags(string $path, array $langs): string {
    $h = '';
    foreach ($langs as $l) $h .= '<link rel="alternate" hreflang="' . LANG_LOCALE[$l] . '" href="' . e(url(lpath($path, $l))) . '">' . "\n";
    return $h . '<link rel="alternate" hreflang="x-default" href="' . e(url($path)) . '">' . "\n";
}

/** Links to the same page in the other languages (only where that page exists). */
function lang_switch(string $path): string {
    $out = [];
    foreach (LANGS as $l => $name) {
        if ($l === lang() || !i18n_path_ok($path, $l)) continue;
        $out[] = '<a class="lang-link" hreflang="' . $l . '" lang="' . $l . '" href="' . e($l === 'en' ? $path : '/' . $l . ($path === '/' ? '' : $path)) . '" data-nolang>' . e($name) . '</a>';
    }
    return implode(' ', $out);
}

/** A date in the visitor's language: "5 Dec" / "5 dic" (short) or "5 December" / "5 de diciembre". */
function local_date(int $ts, bool $short = false): string {
    $mon = (int)date('n', $ts) - 1; $d = (int)date('j', $ts);
    $names = ['en' => ['January','February','March','April','May','June','July','August','September','October','November','December'],
              'es' => ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'],
              'de' => ['Januar','Februar','März','April','Mai','Juni','Juli','August','September','Oktober','November','Dezember'],
              'fr' => ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre']];
    $n = $names[lang()] ?? $names['en'];
    $sep = lang() === 'de' ? '. ' : ' ';
    if ($short) return $d . $sep . mb_substr($n[$mon], 0, 3);
    return lang() === 'es' ? $d . ' de ' . $n[$mon] : $d . $sep . $n[$mon];
}

// ---------------------------------------------------------------- choosing a language
const LANG_COOKIE = 'sc_lang';
/** The visitor's chosen language (flag menu), or null if they never chose. */
function lang_chosen(): ?string { $c = (string)($_COOKIE[LANG_COOKIE] ?? ''); return isset(LANGS[$c]) ? $c : null; }
/** Best language from the browser's Accept-Language header (it follows the visitor's country/settings). English by default. */
function lang_from_browser(): string {
    $h = strtolower((string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    $best = 'en'; $bq = -1.0;
    foreach (explode(',', $h) as $part) {
        if (!preg_match('/^\s*([a-z]{2})(?:-[a-z0-9]+)?\s*(?:;\s*q=([0-9.]+))?/', $part, $m)) continue;
        $q = isset($m[2]) ? (float)$m[2] : 1.0;
        if (isset(LANGS[$m[1]]) && $q > $bq) { $best = $m[1]; $bq = $q; }
        if ($m[1] === 'en' && $q >= $bq) { $best = 'en'; $bq = $q; }
    }
    return $best;
}
function i18n_is_bot(): bool { return (bool)preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|headless|lighthouse|google-|bing|yandex|baidu|duckduck/i', (string)($_SERVER['HTTP_USER_AGENT'] ?? '')); }
/**
 * ?setlang=xx (from the flag menu) stores the choice. On an English page, a person (never a search engine) who has not
 * chosen and whose browser prefers another language we have this page in, is sent there once.
 */
function i18n_auto(string $path): void {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') return;
    $set = (string)($_GET['setlang'] ?? '');
    if (isset(LANGS[$set])) {
        setcookie(LANG_COOKIE, $set, ['expires' => time() + 400 * 86400, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax']);
        $_COOKIE[LANG_COOKIE] = $set;
        $q = $_GET; unset($q['setlang']);
        $target = i18n_path_ok($path, $set) ? ($set === 'en' ? $path : '/' . $set . ($path === '/' ? '' : $path)) : ($set === 'en' ? '/' : '/' . $set);
        header('Location: ' . $target . ($q ? '?' . http_build_query($q) : ''), true, 302); exit;
    }
    if (!is_en() || i18n_is_bot() || isset($_GET['nolang'])) return;
    $want = lang_chosen() ?? lang_from_browser();
    if ($want === 'en' || !i18n_path_ok($path, $want)) return;
    header('Vary: Accept-Language, Cookie');
    header('Location: /' . $want . ($path === '/' ? '' : $path) . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''), true, 302); exit;
}
function lang_flag(string $l): string {
    $f = [
        'en' => '<svg viewBox="0 0 60 30" width="22" height="11" aria-hidden="true"><clipPath id="fgb"><path d="M0,0v30h60V0z"/></clipPath><clipPath id="fgb2"><path d="M30,15h30v15zv15H0zH0V0zV0h30z"/></clipPath><g clip-path="url(#fgb)"><path d="M0,0v30h60V0z" fill="#012169"/><path d="M0,0 60,30M60,0 0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 60,30M60,0 0,30" clip-path="url(#fgb2)" stroke="#C8102E" stroke-width="4"/><path d="M30,0v30M0,15h60" stroke="#fff" stroke-width="10"/><path d="M30,0v30M0,15h60" stroke="#C8102E" stroke-width="6"/></g></svg>',
        'es' => '<svg viewBox="0 0 60 30" width="22" height="11" aria-hidden="true"><path d="M0,0h60v30H0z" fill="#AA151B"/><path d="M0,7.5h60v15H0z" fill="#F1BF00"/></svg>',
        'de' => '<svg viewBox="0 0 60 30" width="22" height="11" aria-hidden="true"><path d="M0,0h60v10H0z" fill="#000"/><path d="M0,10h60v10H0z" fill="#DD0000"/><path d="M0,20h60v10H0z" fill="#FFCE00"/></svg>',
        'fr' => '<svg viewBox="0 0 60 30" width="22" height="11" aria-hidden="true"><path d="M0,0h20v30H0z" fill="#002654"/><path d="M20,0h20v30H20z" fill="#fff"/><path d="M40,0h20v30H40z" fill="#CE1126"/></svg>',
    ];
    return $f[$l] ?? '';
}
/** The flag menu: current language's flag; click to see every language (the same page where it exists, else that language's home). */
function lang_menu(string $path): string {
    $cur = lang();
    $items = '';
    foreach (LANGS as $l => $name) {
        if (!lang_live($l)) continue;
        $href = $path . (str_contains($path, '?') ? '&' : '?') . 'setlang=' . $l;
        $note = i18n_path_ok($path, $l) ? '' : ' <small>(' . e($l === 'en' ? 'home' : t('home page')) . ')</small>';
        $items .= '<a href="' . e($href) . '" data-nolang hreflang="' . $l . '" lang="' . $l . '"' . ($l === $cur ? ' aria-current="true"' : '') . '>' . lang_flag($l) . ' ' . e($name) . $note . '</a>';
    }
    return '<details class="lang-menu"><summary aria-label="' . e(t('Language')) . ': ' . e(LANGS[$cur]) . '">' . lang_flag($cur) . ' <span>' . strtoupper($cur) . '</span></summary><div class="lang-list">' . $items . '</div></details>';
}

/** The visitor's first browser language tag, e.g. "de-at", "en-us", "fr" ('' if none). */
function browser_tag(): string {
    $h = strtolower(trim(explode(',', (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''))[0]));
    $h = trim(explode(';', $h)[0]);
    return preg_match('/^[a-z]{2,3}(-[a-z0-9]{2,4})?$/', $h) ? $h : '';
}
/** Counts each human visitor once a day, by browser language and the site language they saw (for the admin dashboard). */
function count_visit(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' || i18n_is_bot() || is_admin_session()) return;
    $day = gmdate('Y-m-d');
    if (($_COOKIE['sc_v'] ?? '') === $day || headers_sent()) return;
    setcookie('sc_v', $day, ['expires' => time() + 2 * 86400, 'path' => '/', 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    $b = browser_tag() ?: '?'; $l = (string)($GLOBALS['LANG'] ?? 'en');
    try {
        $u = db()->prepare('UPDATE visit_lang SET n = n + 1 WHERE day = ? AND browser_lang = ? AND site_lang = ?');
        $u->execute([$day, $b, $l]);
        if (!$u->rowCount()) db()->prepare('INSERT INTO visit_lang (day, browser_lang, site_lang, n) VALUES (?,?,?,1)')->execute([$day, $b, $l]);
    } catch (Throwable $e) {}
}
/** "de-at" → "German (AT)". */
function lang_label(string $tag): string {
    static $names = ['en'=>'English','es'=>'Spanish','de'=>'German','fr'=>'French','da'=>'Danish','sv'=>'Swedish','nb'=>'Norwegian','no'=>'Norwegian','nl'=>'Dutch','it'=>'Italian','pt'=>'Portuguese','pl'=>'Polish','ru'=>'Russian','uk'=>'Ukrainian','fi'=>'Finnish','ja'=>'Japanese','zh'=>'Chinese','ko'=>'Korean','tr'=>'Turkish','ar'=>'Arabic','hi'=>'Hindi','cs'=>'Czech','hu'=>'Hungarian','ro'=>'Romanian','el'=>'Greek','he'=>'Hebrew','id'=>'Indonesian','th'=>'Thai','vi'=>'Vietnamese','ca'=>'Catalan'];
    if ($tag === '' || $tag === '?') return 'unknown';
    [$l, $r] = array_pad(explode('-', $tag, 2), 2, '');
    return ($names[$l] ?? strtoupper($l)) . ($r !== '' ? ' (' . strtoupper($r) . ')' : '');
}
