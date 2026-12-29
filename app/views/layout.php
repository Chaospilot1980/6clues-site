<?php
/**
 * $meta keys: title, description, path, noindex (bool), jsonld (array|array[]), og_type
 */
function page_start(array $meta): void {
    if (empty($meta['noindex'])) count_visit();
    $site = cfg('site_name');
    $title = isset($meta['title']) ? $meta['title'] . ' – ' . $site : $site . ' – ' . cfg('tagline');
    $desc = $meta['description'] ?? t('Free murder mystery games and detective puzzles: crack a daily whodunit online, print six clues for a mystery party, or play an online escape room.');
    $path0 = $meta['path'] ?? '/';
    $canon = url(lpath($path0));
    $langs = array_values(array_filter(array_keys(LANGS), fn($l) => i18n_path_ok($path0, $l)));
    $user = current_user();
    $ga = (function_exists("is_admin") && is_admin()) ? "" : (string)cfg('ga4_id', '');
    ?><!doctype html>
<html lang="<?= e(lang()) ?>">
<head>
<meta charset="utf-8">
<meta name="p:domain_verify" content="e2e799d4d1fc84686cae668635784dde">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<?php if (count($langs) > 1 && empty($meta['noindex'])) echo hreflang_tags($path0, $langs); ?>
<?php if (!empty($meta['noindex'])): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<meta property="og:site_name" content="<?= e($site) ?>">
<meta property="og:locale" content="<?= LANG_OG[lang()] ?? 'en_GB' ?>">
<meta property="og:type" content="<?= e($meta['og_type'] ?? 'website') ?>">
<meta property="og:title" content="<?= e($meta['title'] ?? $site) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e(url(($meta['og_image'] ?? null) ?: '/assets/img/og.png')) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preload" href="/assets/fonts/special-elite-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/inter-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/css/site.css?v=34">
<?php foreach ((array)($meta['jsonld'] ?? []) as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<?php if ($ga): ?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('consent', 'default', {ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied'});
window.GA4_ID = <?= json_encode($ga) ?>;
</script>
<?php endif; ?>
</head>
<body>
<a class="skip" href="#main"><?= e(t('Skip to content')) ?></a>
<header class="site-header">
  <div class="wrap header-row">
    <a class="logo" href="/"><span class="logo-mark" aria-hidden="true">6</span> <?= e($site) ?></a>
    <?= lang_menu($path0) ?>
    <nav aria-label="<?= e(t('Main')) ?>">
      <?php if (is_en()): ?>
      <a href="/mysteries" title="Short whodunits – 10–20 minutes, online or printed">Mysteries</a>
      <a href="/escape" title="Point-and-click escape rooms in your browser – 30–60 minutes">Escape rooms</a>
      <a href="/game-night" title="Printable murder mystery parties for 2–8 players">Game Night</a>
      <?php $smd = date('m-d'); $slab = ($smd >= '11-01' && $smd <= '12-26') ? 'Christmas' : (($smd >= '12-27' || $smd <= '01-05') ? 'New Year' : 'Seasonal'); ?><a href="/seasonal"><?= $slab ?></a>
      <a href="/classroom" title="Everything for teachers">Schools</a>
      <a href="/rankings">Rankings</a>
      <?php else: ?>
      <a href="/mysteries"><?= e(t('Mysteries')) ?></a>
      <a href="/daily"><?= e(t('Today’s case')) ?></a>
      <a href="/#how"><?= e(t('How it works')) ?></a>
      <?php endif; ?>
      <?php if ($user): ?>
        <?php if (is_en()): ?><a href="/me">My cases</a><?php endif; ?>
        <?php if (is_admin()): ?><a href="/admin">Admin</a><?php endif; ?>
      <?php else: ?>
        <a class="btn btn-small" href="/login?next=<?= e(urlencode(lpath($path0))) ?>"><?= e(t('Sign in')) ?></a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="main">
<?php if ($f = flash()): ?><div class="wrap"><p class="flash" role="status"><?= e(tx($f)) ?></p></div><?php endif; ?>
<?php
}

function page_end(): void {
    $ev = $_SESSION['ga_event'] ?? null; unset($_SESSION['ga_event']);
    ?>
</main>
<footer class="site-footer">
  <div class="wrap footer-row">
    <?php if (!is_en()): ?>
    <p><strong><?= e(cfg('site_name')) ?></strong> – <?= e(t('Free detective mysteries. A new case every day.')) ?></p>
    <nav class="foot-links" aria-label="<?= e(t('Find a game')) ?>"><div><b><?= e(t('Play')) ?></b><a href="/mysteries"><?= e(t('All mysteries')) ?></a><a href="/daily"><?= e(t('Today’s case')) ?></a><a href="/#how"><?= e(t('How it works')) ?></a></div>
      <div><b><?= e(t('Other languages')) ?></b><a href="/?setlang=en" data-nolang lang="en">English – 6clues.com</a></div></nav>
    <p><a href="/privacy" data-nolang><?= e(t('Privacy & cookies')) ?> (English)</a> · <a href="#" data-cookie-settings><?= e(t('Cookie settings')) ?></a> · <a href="mailto:<?= e(cfg('contact_email')) ?>"><?= e(t('Contact')) ?></a></p>
    <?php else: ?>
    <p><strong><?= e(cfg('site_name')) ?></strong> – <?= e(cfg('tagline')) ?>. A new case every day.</p>
    <nav class="foot-links" aria-label="Find a game">
      <div><b>Play</b><a href="/mysteries">All mysteries</a><a href="/daily">Today’s case</a><a href="/escape">Escape rooms</a><a href="/game-night">Game Night</a><a href="/true-crime-mystery-games">Based on true stories</a><a href="/rankings">Rankings</a></div>
      <div><b>For who?</b><a href="/murder-mystery-for-kids">Kids</a><a href="/free-escape-rooms-for-kids">Escape rooms for kids</a><a href="/murder-mystery-for-teens">Teens</a><a href="/murder-mystery-games-for-adults">Adults</a><a href="/whodunit-puzzles-for-adults">Hard whodunits</a><a href="/classroom">Schools &amp; teachers</a><a href="/class">Pupils: join your class</a></div>
      <div><b>Occasion</b><a href="/murder-mystery-dinner-party">Dinner party</a><a href="/office-murder-mystery-party">Office party</a><a href="/team-building-murder-mystery">Team building</a><a href="/how-to-host-a-murder-mystery-party">How to host a party</a><a href="/new-years-eve-murder-mystery">New Year’s Eve</a><a href="/christmas-murder-mystery">Christmas</a><a href="/christmas-escape-room">Christmas escape rooms</a><a href="/christmas-murder-mystery-for-kids">Christmas for kids</a><a href="/christmas-classroom-activities">Christmas in the classroom</a></div>
      <div><b>How to play</b><a href="/detective-games-online">Play online</a><a href="/printable-murder-mystery-games">Print &amp; play</a><a href="/escape-room-at-home">Escape room at home</a><a href="/classroom-escape-room">Escape rooms in class</a><a href="/#how">How it works</a></div>
    </nav>
    <p><a href="/privacy">Privacy &amp; cookies</a> · <a href="#" data-cookie-settings>Cookie settings</a> · <a href="mailto:<?= e(cfg('contact_email')) ?>">Contact</a> · <?= implode(' · ', array_map(fn($l) => '<a href="/?setlang=' . $l . '" data-nolang lang="' . $l . '">' . e(LANGS[$l]) . '</a>', array_filter(array_keys(LANGS), fn($l) => $l !== 'en' && lang_live($l)))) ?></p>
    <?php endif; ?>
  </div>
</footer>
<?php if (cfg('ga4_id')): ?>
<div class="cookie" id="cookie" hidden>
  <p><?= e(t('We use Google Analytics cookies to see which mysteries people enjoy. No ads, no selling of data.')) ?> <a href="/privacy" data-nolang><?= e(t('Read more')) ?></a></p>
  <div class="cookie-actions">
    <button class="btn btn-ghost" data-consent="denied"><?= e(t('Decline')) ?></button>
    <button class="btn" data-consent="granted"><?= e(t('Accept')) ?></button>
  </div>
</div>
<?php endif; ?>
<?php if ($ev): ?><span hidden data-ga-event="<?= e($ev) ?>"></span><?php endif; ?>
<script src="/assets/js/app.js?v=9" defer></script>
</body>
</html>
<?php
}

function badge_row(array $m): string {
    return '<span class="badge lvl lvl' . (int)$m['level'] . '">' . e(t('Level {n}', ['n' => (int)$m['level']])) . ' · ' . e(level_name($m['level'])) . '</span> <span class="badge">' . e($m['crime']) . '</span>';
}

function mystery_card(array $m, array $prog = []): string {
    $p = $prog[$m['slug']] ?? null;
    $st = mystery_stats()[$m['slug']] ?? null;
    $show = $st && $st['players'] >= STATS_MIN_PLAYERS;
    $status = ''; $state = 'new';
    if ($p && isset($p['solved_at'])) { $status = !empty($p['gave_up']) ? '<span class="status">' . e(t('Solution revealed')) . '</span>' : '<span class="status solved">' . e(t('Solved')) . '</span>'; $state = 'done'; }
    elseif ($p) { $status = '<span class="status open">' . e(t('In progress')) . '</span>'; $state = 'open'; }
    $meta = '';
    if ($show) $meta = '<p class="card-stats">' . e(t('{pct}% solved · {n} players', ['pct' => (int)$st['rate'], 'n' => (int)$st['players']]))
        . ($st['ratings'] >= 3 ? ' · ★ ' . number_format((float)$st['stars'], 1) : '') . '</p>';
    $data = ' data-level="' . (int)$m['level'] . '" data-crime="' . e(mb_strtolower($m['crime'])) . '" data-state="' . $state . '" data-true="' . (empty($m['true_story']) ? 0 : 1) . '"'
        . ' data-added="' . e($m['added'] ?? '') . '" data-players="' . ($st['players'] ?? 0) . '"'
        . ' data-rate="' . ($show ? (int)$st['rate'] : -1) . '" data-stars="' . ($st && $st['ratings'] >= 3 ? $st['stars'] : 0) . '"';
    $cv = mystery_cover_url($m['slug']);
    return '<article class="card' . ($cv ? ' has-cover' : '') . ($state === 'done' ? ' is-done' : '') . '"' . $data . '>' . ($state === 'done' ? '<span class="done-tick" aria-hidden="true">✓</span>' : '') . ($cv ? '<a class="card-cover" href="/mysteries/' . e($m['slug']) . '" tabindex="-1" aria-hidden="true"><img src="' . e($cv) . '" alt="" loading="lazy"></a>' : '') . '<div class="card-top">' . badge_row($m) . $status . '</div>'
        . '<h3><a href="/mysteries/' . e($m['slug']) . '">' . e($m['title']) . '</a></h3>'
        . '<p>' . e($m['teaser']) . '</p>' . $meta . '</article>';
}
