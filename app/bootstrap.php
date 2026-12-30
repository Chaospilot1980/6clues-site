<?php
declare(strict_types=1);

$cfgFile = __DIR__ . '/config.php';
if (!is_file($cfgFile)) {
    http_response_code(500);
    exit('Missing app/config.php – copy app/config.sample.php and fill it in.');
}
$CFG = require $cfgFile;

require_once __DIR__ . '/smtp.php';
function cfg(string $k, $default = null) { global $CFG; return $CFG[$k] ?? $default; }
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $path = '/'): string { return rtrim((string)cfg('base_url'), '/') . $path; }
function redirect(string $path): never { header('Location: ' . (function_exists('lpath') ? lpath($path) : $path), true, 303); exit; }

// ---------- session ----------
$secure = (($_SERVER['HTTPS'] ?? '') === 'on') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('sixclues');
// Own session folder with a long lifetime: on the shared host the default folder is cleaned after ~24 minutes,
// so a paused escape room lost its session – and with it the CSRF token, so the finish was silently rejected.
$sessDir = __DIR__ . '/sessions';
if (!is_dir($sessDir)) @mkdir($sessDir, 0700, true);
if (is_dir($sessDir) && is_writable($sessDir)) {
    session_save_path($sessDir);
    ini_set('session.gc_maxlifetime', (string)(60 * 60 * 24 * 30));
    ini_set('session.gc_probability', '1'); ini_set('session.gc_divisor', '1000');
}
session_set_cookie_params(['lifetime' => 60 * 60 * 24 * 60, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
session_start();

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Your session expired. Please go back and try again.');
    }
}
function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m;
}

// ---------- database ----------
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = (string)cfg('db_dsn');
    if (str_starts_with($dsn, 'sqlite:')) {
        $dir = dirname(substr($dsn, 7));
        if (!is_dir($dir)) @mkdir($dir, 0700, true);
    }
    $pdo = new PDO($dsn, (string)cfg('db_user', ''), (string)cfg('db_pass', ''), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    migrate($pdo);
    return $pdo;
}

function migrate(PDO $pdo): void {
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $id = $mysql ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $engine = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id $id,
        google_sub VARCHAR(64) NOT NULL UNIQUE,
        email VARCHAR(255) NOT NULL,
        name VARCHAR(255) NOT NULL DEFAULT '',
        picture VARCHAR(500) NOT NULL DEFAULT '',
        newsletter TINYINT NOT NULL DEFAULT 0,
        newsletter_at DATETIME NULL,
        source VARCHAR(100) NOT NULL DEFAULT '',
        created_at DATETIME NOT NULL,
        last_login_at DATETIME NOT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS attempts (
        id $id,
        user_id INT NOT NULL,
        slug VARCHAR(100) NOT NULL,
        guess VARCHAR(100) NOT NULL,
        correct TINYINT NOT NULL,
        created_at DATETIME NOT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS login_tokens (
        token_hash CHAR(64) NOT NULL PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        name VARCHAR(255) NOT NULL DEFAULT '',
        newsletter TINYINT NOT NULL DEFAULT 0,
        next_path VARCHAR(255) NOT NULL DEFAULT '/me',
        expires_at DATETIME NOT NULL,
        created_at DATETIME NOT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS newsletters (
        id $id,
        subject VARCHAR(255) NOT NULL,
        body TEXT NOT NULL,
        recipients INT NOT NULL DEFAULT 0,
        sent_at DATETIME NOT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS nl_queue (id $id, newsletter_id INT NOT NULL, user_id INT NOT NULL, status INT NOT NULL DEFAULT 0, tries INT NOT NULL DEFAULT 0, info VARCHAR(255) NULL, sent_at DATETIME NULL)$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
        user_id INT NOT NULL,
        slug VARCHAR(100) NOT NULL,
        stars TINYINT NOT NULL,
        body VARCHAR(400) NOT NULL DEFAULT '',
        show_name TINYINT NOT NULL DEFAULT 0,
        approved TINYINT NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL,
        PRIMARY KEY (user_id, slug)
    )$engine");
    game_migrate($pdo, $id, $engine);
    gn_migrate($pdo, $id, $engine);
    escape_migrate($pdo, $id, $engine);
    if (function_exists('partner_migrate')) partner_migrate($pdo, $id, $engine);
    if (function_exists('classroom_migrate')) classroom_migrate($pdo, $id, $engine);
    // Who uses the site: language at sign-up + a daily count of visitors per browser language.
    try { $pdo->query('SELECT browser_lang FROM users LIMIT 1'); }
    catch (Throwable $e) { $pdo->exec("ALTER TABLE users ADD COLUMN lang VARCHAR(5) NOT NULL DEFAULT ''"); $pdo->exec("ALTER TABLE users ADD COLUMN browser_lang VARCHAR(12) NOT NULL DEFAULT ''"); }
    $pdo->exec("CREATE TABLE IF NOT EXISTS visit_lang (day DATE NOT NULL, browser_lang VARCHAR(12) NOT NULL, site_lang VARCHAR(5) NOT NULL, n INT NOT NULL DEFAULT 0, PRIMARY KEY (day, browser_lang, site_lang))$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS remember_tokens (id $id, user_id INT NOT NULL, selector VARCHAR(24) NOT NULL UNIQUE, token_hash CHAR(64) NOT NULL, expires_at DATETIME NOT NULL)$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS leaderboard (
        user_id INT NOT NULL PRIMARY KEY,
        alias VARCHAR(40) NOT NULL,
        created_at DATETIME NOT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS solves (
        user_id INT NOT NULL,
        slug VARCHAR(100) NOT NULL,
        solved_at DATETIME NOT NULL,
        attempts INT NOT NULL DEFAULT 1,
        gave_up TINYINT NOT NULL DEFAULT 0,
        PRIMARY KEY (user_id, slug)
    )$engine");
}
function now(): string { return gmdate('Y-m-d H:i:s'); }

// ---------- mysteries ----------
/** Every case incl. upcoming ones (loaded once per request). Only for internal use, never list these publicly. */
function mysteries_raw(): array { static $r = null; return $r ??= require __DIR__ . '/mysteries.php'; }
/** All public cases in English (the source language). */
function mysteries_en(): array {
    static $all = null;
    if ($all === null) {
        $t = today();
        // A case goes public on its own day (as the daily case). Admins can preview upcoming cases.
        $all = array_values(array_filter(mysteries_raw(), fn($m) => ($m['public'] ?? '') <= $t || is_admin_session()));
    }
    return $all;
}
/** Public cases in the visitor's language: in other languages only cases with a complete, up-to-date translation exist. */
function mysteries(): array {
    static $by = [];
    $l = function_exists('lang') ? lang() : 'en';
    if (!isset($by[$l])) {
        $all = mysteries_en();
        if ($l !== 'en') { $ok = i18n_mystery_slugs($l); $all = array_values(array_filter(array_map(fn($m) => isset($ok[$m['slug']]) ? i18n_mystery($m) : null, $all))); }
        $by[$l] = array_map('mystery_unbold', $all);
    }
    return $by[$l];
}
/** Above level 1 no clue may be highlighted: bold/strong inside the evidence and posters gave the answer away (Dennis, 25 Dec). Applied after translation so i18n hashes stay valid. */
function mystery_unbold(array $m): array {
    if ((int)($m['level'] ?? 1) < 2) return $m;
    $strip = fn($h) => is_string($h) ? preg_replace('#</?(?:b|strong)(?:\s[^>]*)?>#i', '', $h) : $h;
    foreach ($m['clues'] as &$c) { foreach (['evidence', 'poster'] as $k) if (isset($c[$k])) $c[$k] = is_array($c[$k]) ? array_map($strip, $c[$k]) : $strip($c[$k]); }
    return $m;
}
function mystery(string $slug): ?array {
    foreach (mysteries() as $m) if ($m['slug'] === $slug) return $m;
    return null;
}
function level_name(int $l): string { return [1 => t('Rookie'), 2 => t('Detective'), 3 => t('Mastermind')][$l] ?? t('Level {n}', ['n' => $l]); }

// ---------- users ----------
function current_user(): ?array {
    static $u = false;
    if ($u !== false) return $u;
    $u = null;
    if (empty($_SESSION['uid'])) remember_restore();
    if (!empty($_SESSION['uid'])) {
        $st = db()->prepare('SELECT * FROM users WHERE id = ?');
        $st->execute([$_SESSION['uid']]);
        $u = $st->fetch() ?: null;
    }
    return $u;
}
function is_admin_session(): bool {
    static $a = null;
    if ($a !== null) return $a;
    $a = false;
    if (empty($_SESSION['uid'])) return false;
    $st = db()->prepare('SELECT email FROM users WHERE id = ?'); $st->execute([$_SESSION['uid']]);
    return $a = in_array(strtolower((string)$st->fetchColumn()), array_map('strtolower', (array)cfg('admin_emails', [])), true);
}
function is_admin(): bool {
    $u = current_user();
    return $u && in_array(strtolower($u['email']), array_map('strtolower', (array)cfg('admin_emails', [])), true);
}
function login_user(array $p): void {
    $pdo = db();
    $st = $pdo->prepare('SELECT id FROM users WHERE google_sub = ?');
    $st->execute([$p['sub']]);
    $id = $st->fetchColumn();
    if (!$id) {
        $st = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?)');
        $st->execute([$p['email']]);
        $id = $st->fetchColumn();
        if ($id && str_starts_with($p['sub'], 'email:') === false) {
            $pdo->prepare('UPDATE users SET google_sub = ? WHERE id = ?')->execute([$p['sub'], $id]);
        }
    }
    if ($id) {
        $pdo->prepare("UPDATE users SET email = ?, name = CASE WHEN ? <> '' THEN ? ELSE name END, picture = CASE WHEN ? <> '' THEN ? ELSE picture END, last_login_at = ? WHERE id = ?")
            ->execute([$p['email'], $p['name'] ?? '', $p['name'] ?? '', $p['picture'] ?? '', $p['picture'] ?? '', now(), $id]);
        $_SESSION['ga_event'] = 'login';
    } else {
        $pdo->prepare('INSERT INTO users (google_sub, email, name, picture, source, created_at, last_login_at, lang, browser_lang) VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([$p['sub'], $p['email'], $p['name'] ?? '', $p['picture'] ?? '', substr((string)($_SESSION['source'] ?? ''), 0, 100), now(), now(), (string)($GLOBALS['LANG'] ?? 'en'), browser_tag()]);
        $id = $pdo->lastInsertId();
        $_SESSION['ga_event'] = 'sign_up';
        $_SESSION['ask_newsletter'] = 1;
    }
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$id;
    merge_guest_plays((int)$id);
    $want = $_POST['remember'] ?? ($_SESSION['remember_pref'] ?? '1');
    if ($want === '1') remember_issue((int)$id);
}

// ---------- "keep me signed in" (30 days, survives server-side session cleanup) ----------
const REMEMBER_DAYS = 30;
function remember_cookie(string $v, int $exp): void {
    $secure = (($_SERVER['HTTPS'] ?? '') === 'on') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    setcookie('sx_remember', $v, ['expires' => $exp, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
}
function remember_issue(int $uid): void {
    $sel = bin2hex(random_bytes(9)); $tok = bin2hex(random_bytes(24)); $exp = time() + REMEMBER_DAYS * 86400;
    $pdo = db();
    $pdo->prepare('DELETE FROM remember_tokens WHERE expires_at < ?')->execute([now()]);
    $pdo->prepare('INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at) VALUES (?,?,?,?)')->execute([$uid, $sel, hash('sha256', $tok), gmdate('Y-m-d H:i:s', $exp)]);
    remember_cookie($sel . ':' . $tok, $exp);
}
function remember_restore(): void {
    $c = (string)($_COOKIE['sx_remember'] ?? '');
    if (!preg_match('/^([a-f0-9]{18}):([a-f0-9]{48})$/', $c, $m)) return;
    $pdo = db();
    $st = $pdo->prepare('SELECT * FROM remember_tokens WHERE selector = ? AND expires_at >= ?');
    $st->execute([$m[1], now()]);
    $row = $st->fetch();
    if (!$row || !hash_equals($row['token_hash'], hash('sha256', $m[2]))) return;   // don't wipe the cookie: a parallel request may already have rotated it
    // Rotate on use, but keep the old token valid for 2 minutes: two requests sent at once (page + save + finish)
    // used to race – the second found its token deleted and the player was silently logged out mid-escape.
    $pdo->prepare('UPDATE remember_tokens SET expires_at = ? WHERE id = ? AND expires_at > ?')->execute([gmdate('Y-m-d H:i:s', time() + 120), $row['id'], gmdate('Y-m-d H:i:s', time() + 120)]);
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$row['user_id'];
    remember_issue((int)$row['user_id']);
}
function remember_clear(): void {
    $c = (string)($_COOKIE['sx_remember'] ?? '');
    if (preg_match('/^([a-f0-9]{18}):/', $c, $m)) db()->prepare('DELETE FROM remember_tokens WHERE selector = ?')->execute([$m[1]]);
    remember_cookie('', time() - 3600);
}

/** Verifies a Google Identity Services ID token with Google's tokeninfo endpoint. */
function verify_google_token(string $jwt): ?array {
    $ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($jwt));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($code !== 200 || !$body) return null;
    $p = json_decode($body, true);
    if (!is_array($p)) return null;
    if (($p['aud'] ?? '') !== cfg('google_client_id')) return null;
    if (!in_array($p['iss'] ?? '', ['accounts.google.com', 'https://accounts.google.com'], true)) return null;
    if ((int)($p['exp'] ?? 0) < time()) return null;
    if (($p['email_verified'] ?? '') !== 'true' && ($p['email_verified'] ?? null) !== true) return null;
    return $p;
}

function user_progress(int $uid): array {
    $st = db()->prepare('SELECT slug, solved_at, attempts, gave_up FROM solves WHERE user_id = ?');
    $st->execute([$uid]);
    $out = [];
    foreach ($st->fetchAll() as $r) $out[$r['slug']] = $r;
    $st = db()->prepare('SELECT slug, COUNT(*) n FROM attempts WHERE user_id = ? GROUP BY slug');
    $st->execute([$uid]);
    foreach ($st->fetchAll() as $r) if (!isset($out[$r['slug']])) $out[$r['slug']] = ['open' => true, 'attempts' => (int)$r['n']];
    return $out;
}

/** Progress for whoever is playing: the account's, or – for a guest – this browser's plays (answered = closed). */
function player_progress(): array {
    $u = current_user();
    if ($u) return user_progress((int)$u['id']);
    $g = function_exists('guest_id') ? guest_id() : null; if (!$g) return [];
    try {
        $st = db()->prepare('SELECT slug, MAX(answered_at) a, MAX(correct) c FROM plays WHERE guest_id = ? AND user_id IS NULL GROUP BY slug');
        $st->execute([$g]); $out = [];
        foreach ($st->fetchAll() as $r) $out[$r['slug']] = $r['a'] ? ['solved_at' => $r['a'], 'gave_up' => $r['c'] ? 0 : 1] : ['open' => true, 'attempts' => 0];
        return $out;
    } catch (Throwable $e) { return []; }
}

/** Up to $n unsolved mysteries, closest to the player's current level first. */
function suggestions(?array $user, int $n = 3, string $except = ''): array {
    $prog = $user ? user_progress((int)$user['id']) : [];
    $best = 1;
    foreach (mysteries() as $m) if (isset($prog[$m['slug']]['solved_at']) && empty($prog[$m['slug']]['gave_up'])) $best = max($best, $m['level']);
    $target = min(3, $best + (count(array_filter($prog, fn($p) => isset($p['solved_at']))) >= 2 ? 1 : 0));
    $list = array_filter(mysteries(), fn($m) => $m['slug'] !== $except && !isset($prog[$m['slug']]['solved_at']));
    usort($list, fn($a, $b) => abs($a['level'] - $target) <=> abs($b['level'] - $target) ?: $a['level'] <=> $b['level']);
    return array_slice($list, 0, $n);
}

function send_login_link(string $email, string $name, bool $newsletter, string $next): bool {
    $token = bin2hex(random_bytes(24));
    db()->prepare('DELETE FROM login_tokens WHERE expires_at < ?')->execute([now()]);
    db()->prepare('INSERT INTO login_tokens (token_hash, email, name, newsletter, next_path, expires_at, created_at) VALUES (?,?,?,?,?,?,?)')
        ->execute([hash('sha256', $token), $email, $name, $newsletter ? 1 : 0, $next, gmdate('Y-m-d H:i:s', time() + 3600), now()]);
    $link = url((function_exists('lpath') ? lpath('/auth/verify') : '/auth/verify') . '?t=' . $token);
    $site = (string)cfg('site_name');
    $from = (string)cfg('contact_email');
    $body = t('Hi {name},', ['name' => $name ?: t('detective')]) . "\r\n\r\n" . t('Click the link below to sign in to {site}. It works for one hour.', ['site' => $site]) . "\r\n\r\n$link\r\n\r\n" . t('If you didn’t ask for this, just ignore this email.') . "\r\n\r\n– $site";
    return smtp_send($email, t('Your sign-in link for {site}', ['site' => $site]), $body, [$from, $site], ["Reply-To: $from"]);
}

function app_secret(): string {
    $s = (string)cfg('secret', '');
    if ($s !== '' && !str_starts_with($s, 'CHANGE-ME')) return $s;
    // Kept outside the web folder and outside git
    $f = dirname(__DIR__, 2) . '/data/secret.txt';
    if (!is_file($f)) { @mkdir(dirname($f), 0700, true); @file_put_contents($f, bin2hex(random_bytes(32))); }
    return trim((string)@file_get_contents($f)) ?: 'fallback';
}
function unsub_token(int $uid): string { return substr(hash_hmac('sha256', 'unsub:' . $uid, app_secret()), 0, 32); }
function unsub_url(int $uid): string { return url('/unsubscribe?u=' . $uid . '&t=' . unsub_token($uid)); }

function send_newsletter_mail(array $user, string $subject, string $body, ?string $campaign = null): bool {
    $site = (string)cfg('site_name');
    $from = (string)cfg('contact_email');
    $src = str_replace('{name}', first_name((string)($user['name'] ?? '')) ?: 'detective', $body);
    $src = nl_utm($src, $campaign ?? gmdate('Ymd'));
    $unsub = unsub_url((int)$user['id']);
    $text = nl_plain($src) . "\r\n\r\n--\r\nYou get this email because you asked to hear about new mysteries on $site.\r\nUnsubscribe with one click: $unsub\r\n";
    $html = nl_has_markup($body) ? nl_html($src, $subject, $unsub) : null;
    return smtp_send($user['email'], $subject, $text, [$from, $site], ["Reply-To: $from", "List-Unsubscribe: <$unsub>", "List-Unsubscribe-Post: List-Unsubscribe=One-Click"], $html);
}

/** Adds utm tags to links to 6clues.com so clicks from a newsletter show up in Google Analytics. */
function nl_utm(string $b, string $campaign): string {
    return preg_replace_callback('#https://6clues\.com(/[^\s)\]<>"]*)?#', function ($m) use ($campaign) {
        $u = $m[0]; if (str_contains($u, 'utm_') || preg_match('#\.(ics|jpe?g|png|pdf)$#', $u)) return $u;
        return $u . (str_contains($u, '?') ? '&' : '?') . 'utm_source=newsletter&utm_medium=email&utm_campaign=' . rawurlencode($campaign);
    }, $b);
}

/** Newsletter queue: mails go out in small batches (cron + admin button) so big lists are not throttled as bulk. */
function nl_queue_newsletter(string $subject, string $body): int {
    $pdo = db();
    $pdo->prepare('INSERT INTO newsletters (subject, body, recipients, sent_at) VALUES (?,?,?,?)')->execute([$subject, $body, 0, now()]);
    $nid = (int)$pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO nl_queue (newsletter_id, user_id) VALUES (?,?)');
    $n = 0;
    foreach ($pdo->query('SELECT id FROM users WHERE newsletter = 1 ORDER BY id')->fetchAll() as $u) { $ins->execute([$nid, (int)$u['id']]); $n++; }
    return $n;
}
function nl_process(int $max = 30): string {
    $pdo = db();
    $rows = $pdo->query('SELECT q.id qid, q.newsletter_id, q.tries, u.* FROM nl_queue q JOIN users u ON u.id = q.user_id WHERE q.status = 0 ORDER BY q.id LIMIT ' . max(1, $max))->fetchAll();
    if (!$rows) return 'queue empty';
    @set_time_limit(0);
    $nls = []; $ok = 0; $fail = 0;
    $upd = $pdo->prepare('UPDATE nl_queue SET status = ?, tries = ?, info = ?, sent_at = ? WHERE id = ?');
    foreach ($rows as $r) {
        $nl = $nls[$r['newsletter_id']] ??= $pdo->query('SELECT * FROM newsletters WHERE id = ' . (int)$r['newsletter_id'])->fetch();
        if (!$nl || !(int)$r['newsletter']) { $upd->execute([3, (int)$r['tries'], 'skipped', now(), $r['qid']]); continue; }
        $sent = send_newsletter_mail($r, (string)$nl['subject'], (string)$nl['body'], substr((string)$nl['sent_at'], 0, 10));
        $tries = (int)$r['tries'] + 1;
        $info = substr($sent ? (string)($GLOBALS['smtp_last'] ?? 'ok') : (string)($GLOBALS['smtp_error'] ?? 'error'), 0, 250);
        $upd->execute([$sent ? 1 : ($tries >= 3 ? 2 : 0), $tries, $info, now(), $r['qid']]);
        if ($sent) { $ok++; $pdo->prepare('UPDATE newsletters SET recipients = recipients + 1 WHERE id = ?')->execute([$r['newsletter_id']]); } else $fail++;
        sleep(2);
    }
    return "sent $ok, failed $fail";
}

/* Newsletter markup (all optional; plain text still works):
 *   [img /path/or/url.jpg]        a full-width picture (own paragraph)
 *   [Button label](https://...)   a red button when on its own line, a link inside a sentence
 *   ALL CAPS FIRST LINE           a heading for that paragraph
 *   [box] ... [/box]              a highlighted box (own paragraphs) */
function nl_has_markup(string $b): bool { return (bool)preg_match('/\[img |\]\(https?:|\[box\]/', $b); }
function nl_abs(string $u): string { return preg_match('#^https?://#', $u) ? $u : 'https://6clues.com' . (str_starts_with($u, '/') ? '' : '/') . $u; }
function nl_plain(string $b): string {
    $b = preg_replace('/^\[img [^\]]+\]\s*$/m', '', $b);
    $b = preg_replace('/^\[\/?box\]\s*$/m', '', $b);
    $b = preg_replace('/\[([^\]]+)\]\((https?:[^)\s]+)\)/', '$1: $2', $b);
    return trim(preg_replace("/\n{3,}/", "\n\n", $b));
}
function nl_inline(string $t): string {
    $t = e($t);
    $t = preg_replace('/\[([^\]]+)\]\((https?:[^)\s]+)\)/', '<a href="$2" style="color:#b3261e;font-weight:bold">$1</a>', $t);
    $t = preg_replace('#(?<!["=>])(https?://[^\s<]+)#', '<a href="$1" style="color:#b3261e">$1</a>', $t);
    return nl2br($t);
}
function nl_html(string $body, string $subject, string $unsub): string {
    $font = "font-family:Georgia,'Times New Roman',serif";
    $sans = "font-family:-apple-system,Segoe UI,Helvetica,Arial,sans-serif";
    $out = ''; $inBox = false;
    foreach (preg_split("/\n\s*\n/", trim(str_replace("\r\n", "\n", $body))) as $p) {
        $p = trim($p);
        if ($p === '[box]') { $inBox = true; $out .= '<tr><td style="padding:8px 28px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fbf3e4;border:2px dashed #b3261e;border-radius:10px"><tr><td style="padding:18px 20px;' . $sans . ';font-size:16px;line-height:1.55;color:#2b2420">'; continue; }
        if ($p === '[/box]') { $inBox = false; $out .= '</td></tr></table></td></tr>'; continue; }
        $cell = fn($html) => $inBox ? $html : '<tr><td style="padding:8px 28px;' . $sans . ';font-size:16px;line-height:1.6;color:#2b2420">' . $html . '</td></tr>';
        if (preg_match('/^\[img ([^\]]+)\]$/', $p, $m)) {
            $img = '<img src="' . e(nl_abs(trim($m[1]))) . '" width="544" alt="" style="display:block;width:100%;max-width:544px;height:auto;border-radius:10px;border:0">';
            $out .= $inBox ? '<p style="margin:0 0 12px">' . $img . '</p>' : '<tr><td style="padding:10px 28px">' . $img . '</td></tr>';
            continue;
        }
        $lines = explode("\n", $p); $html = '';
        if (preg_match('/^[^a-z]{3,80}$/u', $lines[0]) && preg_match('/[A-Z]{3}/', $lines[0])) {
            $html .= '<h2 style="margin:14px 0 6px;' . $font . ';font-size:21px;color:#b3261e;letter-spacing:.5px">' . e(array_shift($lines)) . '</h2>';
        }
        $buf = [];
        foreach ($lines as $l) {
            if (preg_match('/^\[([^\]]+)\]\((https?:[^)\s]+)\)$/', trim($l), $m)) {
                if ($buf) { $html .= '<p style="margin:0 0 10px">' . nl_inline(implode("\n", $buf)) . '</p>'; $buf = []; }
                $html .= '<p style="margin:6px 0 12px"><a href="' . e($m[2]) . '" style="display:inline-block;background:#b3261e;color:#ffffff;text-decoration:none;font-weight:bold;padding:11px 20px;border-radius:999px;' . $sans . ';font-size:15px">' . e($m[1]) . '</a></p>';
            } else { $buf[] = $l; }
        }
        if ($buf) $html .= '<p style="margin:0 0 10px">' . nl_inline(implode("\n", $buf)) . '</p>';
        $out .= $cell($html);
    }
    return '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($subject) . '</title></head>'
        . '<body style="margin:0;padding:0;background:#1d3b2a">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#1d3b2a"><tr><td align="center" style="padding:24px 10px">'
        . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#fffaf2;border-radius:14px;overflow:hidden">'
        . '<tr><td style="background:#b3261e;padding:18px 28px;' . $font . ';color:#ffffff;font-size:24px;font-weight:bold;letter-spacing:1px">❄ SIX CLUES <span style="font-size:14px;font-weight:normal;letter-spacing:0;opacity:.9">· free mysteries</span></td></tr>'
        . $out
        . '<tr><td style="padding:22px 28px 26px;' . $sans . ';font-size:12px;line-height:1.5;color:#7a6e64;border-top:1px solid #eadfcd">You get this email because you asked to hear about new mysteries on Six Clues. <a href="' . e($unsub) . '" style="color:#7a6e64">Unsubscribe with one click</a>.</td></tr>'
        . '</table></td></tr></table></body></html>';
}

/** Approved reviews with first name, newest first. */
function reviews(?string $slug = null, int $limit = 6, int $minStars = 1): array {
    $sql = "SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.approved = 1 AND r.stars >= ? AND r.body <> ''" . ($slug ? ' AND r.slug = ?' : '') . ' ORDER BY r.created_at DESC LIMIT ' . (int)$limit;
    $st = db()->prepare($sql);
    $st->execute($slug ? [$minStars, $slug] : [$minStars]);
    return $st->fetchAll();
}
function first_name(string $n): string { $p = preg_split('/\s+/', trim($n)); return $p[0] ?? ''; }
function render_reviews(array $rs): string {
    if (!$rs) return '';
    $h = '<div class="reviews">';
    foreach ($rs as $r) {
        $m = mystery($r['slug']);
        $h .= '<figure class="review"><div class="stars" aria-label="' . (int)$r['stars'] . ' out of 5 stars">' . str_repeat('★', (int)$r['stars']) . str_repeat('☆', 5 - (int)$r['stars']) . '</div>'
            . '<blockquote>' . e($r['body']) . '</blockquote><figcaption>– ' . ($r['show_name'] ? e(first_name($r['name'])) : 'A detective')
            . ($m ? ', on <a href="/mysteries/' . e($m['slug']) . '">' . e($m['title']) . '</a>' : '') . '</figcaption></figure>';
    }
    return $h . '</div>';
}

/** Per-mystery play statistics: players, solved, solve rate (%), average guesses, average stars. */
function mystery_stats(): array {
    static $s = null;
    if ($s !== null) return $s;
    $s = [];
    try {
        $pdo = db();
        $players = $pdo->query('SELECT slug, COUNT(DISTINCT user_id) n FROM (SELECT slug, user_id FROM attempts UNION SELECT slug, user_id FROM solves) t GROUP BY slug')->fetchAll();
        foreach ($players as $r) $s[$r['slug']] = ['players' => (int)$r['n'], 'solved' => 0, 'rate' => null, 'avg_attempts' => null, 'stars' => null, 'ratings' => 0];
        foreach ($pdo->query('SELECT slug, SUM(CASE WHEN gave_up = 0 THEN 1 ELSE 0 END) solved, AVG(CASE WHEN gave_up = 0 THEN attempts END) a FROM solves GROUP BY slug')->fetchAll() as $r) {
            if (!isset($s[$r['slug']])) continue;
            $s[$r['slug']]['solved'] = (int)$r['solved'];
            $s[$r['slug']]['avg_attempts'] = $r['a'] !== null ? round((float)$r['a'], 1) : null;
        }
        foreach ($pdo->query('SELECT slug, AVG(stars) a, COUNT(*) n FROM reviews GROUP BY slug')->fetchAll() as $r) {
            if (!isset($s[$r['slug']])) continue;
            $s[$r['slug']]['stars'] = round((float)$r['a'], 1);
            $s[$r['slug']]['ratings'] = (int)$r['n'];
        }
        foreach ($s as $k => $v) $s[$k]['rate'] = $v['players'] ? (int)round($v['solved'] / $v['players'] * 100) : null;
    } catch (Throwable $e) { $s = []; }
    return $s;
}
const STATS_MIN_PLAYERS = 5;   // below this a mystery's numbers are not shown publicly


/** A suspect portrait for the posters (assets/img/m/<case>/<person>.jpg), or the grey silhouette while it is missing. */
/** Photo frames in evidence: the real photo when delivered, otherwise its label on grey. */
function photo_html(string $html): string {
    return preg_replace_callback('#\{\{PHOTO:([a-z0-9\-]+)/([a-z0-9\-]+)\|([^}]*)\}\}#', function ($mm) {
        $f = dirname(__DIR__) . '/assets/img/m/' . $mm[1] . '/photo-' . $mm[2] . '.jpg';
        if (is_file($f)) return '<img src="/assets/img/m/' . $mm[1] . '/photo-' . $mm[2] . '.jpg?v=' . filemtime($f) . '" alt="' . $mm[3] . '" style="width:100%;height:100%;object-fit:cover;display:block" loading="lazy">';
        return $mm[3];
    }, $html);
}

function poster_html(string $html, string $answerUrl): string {
    $html = photo_html(str_replace('{{ANSWER_URL}}', e($answerUrl), $html));
    return preg_replace_callback('#\{\{FACE:([a-z0-9\-]+)/([a-z0-9\-]+)\}\}#', function ($mm) {
        $f = dirname(__DIR__) . '/assets/img/m/' . $mm[1] . '/' . $mm[2] . '.jpg';
        if (is_file($f)) return '<img src="/assets/img/m/' . $mm[1] . '/' . $mm[2] . '.jpg?v=' . filemtime($f) . '" alt="" style="width:100%;height:100%;object-fit:cover;object-position:50% 20%;display:block" loading="lazy">';
        return '<svg width="120" height="130" viewBox="0 0 120 130" aria-hidden="true"><circle cx="60" cy="44" r="30" fill="#B9B0A2"></circle><path d="M8 130 C8 92 30 80 60 80 C90 80 112 92 112 130 Z" fill="#B9B0A2"></path></svg>';
    }, $html);
}

/** A daily mystery's cover illustration (assets/img/m/<case>/cover.jpg), or null while it is missing. */
function mystery_cover_url(string $slug): ?string {
    $f = dirname(__DIR__) . '/assets/img/m/' . $slug . '/cover.jpg';
    return is_file($f) ? '/assets/img/m/' . $slug . '/cover.jpg?v=' . filemtime($f) : null;
}
