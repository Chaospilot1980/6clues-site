<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/game.php';
require __DIR__ . '/app/gamenight.php';
require __DIR__ . '/app/escape.php';
require __DIR__ . '/app/partner.php';
require __DIR__ . '/app/landing.php';
require __DIR__ . '/app/landing_i18n.php';
require __DIR__ . '/app/casefile.php';
require __DIR__ . '/app/classroom.php';
require __DIR__ . '/app/i18n.php';
require __DIR__ . '/app/views/layout.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim(rawurldecode($path), '/');
$path = i18n_boot($path);
ob_start('i18n_output');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Remember where a visitor came from (QR code, campaign) for the sign-up record
if (!empty($_GET['src'])) $_SESSION['source'] = substr(preg_replace('/[^a-z0-9_\-]/i', '', (string)$_GET['src']), 0, 50);

$routes = [
    '#^/$#'                                   => 'home',
    '#^/mysteries$#'                          => 'library',
    '#^/mysteries/([a-z0-9\-]+)$#'            => 'show',
    '#^/mysteries/([a-z0-9\-]+)/play$#'       => 'play',
    '#^/daily$#'                              => 'daily_redirect',
    '#^/game-night$#'                         => 'gn_index',
    '#^/christmas-murder-mystery$#'           => 'christmas_page',
    '#^/(free-escape-rooms-for-kids|new-year-classroom-activities|valentines-murder-mystery|easter-murder-mystery|halloween-murder-mystery|summer-mystery-games|classroom-escape-room|christmas-escape-room|murder-mystery-for-kids|whodunit-puzzles-for-adults|printable-murder-mystery-games|how-to-host-a-murder-mystery-party|black-friday-murder-mystery|detective-games-online|escape-room-at-home|new-years-eve-murder-mystery|christmas-murder-mystery-for-kids|murder-mystery-games-for-adults|murder-mystery-dinner-party|office-murder-mystery-party|team-building-murder-mystery|murder-mystery-for-teens|true-crime-mystery-games|christmas-classroom-activities)$#' => 'landing_page',
    '#^/seasonal$#' => 'seasonal_page',
    '#^/escape$#'                             => 'escape_index',
    '#^/escape/([a-z0-9\-]+)$#'               => 'escape_landing',
    '#^/escape/([a-z0-9\-]+)/play$#'          => 'escape_play',
    '#^/game-night/([a-z0-9\-]+)$#'           => 'gn_landing',
    '#^/game-night/([a-z0-9\-]+)/print$#'     => 'gn_print',
    '#^/game-night/([a-z0-9\-]+)/play$#'      => 'gn_play',
    '#^/classroom$#'                          => 'classroom_home',
    '#^/class$#'                              => 'class_enter',
    '#^/class/([A-Za-z0-9]{6})$#'             => 'class_pupil',
    '#^/class/([A-Za-z0-9]{6})/teacher$#'     => 'class_teacher',
    '#^/class/([A-Za-z0-9]{6})/live$#'        => 'class_live',
    '#^/class/([A-Za-z0-9]{6})/certificates$#' => 'class_certificates',
    '#^/class/([A-Za-z0-9]{6})/cards$#'       => 'class_cards',
    '#^/class/([A-Za-z0-9]{6})/lesson$#'      => 'class_lesson',
    '#^/c/([A-Za-z0-9]{6})$#'                 => 'challenge_page',
    '#^/c/([A-Za-z0-9]{6})/card\.jpg$#'       => 'challenge_card',
    '#^/mysteries/([a-z0-9\-]+)/partner$#'    => 'partner_start',
    '#^/p/([A-Za-z0-9]{6})$#'                 => 'partner_page',
    '#^/p/([A-Za-z0-9]{6})/state$#'           => 'partner_state',
    '#^/p/([A-Za-z0-9]{6})/escape$#'          => 'partner_escape',
    '#^/p/([A-Za-z0-9]{6})/sync$#'            => 'partner_sync',
    '#^/escape/([a-z0-9\-]+)/partner$#'       => 'escape_partner_start',
    '#^/admin/network$#'                      => 'admin_network',
    '#^/case-files$#'                         => 'cf_index',
    '#^/case-files/([a-z0-9\-]+)$#'           => 'cf_landing',
    '#^/case-files/([a-z0-9\-]+)/room$#'      => 'cf_room',
    '#^/case-files/([a-z0-9\-]+)/api$#'       => 'cf_api',
    '#^/case-files/([a-z0-9\-]+)/dossier$#'   => 'cf_dossier',
    '#^/case-files/([a-z0-9\-]+)/join/([A-Za-z0-9]{8})$#' => 'cf_join',
    '#^/rematch/([A-Za-z0-9]{6})$#'           => 'rematch',
    '#^/c/([A-Za-z0-9]{6})/name$#'            => 'challenge_name',
    '#^/mysteries/([a-z0-9\-]+)/print$#'      => 'print_page',
    '#^/answer/([a-z0-9\-]+)$#'               => 'answer',
    '#^/login$#'                              => 'login',
    '#^/auth/google$#'                        => 'auth_google',
    '#^/auth/dev$#'                           => 'auth_dev',
    '#^/auth/email$#'                         => 'auth_email',
    '#^/auth/verify$#'                        => 'auth_verify',
    '#^/logout$#'                             => 'logout',
    '#^/me$#'                                 => 'me',
    '#^/welcome$#'                            => 'welcome_page',
    '#^/rankings$#'                           => 'rankings',
    '#^/me/leaderboard$#'                     => 'leaderboard_optin',
    '#^/admin$#'                              => 'admin',
    '#^/admin/subscribers\.csv$#'             => 'admin_csv',
    '#^/admin/newsletter$#'                   => 'admin_newsletter',
    '#^/unsubscribe$#'                        => 'unsubscribe',
    '#^/cron/deploy$#'                        => 'cron_deploy',
    '#^/review/([a-z0-9\-]+)$#'              => 'review',
    '#^/admin/reviews$#'                      => 'admin_reviews',
    '#^/admin/growth$#'                       => 'admin_growth',
    '#^/admin/popular\.json$#'               => 'admin_popular',
    '#^/img-queue\.json$#'                   => 'img_queue',
    '#^/admin/outreach$#'                     => 'admin_outreach',
    '#^/hook/scanditech-enquiry$#'            => 'hook_scanditech_enquiry',
    '#^/admin/smtp$#'                         => 'admin_smtp',
    '#^/admin/maildiag$#'                     => 'admin_maildiag',
    '#^/admin/bounces$#'                      => 'admin_bounces',
    '#^/cron/smtp-test$#'                     => 'cron_smtp_test',
    '#^/event$#'                              => 'event_endpoint',
    '#^/privacy$#'                            => 'privacy',
    '#^/sitemap\.xml$#'                       => 'sitemap',
    '#^/robots\.txt$#'                        => 'robots',
    '#^/llms\.txt$#'                          => 'llms_txt',
    '#^/daily\.ics$#'                         => 'daily_ics',
];
foreach ($routes as $re => $fn) {
    if (preg_match($re, $path, $mm)) { i18n_route_guard($fn, $path); $fn(...array_slice($mm, 1)); exit; }
}
not_found();

// =====================================================================

function not_found(): void {
    http_response_code(404);
    page_start(['title' => 'Case not found', 'noindex' => true, 'path' => '/404']);
    echo '<section class="wrap narrow"><h1>Case not found</h1><p>This page has vanished without a trace.</p><p><a class="btn" href="/">Back to all mysteries</a></p></section>';
    page_end();
}

function need_mystery(string $slug): array {
    $m = mystery($slug);
    if (!$m) { not_found(); exit; }
    return $m;
}

function home(): void {
    $u = current_user();
    $prog = player_progress();
    $site = cfg('site_name');
    page_start(['path' => '/', 'title' => t('Free Murder Mystery Games & Daily Detective Puzzles'),
        'description' => t('Free murder mystery games and detective puzzles for adults and families. Solve a new whodunit every day online, print a murder mystery party game, or play a free online escape room.'),
        'jsonld' => [
        ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => $site, 'url' => url(lpath('/')), 'inLanguage' => lang(), 'description' => t('Free murder mystery games, daily detective puzzles, printable mystery party games and online escape rooms.')],
        ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => t('Murder mystery games'),
         'itemListElement' => array_map(fn($m, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => url(lpath('/mysteries/' . $m['slug'])), 'name' => $m['title']], mysteries(), array_keys(mysteries()))],
    ]]);
    ?>
<?php $d = featured_mystery(); $dp = $d ? my_play($d['slug']) : null; $isD = $d && !empty($d['daily']) && $d['daily'] === today(); ?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <p class="kicker"><?= e(t('6 clues. 1 culprit. Can you crack the case?')) ?></p>
      <h1><?= e(t('Free murder mystery games & daily detective puzzles')) ?></h1>
      <p class="lead"><?= e(t('A new detective case every day. Open the clues one by one, and accuse the culprit as soon as you’re sure – the fewer clues you need, the higher you score. Then challenge your friends to beat you.')) ?></p>
      <?php if ($d): ?>
        <p class="cta-row"><a class="btn btn-big" href="/mysteries/<?= e($d['slug']) ?>/play" data-ga-click="daily_cta" data-ga-mystery="<?= e($d['slug']) ?>"><?= e($dp && $dp['answered_at'] ? t('See your result') : ($dp ? t('Continue the case') : ($isD ? t('Play today’s mystery') : t('Play today’s featured case')))) ?></a></p>
        <p class="small"><?= e(t('Free · no sign-up needed to play')) ?> · <a href="#mysteries"><?= e(t('or pick any case')) ?></a></p>
      <?php else: ?>
        <p class="cta-row"><a class="btn" href="#mysteries"><?= e(t('Pick a mystery')) ?></a></p>
      <?php endif; ?>
      <?php if ($u && ($s = streak((int)$u['id'])) > 0): ?><p class="streak">🔥 <?= e(tn($s, '1 day in a row – keep it going!', '{n} days in a row – keep it going!')) ?></p><?php endif; ?>
    </div>
    <?php if ($d): ?>
    <a class="hero-card daily-card" href="/mysteries/<?= e($d['slug']) ?>/play">
      <?php if ($isD): ?><div class="stamp"><?= e(t('DAILY')) ?><br><b>#<?= daily_no($d['daily']) ?></b><br><?= e(mb_strtoupper(local_date(strtotime($d['daily']), true))) ?></div>
      <?php else: ?><div class="stamp"><?= t('TODAY’S<br><b>CASE</b>') ?><br><?= e(mb_strtoupper(local_date(time(), true))) ?></div><?php endif; ?>
      <p class="small"><?= badge_row($d) ?></p>
      <h2><?= e($d['title']) ?></h2>
      <p class="type"><?= e($d['teaser']) ?></p>
    </a>
    <?php endif; ?>
  </div>
</section>
<?php if (is_en()): ?>
<section class="wrap pick-game" aria-label="Choose your game">
  <h2>What do you want to play?</h2>
  <div class="pick-grid">
    <a class="pick" href="/mysteries"><span class="pk-ico">🔎</span><b>Mysteries</b><span><?= count(mysteries()) ?> short whodunits · 10–20 min · alone or with a partner, online or printed</span></a>
    <a class="pick" href="/escape"><span class="pk-ico">🔐</span><b>Escape rooms</b><span><?= count(escape_rooms()) ?> point-and-click rooms in your browser · 30–60 min · family-friendly</span></a>
    <a class="pick" href="/game-night"><span class="pk-ico">🍷</span><b>Game Night</b><span>Printable murder mystery parties · 2–8 players · 90–120 min</span></a>
    <a class="pick" href="/classroom"><span class="pk-ico">🏫</span><b>Schools</b><span>A live mystery for the whole class, escape rooms for the board, certificates</span></a>
  </div>
  <?php $md = date('m-d'); if ($md >= '11-15' && $md <= '12-26'): ?>
  <p class="xmas-strip">🎄 <b>Christmas specials:</b> <a href="/christmas-murder-mystery">Christmas murder mysteries</a> · <a href="/christmas-escape-room">Christmas escape rooms</a> · <a href="/christmas-murder-mystery-for-kids">for kids</a> · <a href="/christmas-classroom-activities">for the classroom</a></p>
  <?php elseif ($md >= '12-27' || $md <= '01-05'): ?>
  <p class="xmas-strip">🎆 <b>New Year’s Eve:</b> <a href="/new-years-eve-murder-mystery">New Year’s Eve murder mysteries</a> · <a href="/escape/the-midnight-balloons">a family escape room</a> · <a href="/game-night/the-last-countdown">a printable party case</a> · <a href="/new-year-classroom-activities">back to school in January</a></p>
  <?php endif; ?>
</section>
<?php endif; ?>

<section id="how" class="wrap steps">
  <h2><?= e(t('How it works')) ?></h2>
  <ol class="step-list">
    <li><?= t('<b>Play today’s case on screen</b> – or choose any case from the library. Level 1 is perfect for a first game; level 3 will fool most grown-up detectives.') ?></li>
    <li><?= t('<b>Print and hide six posters – or play on screen.</b> On paper, hide the clues around the house, garden or office. On screen, flip through the same six posters on your phone, tablet or TV. Each one has a witness, a statement and a piece of evidence.') ?></li>
    <li><?= t('<b>Compare the clues.</b> Times, alibis and small details only make sense when you put them together.') ?></li>
    <li><?= t('<b>Accuse the culprit.</b> On screen, fewer clues mean more points. On paper, scan the code on any poster. Sign in to see the solution, keep your streak and climb the rankings.') ?></li>
    <li><?= t('<b>Challenge your friends.</b> Send them the case with one tap and find out who’s the best detective.') ?></li>
  </ol>
</section>

<section id="mysteries" class="wrap">
  <?php
    $done = array_values(array_filter(mysteries(), fn($m) => isset($prog[$m['slug']]['solved_at'])));
    $open = array_values(array_filter(mysteries(), fn($m) => !isset($prog[$m['slug']]['solved_at'])));
    $next = $u ? array_values(array_filter(array_map(fn($m) => mystery($m['slug']), suggestions($u, 3)))) : [];
    $nextSlugs = array_column($next, 'slug');
  ?>
  <?php if ($next): ?>
    <h2><?= e(t('Up next for you')) ?></h2>
    <div class="grid"><?php foreach ($next as $m) echo mystery_card($m, $prog); ?></div>
  <?php endif; ?>
  <h2><?= e($u ? t('More cases to crack') : t('All mysteries')) ?> <span class="count" data-count><?= count($open) - count($nextSlugs) ?></span></h2>
  <?php if (is_en() && array_filter(mysteries(), fn($m) => !empty($m['true_story']))): ?><p class="ts-teaser"><span class="badge badge-true">New</span> <a href="/true-crime-mystery-games"><b>True crime games</b></a> – mysteries based on real historical cases. Solve the case, then guess which real crime inspired it.</p><?php endif; ?>
  <?php filter_bar((bool)$u); ?>
  <div class="grid" data-grid>
    <?php foreach ($open as $m) if (!in_array($m['slug'], $nextSlugs, true)) echo mystery_card($m, $prog); ?>
  </div>
  <?php if ($done): ?>
    <h2><?= e(t('Cases you’ve closed')) ?> <span class="count"><?= count($done) ?></span></h2>
    <div class="grid grid-done" data-grid><?php foreach ($done as $m) echo mystery_card($m, $prog); ?></div>
  <?php endif; ?>
  <p class="empty" data-empty hidden><?= e(t('No cases match – try another search or filter.')) ?></p>
  <?php if (is_en()): ?><p class="small"><a href="/rankings">See the rankings: hardest cases and top detectives →</a></p><?php endif; ?>
</section>

<?php if (is_en()): ?>
<?php $gn = array_map('gn_case', gn_slugs()); usort($gn, fn($a, $b) => $a['level'] <=> $b['level']); ?>
<section class="gn-home">
  <div class="wrap gn-home-grid">
    <div>
      <p class="kicker">New · Game Night</p>
      <h2>Bring the mystery home to your table</h2>
      <p class="lead">Bigger cases for an evening with friends or family: print the case file, open sealed envelopes as the evidence builds up and crack it together. <?= count($gn) ?> free cases – easy, medium and hard.</p>
      <ul class="gn-facts"><li>⏱ 90–150 min</li><li>👥 2–6 detectives</li><li>🖨 Print at home</li></ul>
      <p class="cta-row"><a class="btn btn-big" href="/game-night" data-ga-click="gn_home_cta">Plan a Game Night</a></p>
    </div>
    <div class="gn-home-cases">
      <?php foreach (array_slice($gn, 0, 4) as $c): ?><a href="/game-night/<?= e($c['slug']) ?>"><?= gn_art($c) ?><span><b><?= e($c['title']) ?></b>Level <?= (int)$c['level'] ?> · <?= gn_level_name((int)$c['level']) ?></span></a><?php endforeach; ?>
    </div>
  </div>
</section>

<?php $rv = reviews(null, 3, 4); if ($rv): ?>
<section class="wrap"><h2>What detectives say</h2><?= render_reviews($rv) ?></section>
<?php endif; ?>

<section class="wrap narrow"><h2>Six Clues in short</h2>
  <p><b>Six Clues (6clues.com) is a free site for murder mystery games and detective puzzles.</b> It has <?= count(mysteries_en()) ?> short whodunits with six clues each (15–30 minutes, levels 1–3, a new one every day), <?= count(gn_slugs()) ?> printable Game Night murder mystery cases for 2–8 players (1½–2½ hours, sealed envelopes), <?= count(escape_rooms()) ?> online escape rooms (30–60 minutes, solo or two players on separate phones) and <?= count(CASEFILES) ?> Case Files – police dossiers for teams that take 2–4 hours. Everything is free, plays in the browser on a phone or laptop, and needs no download or sign-up.</p>
</section>
<?= faq_block([
  ['Are the murder mystery games really free?', 'Yes. Every daily mystery, every case in the <a href="/mysteries">library</a>, every <a href="/game-night">Game Night</a> case file and every <a href="/escape">online escape room</a> is free to play. You don\'t need an account – sign in only if you want to save your points, streak and escape times.'],
  ['How does a Six Clues mystery work?', 'Each case has six clues – a witness, a statement and a piece of evidence on each. Compare times, alibis and details, then name the culprit. Play online clue by clue, or print the six clue posters for a murder mystery party.'],
  ['Can I print the murder mystery games?', 'Yes. Every case has a printable version with clue posters and a solution sheet, and the Game Night cases come as full printable cold case files with sealed envelopes.'],
  ['Are the mysteries suitable for kids and families?', 'Level 1 cases are family-friendly detective puzzles for ages 8 and up. Level 2 and 3 are trickier whodunits for teens and adults.'],
  ['Is there a new mystery every day?', 'Yes – a new daily mystery appears every day. Solve it with as few clues as you can and compare your score with friends.'],
  ['What is the hardest game on Six Clues?', 'The <a href="/case-files">Case Files</a>: printed police dossiers with three sealed envelopes, an online evidence room and plenty of false leads, built for teams and 2–4 hours of work. <a href="/case-files/villa-nordlys">Villa Nordlys</a> is the hardest. Among the short cases, level 3 whodunits are the toughest.'],
  ['Can we play together on different phones?', 'Yes. The two-player <a href="/escape-room-at-home">escape rooms</a> give each player a different part of the room on their own phone, so you only get out by talking. Short mysteries can also be played as a race: everyone opens the same case and the fewest clues wins.'],
]) ?>
<?php else: ?>
<?= faq_block([
  [t('Are the mystery games really free?'), t('Yes. Every case is free to play online. You don’t need an account – sign in only if you want to save your points and streak.')],
  [t('How does a Six Clues mystery work?'), t('Each case has six clues – a witness, a statement and a piece of evidence on each. Compare times, alibis and details, then name the culprit. The fewer clues you open, the more points you score.')],
  [t('Are the mysteries suitable for kids and families?'), t('Level 1 cases are family-friendly detective puzzles for ages 8 and up. Level 2 and 3 are trickier whodunits for teens and adults.')],
  [t('Are there more cases in this language soon?'), t('Yes – we are translating our cases one by one. All {n} cases are already available in English.', ['n' => count(mysteries_en())])],
], t('Questions & answers')) ?>
<?php endif; ?>
<?= landing_i18n_season_links() ?>
<section class="wrap newsletter-box">
  <h2><?= e(t('A new case every day')) ?></h2>
  <p><?= e(t('Sign in once with Google or your email to save your progress. Tick the box when you submit an answer, and we’ll email you about new mysteries now and then.')) ?></p>
  <p><?php if (!$u): ?><a class="btn" href="/login?next=/me"><?= e(t('Sign in')) ?></a> <?php endif; ?><a class="btn btn-ghost" href="/daily.ics<?= is_en() ? '' : '?lang=' . e(lang()) ?>" data-ev="calendar_reminder">📅 <?= e(t('Add a daily reminder')) ?></a></p>
</section>
<?php
    page_end();
}

function show(string $slug): void {
    $m = need_mystery($slug);
    $u = current_user();
    $prog = $u ? user_progress((int)$u['id']) : [];
    $p = $prog[$slug] ?? null;
    $ts = !empty($m['true_story']);
    page_start([
        'title' => $m['title'] . ($ts ? t(' – true crime mystery game based on a real case (free)') : t(' – free murder mystery game (play online or print)')),
        'description' => $m['teaser'] . ' ' . t('A free level {n} {crime} whodunit', ['n' => $m['level'], 'crime' => mb_strtolower($m['crime'])]) . ($ts ? t(' inspired by a real historical crime – guess which one after you solve it') : (is_en() ? ': play it online clue by clue or print the six clue posters for a mystery party' : t(': play it online clue by clue'))) . '.',
        'path' => '/mysteries/' . $slug, 'og_type' => 'article',
        'og_image' => mystery_cover_url($slug) ? '/assets/img/m/' . $slug . '/cover.jpg' : null,
        'jsonld' => [
            ['@context' => 'https://schema.org', '@type' => 'Game', 'name' => $m['title'], 'description' => $m['teaser'],
             'url' => url(lpath('/mysteries/' . $slug)), 'genre' => t('Murder mystery'), 'numberOfPlayers' => ['@type' => 'QuantitativeValue', 'minValue' => 1],
             'isAccessibleForFree' => true, 'inLanguage' => lang(), 'publisher' => ['@type' => 'Organization', 'name' => cfg('site_name')]],
            ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => t('Mysteries'), 'item' => url(lpath('/'))],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $m['title'], 'item' => url(lpath('/mysteries/' . $slug))]]],
        ],
    ]);
    ?>
<section class="wrap case">
  <nav class="crumbs" aria-label="<?= e(t('Breadcrumb')) ?>"><a href="/"><?= e(t('Mysteries')) ?></a> › <?= e($m['title']) ?></nav>
  <p><?= badge_row($m) ?></p>
  <h1><?= e($m['title']) ?></h1>
  <?php if ($cv = mystery_cover_url($m['slug'])): ?><img class="case-cover" src="<?= e($cv) ?>" alt="<?= e($m['title']) ?>"><?php endif; ?>
  <p class="lead"><?= e($m['teaser']) ?></p>
  <div class="briefing"><?= $m['intro'] ?></div>
  <?php if ($p && isset($p['solved_at'])): ?>
    <p class="flash"><?= e(t('You’ve closed this case.')) ?> <a href="/answer/<?= e($slug) ?>"><?= e(t('See the solution')) ?></a></p>
  <?php endif; ?>
  <div class="choices">
    <?php if (is_en()): ?>
    <a class="choice" href="/mysteries/<?= e($slug) ?>/print" data-ga-click="print_posters" data-ga-mystery="<?= e($slug) ?>">
      <b>Print the six posters</b><span>A4 or A3, with a QR code on every poster. Hide them in six places.</span></a>
    <?php endif; ?>
    <a class="choice" href="/mysteries/<?= e($slug) ?>/play" data-ga-click="play_online" data-ga-mystery="<?= e($slug) ?>">
      <b><?= e(t('Play on screen')) ?></b><span><?= e(t('Flip through the six clue posters on your phone, tablet or TV – no printer needed.')) ?></span></a>
    <a class="choice" href="/answer/<?= e($slug) ?>">
      <b><?= e(t('Name the {who}', ['who' => $m['who']])) ?></b><span><?= e(t('Ready? Submit your answer and see the solution.')) ?></span></a>
  </div>
  <h2><?= e(t('The suspects')) ?></h2>
  <ul class="suspects">
    <?php foreach ($m['suspects'] as $s): ?><li><b><?= e($s['name']) ?></b><span><?= e($s['role']) ?></span></li><?php endforeach; ?>
  </ul>
  <?php if (is_en()): ?>
  <h2>Hosting tips</h2>
  <ul class="tips">
    <li>Number the hiding places, or write a little hint to the next spot in the box at the bottom of each poster.</li>
    <li>Works for 2–30 players. Let teams compete, or play as one big detective squad.</li>
    <li>Allow 30–60 minutes for level 1 and up to 90 minutes for level 3.</li>
  </ul>
  <?php $rv = reviews($slug, 6); if ($rv): ?><h2>Player reviews</h2><?= render_reviews($rv) ?><?php endif; ?>
  <?php endif; ?>
</section>
<?php
    page_end();
}

function play(string $slug): void {
    $m = need_mystery($slug);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!empty($_GET['c']) && ($c = challenge((string)$_GET['c'])) && $c['slug'] === $slug) $_SESSION['challenge'][$slug] = $c['code'];
    $code = $_SESSION['challenge'][$slug] ?? null;
    if ($method === 'POST') {
        csrf_check();
        $do = (string)($_POST['do'] ?? '');
        $p = my_play($slug);
        if ($do === 'start' && !$p) { start_play($slug, $code); $_SESSION['ga_event'] = 'game_started'; log_event('game_started', $slug); }
        elseif ($do === 'clue' && $p) { reveal_clue($p); $_SESSION['ga_event'] = 'clue_revealed'; }
        elseif ($do === 'accuse' && $p && !$p['answered_at']) {
            $guess = (string)($_POST['guess'] ?? '');
            if (!in_array($guess, array_column($m['suspects'], 'name'), true)) { flash(t('Pick one of the six suspects.')); redirect('/mysteries/' . $slug . '/play#board'); }
            if ((int)$p['clues'] < min_clues($m)) { flash(t('Mastermind case: you can accuse once four clues are open.')); redirect('/mysteries/' . $slug . '/play#board'); }
            $p = accuse($p, $m, $guess);
            $_SESSION['ga_event'] = 'game_completed';
        }
        redirect('/mysteries/' . $slug . '/play' . ($do === 'accuse' ? '#result' : '#board'));
    }
    $p = my_play($slug);
    $u = current_user();
    $answered = $p && $p['answered_at'];
    $shown = $answered ? 6 : (int)($p['clues'] ?? 0);
    $isDaily = ($m['daily'] ?? '') === today();
    $answer = url('/answer/' . $slug . '?src=screen');
    $c = $code ? challenge($code) : null;
    $cp = $c ? challenger_play($c) : null;
    page_start(['title' => ($isDaily ? t('Daily case #{n}: ', ['n' => daily_no($m['daily'])]) : '') . $m['title'] . t(' – play online'),
        'description' => t('Play {title} on screen. Six clues, one culprit – crack the case with as few clues as you can.', ['title' => $m['title']]),
        'path' => '/mysteries/' . $slug . '/play']);
    ?>
<section class="wrap case play">
  <nav class="crumbs" aria-label="<?= e(t('Breadcrumb')) ?>"><a href="/"><?= e(t('Mysteries')) ?></a> › <a href="/mysteries/<?= e($slug) ?>"><?= e($m['title']) ?></a> › <?= e(t('Play')) ?></nav>
  <div class="play-head">
    <div>
      <?php if ($isDaily): ?><p class="kicker"><?= e(t('Daily case #{n}', ['n' => daily_no($m['daily'])])) ?> · <?= e(local_date(strtotime($m['daily']))) ?></p><?php endif; ?>
      <h1><?= e($m['title']) ?></h1>
      <p class="small"><?= badge_row($m) ?></p>
    </div>
    <?php if ($p && !$answered): ?><div class="points-now"><span><?= e(t('Worth now')) ?></span><b><?= POINTS[$shown] ?></b><span><?= e(t('points')) ?></span></div><?php endif; ?>
  </div>

  <?php if ($c && $cp && $cp['answered_at'] && (!$u || (int)$c['user_id'] !== (int)$u['id'])): ?>
    <div class="challenge-banner">🕵️ <b><?= e(challenger_name($c)) ?></b>
      <?= (int)$cp['correct'] ? t('cracked this case with <b>{n} of 6 clues</b>. Can you do it with fewer?', ['n' => (int)$cp['clues']]) : e(t('couldn’t crack this one. Can you?')) ?></div>
  <?php endif; ?>

  <?php if (!$p): ?>
    <div class="intro-card">
      <p class="lead"><?= $m['intro'] ?></p>
      <h2><?= e(t('How to play')) ?></h2>
      <ul class="rules">
        <li><?= e(t('Open the clues one at a time. Each clue is a suspect’s statement and a piece of evidence.')) ?></li>
        <li><?= t('Accuse someone whenever you’re sure. <b>The fewer clues you use, the more points you score:</b> 100 for 1 clue, then 85, 70, 55, 40 and 25 for all six.') ?></li>
        <li><?= e(t('Only your first accusation counts. A wrong one scores 0.')) ?></li>
        <?php if (min_clues($m) > 1): ?><li><b><?= e(t('Mastermind case: you can accuse once four clues are open.')) ?></b> <?= e(t('Guessing early does not work here – the first clues point at more than one suspect.')) ?></li><?php endif; ?>
      </ul>
      <div class="mode-pick">
        <div class="mode"><h3>🕵️ <?= e(t('Solo')) ?></h3><p><?= e(t('All six clues are yours. Fewer clues, more points.')) ?></p>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="start"><button class="btn btn-big"><?= e(t('Play solo')) ?></button></form></div>
        <?php if (is_en()): ?>
        <div class="mode"><h3>👥 With a partner</h3><p>Two phones, half the evidence each. Talk it through and crack it together.</p>
          <form method="post" action="/mysteries/<?= e($slug) ?>/partner"><?= csrf_field() ?><button class="btn btn-big btn-ghost">Invite a partner</button></form></div>
        <?php endif; ?>
      </div>
      <p class="small muted"><?= e(t('Free – no sign-up needed to play.')) ?><?php if (is_en()): ?> Prefer paper? <a href="/mysteries/<?= e($slug) ?>/print">Print the six posters</a>.<?php endif; ?></p>
    </div>
  <?php else: ?>
    <?php if ($answered) game_result($m, $p); ?>
    <div id="board" class="clue-tabs" role="tablist" aria-label="<?= e(t('Clues')) ?>">
      <?php for ($i = 0; $i < 6; $i++): $cl = $m['clues'][$i]; ?>
        <?php if ($i < $shown): ?>
          <button role="tab" class="clue-tab" data-clue="<?= $i ?>" aria-selected="false"><b><?= $i + 1 ?></b><span><?= e($cl['name']) ?></span></button>
        <?php else: ?>
          <span class="clue-tab locked" aria-label="<?= e(t('Clue {n} – locked', ['n' => $i + 1])) ?>"><b><?= $i + 1 ?></b><span>🔒 <?= e(t('Locked')) ?></span></span>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
    <div class="board" data-start="<?= $answered ? 0 : $shown - 1 ?>">
      <?php for ($i = 0; $i < $shown; $i++): ?>
        <div class="poster-fit" data-poster="<?= $i ?>" <?= $i !== ($answered ? 0 : $shown - 1) ? 'hidden' : '' ?>><div class="poster-inner"><?= poster_html($m['clues'][$i]['poster'], $answer) ?></div></div>
      <?php endfor; ?>
    </div>
    <details class="clue-texts">
      <summary><?= e(t('Hard to read? Show this clue as text')) ?></summary>
      <?php for ($i = 0; $i < $shown; $i++): $cl = $m['clues'][$i]; ?>
        <article class="clue" data-text="<?= $i ?>" <?= $i !== ($answered ? 0 : $shown - 1) ? 'hidden' : '' ?>><header><span class="clue-no"><?= e(t('Clue {n} of 6', ['n' => $i + 1])) ?></span><h2><?= e($cl['name']) ?> <small><?= e($cl['role']) ?></small></h2></header>
        <blockquote>”<?= e($cl['quote']) ?>”</blockquote><p class="ev-label"><?= e(t('Evidence #{n}', ['n' => $i + 1])) ?> · <?= e($cl['label']) ?></p><div class="evidence"><?= photo_html($cl['evidence']) ?></div></article>
      <?php endfor; ?>
    </details>
    <?php if (!$answered): ?>
      <div class="game-actions">
        <?php if ($shown < 6): ?>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="clue"><button class="btn btn-ghost"><?= e(t('Open clue {n}', ['n' => $shown + 1])) ?> <small><?= e(t('(case then worth {p})', ['p' => POINTS[$shown + 1]])) ?></small></button></form>
        <?php endif; ?>
        <?php if ($shown >= min_clues($m)): ?><a class="btn" href="#accuse"><?= e(t('I know who did it')) ?></a><?php endif; ?>
      </div>
      <?php if ($shown < min_clues($m)): ?>
      <p class="small muted"><?= e(t('Mastermind case: you can accuse once four clues are open.')) ?></p>
      <?php else: ?>
      <form id="accuse" method="post" class="answer-form accuse-box">
        <?= csrf_field() ?><input type="hidden" name="do" value="accuse">
        <fieldset>
          <legend><?= e(t('Who is the {who}?', ['who' => $m['who']])) ?> <small><?= e(t('Right now a correct answer scores {p} points.', ['p' => POINTS[$shown]])) ?></small></legend>
          <div class="suspect-pick">
          <?php foreach ($m['suspects'] as $s): ?>
            <label><input type="radio" name="guess" value="<?= e($s['name']) ?>" required> <b><?= e($s['name']) ?></b> <span><?= e($s['role']) ?></span></label>
          <?php endforeach; ?>
          </div>
        </fieldset>
        <button class="btn btn-big"><?= e(t('Accuse!')) ?></button>
        <p class="small muted"><?= e(t('Your first accusation is final.')) ?></p>
      </form>
      <?php endif; ?>
    <?php endif; ?>
  <?php endif; ?>
</section>
<script src="/assets/js/qrcode.js"></script>
<?php
    page_end();
}

/** "Based on a true story" bonus: guess the real case (1 of 6), then see how the mystery maps onto it, with sources. */
function true_story_block(array $m): void {
    if (empty($m['true_story'])) return;
    $ts = $m['true_story']; $slug = $m['slug'];
    $ord = array_keys($ts['options']); usort($ord, fn($a, $b) => crc32($slug . $a) <=> crc32($slug . $b));
    ?>
    <div class="solution true-story" id="true-story">
      <h2><?= e(t('Bonus: based on a true story')) ?></h2>
      <p><b><?= e($ts['question']) ?></b></p>
      <div class="ts-options">
      <?php foreach ($ord as $i): ?>
        <button type="button" class="btn ts-opt" data-ok="<?= $i === (int)$ts['answer'] ? 1 : 0 ?>"><?= e($ts['options'][$i]) ?></button>
      <?php endforeach; ?>
      </div>
      <div class="ts-reveal" hidden>
        <p class="ts-verdict"></p>
        <h3><?= e(t('The real case')) ?></h3><p><?= e($ts['text']) ?></p>
        <?php if (!empty($ts['parallels'])): ?>
        <h3><?= e(t('From real life to the mystery')) ?></h3>
        <table class="ts-map"><thead><tr><th><?= e(t('In the mystery')) ?></th><th><?= e(t('In real life')) ?></th></tr></thead><tbody>
        <?php foreach ($ts['parallels'] as [$ours, $real]): ?><tr><td><?= e($ours) ?></td><td><?= e($real) ?></td></tr><?php endforeach; ?>
        </tbody></table>
        <?php endif; ?>
        <?php if (!empty($ts['changed'])): ?><p class="small muted"><?= e($ts['changed']) ?></p><?php endif; ?>
        <?php if (!empty($ts['sources'])): ?>
        <h3><?= e(t('Read more about the real case')) ?></h3><ul class="ts-src">
        <?php foreach ($ts['sources'] as [$t, $u]): ?><li><a href="<?= e($u) ?>" target="_blank" rel="noopener nofollow"><?= e($t) ?></a></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>
    <script>
    (function(){var box=document.getElementById('true-story');if(!box)return;var opts=box.querySelectorAll('.ts-opt');
      opts.forEach(function(b){b.addEventListener('click',function(){if(box.dataset.done)return;box.dataset.done=1;var ok=b.dataset.ok==='1';
        opts.forEach(function(x){x.disabled=true;if(x.dataset.ok==='1')x.classList.add('ts-right');});if(!ok)b.classList.add('ts-wrong');
        box.querySelector('.ts-verdict').innerHTML=ok?<?= json_encode(t('<b>Correct!</b> You know your true crime.')) ?>:<?= json_encode(t('<b>Not quite.</b> The real case is the one marked in green.')) ?>;
        box.querySelector('.ts-reveal').hidden=false;
        if(window.gtag)gtag('event','true_story_answer',{correct:ok?1:0,mystery:<?= json_encode($slug) ?>});});});})();
    </script>
    <?php
}

function game_result(array $m, array $p): void {
    $u = current_user();
    $slug = $m['slug'];
    echo '<div id="result" class="result-card">';
    if (!(int)$p['revealed']) {
        echo '<div class="locked-result"><p class="big">🔒 ' . e(t('Your accusation is locked in.')) . '</p><p class="lead">' . e(t('Sign in to find out if you cracked the case – and to save your points and streak.')) . '</p>';
        google_button(lpath('/mysteries/' . $slug . '/play'));
        echo '<p class="small muted">' . e(t('Free. We only use your name and email.')) . ' <a href="/privacy" data-nolang>' . e(t('Privacy')) . '</a>.</p></div></div>';
        return;
    }
    $pct = percentile($p);
    if ((int)$p['correct']) {
        echo '<p class="verdict-big">🎉 ' . e(t('Congratulations, detective!')) . '</p>';
        echo '<p class="lead">' . t('You cracked <b>{title}</b> with <b>{n} of 6 clues</b> – <b>{p} points</b>.', ['title' => e($m['title']), 'n' => (int)$p['clues'], 'p' => (int)$p['points']])
            . ($pct !== null ? ' ' . t('That’s better than <b>{pct}%</b> of players.', ['pct' => $pct]) : '') . '</p>';
    } else {
        echo '<p class="verdict-big">' . e(t('Not quite, detective.')) . '</p>';
        echo '<p class="lead">' . e(t('{name} is innocent. No points this time – but you can still find the real {who}.', ['name' => (string)$p['guess'], 'who' => $m['who']])) . '</p>';
    }
    if ($u && ($m['daily'] ?? '') === cph_date((string)$p['answered_at'])) {
        $s = streak((int)$u['id']);
        if ($s > 0) echo '<p class="streak">🔥 ' . e(tn($s, '1 day in a row', '{n} days in a row')) . '</p>';
    }
    // Duel with the challenger, if this game came from a challenge link
    if ($p['challenge'] && ($c = challenge((string)$p['challenge'])) && ($cp = challenger_play($c)) && $cp['answered_at'] && (int)$cp['id'] !== (int)$p['id']) {
        $w = duel($p, $cp);
        $them = challenger_name($c);
        echo '<div class="vs"><div><b>' . e(t('You')) . '</b><span>' . e(clues_txt($p)) . '</span></div><div class="vs-mid">VS</div><div><b>' . e($them) . '</b><span>' . e(clues_txt($cp)) . '</span></div></div>';
        echo '<p class="vs-verdict">' . e($w > 0 ? '🏆 ' . t('You beat {name}!', ['name' => $them]) : ($w < 0 ? t('{name} wins this one.', ['name' => $them]) : t('It’s a draw!'))) . '</p>';
        if (is_en()) echo '<p><a class="btn btn-ghost" href="/rematch/' . e($c['code']) . '">Rematch on a new case</a></p>';
    }
    $code = create_challenge($slug);
    $link = url(lpath('/c/' . $code));
    $isDaily = ($m['daily'] ?? '') !== '' && ($m['daily'] ?? '') === cph_date((string)$p['answered_at']);
    $text = ($isDaily ? t('Six Clues daily #{n}', ['n' => daily_no($m['daily'])]) . ' 🕵️ ' : 'Six Clues 🕵️ ') . $m['title'] . "\n" . emoji_row($p)
        . ((int)$p['correct'] ? ' · ' . t('{p} pts', ['p' => (int)$p['points']]) : '') . "\n" . ((int)$p['correct'] ? t('Can you crack it with fewer clues?') : t('I got it wrong – can you crack it?'))
        . "\n" . t('Free · no sign-up · about {n} minutes on your phone', ['n' => (int)$m['level'] === 1 ? 5 : ((int)$m['level'] === 2 ? 10 : 15)]);
    $c0 = challenge($code);
    ?>
  <div class="share-box" data-share data-url="<?= e($link) ?>" data-text="<?= e($text) ?>" data-mystery="<?= e($slug) ?>">
    <h2><?= e(t('Challenge a friend to beat your score')) ?></h2>
    <p><?= e(t('Who’s the best detective among your friends? Send them this case – they’ll see your score, but not the answer.')) ?></p>
    <p class="emoji-row" aria-label="<?= e(t('Your result')) ?>"><?= e(emoji_row($p)) ?></p>
    <?php if (!$u): ?>
      <form method="post" action="/c/<?= e($code) ?>/name" class="alias-form"><?= csrf_field() ?>
        <label><?= e(t('Your detective name')) ?> <small><?= e(t('(so friends know who challenged them)')) ?></small>
        <span><input name="alias" maxlength="24" value="<?= e((string)($c0['alias'] ?? '')) ?>" placeholder="<?= e(t('e.g. Dennis')) ?>" autocomplete="nickname"><button class="btn btn-small btn-ghost"><?= e(t('Save')) ?></button></span></label></form>
    <?php endif; ?>
    <button class="btn btn-big" data-share-native><?= e(t('Challenge a friend')) ?></button>
    <div class="share-links">
      <a class="btn btn-ghost btn-small" target="_blank" rel="noopener" data-share-ch="whatsapp" href="https://wa.me/?text=<?= rawurlencode($text . ' ' . $link) ?>">WhatsApp</a>
      <a class="btn btn-ghost btn-small mobile-only" data-share-ch="messenger" href="fb-messenger://share/?link=<?= rawurlencode($link) ?>">Messenger</a>
      <a class="btn btn-ghost btn-small mobile-only" data-share-ch="sms" href="sms:?&amp;body=<?= rawurlencode($text . ' ' . $link) ?>">SMS</a>
      <a class="btn btn-ghost btn-small" target="_blank" rel="noopener" data-share-ch="facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($link) ?>"><?= e(t('Post on Facebook')) ?></a>
      <a class="btn btn-ghost btn-small" target="_blank" rel="noopener" data-share-ch="email" href="mailto:?subject=<?= rawurlencode(t('Can you beat me?')) ?>&amp;body=<?= rawurlencode($text . "\n\n" . $link) ?>"><?= e(t('Email')) ?></a>
      <button class="btn btn-ghost btn-small" data-copy><?= e(t('Copy link')) ?></button>
    </div>
    <p class="small muted copy-out" data-copied hidden><?= e(t('Link copied!')) ?></p>
  </div>
  <?php if ((int)$p['correct']) true_story_block($m); ?>
  <p class="result-links">
    <?php if ($u): ?><a class="btn" href="/answer/<?= e($slug) ?>"><?= e((int)$p['correct'] ? t('Read the full solution') : t('Keep investigating')) ?></a>
    <?php else: ?><a class="btn" href="/login?next=<?= e(urlencode(lpath('/answer/' . $slug))) ?>"><?= e(t('Sign in to save your points')) ?></a><?php endif; ?>
    <?php if (is_en()): ?><a class="btn btn-ghost" href="/rankings">Rankings</a><?php endif; ?>
  </p>
  <?php comeback_block($m); ?>
  <?php if ($nx = next_after($m, (bool)(int)$p['correct'], $u)): ?>
  <div class="next-up">
    <h2><?= e(t('Your next case')) ?></h2>
    <p><?= e((int)$p['correct'] && $nx['level'] > (int)$m['level'] ? t('Ready for something harder? This one is level {n}.', ['n' => (int)$nx['level']]) : t('Try another case at the same level.')) ?></p>
    <div class="grid"><?= mystery_card($nx) ?></div>
  </div>
  <?php endif; ?>
</div>
<?php
}

/** "Come back tomorrow": tomorrow's daily case (English) and a daily calendar reminder – a reason to return without any email. */
function comeback_block(array $m): void {
    $tm = null;
    if (is_en()) { $tom = (new DateTime(today()))->modify('+1 day')->format('Y-m-d'); foreach (mysteries_raw() as $x) if (($x['daily'] ?? '') === $tom) { $tm = $x; break; } }
    $ics = '/daily.ics' . (is_en() ? '' : '?lang=' . lang());
    echo '<div class="comeback">';
    echo '<h2>' . e(t('Tomorrow’s daily case')) . '</h2>';
    if ($tm && $tm['slug'] !== $m['slug']) echo '<p><b>' . e($tm['title']) . '</b> – ' . e($tm['teaser']) . '</p>';
    echo '<p class="small">' . e(t('A new free case every day. Get a daily reminder in your calendar – no email needed.')) . '</p>';
    echo '<p><a class="btn btn-ghost btn-small" href="' . e($ics) . '" data-ev="calendar_reminder">📅 ' . e(t('Add a daily reminder')) . '</a></p>';
    echo '</div>';
}

/** A daily repeating calendar event (floating 18:00 local time) that links to the daily case. */
function daily_ics(): void {
    $lang = in_array($_GET['lang'] ?? '', ['es', 'de', 'fr'], true) ? $_GET['lang'] : 'en';
    $link = 'https://6clues.com/' . ($lang === 'en' ? '' : $lang . '/');
    $title = ['en' => 'Today’s Six Clues mystery', 'es' => 'El misterio de hoy en Six Clues', 'de' => 'Das heutige Six-Clues-Rätsel', 'fr' => 'Le mystère du jour sur Six Clues'][$lang];
    $desc = ['en' => 'A new free whodunit is waiting – six clues, one culprit.', 'es' => 'Te espera un nuevo misterio gratis: seis pistas, un culpable.', 'de' => 'Ein neuer kostenloser Krimi wartet – sechs Hinweise, ein Täter.', 'fr' => 'Une nouvelle enquête gratuite vous attend – six indices, un coupable.'][$lang];
    $start = (new DateTime('tomorrow'))->format('Ymd') . 'T180000';
    $end = (new DateTime('tomorrow'))->format('Ymd') . 'T181500';
    $esc = fn($x) => str_replace([',', ';', "\n"], ['\\,', '\\;', '\\n'], $x);
    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="six-clues-daily.ics"');
    echo "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Six Clues//Daily mystery//EN\r\nCALSCALE:GREGORIAN\r\nMETHOD:PUBLISH\r\n"
       . "BEGIN:VEVENT\r\nUID:daily-" . $lang . "@6clues.com\r\nDTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\nDTSTART:$start\r\nDTEND:$end\r\nRRULE:FREQ=DAILY\r\n"
       . "SUMMARY:" . $esc($title) . " 🕵️\r\nDESCRIPTION:" . $esc($desc . ' ' . $link) . "\r\nURL:$link\r\nTRANSP:TRANSPARENT\r\n"
       . "BEGIN:VALARM\r\nACTION:DISPLAY\r\nDESCRIPTION:" . $esc($title) . "\r\nTRIGGER:PT0M\r\nEND:VALARM\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";
}

/** One case to play next, right on the result screen: one level up after a win, same level after a miss; same season first; skip cases already played. */
function next_after(array $m, bool $ok, ?array $u): ?array {
    $lvl = (int)$m['level']; $target = $ok ? min(3, $lvl + 1) : $lvl;
    $prog = $u ? user_progress((int)$u['id']) : [];
    $xmas = fn($x) => (bool)preg_match('/christmas|santa|advent|snow|winter|new year|reindeer/i', $x['title'] . ' ' . $x['teaser']);
    $seasonal = (int)gmdate('n') === 12 || (int)gmdate('n') === 1;
    $c = [];
    foreach (mysteries() as $x) {
        if ($x['slug'] === $m['slug'] || isset($prog[$x['slug']])) continue;
        $sc = 10 - 4 * abs((int)$x['level'] - $target) + ($seasonal && $xmas($x) ? 3 : 0) + (strcmp((string)($x['public'] ?? ''), gmdate('Y-m-d', time() - 21 * 86400)) > 0 ? 1 : 0);
        $c[] = [$sc, crc32($m['slug'] . $x['slug']), $x];
    }
    usort($c, fn($a, $b) => $b[0] <=> $a[0] ?: $a[1] <=> $b[1]);
    foreach (array_slice($c, 0, 8) as $r) if (!$u && my_play($r[2]['slug'])) continue; else return mystery($r[2]['slug']) ?: null;
    return null;
}

function challenge_page(string $code): void {
    $c = challenge($code);
    if ($c && !is_en() && !mystery($c['slug'])) { header('Location: /c/' . $c['code'], true, 302); exit; }   // case not translated: English page
    if (!$c || !($m = mystery($c['slug']))) { not_found(); return; }
    $_SESSION['challenge'][$m['slug']] = $c['code'];
    $u = current_user();
    $mine = ($u && (int)$c['user_id'] === (int)$u['id']) || (!$u && $c['guest_id'] && $c['guest_id'] === guest_id());
    $cp = challenger_play($c);
    $name = challenger_name($c);
    $p = my_play($m['slug']);
    $score = $cp && $cp['answered_at'] ? ((int)$cp['correct'] ? t('cracked it with {n} of 6 clues', ['n' => (int)$cp['clues']]) : t('couldn’t crack it')) : t('is on the case');
    // Count each real person once: link-preview bots (WhatsApp, Messenger, iMessage, Slack …) and reloads inflated 'opens'.
    $bot = (bool)preg_match('/bot|crawl|spider|preview|facebookexternalhit|whatsapp|slack|telegram|discord|skype|linkedin|embedly|vkshare|pinterest|google-|headless/i', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if (!$mine && !$bot && empty($_SESSION['opened'][$c['code']])) {
        $_SESSION['opened'][$c['code']] = 1;
        $_SESSION['ga_event'] = 'challenge_opened';
        log_event('challenge_opened', $c['code']);
    }
    page_start(['title' => t('{name} challenges you: {title}', ['name' => $name, 'title' => $m['title']]), 'path' => '/c/' . $c['code'], 'noindex' => true,
        'og_image' => mystery_cover_url($m['slug']) ? (function_exists('imagettftext') ? lpath('/c/' . $c['code'] . '/card.jpg') : '/assets/img/m/' . $m['slug'] . '/cover.jpg') : null,
        'description' => $name . ' ' . $score . '. ' . t('Six clues, one culprit – can you beat that? Free to play.')]);
    ?>
<section class="wrap narrow case challenge-page">
  <p class="kicker"><?= e(t('You’ve been challenged!')) ?></p>
  <h1><?= e($m['title']) ?></h1>
  <p><?= badge_row($m) ?></p>
  <?php if ($mine): ?>
    <p class="lead"><?= e(t('This is your challenge link. Send it to friends – everyone who plays shows up here.')) ?></p>
  <?php else: ?>
    <div class="vs"><div><b><?= e($name) ?></b><span><?= $cp && $cp['answered_at'] ? clues_txt($cp) : '–' ?></span></div><div class="vs-mid">VS</div><div><b><?= e(t('You')) ?></b><span><?= $p && $p['answered_at'] ? ((int)$p['revealed'] ? clues_txt($p) : '🔒') : e(t('not played')) ?></span></div></div>
    <p class="lead"><b><?= e($name) ?></b> <?= e($score) ?>. <?= e(t('Can you do it with fewer clues?')) ?></p>
    <p><a class="btn btn-big" href="/mysteries/<?= e($m['slug']) ?>/play?c=<?= e($c['code']) ?>"><?= e($p ? t('Back to the case') : t('Accept the challenge')) ?></a></p>
    <p class="small muted"><?= e(t('Free · no sign-up · about {n} minutes on your phone', ['n' => (int)$m['level'] === 1 ? 5 : ((int)$m['level'] === 2 ? 10 : 15)])) ?></p>
    <?php if (mystery_cover_url($m['slug'])): ?><img class="ch-cover" src="/assets/img/m/<?= e($m['slug']) ?>/cover.jpg" alt="" width="800" height="600" loading="lazy"><?php endif; ?>
    <p class="intro-text"><?= $m['intro'] ?></p>
    <p><a class="btn" href="/mysteries/<?= e($m['slug']) ?>/play?c=<?= e($c['code']) ?>"><?= e($p ? t('Back to the case') : t('Start the case')) ?></a></p>
  <?php endif; ?>
  <?php
    $st = db()->prepare('SELECT * FROM plays WHERE challenge = ? AND answered_at IS NOT NULL AND revealed = 1 ORDER BY points DESC, ms ASC LIMIT 20');
    $st->execute([$c['code']]);
    $rows = $st->fetchAll();
    if ($rows): ?>
    <h2><?= e(t('Who has played this challenge')) ?></h2>
    <div class="table-wrap"><table><thead><tr><th><?= e(t('Detective')) ?></th><th class="num"><?= e(t('Clues')) ?></th><th class="num"><?= e(t('Points')) ?></th></tr></thead><tbody>
    <?php if ($cp && $cp['answered_at']): ?><tr><td><?= e($name) ?> (<?= e(t('challenger')) ?>)</td><td class="num"><?= (int)$cp['correct'] ? (int)$cp['clues'] : '–' ?></td><td class="num"><?= (int)$cp['points'] ?></td></tr><?php endif; ?>
    <?php foreach ($rows as $r): ?><tr><td><?= e(player_name($r['user_id'] ? (int)$r['user_id'] : null)) ?></td><td class="num"><?= (int)$r['correct'] ? (int)$r['clues'] : '–' ?></td><td class="num"><?= (int)$r['points'] ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</section>
<?php
    page_end();
}

/** 1200x630 share card for a challenge link: the case cover with the challenger's score on top (for WhatsApp/Facebook previews). */
function challenge_card(string $code): void {
    $c = challenge($code); $m = $c ? (mystery($c['slug']) ?? null) : null;
    $cover = $m ? dirname(__FILE__) . '/assets/img/m/' . $m['slug'] . '/cover.jpg' : '';
    if (!$m || !is_file($cover) || !function_exists('imagettftext')) { not_found(); return; }
    $W = 1200; $H = 630; $im = imagecreatetruecolor($W, $H); $src = imagecreatefromjpeg($cover);
    $sw = imagesx($src); $sh = imagesy($src); $sc = max($W / $sw, $H / $sh); $cw = (int)($W / $sc); $ch = (int)($H / $sc);
    imagecopyresampled($im, $src, 0, 0, (int)(($sw - $cw) / 2), (int)(($sh - $ch) / 2), $W, $H, $cw, $ch);
    for ($y = 200; $y < $H; $y++) { $a = max(0, 127 - (int)(($y - 200) / 260 * 127)); imageline($im, 0, $y, $W, $y, imagecolorallocatealpha($im, 18, 14, 12, $a)); }
    $F1 = __DIR__ . '/app/fonts/inter-latin-700-normal.ttf'; $F2 = __DIR__ . '/app/fonts/special-elite-latin-400-normal.ttf';
    $cream = imagecolorallocate($im, 243, 238, 228); $red = imagecolorallocate($im, 232, 90, 80);
    $name = challenger_name($c); $cp = challenger_play($c);
    $line1 = $cp && $cp['answered_at'] && (int)$cp['correct'] ? $name . ' ' . t('cracked it with {n} of 6 clues', ['n' => (int)$cp['clues']]) : t('{name} challenges you: {title}', ['name' => $name, 'title' => '']);
    $line1 = rtrim($line1, ' :');
    $fit = function (string $txt, string $font, int $size, int $maxw) { while ($size > 18) { $b = imagettfbbox($size, 0, $font, $txt); if ($b[2] - $b[0] <= $maxw) break; $size -= 2; } return $size; };
    $title = mb_strtoupper($m['title']);
    imagettftext($im, $fit($line1, $F1, 34, 1080), 0, 60, 420, $red, $F1, $line1);
    imagettftext($im, $fit($title, $F2, 64, 1080), 0, 60, 505, $cream, $F2, $title);
    imagettftext($im, 28, 0, 60, 580, $cream, $F1, t('Can you do it with fewer clues?') . '  ·  6clues.com');
    header('Content-Type: image/jpeg'); header('Cache-Control: public, max-age=3600');
    imagejpeg($im, null, 82); imagedestroy($im); imagedestroy($src);
}

function challenge_name(string $code): void {
    $c = challenge($code);
    if (!$c || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { not_found(); return; }
    csrf_check();
    if (!$c['user_id'] && $c['guest_id'] && $c['guest_id'] === guest_id()) {
        $a = clean_alias((string)($_POST['alias'] ?? ''));
        $_SESSION['alias'] = $a;
        db()->prepare('UPDATE challenges SET alias = ? WHERE guest_id = ? AND user_id IS NULL')->execute([$a !== '' ? $a : null, $c['guest_id']]);
        flash($a !== '' ? 'Saved – your friends will see “' . $a . '”.' : 'Name removed.');
    }
    redirect('/mysteries/' . $c['slug'] . '/play#result');
}

function rematch(string $code): void {
    $c = challenge($code);
    if (!$c) { not_found(); return; }
    $played = [];
    foreach ([['user_id', $c['user_id']], ['user_id', current_user()['id'] ?? null], ['guest_id', guest_id()]] as [$col, $v]) {
        if (!$v) continue;
        $st = db()->prepare("SELECT slug FROM plays WHERE $col = ?"); $st->execute([$v]);
        foreach ($st->fetchAll() as $r) $played[$r['slug']] = true;
    }
    $daily = daily_mystery();
    $pick = ($daily && !isset($played[$daily['slug']])) ? $daily : null;
    if (!$pick) {
        $pool = array_values(array_filter(mysteries(), fn($m) => !isset($played[$m['slug']]) && $m['level'] <= 2));
        if (!$pool) $pool = array_values(array_filter(mysteries(), fn($m) => !isset($played[$m['slug']])));
        if (!$pool) { flash('You two have played every case! New ones arrive daily.'); redirect('/'); }
        $pick = $pool[random_int(0, count($pool) - 1)];
    }
    flash('Rematch! Crack this case, then send your new challenge link to ' . challenger_name($c) . '.');
    redirect('/mysteries/' . $pick['slug'] . '/play');
}

function daily_redirect(): void {
    $m = featured_mystery();
    redirect($m ? '/mysteries/' . $m['slug'] . '/play' : '/#mysteries');
}

function print_page(string $slug): void {
    $m = need_mystery($slug);
    $answer = url('/answer/' . $slug . '?src=qr');
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($m['title']) ?> – printable posters</title>
<meta name="robots" content="noindex">
<link rel="stylesheet" href="/assets/css/print.css?v=1">
</head><body>
<div class="toolbar">
  <p><b><?= e($m['title']) ?></b> – six A4 posters. Use your browser's print dialog: A4, margins <i>None</i>, scale 100% (or “Fit to page” for A3).</p>
  <button onclick="window.print()">Print posters</button>
</div>
<?php foreach ($m['clues'] as $c): ?>
<div class="sheet"><?= poster_html($c['poster'], $answer) ?></div>
<?php endforeach; ?>
<script src="/assets/js/qrcode.js"></script>
<script src="/assets/js/app.js?v=2"></script>
</body></html>
<?php
}

function login(): void {
    $next = (string)($_GET['next'] ?? '/me');
    if (!preg_match('#^/[a-z0-9/\-]*$#i', $next)) $next = '/me';
    if (current_user()) redirect($next);
    page_start(['title' => t('Sign in'), 'noindex' => true, 'path' => '/login']);
    echo '<section class="wrap narrow"><h1>' . e(t('Sign in')) . '</h1><p>' . e(t('Sign in to submit answers and keep track of the cases you have solved – with Google or just your email.')) . '</p>';
    google_button($next);
    echo '</section>';
    page_end();
}

function google_button(string $next): void {
    $cid = (string)cfg('google_client_id');
    ?>
<div class="login-box">
<label class="check remember"><input type="checkbox" id="remember-me" checked> <?= e(t('This is a private computer – keep me signed in for 30 days')) ?></label>
<script>function rememberVal(){var c=document.getElementById('remember-me');return c&&c.checked?'1':'0';}</script>
<?php if ($cid): ?>
<form id="g-form" method="post" action="/auth/google"><?= csrf_field() ?><input type="hidden" name="credential" id="g-credential"><input type="hidden" name="remember" id="g-remember" value="1"><input type="hidden" name="next" value="<?= e($next) ?>"></form>
<div id="g_id_onload" data-client_id="<?= e($cid) ?>" data-callback="onGoogleSignIn" data-auto_prompt="false"></div>
<div class="g_id_signin" data-type="standard" data-size="large" data-theme="filled_black" data-text="continue_with" data-shape="rectangular"></div>
<script>function onGoogleSignIn(r){document.getElementById('g-credential').value=r.credential;document.getElementById('g-remember').value=rememberVal();document.getElementById('g-form').submit();}</script>
<script src="https://accounts.google.com/gsi/client" async></script>
<p class="or"><span><?= e(t('or use your email')) ?></span></p>
<?php endif; ?>
<form method="post" action="/auth/email" class="email-login" onsubmit="this.remember.value=rememberVal()">
  <?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>"><input type="hidden" name="remember" value="1">
  <label><?= e(t('Your name')) ?> <input name="name" autocomplete="name" required maxlength="80"></label>
  <label><?= e(t('Email')) ?> <input type="email" name="email" autocomplete="email" required maxlength="190"></label>
  <label class="check"><input type="checkbox" name="newsletter" value="1"> <span><?= t('<b>Yes, email me new mysteries</b> – a free new case about once a month. Unsubscribe with one click.') ?></span></label>
  <button class="btn"><?= e(t('Send me a sign-in link')) ?></button>
  <p class="small muted"><?= e(t('No password needed – we email you a link that signs you in.')) ?></p>
</form>
</div>
<?php if (cfg('dev_login')): ?>
<form method="post" action="/auth/dev" class="dev"><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>"><input name="email" value="tester@example.com" aria-label="Test email"><button class="btn btn-small">Dev login</button></form>
<?php endif;
}

function safe_next(string $n): string { return preg_match('#^/[a-z0-9/\-]*$#i', $n) ? $n : '/me'; }

function auth_email(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') redirect('/login');
    csrf_check();
    $next = safe_next((string)($_POST['next'] ?? '/me'));
    $email = trim((string)($_POST['email'] ?? ''));
    $name = trim(mb_substr((string)($_POST['name'] ?? ''), 0, 80));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '') { flash(t('Please enter your name and a valid email address.')); redirect('/login?next=' . urlencode($next)); }
    $last = $_SESSION['last_link'] ?? 0;
    if (time() - $last < 30) { flash(t('We just sent you a link – please check your inbox (and spam folder).')); redirect('/login?next=' . urlencode($next)); }
    $_SESSION['last_link'] = time();
    $_SESSION['remember_pref'] = (($_POST['remember'] ?? '0') === '1') ? '1' : '0';
    $ok = send_login_link($email, $name, !empty($_POST['newsletter']), $next);
    page_start(['title' => t('Check your email'), 'noindex' => true, 'path' => '/auth/email']);
    echo '<section class="wrap narrow"><h1>' . e(t('Check your email')) . '</h1>';
    echo $ok ? '<p class="lead">' . t('We sent a sign-in link to <b>{email}</b>. Click it within an hour to continue. Can’t find it? Check your spam folder.', ['email' => e($email)]) . '</p>'
             : '<p class="lead">' . e(t('Sorry, we could not send the email right now. Please try again in a moment, or continue with Google.')) . '</p>';
    echo '</section>';
    page_end();
}

function auth_verify(): void {
    $t = (string)($_GET['t'] ?? '');
    $st = db()->prepare('SELECT * FROM login_tokens WHERE token_hash = ? AND expires_at >= ?');
    $st->execute([hash('sha256', $t), now()]);
    $row = $st->fetch();
    if (!$row) { flash(t('That sign-in link has expired or was already used. Please request a new one.')); redirect('/login'); }
    db()->prepare('DELETE FROM login_tokens WHERE token_hash = ?')->execute([$row['token_hash']]);
    login_user(['sub' => 'email:' . strtolower($row['email']), 'email' => $row['email'], 'name' => $row['name']]);
    if ((int)$row['newsletter']) { db()->prepare('UPDATE users SET newsletter = 1, newsletter_at = COALESCE(newsletter_at, ?) WHERE id = ?')->execute([now(), $_SESSION['uid']]); unset($_SESSION['ask_newsletter']); }
    redirect(after_login(safe_next((string)$row['next_path'])));
}

function auth_google(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') redirect('/login');
    csrf_check();
    $next = (string)($_POST['next'] ?? '/me');
    if (!preg_match('#^/[a-z0-9/\-]*$#i', $next)) $next = '/me';
    $p = verify_google_token((string)($_POST['credential'] ?? ''));
    if (!$p) { flash('Google sign-in failed. Please try again.'); redirect('/login?next=' . urlencode($next)); }
    login_user($p);
    redirect(after_login($next));
}

function auth_dev(): void {
    if (!cfg('dev_login') || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { not_found(); return; }
    csrf_check();
    $email = (string)($_POST['email'] ?? 'tester@example.com');
    login_user(['sub' => 'dev-' . md5($email), 'email' => $email, 'name' => 'Test Detective']);
    redirect((string)($_POST['next'] ?? '/me'));
}

function logout(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { csrf_check(); remember_clear(); $_SESSION = []; session_regenerate_id(true); }
    redirect('/');
}

function answer(string $slug): void {
    $m = need_mystery($slug);
    $u = current_user();
    $meta = ['title' => t('Name the {who}', ['who' => $m['who']]) . ' – ' . $m['title'], 'noindex' => true, 'path' => '/answer/' . $slug];
    if (!$u) {
        page_start($meta);
        echo '<section class="wrap narrow case"><p>' . badge_row($m) . '</p><h1>' . e($m['title']) . '</h1>';
        echo '<p class="lead">' . e(t('Think you know who did it? Sign in to submit your answer, see the full solution and save your progress.')) . '</p>';
        google_button(lpath('/answer/' . $slug));
        echo '<p class="small muted">' . t('We only use your name and email address. See our <a href="/privacy" data-nolang>privacy policy</a>.') . '</p></section>';
        page_end();
        return;
    }
    $uid = (int)$u['id'];
    $pdo = db();
    $result = null;
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        csrf_check();
        if (!empty($_POST['newsletter']) && !(int)$u['newsletter']) {
            $pdo->prepare('UPDATE users SET newsletter = 1, newsletter_at = ? WHERE id = ?')->execute([now(), $uid]);
            $u['newsletter'] = 1;
        }
        $st = $pdo->prepare('SELECT COUNT(*) FROM attempts WHERE user_id = ? AND slug = ?');
        $st->execute([$uid, $slug]);
        $tries = (int)$st->fetchColumn();
        $st = $pdo->prepare('SELECT 1 FROM solves WHERE user_id = ? AND slug = ?');
        $st->execute([$uid, $slug]);
        $done = (bool)$st->fetchColumn();
        if (($_POST['action'] ?? '') === 'reveal') {
            if (!$done) $pdo->prepare('INSERT INTO solves (user_id, slug, solved_at, attempts, gave_up) VALUES (?,?,?,?,1)')->execute([$uid, $slug, now(), $tries]);
            $_SESSION['ga_event'] = 'solution_revealed';
        } else {
            $guess = (string)($_POST['guess'] ?? '');
            $names = array_column($m['suspects'], 'name');
            if (!in_array($guess, $names, true)) { flash(t('Pick one of the suspects.')); redirect('/answer/' . $slug); }
            $ok = $guess === $m['solution']['killer'];
            record_print_play($uid, $slug, $guess, $ok);
            $pdo->prepare('INSERT INTO attempts (user_id, slug, guess, correct, created_at) VALUES (?,?,?,?,?)')->execute([$uid, $slug, $guess, $ok ? 1 : 0, now()]);
            if ($ok && !$done) $pdo->prepare('INSERT INTO solves (user_id, slug, solved_at, attempts, gave_up) VALUES (?,?,?,?,0)')->execute([$uid, $slug, now(), $tries + 1]);
            $_SESSION['ga_event'] = $ok ? 'mystery_solved' : 'wrong_answer';
            $_SESSION['last_result'] = ['slug' => $slug, 'ok' => $ok, 'guess' => $guess];
        }
        redirect('/answer/' . $slug);
    }
    $res = $_SESSION['last_result'] ?? null;
    if ($res && $res['slug'] === $slug) unset($_SESSION['last_result']); else $res = null;
    $prog = user_progress($uid);
    $closed = isset($prog[$slug]['solved_at']);
    page_start($meta);
    ?>
<section class="wrap narrow case">
  <nav class="crumbs" aria-label="<?= e(t('Breadcrumb')) ?>"><a href="/"><?= e(t('Mysteries')) ?></a> › <a href="/mysteries/<?= e($slug) ?>"><?= e($m['title']) ?></a> › <?= e(t('Answer')) ?></nav>
  <h1><?= e($m['title']) ?></h1>
  <?php if ($res && !$res['ok']): ?>
    <div class="verdict wrong" role="alert"><?= t('<b>Not quite.</b> {name} has an alibi – look at the clues again. Times and small details matter.', ['name' => e($res['guess'])]) ?></div>
  <?php endif; ?>
  <?php if ($closed): $s = $m['solution']; $gaveUp = !empty($prog[$slug]['gave_up']); ?>
    <div class="verdict <?= $gaveUp ? '' : 'right' ?>"><?= $gaveUp ? t('<b>Case closed.</b> Here is how it happened.') : t('<b>Case solved!</b> Brilliant detective work.') ?></div>
    <div class="solution">
      <h2><?= e(t('The {who} is {name}', ['who' => $m['who'], 'name' => $s['killer']])) ?></h2>
      <h3><?= e(t('Motive')) ?></h3><p><?= $s['motive'] ?></p>
      <h3><?= e(t('How the evidence gives it away')) ?></h3><ol><?php foreach ($s['proof'] as $x) echo "<li>$x</li>"; ?></ol>
      <h3><?= e(t('Why the others are innocent')) ?></h3><ul><?php foreach ($s['cleared'] as $x) echo "<li>$x</li>"; ?></ul>
    </div>
    <?php true_story_block($m); ?>
    <?php if (is_en()) review_form($uid, $slug); ?>
    <?php next_cases($u, $slug); ?>
  <?php else: ?>
    <form method="post" class="answer-form">
      <?= csrf_field() ?>
      <fieldset>
        <legend><?= e(t('Who is the {who}?', ['who' => $m['who']])) ?></legend>
        <div class="suspect-pick">
        <?php foreach ($m['suspects'] as $i => $s): ?>
          <label><input type="radio" name="guess" value="<?= e($s['name']) ?>" required> <b><?= e($s['name']) ?></b> <span><?= e($s['role']) ?></span></label>
        <?php endforeach; ?>
        </div>
      </fieldset>
      <?php if (!(int)$u['newsletter']): ?>
        <label class="check"><input type="checkbox" name="newsletter" value="1"> <?= e(t('Email me when a new mystery is released (about once a month – unsubscribe any time).')) ?></label>
      <?php endif; ?>
      <button class="btn btn-big"><?= e(t('Accuse!')) ?></button>
    </form>
    <form method="post" class="reveal" onsubmit="return confirm(<?= e(json_encode(t('Show the solution? This closes the case without solving it.'))) ?>);">
      <?= csrf_field() ?><input type="hidden" name="action" value="reveal"><button class="linkbtn"><?= e(t('I give up – show me the solution')) ?></button>
    </form>
  <?php endif; ?>
</section>
<?php
    page_end();
}

function next_cases(?array $u, string $except = ''): void {
    $s = suggestions($u, 3, $except);
    $s = array_values(array_filter(array_map(fn($m) => mystery($m['slug']), $s)));
    if (!$s) { echo '<p class="flash">' . e(t('You have solved every case so far – new mysteries are on the way.')) . '</p>'; return; }
    echo '<h2>' . e(t('Your next case')) . '</h2><div class="grid">';
    foreach ($s as $m) echo mystery_card($m);
    echo '</div>';
}

function me(): void {
    $u = current_user();
    if (!$u) redirect('/login?next=/me');
    $prog = user_progress((int)$u['id']);
    $solved = count(array_filter($prog, fn($p) => isset($p['solved_at']) && empty($p['gave_up'])));
    page_start(['title' => 'My cases', 'noindex' => true, 'path' => '/me']);
    ?>
<section class="wrap case">
  <h1>Detective <?= e($u['name'] ?: $u['email']) ?></h1>
  <p class="lead"><?= $solved ?> of <?= count(mysteries()) ?> cases solved.</p>
  <div class="progress" role="img" aria-label="<?= $solved ?> of <?= count(mysteries()) ?> solved"><span style="width: <?= round($solved / max(1, count(mysteries())) * 100) ?>%"></span></div>
  <?php $pts = board(null, [(int)$u['id']], false); $s = streak((int)$u['id']); ?>
  <p><b><?= (int)($pts[0]['pts'] ?? 0) ?> points</b><?= $s ? ' · 🔥 ' . $s . ' day' . ($s > 1 ? 's' : '') . ' in a row' : '' ?> · <a href="/rankings?tab=friends">See how you rank among your friends →</a></p>
  <?php next_cases($u); ?>
  <h2>All cases</h2>
  <?php // open cases first, solved/closed cases at the bottom
  $all = mysteries();
  $sorted = array_merge(array_filter($all, fn($m) => !isset($prog[$m['slug']]['solved_at'])), array_filter($all, fn($m) => isset($prog[$m['slug']]['solved_at']))); ?>
  <div class="grid"><?php foreach ($sorted as $m) echo mystery_card($m, $prog); ?></div>
  <h2>Account</h2>
  <p>Signed in as <?= e($u['email']) ?>. New-mystery emails: <b><?= (int)$u['newsletter'] ? 'on' : 'off' ?></b>.</p>
  <form method="post" action="/logout"><?= csrf_field() ?><button class="btn btn-ghost">Sign out</button></form>
</section>
<?php
    page_end();
}

/* Newly signed-up players get one clear yes/no question about the newsletter (consent must be an active choice under GDPR). */
function after_login(string $next): string {
    if (empty($_SESSION['ask_newsletter']) || !is_en()) return $next;
    $u = current_user();
    if (!$u || (int)$u['newsletter']) { unset($_SESSION['ask_newsletter']); return $next; }
    return '/welcome?next=' . urlencode($next);
}

function welcome_page(): void {
    $u = current_user();
    $next = safe_next((string)($_GET['next'] ?? $_POST['next'] ?? '/me'));
    if (!$u) redirect('/login');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        csrf_check();
        unset($_SESSION['ask_newsletter']);
        if (($_POST['choice'] ?? '') === 'yes') {
            db()->prepare('UPDATE users SET newsletter = 1, newsletter_at = COALESCE(newsletter_at, ?) WHERE id = ?')->execute([now(), (int)$u['id']]);
            $_SESSION['ga_event'] = 'newsletter_signup';
            flash('Great – you will get the next new mystery by email.');
        }
        redirect($next);
    }
    page_start(['title' => 'Welcome, detective', 'noindex' => true, 'path' => '/welcome']);
    ?>
<section class="wrap narrow case" style="text-align:center">
  <h1>Welcome, <?= e(explode(' ', trim($u['name'] ?: 'detective'))[0]) ?>!</h1>
  <?php $goPlay = (bool)preg_match('#^/(mysteries|escape|game-night|p)/#', $next); ?>
  <p class="lead">Your account is ready<?= $goPlay ? ' – your case is one click away' : '' ?>. One quick question first: want the next new mystery by email? About once a month, nothing else.</p>
  <form method="post" action="/welcome" style="display:flex;flex-direction:column;gap:12px;align-items:center;margin-top:28px">
    <?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
    <button class="btn" name="choice" value="yes" style="min-width:280px">Yes please<?= $goPlay ? ' – start playing' : '' ?></button>
    <button class="btn btn-ghost" name="choice" value="no" style="min-width:280px">No thanks<?= $goPlay ? ' – start playing' : '' ?></button>
  </form>
  <p class="small muted" style="margin-top:18px">One-click unsubscribe in every email. See our <a href="/privacy">privacy policy</a>.</p>
</section>
<?php
    page_end();
}

function admin(): void {
    if (!is_admin()) { not_found(); return; }
    $pdo = db();
    $users = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $subs = (int)$pdo->query('SELECT COUNT(*) FROM users WHERE newsletter = 1')->fetchColumn();
    $week = $pdo->prepare('SELECT COUNT(*) FROM users WHERE created_at >= ?');
    $week->execute([gmdate('Y-m-d H:i:s', time() - 7 * 86400)]);
    $rows = $pdo->query('SELECT slug, COUNT(*) total, SUM(CASE WHEN gave_up = 0 THEN 1 ELSE 0 END) solved, AVG(attempts) avg_attempts FROM solves GROUP BY slug')->fetchAll();
    $by = []; foreach ($rows as $r) $by[$r['slug']] = $r;
    $att = []; foreach ($pdo->query('SELECT slug, COUNT(DISTINCT user_id) players FROM attempts GROUP BY slug')->fetchAll() as $r) $att[$r['slug']] = $r['players'];
    $src = $pdo->query("SELECT source, COUNT(*) n FROM users GROUP BY source ORDER BY n DESC")->fetchAll();
    $recent = $pdo->query('SELECT id, name, email, source, newsletter, created_at, last_login_at, google_sub, lang, browser_lang FROM users ORDER BY created_at DESC LIMIT 50')->fetchAll();
    // Who uses the site: human visitors (once a day each) by browser language, last 30 days.
    $since = gmdate('Y-m-d', time() - 29 * 86400);
    $vis = $pdo->prepare('SELECT browser_lang, site_lang, SUM(n) n FROM visit_lang WHERE day >= ? GROUP BY browser_lang, site_lang');
    $vis->execute([$since]);
    $byLang = []; $byTag = []; $bySite = []; $visTotal = 0;
    foreach ($vis->fetchAll() as $v) {
        $n = (int)$v['n']; $visTotal += $n; $prim = explode('-', (string)$v['browser_lang'])[0];
        $byLang[$prim] = ($byLang[$prim] ?? 0) + $n; $byTag[$v['browser_lang']] = ($byTag[$v['browser_lang']] ?? 0) + $n; $bySite[$v['site_lang']] = ($bySite[$v['site_lang']] ?? 0) + $n;
    }
    arsort($byLang); arsort($byTag); arsort($bySite);
    $sigL = []; foreach ($pdo->query("SELECT browser_lang, COUNT(*) n FROM users WHERE browser_lang <> '' GROUP BY browser_lang ORDER BY n DESC")->fetchAll() as $r) { $k = explode('-', $r['browser_lang'])[0]; $sigL[$k] = ($sigL[$k] ?? 0) + (int)$r['n']; }
    arsort($sigL);
    $firstDay = (string)$pdo->query('SELECT MIN(day) FROM visit_lang')->fetchColumn();
    page_start(['title' => 'Admin', 'noindex' => true, 'path' => '/admin']);
    ?>
<section class="wrap case">
  <h1>Admin</h1>
  <div class="stats">
    <div><b><?= $users ?></b><span>signed-up players</span></div>
    <div><b><?= $subs ?></b><span>newsletter subscribers</span></div>
    <div><b><?= (int)$week->fetchColumn() ?></b><span>new players last 7 days</span></div>
  </div>
  <p><a class="btn" href="/admin/growth">Growth dashboard</a> <a class="btn" href="/admin/network">Network</a> <a class="btn" href="/admin/reviews">Reviews</a> <a class="btn" href="/admin/newsletter">Write newsletter</a> <a class="btn btn-ghost" href="/admin/subscribers.csv">Download subscribers (CSV)</a></p>
  <h2>Who uses the site</h2>
  <?php $bar = function (array $rows, int $tot, callable $label) { if (!$tot) { echo '<p class="muted">No data yet.</p>'; return; } echo '<div class="table-wrap"><table><tbody>'; foreach (array_slice($rows, 0, 12, true) as $k => $n) { $pct = round(100 * $n / $tot); echo '<tr><td>' . e($label((string)$k)) . '</td><td class="num">' . (int)$n . '</td><td style="width:55%"><span style="display:inline-block;height:10px;border-radius:5px;background:#b8860b;width:' . max(1, $pct) . '%"></span> ' . $pct . ' %</td></tr>'; } echo '</tbody></table></div>'; }; ?>
  <p class="muted">Visitors are counted once a day each (people only – no search engines, not you), by the language their browser is set to. The region in brackets is the browser's country setting, e.g. English (US) or German (AT). Counting started <?= e($firstDay ?: 'today') ?>; sign-ups before 5 Dec 2026 have no language.</p>
  <h3>Visitors, last 30 days (<?= $visTotal ?>) – by browser language</h3>
  <?php $bar($byLang, $visTotal, 'lang_label'); ?>
  <h3>… by language and region</h3>
  <?php $bar($byTag, $visTotal, 'lang_label'); ?>
  <h3>… by the site version they used</h3>
  <?php $bar($bySite, $visTotal, fn($l) => LANGS[$l] ?? $l); ?>
  <h3>Sign-ups by browser language (<?= array_sum($sigL) ?> with language)</h3>
  <?php $bar($sigL, array_sum($sigL), 'lang_label'); ?>
  <h2>Latest sign-ups</h2>
  <div class="table-wrap"><table>
    <thead><tr><th>Signed up (UTC)</th><th>Name</th><th>Email</th><th>Login via</th><th>Newsletter</th><th>Language</th><th>Came from</th><th>Played</th><th>Last login</th></tr></thead>
    <tbody>
    <?php foreach ($recent as $r): ?>
      <tr><td><?= e(substr((string)$r['created_at'], 0, 16)) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td>
      <td><?= str_starts_with((string)$r['google_sub'], 'email:') ? 'Email link' : 'Google' ?></td>
      <td><?= (int)$r['newsletter'] ? 'Yes' : '–' ?></td><td><?= $r['browser_lang'] ? e(lang_label((string)$r['browser_lang'])) . ($r['lang'] && $r['lang'] !== 'en' ? ' · ' . e(strtoupper($r['lang'])) . ' site' : '') : '–' ?></td><td><?= e($r['source'] ?: 'direct / search') ?></td><td><?= e(signup_activity((int)$r['id'])) ?></td><td><?= e(substr((string)$r['last_login_at'], 0, 16)) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <h2>Mysteries</h2>
  <div class="table-wrap"><table>
    <thead><tr><th>Mystery</th><th>Level</th><th class="num">Players</th><th class="num">Solved</th><th class="num">Revealed</th><th class="num">Avg. tries</th></tr></thead>
    <tbody>
    <?php foreach (mysteries() as $m): $r = $by[$m['slug']] ?? null; ?>
      <tr><td><?= e($m['title']) ?></td><td><?= $m['level'] ?></td><td class="num"><?= (int)($att[$m['slug']] ?? 0) ?></td>
      <td class="num"><?= (int)($r['solved'] ?? 0) ?></td><td class="num"><?= (int)($r ? $r['total'] - $r['solved'] : 0) ?></td>
      <td class="num"><?= $r ? number_format((float)$r['avg_attempts'], 1) : '–' ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <h2>Where players came from</h2>
  <ul><?php foreach ($src as $s) echo '<li>' . e($s['source'] ?: 'direct / search') . ': ' . (int)$s['n'] . '</li>'; ?></ul>
</section>
<?php
    page_end();
}

function admin_csv(): void {
    if (!is_admin()) { not_found(); return; }
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="subscribers-' . gmdate('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['email', 'name', 'subscribed_at_utc', 'signed_up_utc', 'source']);
    foreach (db()->query('SELECT email, name, newsletter_at, created_at, source FROM users WHERE newsletter = 1 ORDER BY newsletter_at') as $r) fputcsv($out, array_values($r));
    fclose($out);
}

function privacy(): void {
    page_start(['title' => 'Privacy & cookies', 'path' => '/privacy']);
    $c = e(cfg('company_name')); $mail = e(cfg('contact_email'));
    ?>
<section class="wrap narrow prose">
  <h1>Privacy &amp; cookies</h1>
  <p><?= e(cfg('site_name')) ?> is run by <?= $c ?>. Contact: <a href="mailto:<?= $mail ?>"><?= $mail ?></a>.</p>
  <h2>What we collect</h2>
  <p>When you sign in with Google we receive your name, email address and profile picture. When you sign in with email we store the name and email address you enter. We store which mysteries you have answered, your guesses and when you solved them, so we can show your progress. Statistics such as how many players solved a case are only shown as totals.</p>
  <h2>Ratings and the leaderboard</h2>
  <p>If you rate a case, we show your stars and comment with your first name, or as “A detective” if you choose that. The leaderboard only shows players who join it, under the detective name they choose. You can leave the board at any time on the Rankings page.</p>
  <h2>Emails about new mysteries</h2>
  <p>We only email you about new mysteries if you tick the box to say yes. You can say no at any time by clicking the unsubscribe link in an email or by writing to us.</p>
  <h2>Cookies</h2>
  <p>We use one necessary session cookie to keep you signed in, and one cookie that remembers the cases you play before you sign in, so your answers and points are not lost. With your permission we also use Google Analytics cookies to count visits and see which mysteries are popular. You can change your choice under “Cookie settings” at the bottom of every page.</p>
  <h2>Who processes your data</h2>
  <p>Our website and database are hosted by Simply.com in the EU. Google sign-in is provided by Google. Analytics (only with consent) is provided by Google.</p>
  <h2>Your rights</h2>
  <p>You can ask to see, correct or delete your data at any time by emailing <a href="mailto:<?= $mail ?>"><?= $mail ?></a>. You can also complain to your national data protection authority.</p>
</section>
<?php
    page_end();
}

function christmas_page(): void {
    if (!is_en() && landing_i18n_page('christmas-murder-mystery')) return;
    $u = current_user();
    $prog = $u ? user_progress((int)$u['id']) : [];
    $re = '/christmas|santa|snow|winter|festive|frost|mince|carol/i';
    $ms = array_values(array_filter(mysteries(), fn($m) => preg_match($re, $m['title'] . ' ' . $m['teaser'])));
    $gns = array_values(array_filter(array_map('gn_case', gn_slugs()), fn($c) => $c && preg_match($re, $c['title'] . ' ' . $c['teaser'])));
    page_start(['title' => 'Free Christmas Murder Mystery Games (Printable)', 'path' => '/christmas-murder-mystery',
        'description' => 'Free Christmas murder mystery games for your holiday party: printable festive whodunits, a Christmas game night case file and online detective puzzles for families and adults.']);
    ?>
<section class="gn-hero">
  <div class="wrap">
    <p class="kicker">Holiday whodunits · free</p>
    <h1>Free Christmas murder mystery games</h1>
    <?php $xrN = count(array_filter(escape_rooms(), fn($r, $s) => preg_match(CHRISTMAS_RE, $r['title'] . ' ' . $r['teaser'] . ' ' . $s), ARRAY_FILTER_USE_BOTH)); $kidsN = count(array_filter($ms, fn($m) => (int)$m['level'] === 1)); ?>
    <p class="lead"><b>Six Clues has <?= count($ms) ?> free Christmas murder mystery games<?= $xrN ? ' and ' . $xrN . ' Christmas escape rooms' : '' ?></b> – play online or print the clues, with no download and no sign-up to start. A case takes 15–30 minutes, works for 1–8 players, and <?= $kidsN ?> of them are family-friendly level 1 cases for kids from about 8. Set at Christmas markets, snowy villages, winter balls and Santa’s grotto – perfect for the family, the office party or a festive game night.</p>
  </div>
</section>
<?php $xr = array_filter(escape_rooms(), fn($r, $s) => preg_match(CHRISTMAS_RE, $r['title'] . ' ' . $r['teaser'] . ' ' . $s), ARRAY_FILTER_USE_BOTH); if ($xr): ?>
<section class="wrap"><h2>Christmas escape rooms</h2><p>Play online – from Santa’s workshop to a stolen star on Christmas Eve. More on our <a href="/christmas-escape-room">Christmas escape room</a> page.</p><div class="grid"><?php foreach ($xr as $s => $r) echo escape_card($s, $r); ?></div></section>
<?php endif; ?>
<?php if ($gns): ?>
<section class="wrap"><h2>Christmas game night case files</h2><p>Full printable cold case files with sealed envelopes – for 2–8 players.</p><div class="grid"><?php foreach ($gns as $c) echo gn_card($c, $u); ?></div></section>
<?php endif; ?>
<section class="wrap"><h2>Festive mysteries to play online or print</h2><p>Each case has six clues and one culprit. Level 1 cases are family-friendly (see <a href="/christmas-murder-mystery-for-kids">Christmas mysteries for kids</a>); level 3 will fool the grown-ups.</p>
  <div class="grid"><?php foreach ($ms as $m) echo mystery_card($m, $prog); ?></div>
  <p>Want more? Browse all <a href="/mysteries">free murder mystery games</a>, the <a href="/game-night">Game Night case files</a> or our <a href="/escape">free online escape rooms</a>.</p>
</section>
<?= faq_block([
  ['How do I host a Christmas murder mystery party?', 'Pick a case, print the clues and hide them around the room or under the tree. Your guests find the clues, compare the alibis and vote on the culprit – then reveal the solution. It takes 15 minutes to set up.'],
  ['Are these Christmas murder mysteries suitable for kids?', 'The level 1 cases are family-friendly detective puzzles with no gore – great for children from about 8. Level 2 and 3 cases are aimed at teens and adults.'],
  ['Are they really free?', 'Yes – every case, printable and online, is free. No download or sign-up needed.'],
  ['What is the best free Christmas murder mystery game?', 'For a party of adults, try a level 3 case or a printable Game Night case file – they have six clues, red herrings and one clever trick. For a mixed family table, start with a level 1 case: short, fair and solvable in about 15 minutes. Every case on this page is free.'],
  ['How many players do you need?', 'Any number from 1 to 8 works. Solo players can solve online; groups print the six clues and share them out, then vote on the culprit together.'],
  ...($gns ? [['Is there a longer Christmas murder mystery for a game night?', 'Yes – our Christmas Game Night case files: ' . implode('; ', array_map(fn($c) => '<a href="/game-night/' . e($c['slug']) . '">' . e($c['title']) . '</a> (' . $c['players'][0] . '–' . $c['players'][1] . ' players, ' . $c['minutes'][0] . '–' . $c['minutes'][1] . ' minutes)', $gns)) . '. Each has witness statements, documents and a sealed solution, and you can print it or play it on your phones.']] : []),
  ...(gn_case('the-last-countdown') ? [['Is there a murder mystery for New Year’s Eve too?', 'Yes – <a href="/game-night/the-last-countdown">The Last Countdown</a> is a hard New Year’s Eve case file for adults, and <a href="/escape/the-new-years-eve-express">The New Year’s Eve Express</a> is an escape room for two players. See all <a href="/new-years-eve-murder-mystery">New Year’s Eve murder mysteries</a>.']] : []),
], 'Christmas murder mystery – questions') ?>
<?= pin_box('page-christmas-murder-mystery', '/christmas-murder-mystery', 'Free Christmas murder mystery games – printable whodunits and Christmas escape rooms.') ?>
<?php
    page_end();
}

/** Admin: store the SMTP mailbox password (typed by the site owner) outside the web root, and send a test mail. */
function admin_smtp(): void {
    if (!is_admin()) { not_found(); return; }
    $f = dirname(__DIR__) . '/data/smtp.json'; $msg = '';
    if ($_SERVER["REQUEST_METHOD"] === "POST") { csrf_check();
        if (($_POST['pass'] ?? '') !== '') {
            @mkdir(dirname($f), 0700, true);
            file_put_contents($f, json_encode(['host' => 'websmtp.simply.com', 'port' => 587, 'user' => trim((string)($_POST['user'] ?? '')) ?: 'mail@6clues.com', 'pass' => (string)$_POST['pass']]));
            @chmod($f, 0600);
        }
        $u = current_user();
        $ok = smtp_send($u['email'], 'Six Clues SMTP test', "If you can read this, 6clues.com can send mail.\n\n– Six Clues", [(string)cfg('contact_email'), 'Six Clues']);
        $msg = $ok ? 'Saved – test mail sent to ' . $u['email'] . '.' : 'Saved, but sending failed: ' . ($GLOBALS['smtp_error'] ?? '?');
    }
    page_start(['title' => 'Mail settings', 'noindex' => true, 'path' => '/admin/smtp']);
    echo '<section class="wrap narrow"><h1>Mail settings</h1><p>Mail is sent through websmtp.simply.com as <b>' . e(cfg('contact_email')) . '</b>. Status: ' . (($sc = smtp_conf()) ? 'password saved for login <b>' . e($sc['user']) . '</b>' : '<b>no password yet</b>') . '. Leave the password empty to just send a new test.</p>';
    if ($msg) echo '<p class="lead">' . e($msg) . '</p>';
    echo '<form method="post"><input type="hidden" name="csrf" value="' . e(csrf_token()) . '"><label>Mailbox (login)<br><input name="user" value="mail@6clues.com" style="width:100%"></label><label>Mailbox password<br><input type="password" name="pass" autocomplete="new-password" style="width:100%"></label><p><button class="btn">Save and send test mail</button></p></form></section>';
    page_end();
}

/** Diagnostic: sends a test mail to the first admin address (max once per 2 minutes) and reports the result. Shows the login name, never the password. */
function cron_smtp_test(): void {
    header('Content-Type: text/plain; charset=utf-8');
    $stamp = dirname(__DIR__) . '/data/smtp-test.stamp';
    if (is_file($stamp) && time() - filemtime($stamp) < 120) { echo "wait\n"; return; }
    @touch($stamp);
    $c = smtp_conf();
    echo 'login: ' . ($c ? $c['user'] . ' (password length ' . strlen($c['pass']) . ', ends with space: ' . (preg_match('/\s$/', $c['pass']) ? 'yes' : 'no') . ')' : 'none') . "\n";
    $to = ((array)cfg('admin_emails', []))[0] ?? '';
    $ok = smtp_send($to, 'Six Clues SMTP test', "If you can read this, 6clues.com can send mail.\n\n– Six Clues", [(string)cfg('contact_email'), 'Six Clues']);
    echo $ok ? "sent OK\n" : 'failed: ' . ($GLOBALS['smtp_error'] ?? '?') . "\n";
}

/** Link-building outreach: admin-only. POST JSON {to, subject, body} sends one personal mail from hello@6clues.com; GET lists the log. */
function admin_outreach(): void {
    $key = (string)($_SERVER['HTTP_X_OUTREACH_KEY'] ?? '');
    if (!is_admin() && !($key !== '' && hash_equals('6111ebe92422a8684a252eae378ca7e92e5ce3a7dac3caa1b0efd5e81e5e1c2c', hash('sha256', $key)))) { not_found(); return; }
    header('Content-Type: application/json; charset=utf-8');
    $log = dirname(__DIR__) . '/data/outreach.log';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['log' => is_file($log) ? array_map('json_decode', file($log, FILE_IGNORE_NEW_LINES)) : []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return;
    }
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    $to = trim((string)($in['to'] ?? '')); $subject = trim((string)($in['subject'] ?? '')); $body = trim((string)($in['body'] ?? ''));
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || $subject === '' || $body === '' || preg_match('/[\r\n]/', $to . $subject)) { http_response_code(400); echo '{"ok":false,"error":"bad input"}'; return; }
    if (is_file($log) && str_contains((string)file_get_contents($log), '"to":"' . $to . '"')) { http_response_code(409); echo '{"ok":false,"error":"already contacted"}'; return; }
    $from = (string)cfg('contact_email');
    $ok = smtp_send($to, $subject, $body, [$from, 'Dennis, Six Clues'], ["Reply-To: $from"]);
    @mkdir(dirname($log), 0755, true);
    file_put_contents($log, json_encode(['at' => gmdate('c'), 'to' => $to, 'subject' => $subject, 'ok' => $ok], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND);
    echo json_encode(['ok' => $ok, 'error' => $ok ? null : ($GLOBALS['smtp_error'] ?? null)]);
}

/** Relay for the scanditech.es contact form (its host cannot deliver mail() to Microsoft 365). Key hash only; key lives on scanditech server. */
function hook_scanditech_enquiry(): void {
    header('Content-Type: application/json; charset=utf-8');
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !hash_equals('d0a9ed72b12c6bb6082bbfaa13b4be01b2a04bc0a8ba20776be59d3f0c5a9027', hash('sha256', (string)($in['key'] ?? '')))) { http_response_code(404); echo '{"ok":false}'; return; }
    $clean = fn($k, $n) => trim(mb_substr(str_replace(["\r", "\n"], ' ', (string)($in[$k] ?? '')), 0, $n));
    $name = $clean('name', 120); $email = $clean('email', 190); $phone = $clean('phone', 40);
    $msg = trim(mb_substr((string)($in['message'] ?? ''), 0, 5000));
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $msg === '') { http_response_code(400); echo '{"ok":false,"error":"bad input"}'; return; }
    $body = "New enquiry from scanditech.es" . (($in['lang'] ?? '') === 'es' ? ' (Spanish page)' : '') . "\n\nName: $name\nEmail: $email\nPhone: " . ($phone ?: '-') . "\n\nAbout the project:\n$msg\n\nReply directly to this email to answer $name.\n";
    $ok = smtp_send('dnh@scanditech.es', 'Website enquiry - ' . $name, $body, [(string)cfg('contact_email'), 'Scanditech website'], ["Reply-To: $name <$email>"]);
    echo json_encode(['ok' => $ok, 'error' => $ok ? null : ($GLOBALS['smtp_error'] ?? null)]);
}

/** FAQ block with FAQPage structured data. $qa = [[question, answer-html], ...] */
function faq_block(array $qa, string $heading = 'Questions & answers'): string {
    $ld = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($x) => ['@type' => 'Question', 'name' => $x[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($x[1])]], $qa)];
    $h = '<section class="wrap faq"><h2>' . e(tx($heading)) . '</h2>';
    foreach ($qa as $x) $h .= '<details><summary>' . e($x[0]) . '</summary><p>' . $x[1] . '</p></details>';
    return $h . '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script></section>';
}

function sitemap(): void {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $urls = ['/', '/mysteries', '/game-night', '/escape', '/seasonal', '/christmas-murder-mystery', '/rankings', '/privacy', '/classroom'];
    foreach (array_keys(landings()) as $l) $urls[] = '/' . $l;
    foreach (gn_slugs() as $g) $urls[] = '/game-night/' . $g;
    $urls[] = '/case-files'; foreach (array_keys(CASEFILES) as $cf) if (cf_visible_case($cf)) $urls[] = '/case-files/' . $cf;
    foreach (ESCAPE_ROOMS as $s => $r) if (empty($r['draft'])) $urls[] = '/escape/' . $s;
    foreach (mysteries() as $m) { $urls[] = '/mysteries/' . $m['slug']; $urls[] = '/mysteries/' . $m['slug'] . '/play'; }
    // Translated pages: only those that exist (complete, up-to-date translations)
    foreach (array_keys(LANGS) as $l) if ($l !== 'en') foreach (['/', '/mysteries', ...array_map(fn($m) => '/mysteries/' . $m['slug'], mysteries_en()), ...array_map(fn($m) => '/mysteries/' . $m['slug'] . '/play', mysteries_en()), ...array_map(fn($s) => '/' . $s, array_keys(landing_i18n()))] as $p)
        if (i18n_path_ok($p, $l)) $urls[] = '/' . $l . ($p === '/' ? '' : $p);
    foreach ($urls as $u) echo '  <url><loc>' . e(url($u)) . '</loc></url>' . "\n";
    echo '</urlset>';
}

function llms_txt(): void {
    header('Content-Type: text/plain; charset=utf-8');
    $n = count(mysteries()); $x = count(escape_rooms());
    $o = "# Six Clues (6clues.com)\n\n> Free online detective mysteries and murder mystery games. {$n} whodunit cases to solve online or print as PDF, a new daily mystery, {$x} free online escape rooms in the browser, and printable murder mystery party / game-night kits, plus premium Case Files (hard 3–4 hour dossiers with an online evidence room). Free, no download, no app; family-friendly (no gore). For kids, families, classrooms, teens and adults.\n\n";
    $o .= "## Key pages\n- [All mysteries](" . url('/mysteries') . "): free whodunit cases, levels 1–3, play online or print\n- [Daily mystery](" . url('/') . "): a new detective case every day\n- [Free online escape rooms](" . url('/escape') . "): point-and-click escape games in the browser, hints included\n- [Game nights](" . url('/game-night') . "): printable murder mystery party kits with sealed envelopes\n- [Case Files](" . url('/case-files') . "): premium hard murder mystery – printable police dossier plus online evidence room (CCTV, phone data, red-string board), 1–6 players, 3–4 hours\n";
    $o .= "- [Six Clues Classroom](" . url('/classroom') . "): everything for teachers in one place – a live whole-class mystery (pupils join with a code (no email), solve on their own device and justify their answer with evidence; live leaderboard, printable certificates, lesson sheets), escape rooms for the whiteboard, group case files for a double lesson, printable cases and true-story mysteries for history\n";
    foreach (landings() as $slug => $l) $o .= "- [" . $l['h1'] . "](" . url('/' . $slug) . "): " . $l['description'] . "\n";
    $g = count(gn_slugs());
    $o .= "\n## What kind of detective games are on Six Clues?\n- Daily logic & deduction: a new free whodunit every day – read six clues, catch the lie, name the culprit (10–20 minutes, no sign-up).\n- Case files & cold cases: {$n} free cases at three levels, plus premium Case Files with a full police dossier, CCTV stills, phone data and locked folders (3–4 hours).\n- Escape rooms: {$x} free point-and-click escape rooms for kids, families and classrooms, hints included.\n- Murder mystery party games: {$g} printable game-night kits with sealed envelopes for 2–8 players (90–120 minutes) – also used for office parties and team building.\n- Christmas: free Christmas murder mysteries and Christmas escape rooms, see " . url('/christmas-murder-mystery') . " and " . url('/christmas-escape-room') . ".\n";
    $o .= "\n## How a case works\nEach mystery has six numbered clues (evidence posters). Players open as few clues as possible, then name the culprit; the score is higher the fewer clues used. Every case is logically fair with exactly one culprit.\n\n## Contact\nhello@6clues.com\n";
    echo $o;
}

function robots(): void {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /answer/\nDisallow: /me\nDisallow: /admin\nDisallow: /login\nDisallow: /auth/\nDisallow: /class/\nDisallow: /*/print$\n\nSitemap: " . url('/sitemap.xml') . "\n";
}

function default_newsletter(): array {
    $next = __DIR__ . '/app/nl_next.txt'; // a prepared draft (first line = subject) is shown first in /admin/newsletter
    if (is_file($next)) { [$subj, $rest] = explode("\n", (string)file_get_contents($next), 2) + [1 => '']; return [trim($subj), ltrim($rest)]; }
    $all = mysteries();
    $new = array_slice($all, -6);
    $lines = [];
    foreach ($new as $m) $lines[] = '- ' . $m['title'] . ' (level ' . $m['level'] . ', ' . strtolower($m['crime']) . '): ' . $m['teaser'] . "\n  " . url('/mysteries/' . $m['slug']);
    return ['New cases to crack on ' . cfg('site_name'),
        "Hi {name},\n\nWe've just opened " . count($new) . " new case files – all free, all printable:\n\n" . implode("\n\n", $lines) . "\n\nPrint the six clues, hide them around the house and see who cracks the case first.\n\nHappy sleuthing,\nThe " . cfg('site_name') . " team"];
}

function admin_newsletter(): void {
    if (!is_admin()) { not_found(); return; }
    $pdo = db();
    $msg = null;
    [$subject, $body] = default_newsletter();
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        csrf_check();
        $subject = trim((string)($_POST['subject'] ?? ''));
        $body = str_replace("\r\n", "\n", (string)($_POST['body'] ?? ''));
        $body = str_replace("\n", "\r\n", $body);
        if ($subject === '' || trim($body) === '') { $msg = 'Subject and text are required.'; }
        elseif (($_POST['action'] ?? '') === 'test') {
            $ok = send_newsletter_mail(current_user(), '[TEST] ' . $subject, $body);
            $msg = $ok ? 'Test sent to ' . current_user()['email'] . '.' : 'Could not send the test email.';
        } elseif (($_POST['action'] ?? '') === 'send' && ($_POST['confirm'] ?? '') === 'yes') {
            $n = nl_queue_newsletter($subject, $body);
            $first = nl_process(25);
            $msg = "Queued for $n subscribers. First batch: $first. The rest goes out automatically, about 40 per hour.";
        } elseif (($_POST['action'] ?? '') === 'batch') {
            $msg = 'Batch: ' . nl_process(40) . '.';
        } else { $msg = 'Tick the confirmation box to send to everyone.'; }
        $body = str_replace("\r\n", "\n", $body);
    }
    $subs = (int)$pdo->query('SELECT COUNT(*) FROM users WHERE newsletter = 1')->fetchColumn();
    $past = $pdo->query('SELECT subject, recipients, sent_at FROM newsletters ORDER BY id DESC LIMIT 10')->fetchAll();
    $queue = $pdo->query('SELECT status, COUNT(*) n FROM nl_queue GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
    page_start(['title' => 'Newsletter', 'noindex' => true, 'path' => '/admin/newsletter']);
    ?>
<section class="wrap narrow case">
  <nav class="crumbs"><a href="/admin">Admin</a> › Newsletter</nav>
  <h1>Newsletter</h1>
  <?php if ($msg): ?><p class="flash"><?= e($msg) ?></p><?php endif; ?>
  <p><?= $subs ?> subscribers. Use <code>{name}</code> for the reader's name. An unsubscribe link is added automatically.</p>
  <form method="post" class="email-login">
    <?= csrf_field() ?>
    <label>Subject <input name="subject" value="<?= e($subject) ?>" required></label>
    <label>Text <textarea name="body" rows="18" style="font:15px/1.5 var(--sans);padding:10px;border:1.5px solid var(--ink)"><?= e($body) ?></textarea></label>
    <p><button class="btn btn-ghost" name="action" value="test">Send test to me</button></p>
    <label class="check"><input type="checkbox" name="confirm" value="yes"> Yes, send this to all <?= $subs ?> subscribers (in batches of about 40 per hour)</label>
    <p><button class="btn" name="action" value="send">Send newsletter</button></p>
  </form>
  <?php if ($queue): ?><p><b>Queue:</b> <?= (int)($queue[0] ?? 0) ?> waiting · <?= (int)($queue[1] ?? 0) ?> sent · <?= (int)($queue[2] ?? 0) ?> failed</p>
  <?php if (($queue[0] ?? 0) > 0): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="subject" value="x"><input type="hidden" name="body" value="x"><button class="btn btn-ghost" name="action" value="batch">Send next batch now</button></form><?php endif; endif; ?>
  <?php if ($past): ?><h2>Sent</h2><ul><?php foreach ($past as $p) echo '<li>' . e($p['sent_at']) . ' UTC – ' . e($p['subject']) . ' (' . (int)$p['recipients'] . ')</li>'; ?></ul><?php endif; ?>
</section>
<?php
    page_end();
}

/* Admin-only mail delivery check: DNS auth records + one test send with the server's queue reply. */
function admin_maildiag(): void {
    if (!is_admin()) { not_found(); return; }
    header('Content-Type: text/plain; charset=utf-8');
    foreach (['6clues.com', '_dmarc.6clues.com', 'default._domainkey.6clues.com', 'simplycom._domainkey.6clues.com', 'simply._domainkey.6clues.com', 'mail._domainkey.6clues.com'] as $n) {
        $r = @dns_get_record($n, DNS_TXT) ?: [];
        echo $n, ': ', $r ? implode(' | ', array_map(fn($x) => $x['txt'] ?? '', $r)) : '(none)', "\n";
    }
    $mx = @dns_get_record('6clues.com', DNS_MX) ?: [];
    echo 'MX: ', implode(', ', array_map(fn($x) => $x['target'], $mx)), "\n";
    if (($_GET['nl'] ?? '') !== '') {
        // Newsletter variants: a = exact newsletter path, b = same body without list headers, c = short body with list headers
        [$subj, $body] = default_newsletter();
        $last = db()->query('SELECT subject, body FROM newsletters ORDER BY id DESC LIMIT 1')->fetch();
        $u = current_user(); $v = (string)$_GET['nl']; if ($t = filter_var((string)($_GET['to'] ?? ''), FILTER_VALIDATE_EMAIL)) $u['email'] = $t;
        $from = [(string)cfg('contact_email'), (string)cfg('site_name')];
        $b = (string)($_POST['body'] ?? '') ?: $body;
        if ($v === 'a') $ok = send_newsletter_mail($u, 'Variant A ' . gmdate('H:i'), $b);
        elseif ($v === 'b') $ok = smtp_send($u['email'], 'Variant B ' . gmdate('H:i'), str_replace('{name}', 'Dennis', $b), $from);
        else $ok = send_newsletter_mail($u, 'Variant C ' . gmdate('H:i'), "Short test with list headers.\r\n");
        echo 'variant ', $v, ': ', $ok ? 'OK ' . ($GLOBALS['smtp_last'] ?? '') : 'FAIL ' . ($GLOBALS['smtp_error'] ?? ''), ' bodylen ', strlen($b), "\n";
    }
    if (($_GET['me'] ?? '') === '1') { $u = current_user(); echo 'me: newsletter=', (int)($u['newsletter'] ?? -1), ' id=', (int)$u['id'], "\n";
        echo 'subscribers: ', db()->query('SELECT COUNT(*) FROM users WHERE newsletter = 1')->fetchColumn(), ', of which gmail: ', db()->query("SELECT COUNT(*) FROM users WHERE newsletter = 1 AND email LIKE '%@gmail.com'")->fetchColumn(), "\n"; }
    if (($_GET['q'] ?? '') === '1') { $me = (int)current_user()['id'];
        foreach (db()->query('SELECT q.id, q.status, q.tries, q.info, q.sent_at, u.email FROM nl_queue q JOIN users u ON u.id = q.user_id WHERE q.user_id = ' . $me . ' ORDER BY q.id DESC LIMIT 5')->fetchAll() as $r) echo 'ME ', $r['id'], ' ', $r['email'], ' st=', $r['status'], ' ', $r['sent_at'], ' | ', $r['info'], "\n";
        foreach (db()->query('SELECT q.id, q.newsletter_id, q.user_id, q.status, q.tries, q.info, q.sent_at, u.email FROM nl_queue q JOIN users u ON u.id = q.user_id WHERE q.status <> 0 OR q.user_id = ' . $me . ' ORDER BY q.id DESC LIMIT 40')->fetchAll() as $r) {
            $e = (int)$r['user_id'] === $me ? $r['email'] : preg_replace('/^(.).*@/', '$1***@', (string)$r['email']);
            echo $r['id'], ' nl', $r['newsletter_id'], ' u', $r['user_id'], ' ', $e, ' st=', $r['status'], ' tries=', $r['tries'], ' ', $r['sent_at'], ' | ', $r['info'], "\n"; } }
    if (($_GET['send'] ?? '') === '1') {
        $u = current_user(); $to = filter_var((string)($_GET['to'] ?? ''), FILTER_VALIDATE_EMAIL) ?: $u['email']; $u['email'] = $to;
        $ok = smtp_send($u['email'], 'Six Clues delivery test ' . gmdate('H:i'), "Hi,\r\n\r\nThis is a delivery test from 6clues.com – free detective mysteries.\r\n\r\nThe Six Clues team\r\nhttps://6clues.com\r\n", [($_GET['from'] ?? '') === 'mail' ? 'mail@6clues.com' : (string)cfg('contact_email'), (string)cfg('site_name')]);
        echo 'from ', ($_GET['from'] ?? '') === 'mail' ? 'mail@' : 'contact', ' send to ', $u['email'], ': ', $ok ? 'OK ' . ($GLOBALS['smtp_last'] ?? '') : 'FAIL ' . ($GLOBALS['smtp_error'] ?? ''), "\n";
    }
    exit;
}

/* Admin-only: read recent delivery reports (bounces) from the site's own mailbox over IMAP, to see why mail is not delivered. */
function admin_bounces(): void {
    if (!is_admin()) { not_found(); return; }
    header('Content-Type: text/plain; charset=utf-8');
    $c = smtp_conf(); if (!$c) { echo "no mail config\n"; exit; }
    $host = $c['imap_host'] ?? 'imap.simply.com';
    $fp = @stream_socket_client("ssl://$host:993", $no, $err, 20);
    if (!$fp) { echo "imap connect failed: $err\n"; exit; }
    stream_set_timeout($fp, 20);
    $n = 0;
    $cmd = function (string $c) use ($fp, &$n): string { $tag = 'A' . (++$n); fwrite($fp, "$tag $c\r\n"); $out = '';
        while (($l = fgets($fp)) !== false) { $out .= $l; if (str_starts_with($l, "$tag ")) break; } return $out; };
    fgets($fp);
    $q = fn($s) => '"' . addcslashes($s, "\"\\") . '"';
    $r = $cmd('LOGIN ' . $q($c['user']) . ' ' . $q($c['pass']));
    if (!preg_match('/^A1 OK/m', $r)) { echo "imap login failed\n"; exit; }
    $cmd('SELECT INBOX');
    $since = gmdate('d-M-Y', time() - 86400 * (int)($_GET['days'] ?? 3));
    $r = $cmd('SEARCH SINCE ' . $since . (($_GET['all'] ?? '') === '1' ? '' : ' OR OR FROM "MAILER-DAEMON" FROM "postmaster" SUBJECT "Undeliver"'));
    if (($_GET['all'] ?? '') === '1') { preg_match('/^\* SEARCH([\d ]*)/m', $r, $mm); $all = array_slice(array_filter(explode(' ', trim($mm[1] ?? ''))), -25);
        foreach (array_reverse($all) as $id) { $h = $cmd("FETCH $id (BODY.PEEK[HEADER.FIELDS (DATE SUBJECT FROM)])"); echo "#$id ", trim(preg_replace('/\s+/', ' ', preg_replace('/^\*.*\r?\n|^A\d+ OK.*$/m', '', $h))), "\n"; }
        $st = $cmd('STATUS INBOX (MESSAGES UNSEEN)'); echo "\n", trim($st), "\n"; $cmd('LOGOUT'); fclose($fp); exit; }
    preg_match('/^\* SEARCH([\d ]*)/m', $r, $m);
    $ids = array_slice(array_filter(explode(' ', trim($m[1] ?? ''))), -8);
    echo count($ids), " delivery reports since $since\n\n";
    foreach (array_reverse($ids) as $id) {
        $h = $cmd("FETCH $id (BODY.PEEK[HEADER.FIELDS (DATE SUBJECT FROM)])");
        $b = $cmd("FETCH $id (BODY.PEEK[TEXT]<0.2500>)");
        echo "==== #$id\n", trim(preg_replace('/^\*.*\r?\n|^A\d+ OK.*$/m', '', $h)), "\n";
        $b = preg_replace('/^\*.*\r?\n|^A\d+ OK.*$/m', '', $b);
        foreach (preg_split('/\r?\n/', $b) as $l) if (preg_match('/(status|diagnostic|action|final-recipient|remote-mta|said|reject|blocked|spf|dkim|dmarc|550|554|553|421|451)/i', $l)) echo '  ', trim($l), "\n";
        echo "\n";
    }
    $cmd('LOGOUT'); fclose($fp);
    exit;
}

function unsubscribe(): void {
    $uid = (int)($_GET['u'] ?? 0);
    $ok = $uid > 0 && hash_equals(unsub_token($uid), (string)($_GET['t'] ?? ''));
    if ($ok) db()->prepare('UPDATE users SET newsletter = 0 WHERE id = ?')->execute([$uid]);
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { http_response_code($ok ? 200 : 400); exit; }
    page_start(['title' => 'Unsubscribed', 'noindex' => true, 'path' => '/unsubscribe']);
    echo '<section class="wrap narrow"><h1>' . ($ok ? 'You are unsubscribed' : 'Link not valid') . '</h1><p class="lead">'
       . ($ok ? 'You won\'t get any more emails about new mysteries. You can sign up again any time when you submit an answer.' : 'This unsubscribe link is not valid. Email us and we will remove you by hand.')
       . '</p><p><a class="btn" href="/">Back to the mysteries</a></p></section>';
    page_end();
}

/**
 * Pulls the latest version of the site from GitHub when VERSION has changed.
 * Called hourly by Simply.com's cron service. Safe to call publicly: it can only
 * install what is already on the public main branch, and runs at most every 2 minutes.
 */
function cron_deploy(): void {
    header('Content-Type: text/plain; charset=utf-8');
    @set_time_limit(300);
    if ((int)db()->query('SELECT COUNT(*) FROM nl_queue WHERE status = 0')->fetchColumn() > 0) echo 'newsletter queue: ', nl_process(40), "\n";
    $t0 = time();
    $repo = (string)cfg('deploy_repo', 'Chaospilot1980/6clues-site');
    $data = dirname(__DIR__) . '/data';
    if (!is_dir($data)) @mkdir($data, 0700, true);
    $lock = $data . '/deploy.lock';
    if (is_file($lock) && time() - filemtime($lock) < 120) { echo "busy\n"; return; }
    $get = function (string $u, array $headers = [], int $timeout = 30) {
        $ch = curl_init($u);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => $timeout, CURLOPT_USERAGENT => 'sixclues-deploy', CURLOPT_HTTPHEADER => $headers]);
        $b = curl_exec($ch); $c = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        return $c === 200 ? $b : null;
    };
    // Current commit on main (API is not CDN-cached, so a fresh push is seen at once).
    $sha = trim((string)$get("https://api.github.com/repos/$repo/commits/main", ['Accept: application/vnd.github.sha']));
    if (!preg_match('/^[0-9a-f]{40}$/', $sha)) { echo "could not read remote commit\n"; return; }
    $shaFile = $data . '/deployed_sha';
    if ($sha === trim((string)@file_get_contents($shaFile)) && empty($_GET['force'])) { echo "up to date (" . substr($sha, 0, 7) . ")\n"; return; }
    $tree = json_decode((string)$get("https://api.github.com/repos/$repo/git/trees/$sha?recursive=1"), true);
    if (empty($tree['tree']) || !empty($tree['truncated'])) { echo "could not read tree\n"; return; }
    touch($lock);
    // Compare every file with its git blob hash; download only what differs.
    $cacheFile = $data . '/deploy_blobs.json';
    $cache = json_decode((string)@file_get_contents($cacheFile), true) ?: [];
    $blobsha = function (string $path) use (&$cache): ?string {
        if (!is_file($path)) return null;
        $st = stat($path); $key = $st['size'] . ':' . $st['mtime'];
        if (($cache[$path][0] ?? '') === $key) return $cache[$path][1];
        $h = sha1('blob ' . $st['size'] . "\0" . file_get_contents($path));
        $cache[$path] = [$key, $h];
        return $h;
    };
    $n = 0; $fail = 0; $left = 0; $indexSha = null;
    foreach ($tree['tree'] as $it) {
        if (($it['type'] ?? '') !== 'blob') continue;
        $rel = (string)$it['path'];
        if (str_contains($rel, '..') || str_starts_with($rel, '.github/') || str_starts_with($rel, 'sites/')) continue;
        if ($rel === 'index.php') { $indexSha = $it['sha']; continue; }
        $dest = __DIR__ . '/' . $rel;
        if ($blobsha($dest) === $it['sha']) continue;
        if (time() - $t0 > 200) { $left++; continue; }
        $body = $get("https://raw.githubusercontent.com/$repo/$sha/" . implode('/', array_map('rawurlencode', explode('/', $rel))));
        if ($body === null) { $fail++; continue; }
        if (!is_dir(dirname($dest))) @mkdir(dirname($dest), 0755, true);
        if (file_put_contents($dest . '.tmp', $body) !== false && rename($dest . '.tmp', $dest)) { $n++; unset($cache[$dest]); } else $fail++;
        touch($lock);
    }
    if (!$fail && !$left && $indexSha && $blobsha(__DIR__ . '/index.php') !== $indexSha) {
        $body = $get("https://raw.githubusercontent.com/$repo/$sha/index.php");
        if ($body !== null && file_put_contents(__DIR__ . '/index.php.new', $body) !== false && rename(__DIR__ . '/index.php.new', __DIR__ . '/index.php')) { $n++; unset($cache[__DIR__ . '/index.php']); } else $fail++;
    }
    file_put_contents($cacheFile, json_encode($cache));
    if (!$fail && !$left) file_put_contents($shaFile, $sha);
    @unlink($lock);
    if (function_exists('opcache_reset')) @opcache_reset();
    echo ($fail || $left ? "partial deploy" : "deployed") . " " . substr($sha, 0, 7) . " ($n files updated" . ($fail ? ", $fail failed" : '') . ($left ? ", $left left – run again" : '') . ")\n";
}

function review_form(int $uid, string $slug): void {
    $st = db()->prepare('SELECT * FROM reviews WHERE user_id = ? AND slug = ?');
    $st->execute([$uid, $slug]);
    $r = $st->fetch();
    if ($r) { echo '<p class="flash">Thanks for rating this case ' . str_repeat('★', (int)$r['stars']) . '</p>'; return; }
    ?>
<form method="post" action="/review/<?= e($slug) ?>" class="review-form">
  <?= csrf_field() ?>
  <h2>How did you like this case?</h2>
  <div class="star-pick" role="radiogroup" aria-label="Stars">
    <?php for ($s = 5; $s >= 1; $s--): ?><input type="radio" id="s<?= $s ?>" name="stars" value="<?= $s ?>" required><label for="s<?= $s ?>" title="<?= $s ?> stars">★</label><?php endfor; ?>
  </div>
  <label>A few words for other players (optional, no spoilers!)<textarea name="body" maxlength="300" rows="3"></textarea></label>
  <label class="check"><input type="checkbox" name="show_name" value="1" checked> Show my first name with the review</label>
  <button class="btn">Send rating</button>
</form>
<?php
}

function review(string $slug): void {
    $m = need_mystery($slug);
    $u = current_user();
    if (!$u || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') redirect('/answer/' . $slug);
    csrf_check();
    $stars = max(1, min(5, (int)($_POST['stars'] ?? 0)));
    $body = trim(mb_substr((string)($_POST['body'] ?? ''), 0, 300));
    $auto = ($body === '' || !preg_match('#https?://|www\.|\.com|@#i', $body)) ? 1 : 0;
    $st = db()->prepare('SELECT 1 FROM reviews WHERE user_id = ? AND slug = ?');
    $st->execute([$u['id'], $slug]);
    if (!$st->fetchColumn()) {
        db()->prepare('INSERT INTO reviews (user_id, slug, stars, body, show_name, approved, created_at) VALUES (?,?,?,?,?,?,?)')
            ->execute([$u['id'], $slug, $stars, $body, !empty($_POST['show_name']) ? 1 : 0, $body === '' ? 1 : 0, now()]);
    }
    $_SESSION['ga_event'] = 'review_submitted';
    flash('Thanks for your rating!' . ($body !== '' ? ' Your words will appear once we have checked them for spoilers.' : ''));
    redirect('/answer/' . $slug);
}

function admin_reviews(): void {
    if (!is_admin()) { not_found(); return; }
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        csrf_check();
        [$uid, $slug] = explode('|', (string)($_POST['key'] ?? '|'), 2);
        if (($_POST['do'] ?? '') === 'approve') db()->prepare('UPDATE reviews SET approved = 1 WHERE user_id = ? AND slug = ?')->execute([(int)$uid, $slug]);
        if (($_POST['do'] ?? '') === 'reject') db()->prepare("UPDATE reviews SET approved = 0, body = '' WHERE user_id = ? AND slug = ?")->execute([(int)$uid, $slug]);
        redirect('/admin/reviews');
    }
    $rows = db()->query("SELECT r.*, u.name, u.email FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.body <> '' ORDER BY r.approved ASC, r.created_at DESC LIMIT 200")->fetchAll();
    $avg = db()->query('SELECT slug, AVG(stars) a, COUNT(*) n FROM reviews GROUP BY slug ORDER BY a DESC')->fetchAll();
    page_start(['title' => 'Reviews', 'noindex' => true, 'path' => '/admin/reviews']);
    echo '<section class="wrap case"><nav class="crumbs"><a href="/admin">Admin</a> › Reviews</nav><h1>Reviews</h1><div class="table-wrap"><table><thead><tr><th>Mystery</th><th class="num">Stars</th><th>Text</th><th>By</th><th></th></tr></thead><tbody>';
    foreach ($rows as $r) {
        echo '<tr><td>' . e($r['slug']) . '</td><td class="num">' . (int)$r['stars'] . '</td><td>' . e($r['body']) . '</td><td>' . e($r['name']) . '</td><td>';
        if (!(int)$r['approved']) echo '<form method="post" style="display:inline">' . csrf_field() . '<input type="hidden" name="key" value="' . e($r['user_id'] . '|' . $r['slug']) . '"><button class="btn btn-small" name="do" value="approve">Approve</button> <button class="btn btn-small btn-ghost" name="do" value="reject">Reject</button></form>';
        else echo 'Live';
        echo '</td></tr>';
    }
    echo '</tbody></table></div><h2>Average rating</h2><ul>';
    foreach ($avg as $a) echo '<li>' . e($a['slug']) . ': ' . number_format((float)$a['a'], 1) . ' ★ (' . (int)$a['n'] . ')</li>';
    echo '</ul></section>';
    page_end();
}

function filter_bar(bool $signedIn): void {
    $crimes = [];
    foreach (mysteries() as $m) { $c = mb_strtolower($m['crime']); $crimes[$c] = ($crimes[$c] ?? 0) + 1; }
    ksort($crimes);
    ?>
<form class="filters" data-filters onsubmit="return false" aria-label="<?= e(t('Filter mysteries')) ?>">
  <label class="search"><span><?= e(t('Search')) ?></span><input type="search" name="q" placeholder="<?= e(t('Title, place, crime…')) ?>" autocomplete="off"></label>
  <fieldset><legend><?= e(t('Difficulty')) ?></legend>
    <label><input type="radio" name="level" value="" checked> <?= e(t('All')) ?></label>
    <?php foreach ([1, 2, 3] as $l): ?><label><input type="radio" name="level" value="<?= $l ?>"> <?= $l ?> · <?= e(level_name($l)) ?></label><?php endforeach; ?>
  </fieldset>
  <fieldset><legend><?= e(t('Crime')) ?></legend>
    <label><input type="radio" name="crime" value="" checked> <?= e(t('All')) ?></label>
    <?php foreach ($crimes as $c => $n): ?><label><input type="radio" name="crime" value="<?= e($c) ?>"> <?= e(mb_convert_case($c, MB_CASE_TITLE)) ?> <small><?= $n ?></small></label><?php endforeach; ?>
  </fieldset>
  <?php $nt = count(array_filter(mysteries(), fn($m) => !empty($m['true_story']))); if ($nt): ?>
  <fieldset><legend><?= e(t('Type')) ?></legend>
    <label><input type="checkbox" name="true" value="1"> <?= e(t('Based on a true story')) ?> <small><?= $nt ?></small></label>
  </fieldset>
  <?php endif; ?>
  <div class="filter-row">
    <label class="sort"><?= e(t('Sort by')) ?>
      <select name="sort">
        <option value=""><?= e(t('Recommended')) ?></option>
        <option value="new"><?= e(t('Newest')) ?></option>
        <option value="popular"><?= e(t('Most played')) ?></option>
        <option value="easy"><?= e(t('Highest solve rate')) ?></option>
        <option value="hard"><?= e(t('Lowest solve rate')) ?></option>
        <option value="stars"><?= e(t('Best rated')) ?></option>
      </select>
    </label>

  </div>
</form>
<?php
}

function rank_list(string $title, array $rows, callable $val): void { ?>
  <div class="rank-box"><h3><?= e($title) ?></h3><ol>
  <?php foreach ($rows as $m): ?><li><a href="/mysteries/<?= e($m['slug']) ?>"><?= e($m['title']) ?></a> <span><?= e($val($m)) ?></span></li><?php endforeach; ?>
  </ol></div>
<?php }

function rankings(): void {
    $st = mystery_stats();
    $ms = array_values(array_filter(mysteries(), fn($m) => ($st[$m['slug']]['players'] ?? 0) >= STATS_MIN_PLAYERS));
    $by = function (string $k, int $dir) use ($ms, $st): array {
        usort($ms, fn($x, $y) => $dir * (($st[$x['slug']][$k] ?? 0) <=> ($st[$y['slug']][$k] ?? 0)));
        return array_slice($ms, 0, 5);
    };
    $u = current_user();
    $in = false;
    if ($u) { $q = db()->prepare('SELECT alias FROM leaderboard WHERE user_id = ?'); $q->execute([$u['id']]); $in = $q->fetchColumn(); }
    $tab = (string)($_GET['tab'] ?? 'week');
    if (!in_array($tab, ['week', 'friends', 'all'], true)) $tab = 'week';
    if ($tab === 'friends') $rows = $u ? board(null, array_merge([(int)$u['id']], friend_ids((int)$u['id'])), false) : [];
    else $rows = board($tab === 'week' ? week_start_utc() : null);
    page_start(['title' => 'Rankings – top detectives and hardest cases', 'path' => '/rankings',
        'description' => 'Who are the best detectives on Six Clues this week? See the weekly leaderboard, challenge your friends and find the hardest murder mysteries to crack.']);
    ?>
<section class="wrap case">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Mysteries</a> › Rankings</nav>
  <h1>Rankings</h1>
  <p>Every case you play on screen scores points: 100 if you crack it with 1 clue, then 85, 70, 55, 40 – and 25 with all six. A wrong first accusation scores 0.</p>
  <nav class="tabs" aria-label="Leaderboards">
    <a href="/rankings?tab=week" <?= $tab === 'week' ? 'aria-current="page"' : '' ?>>This week</a>
    <a href="/rankings?tab=friends" <?= $tab === 'friends' ? 'aria-current="page"' : '' ?>>Friends</a>
    <a href="/rankings?tab=all" <?= $tab === 'all' ? 'aria-current="page"' : '' ?>>All time</a>
  </nav>
  <?php if ($tab === 'friends' && !$u): ?>
    <p>Sign in to see how you rank against your friends. Everyone you challenge – or who challenges you – becomes a friend here.</p>
    <p><a class="btn" href="/login?next=/rankings?tab=friends">Sign in</a></p>
  <?php elseif ($tab === 'friends' && count($rows) < 2): ?>
    <p>No friends here yet. Solve a case and press <b>Challenge a friend</b> – everyone who plays your challenge shows up on this list.</p>
    <?php $d = daily_mystery(); if ($d): ?><p><a class="btn" href="/mysteries/<?= e($d['slug']) ?>/play">Play today's case</a></p><?php endif; ?>
  <?php elseif (!$rows): ?>
    <p><?= $tab === 'week' ? 'The week has just started – no detectives on the board yet. Be the first!' : 'No detectives on the board yet – be the first.' ?></p>
  <?php else: ?>
  <div class="table-wrap"><table><thead><tr><th class="num">#</th><th>Detective</th><th class="num">Cases cracked</th><th class="num">Avg. clues</th><th class="num">Points</th></tr></thead><tbody>
  <?php foreach ($rows as $n => $r): $me = $u && (int)$r['user_id'] === (int)$u['id']; ?>
    <tr<?= $me ? ' class="me"' : '' ?>><td class="num"><?= $n + 1 ?></td><td><?= e($tab === 'friends' ? ($me ? 'You' : (first_name((string)$r['name']) ?: 'A detective')) : (string)$r['alias']) ?></td><td class="num"><?= (int)$r['solved'] ?></td><td class="num"><?= $r['avg_clues'] !== null ? number_format((float)$r['avg_clues'], 1) : '–' ?></td><td class="num"><b><?= (int)$r['pts'] ?></b></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
  <?php endif; ?>
  <?php if ($tab !== 'friends'): ?>
    <?php if ($u): ?>
      <form method="post" action="/me/leaderboard" class="inline-form"><?= csrf_field() ?>
        <?php if ($in): ?><p>You're on the public boards as <b><?= e($in) ?></b>.</p><button class="btn btn-ghost" name="do" value="leave">Leave the boards</button>
        <?php else: ?><p class="small">The weekly and all-time boards only show detectives who choose to join.</p><label>Your detective name <input name="alias" maxlength="30" required value="<?= e(first_name($u['name'] ?: '')) ?>"></label> <button class="btn" name="do" value="join">Join the boards</button><?php endif; ?>
      </form>
    <?php else: ?><p><a class="btn" href="/login?next=/rankings">Sign in to join the boards</a></p><?php endif; ?>
  <?php endif; ?>
  <h2>The cases</h2>
  <?php if (count($ms) < 3): ?>
    <p>Not enough detectives have played yet to rank the cases. Each case needs at least <?= STATS_MIN_PLAYERS ?> players.</p>
  <?php else: ?>
  <div class="rank-grid">
    <?php rank_list('Hardest to crack', $by('rate', 1), fn($m) => $st[$m['slug']]['rate'] . '% solved'); ?>
    <?php rank_list('Easiest', $by('rate', -1), fn($m) => $st[$m['slug']]['rate'] . '% solved'); ?>
    <?php rank_list('Most played', $by('players', -1), fn($m) => $st[$m['slug']]['players'] . ' players'); ?>
  </div>
  <?php endif; ?>
</section>
<?php
    page_end();
}

function leaderboard_optin(): void {
    $u = current_user();
    if (!$u || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') redirect('/rankings');
    csrf_check();
    if (($_POST['do'] ?? '') === 'leave') {
        db()->prepare('DELETE FROM leaderboard WHERE user_id = ?')->execute([$u['id']]);
        flash('You have left the board.');
    } else {
        $alias = mb_substr(trim((string)preg_replace('/[^\p{L}\p{N} ._\-]/u', '', (string)($_POST['alias'] ?? ''))), 0, 30);
        if ($alias === '') { flash('Please choose a detective name.'); redirect('/rankings'); }
        db()->prepare('DELETE FROM leaderboard WHERE user_id = ?')->execute([$u['id']]);
        db()->prepare('INSERT INTO leaderboard (user_id, alias, created_at) VALUES (?,?,?)')->execute([$u['id'], $alias, now()]);
        $_SESSION['ga_event'] = 'leaderboard_join';
        flash('Welcome to the board, detective ' . $alias . '!');
    }
    redirect('/rankings');
}

function event_endpoint(): void {
    $t = (string)($_POST['t'] ?? '');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && in_array($t, ['challenge_shared', 'print_opened', 'escape_post_failed'], true)) log_event($t, substr((string)($_POST['r'] ?? ''), 0, 100));
    http_response_code(204);
}

/** Image queue for the ChatGPT driver tab (prompts only, nothing secret). */
function img_queue(): void {
    header('Content-Type: application/json'); header('Access-Control-Allow-Origin: https://chatgpt.com');
    if (isset($_GET['driver'])) { header('Content-Type: text/plain'); echo file_get_contents(__DIR__ . '/tools/img_driver.js'); return; }
    $f = __DIR__ . '/tools/img_queue.json'; echo is_file($f) ? file_get_contents($f) : '[]';
}

function admin_popular(): void {
    if (!is_admin()) { not_found(); return; }
    $st = mystery_stats(); $rows = []; $by = ['crime' => [], 'level' => []];
    foreach (mysteries() as $m) {
        $p = $st[$m['slug']]['players'] ?? 0;
        $rows[] = ['slug' => $m['slug'], 'crime' => $m['crime'], 'level' => $m['level'], 'public' => $m['public'] ?? '', 'players' => $p, 'solved' => $st[$m['slug']]['solved'] ?? 0, 'stars' => $st[$m['slug']]['stars'] ?? null];
        foreach (['crime', 'level'] as $k) { $v = (string)$m[$k]; $by[$k][$v]['cases'] = ($by[$k][$v]['cases'] ?? 0) + 1; $by[$k][$v]['players'] = ($by[$k][$v]['players'] ?? 0) + $p; }
    }
    usort($rows, fn($a, $b) => $b['players'] <=> $a['players']);
    header('Content-Type: application/json'); echo json_encode(['by' => $by, 'cases' => $rows]);
}

function admin_growth(): void {
    if (!is_admin()) { not_found(); return; }
    $g = growth_stats();
    $tile = function (string $label, $value, string $sub, ?string $goal = null) {
        echo '<div class="kpi"><span class="kpi-label">' . e($label) . '</span><b>' . ($value === null ? '–' : e((string)$value)) . '</b><span class="kpi-sub">' . e($sub) . '</span>'
            . ($goal ? '<span class="kpi-goal">Goal ' . e($goal) . '</span>' : '') . '</div>';
    };
    page_start(['title' => 'Growth', 'noindex' => true, 'path' => '/admin/growth']);
    $max = max(1, max(array_column($g['days'], 'players')));
    ?>
<section class="wrap case">
  <nav class="crumbs"><a href="/admin">Admin</a> › Growth</nav>
  <h1>Growth dashboard</h1>
  <p class="small muted">Last 7 days unless stated. Players = everyone who played a mystery, escape room or game night (guests counted once per browser). Days are UTC.</p>
  <div class="kpis">
    <?php $tile('Daily players', $g['players_today'], 'today · ' . $g['players_7'] . ' in 7 days'); ?>
    <?php $tile('Completion rate', $g['completion'] === null ? null : $g['completion'] . '%', $g['done'] . ' of ' . $g['started'] . ' started mysteries', '70%'); ?>
    <?php $tile('D7 retention', $g['d7'] === null ? null : $g['d7'] . '%', 'back after 7 days (mysteries or escape rooms) · cohort ' . $g['cohort'], '20%'); ?>
    <?php $tile('Challenge rate', $g['challenge_rate'] === null ? null : $g['challenge_rate'] . '%', $g['shared'] . ' shares of ' . $g['challenges'] . ' links shown (a link is made automatically on every result screen)', '15%'); ?>
    <?php $tile('Invite conversion', $g['invite_conv'] === null ? null : $g['invite_conv'] . '%', $g['via'] . ' games from ' . $g['opens'] . ' link visits', '50%'); ?>
    <?php $tile('Viral coefficient', $g['viral'], $g['new_viral'] . ' of ' . $g['new'] . ' new players came via a friend'); ?>
    <?php $tile('Escape-room sharing', $g['esc_shared'], 'results shared · ' . $g['esc_opens'] . ' friends opened the link · ' . $g['esc_via'] . ' of them started the room'); ?>
    <?php $tile('Sign-ups', $g['signups_7'], 'new accounts in 7 days'); ?>
    <?php $tile('Locked answers', $g['gate_locks'], 'guests stopped at the sign-in wall (all time)'); ?>
  </div>
  <h2>Daily players – last 14 days</h2>
  <div class="bars" role="img" aria-label="Daily players for the last 14 days">
    <?php foreach ($g['days'] as $d): ?><div class="bar"><span style="height:<?= round($d['players'] / $max * 100) ?>%"><i><?= $d['players'] ?></i></span><small><?= e(substr($d['day'], 0, 6)) ?></small></div><?php endforeach; ?>
  </div>
  <div class="table-wrap"><table><thead><tr><th>Day</th><th class="num">Players</th><th class="num">Mysteries started</th><th class="num">Mysteries solved</th><th class="num">Escape rooms started</th><th class="num">Escapes finished</th><th class="num">Challenges</th><th class="num">Sign-ups</th></tr></thead><tbody>
  <?php foreach (array_reverse($g['days']) as $d): ?><tr><td><?= e($d['day']) ?></td><td class="num"><?= $d['players'] ?></td><td class="num"><?= $d['plays'] ?></td><td class="num"><?= $d['done'] ?></td><td class="num"><?= $d['esc'] ?></td><td class="num"><?= $d['esc_done'] ?></td><td class="num"><?= $d['challenges'] ?></td><td class="num"><?= $d['signups'] ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <p class="small muted">Goals are first test targets, not forecasts. If completion is low, improve the cases before buying traffic.</p>
  <h2>How hard are the mysteries? (on-screen plays, all time)</h2>
  <?php
    $lvl = []; foreach (mysteries_en() as $m) $lvl[$m['slug']] = (int)($m['level'] ?? 1);
    $agg = [];
    foreach (db()->query("SELECT slug, clues, correct, ms FROM plays WHERE mode = 'screen' AND answered_at IS NOT NULL")->fetchAll() as $r) {
        $L = $lvl[$r['slug']] ?? 0; $a = &$agg[$L]; $a['n'] = ($a['n'] ?? 0) + 1; $a['ok'] = ($a['ok'] ?? 0) + (int)$r['correct'];
        $a['cl'] = ($a['cl'] ?? 0) + (int)$r['clues']; if ((int)$r['clues'] <= 2) $a['early'] = ($a['early'] ?? 0) + 1;
        if ((int)$r['correct'] && (int)$r['clues'] <= 2) $a['earlyok'] = ($a['earlyok'] ?? 0) + 1;
        if ($r['ms']) { $a['ms'][] = (int)$r['ms']; } unset($a);
    }
    ksort($agg);
  ?>
  <p class="small muted">The first accusation counts. "Early" = answered after 1–2 of the 6 clues. If most players are right early, the level is too easy for adults.</p>
  <div class="table-wrap"><table><thead><tr><th>Level</th><th class="num">Answers</th><th class="num">Right first time</th><th class="num">Avg. clues used</th><th class="num">Right after 1–2 clues</th><th class="num">Median time</th></tr></thead><tbody>
  <?php foreach ($agg as $L => $a): $ms = $a['ms'] ?? []; sort($ms); $med = $ms ? $ms[intdiv(count($ms), 2)] : 0; ?><tr><td><?= $L ?: '?' ?></td><td class="num"><?= $a['n'] ?></td><td class="num"><?= round(100 * $a['ok'] / $a['n']) ?> %</td><td class="num"><?= number_format($a['cl'] / $a['n'], 1) ?></td><td class="num"><?= ($a['early'] ?? 0) ? round(100 * ($a['earlyok'] ?? 0) / $a['early']) . ' % of ' . $a['early'] : '–' ?></td><td class="num"><?= $med ? round($med / 60000, 1) . ' min' : '–' ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <h2>Schools &amp; teachers</h2>
  <?php
    $pdo = db();
    $cls = $pdo->query("SELECT c.code, c.name, c.age, c.created_at, u.email, u.name AS uname, u.newsletter,
        (SELECT COUNT(*) FROM class_pupils p WHERE p.class_code = c.code) pupils,
        (SELECT COUNT(*) FROM class_rounds r WHERE r.class_code = c.code) rounds,
        (SELECT MAX(started_at) FROM class_rounds r WHERE r.class_code = c.code) last_round
        FROM classes c LEFT JOIN users u ON u.id = c.user_id ORDER BY c.created_at DESC LIMIT 40")->fetchAll();
    $free = '/(gmail|googlemail|hotmail|yahoo|outlook|icloud|live|msn|aol|pm\.me|proton|gmx|mail\.ru|yandex)\./i';
    $sch = '/(\.edu|k12|isd|school|schools|sch\.|\.sch|ies[a-z]|academy|college|lycee|gymnas|skole|colegio|scuola|\.ac\.)/i';
    $teach = array_values(array_filter($pdo->query("SELECT u.id, u.email, u.name, u.newsletter, u.created_at, u.source FROM users u ORDER BY u.created_at DESC LIMIT 2000")->fetchAll(),
        fn($u) => !preg_match($free, $u['email']) && preg_match($sch, substr(strrchr($u['email'], '@') ?: '', 1))));
  ?>
  <p class="small muted">Classes made with the classroom tool (a teacher may be anonymous), and sign-ups whose email domain looks like a school. Newsletter = they ticked yes.</p>
  <div class="table-wrap"><table><thead><tr><th>Class created</th><th>Class</th><th>Age</th><th class="num">Pupils</th><th class="num">Rounds</th><th>Last round</th><th>Teacher</th><th>Newsletter</th></tr></thead><tbody>
  <?php foreach ($cls as $c): ?><tr><td><?= e(substr($c['created_at'], 0, 16)) ?></td><td><?= e($c['name']) ?></td><td><?= e((string)$c['age']) ?></td><td class="num"><?= (int)$c['pupils'] ?></td><td class="num"><?= (int)$c['rounds'] ?></td><td><?= e(substr((string)$c['last_round'], 0, 16)) ?></td><td><?= e($c['email'] ? $c['uname'] . ' <' . $c['email'] . '>' : 'anonymous') ?></td><td><?= $c['email'] ? ($c['newsletter'] ? 'yes' : 'no') : '' ?></td></tr><?php endforeach; ?>
  <?php if (!$cls): ?><tr><td colspan="8" class="muted">No classes yet.</td></tr><?php endif; ?>
  </tbody></table></div>
  <div class="table-wrap"><table><thead><tr><th>Signed up</th><th>Name</th><th>Email</th><th>Newsletter</th><th>Came from</th></tr></thead><tbody>
  <?php foreach ($teach as $t): ?><tr><td><?= e(substr($t['created_at'], 0, 16)) ?></td><td><?= e($t['name']) ?></td><td><?= e($t['email']) ?></td><td><?= $t['newsletter'] ? 'yes' : 'no' ?></td><td><?= e($t['source']) ?></td></tr><?php endforeach; ?>
  <?php if (!$teach): ?><tr><td colspan="5" class="muted">None found.</td></tr><?php endif; ?>
  </tbody></table></div>
  <?php $ce = $pdo->query("SELECT slug, COUNT(*) n, MIN(started_at) t0, MAX(started_at) t1 FROM escape_runs WHERE started_at >= '" . gmdate('Y-m-d H:i:s', time() - 7 * 86400) . "' GROUP BY slug, substr(started_at, 1, 13) HAVING COUNT(*) >= 6 ORDER BY t0 DESC LIMIT 20")->fetchAll(); ?>
  <h3>Escape-room bursts (6+ starts of the same room within one hour – usually a class)</h3>
  <div class="table-wrap"><table><thead><tr><th>Room</th><th class="num">Starts</th><th>From (UTC)</th><th>To</th></tr></thead><tbody>
  <?php foreach ($ce as $c): ?><tr><td><?= e($c['slug']) ?></td><td class="num"><?= (int)$c['n'] ?></td><td><?= e(substr($c['t0'], 0, 16)) ?></td><td><?= e(substr($c['t1'], 11, 5)) ?></td></tr><?php endforeach; ?>
  <?php if (!$ce): ?><tr><td colspan="4" class="muted">None in the last 7 days.</td></tr><?php endif; ?>
  </tbody></table></div>
</section>
<?php
    page_end();
}

// ===================== GAME NIGHT =====================

/** The game night to suggest after this one: not yet played by this user, same season first, one level up after a good score. */
function gn_next(array $c, ?array $u): ?array {
    $season = fn($x) => (bool)preg_match('/christmas|new year|winter|snow|countdown|santa|advent/i', ($x['title'] ?? '') . ' ' . ($x['tagline'] ?? ''));
    $best = null; $bs = -99;
    foreach (gn_slugs() as $sl) {
        if ($sl === $c['slug'] || ($u && gn_session((int)$u['id'], $sl))) continue;
        $x = gn_case($sl); if (!$x) continue;
        $sc = 6 - 2 * abs((int)$x['level'] - min(3, (int)$c['level'] + 1)) + ($season($c) && $season($x) ? 4 : 0) + (int)$x['no'] / 100;
        if ($sc > $bs) { $bs = $sc; $best = $x; }
    }
    return $best;
}
function gn_card(array $c, ?array $u): string {
    $s = $u ? gn_session((int)$u['id'], $c['slug']) : null;
    $mine = $s && $s['score'] !== null ? '<span class="badge badge-done">Your table: ' . (int)$s['score'] . '/20</span>' : ($s ? '<span class="badge">In progress</span>' : '');
    return '<article class="card gn-card gn-level-' . (int)$c['level'] . '"><a class="gn-card-cover" href="/game-night/' . e($c['slug']) . '" tabindex="-1" aria-hidden="true">' . gn_art($c) . '</a>'
        . '<div class="card-top"><span class="badge">Case No. ' . e($c['no']) . '</span><span class="badge gn-lvl">Level ' . (int)$c['level'] . ' · ' . gn_level_name((int)$c['level']) . '</span><span class="badge badge-crime">' . e($c['genre']) . '</span>' . $mine . '</div>'
        . '<h3><a href="/game-night/' . e($c['slug']) . '">' . e($c['title']) . '</a></h3>'
        . '<p>' . e($c['teaser']) . '</p>'
        . '<p class="card-stats">' . $c['minutes'][0] . '–' . $c['minutes'][1] . ' min · ' . $c['players'][0] . '–' . $c['players'][1] . ' players · ' . count($c['docs']) . ' documents</p></article>';
}

function gn_index(): void {
    $u = current_user();
    $cases = array_map('gn_case', gn_slugs());
    usort($cases, fn($a, $b) => [$a['level'], $a['no']] <=> [$b['level'], $b['no']]);
    $lvl = (int)($_GET['level'] ?? 0);
    $shown = $lvl ? array_values(array_filter($cases, fn($c) => (int)$c['level'] === $lvl)) : $cases;
    $feat = gn_case('the-last-invitation') ?: $cases[0];
    page_start(['title' => 'Free Printable Murder Mystery Games for Game Night', 'path' => '/game-night',
        'description' => 'Free printable murder mystery games for game night: print a cold case file, open the sealed envelopes and solve it together. Easy to hard cases for 2–6 players, adults and families.']);
    ?>
<section class="gn-hero">
  <div class="wrap hero-grid">
    <div>
      <p class="kicker">Game Night · one evening, one table, one case</p>
      <h1>Free printable murder mystery games for game night</h1>
      <p class="lead"><b><?= count(gn_slugs()) ?> free printable murder mystery games</b> for 2–6 players, 90–150 minutes each – no sign-up and no download needed to start. Each Game Night case is a complete cold case file – police reports, interviews, logs and lab results – plus sealed envelopes you open as the evidence builds up. Print it at home, pour the drinks and solve the murder mystery as a team. Perfect for a <a href="/how-to-host-a-murder-mystery-party">murder mystery party</a>, date night or family game night – or try our <a href="/christmas-murder-mystery">Christmas murder mysteries</a>.</p>
      <ul class="gn-facts"><li>⏱ 90–150 minutes</li><li>👥 2–6 detectives</li><li>🖨 Print at home</li><li>✉️ Sealed envelopes</li></ul>
      <p class="cta-row"><a class="btn btn-big" href="#cases">Choose a case</a></p>
    </div>
    <div class="gn-stack" aria-hidden="true">
      <?php foreach (array_slice($cases, 0, 3) as $i => $c) echo '<div class="gn-stack-' . $i . '">' . gn_art($c) . '</div>'; ?>
    </div>
  </div>
</section>
<section class="wrap cf-promo" id="premium">
  <a class="cf-promo-card" href="/case-files/lot-47">
    <img src="/assets/img/casefiles/lot-47/cover.jpg" alt="Lot 47 – premium murder mystery case file" loading="lazy" width="480" height="300">
    <div><p class="kicker">New · Premium Case File · Difficulty: HIGH</p>
    <h2>Lot 47 – our hardest murder mystery yet</h2>
    <p>A gala night, a locked auction-house vault and five suspects with a motive. A printable police dossier plus an online evidence room with CCTV footage, phone data and a red-string investigation board. 1–6 players, 3–4 hours.</p>
    <span class="btn">Open the case file</span></div>
  </a>
</section>
<section class="wrap" id="cases">
  <h2>Choose your level</h2>
  <div class="gn-levels" role="tablist">
    <a href="/game-night#cases" class="<?= $lvl ? '' : 'on' ?>"><b>All cases</b><span><?= count($cases) ?> cases</span></a>
    <?php foreach ([1 => 'First game night? Clear trails and one big twist.', 2 => 'Tricky timelines and a few red herrings.', 3 => 'Layered lies. For tables that love a fight.'] as $l => $txt):
      $n = count(array_filter($cases, fn($c) => (int)$c['level'] === $l)); ?>
      <a href="/game-night?level=<?= $l ?>#cases" class="lv<?= $l ?> <?= $lvl === $l ? 'on' : '' ?>"><b>Level <?= $l ?> · <?= gn_level_name($l) ?></b><span><?= e($txt) ?></span><small><?= $n ?> case<?= $n === 1 ? '' : 's' ?></small></a>
    <?php endforeach; ?>
  </div>
  <div class="grid gn-grid">
    <?php foreach ($shown as $c) echo gn_card($c, $u); ?>
    <article class="card gn-card gn-soon"><div class="card-top"><span class="badge">Coming soon</span></div><h3>More cases on the way</h3><p>Five new Game Night cases are being prepared right now. Sign in and tick the email box, and we'll tell you when they're ready.</p></article>
  </div>
</section>
<section class="wrap narrow">
  <h2>How Game Night works</h2>
  <ol class="step-list">
    <li><b>Pick a case and print it</b> – about 20–35 A4 pages. Sort them into a START folder and envelopes B and C. The first pages tell you how.</li>
    <li><b>Investigate at the table.</b> Share out the documents, compare times and statements, and argue it out. The paper is the game – one phone on the table is all you need.</li>
    <li><b>Open the envelopes</b> when you've cracked each checkpoint. The site checks your answer and gives hints if you're stuck (each costs a point).</li>
    <li><b>Make your accusation together</b> and score up to 20 points. Then reveal the full solution and see where your table lands in the hall of fame.</li>
  </ol>
  <p class="small muted">All names, companies and events in Game Night cases are fictional.</p>
</section>
<?php
?>
<?= faq_block([
  ['Are the printable murder mystery games free?', 'Yes. Every Game Night case file is free to print and play – no sign-up needed to read the case, and the online answer check is free too.'],
  ['How many players do I need?', 'Most cases work for 2–6 players. Work as one team, or split the documents between you and argue it out.'],
  ['How long does a Game Night case take?', 'Plan 60–150 minutes depending on the level. Level 1 is a relaxed first game night; level 3 cases are layered cold case files for experienced detectives.'],
  ['How do the sealed envelopes work?', 'You start with the first folder. When your table can answer a checkpoint question, you open the next envelope with new evidence – just like a real investigation.'],
  ['Can we play a murder mystery party with these?', 'Yes – print the case file, set the table, and let your guests be the detectives. It\'s a murder mystery party where everyone investigates instead of acting.'],
]) ?>
<?php
    page_end();
}

function gn_landing(string $slug): void {
    $c = gn_case($slug);
    if (!$c) { not_found(); return; }
    $u = current_user();
    $s = $u ? gn_session((int)$u['id'], $slug) : null;
    $hall = gn_hall($slug);
    $env = count($c['packets']) - 1;
    page_start(['title' => $c['title'] . ' – Game Night mystery', 'path' => '/game-night/' . $slug,
        'description' => $c['tagline'] . ' A free printable mystery game for ' . $c['players'][0] . '–' . $c['players'][1] . ' players, ' . $c['minutes'][0] . '–' . $c['minutes'][1] . ' minutes.']);
    ?>
<section class="gn-hero">
  <div class="wrap hero-grid">
    <div>
      <nav class="crumbs crumbs-light"><a href="/game-night">Game Night</a> › Case No. <?= e($c['no']) ?></nav>
      <p class="kicker">Level <?= (int)$c['level'] ?> · <?= gn_level_name((int)$c['level']) ?> · <?= e($c['genre']) ?></p>
      <h1><?= e($c['title']) ?></h1>
      <p class="gn-tagline"><?= e($c['tagline']) ?></p>
      <ul class="gn-facts"><li>⏱ <?= $c['minutes'][0] ?>–<?= $c['minutes'][1] ?> min</li><li>👥 <?= $c['players'][0] ?>–<?= $c['players'][1] ?> detectives</li><li>📄 <?= count($c['docs']) ?> documents</li><li>✉️ <?= $env ?> envelopes</li></ul>
      <p class="cta-row">
        <?php if (!$u): ?><a class="btn btn-big" href="/login?next=/game-night/<?= e($slug) ?>">Sign in to play – it's free</a>
        <?php else: ?><a class="btn btn-big" href="/game-night/<?= e($slug) ?>/print" data-ga-click="gn_print">1. Print the case file</a> <a class="btn btn-ghost-light btn-big" href="/game-night/<?= e($slug) ?>/play"><?= $s ? '2. Continue your game' : '2. Start the investigation' ?></a><?php endif; ?>
      </p>
    </div>
    <div class="gn-cover"><?= gn_art($c) ?></div>
  </div>
</section>
<section class="wrap narrow case">
  <h2>The case</h2>
  <?php foreach ($c['intro'] as $p) echo '<p>' . $p . '</p>'; ?>
  <h2>Your mission</h2>
  <ul><?php foreach ($c['mission'] as $m) echo '<li>' . e($m) . '</li>'; ?></ul>
  <h2>The people in the case</h2>
  <ul class="gn-people"><?php foreach ($c['suspects'] as $p) echo '<li>' . gn_portrait($slug, $p) . '<div><b>' . e($p['name']) . '</b><span>' . e($p['role']) . '</span></div></li>'; ?></ul>
  <?php foreach (CASEFILES as $cfs => $_cf) { $cfd = cf_visible_case($cfs) ? cf_data($cfs) : null; if ($cfd && ($cfd['premium_of'] ?? '') === $slug): ?>
  <p class="flash">🔒 <b>Want it much harder?</b> <a href="/case-files/<?= e($cfs) ?>"><?= e($cfd['title']) ?></a> is the Case File version of this story: a printed dossier, a digital evidence room and interrogations – <?= e($cfd['level']) ?>.</p>
  <?php endif; } ?>
  <h2>How Game Night works</h2>
  <ol class="step-list">
    <li><b>Print the case file</b> (<?= count($c['docs']) ?> documents) and sort it into the START folder and <?= $env ?> sealed envelopes. The first page tells you how.</li>
    <li><b>Investigate at the table.</b> Share out the documents, compare times and statements, and argue it out. Your phone just stays on the table.</li>
    <li><b>Open the envelopes</b> when you've cracked each checkpoint. The site checks your answer and gives hints if you get stuck (each costs a point).</li>
    <li><b>Make your accusation together</b>: the culprit, three key questions and at least four pieces of evidence. You score up to 20 points – then reveal the full solution.</li>
  </ol>
  <h2>Hall of fame</h2>
  <?php if ($hall): ?>
  <div class="table-wrap"><table><thead><tr><th class="num">#</th><th>Table</th><th class="num">Score</th><th class="num">Time</th></tr></thead><tbody>
  <?php foreach ($hall as $n => $h): ?><tr><td class="num"><?= $n + 1 ?></td><td><?= e(gn_table_name($h)) ?></td><td class="num"><b><?= (int)$h['score'] ?></b>/20</td><td class="num"><?= ($m = gn_minutes($h)) !== null ? $m . ' min' : '–' ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <?php else: ?><p>No table has cracked this case yet. Will yours be the first?</p><?php endif; ?>
  <p class="small muted">All names, companies and events in this game are fictional.</p>
</section>
<?= classroom_box('/game-night/' . $slug, $c['title'], 'case file') ?>
<?= pin_box('gn-' . $slug, '/game-night/' . $slug, 'Free printable murder mystery game: ' . $c['title'] . ' – a complete case file for game night.') ?>
<?php
    page_end();
}

function gn_print(string $slug): void {
    $c = gn_case($slug);
    if (!$c) { not_found(); return; }
    if (!current_user()) redirect('/login?next=/game-night/' . $slug . '/print');
    $play = url('/game-night/' . $slug . '/play');
    $sheet = function (string $packet, string $id, string $title, string $inner, string $meta = '', string $kind = 'report') use ($c) {
        echo '<div class="sheet gn-sheet gn-' . e($kind) . '"><div class="gn-doc"><header class="gn-doc-head"><span class="gn-id">' . e($id) . '</span><span class="gn-packet">' . e($packet) . '</span><span class="gn-caseno">CASE ' . e($c['caseref']) . '</span></header>'
            . '<h2>' . e($title) . '</h2>' . ($meta ? '<p class="gn-meta">' . e($meta) . '</p>' : '') . '<div class="gn-body">' . $inner . '</div>'
            . '<footer class="gn-doc-foot">SIX CLUES · ' . e(strtoupper($c['title'])) . ' · FICTIONAL CASE PROP</footer></div></div>';
    };
    $keys = array_keys($c['packets']);
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['title']) ?> – Game Night case file</title><meta name="robots" content="noindex">
<link rel="stylesheet" href="/assets/css/print.css?v=2"><link rel="stylesheet" href="/assets/css/gamenight.css?v=3">
</head><body>
<div class="toolbar"><p><b><?= e($c['title']) ?></b> – case file, <?= count($c['docs']) + 3 + count($keys) ?> A4 pages. Print on A4, margins <i>None</i>, scale 100%. The solution is <b>not</b> in this file.</p><button onclick="window.print()">Print case file</button></div>

<div class="sheet gn-sheet gn-coverpage"><div class="gn-doc">
  <p class="gn-kicker">SIX CLUES · GAME NIGHT · CASE No. <?= e($c['no']) ?> · LEVEL <?= (int)$c['level'] ?></p>
  <h1><?= e($c['title']) ?></h1>
  <p class="gn-tag"><?= e($c['tagline']) ?></p>
  <div class="gn-cover-wrap"><?= gn_art($c) ?></div>
  <p class="gn-facts-print"><?= $c['players'][0] ?>–<?= $c['players'][1] ?> detectives · <?= $c['minutes'][0] ?>–<?= $c['minutes'][1] ?> minutes · print and play</p>
  <?php foreach ($c['intro'] as $p) echo '<p>' . $p . '</p>'; ?>
  <h3>Your mission</h3><ul><?php foreach ($c['mission'] as $m) echo '<li>' . e($m) . '</li>'; ?></ul>
</div></div>

<div class="sheet gn-sheet"><div class="gn-doc">
  <h2>Before you start</h2>
  <ol class="gn-prep">
    <li>Put documents <b><?= e(gn_doc_range($c['packets']['START']['docs'])) ?></b> in a folder marked <b>START</b>.</li>
    <?php foreach (array_slice($keys, 1) as $k): ?><li>Put <b><?= e(gn_doc_range($c['packets'][$k]['docs'])) ?></b> in a closed envelope marked <b><?= e($k) ?></b>. The label is on the page before the set.</li><?php endforeach; ?>
    <li>Put the investigation sheet (last page) on the table.</li>
    <li>Read the cover page aloud, share out the START documents and investigate. Take notes, compare statements and argue freely.</li>
    <?php foreach (array_slice($keys, 1) as $k): ?><li>Open envelope <b><?= e($k) ?></b> when <?= e($c['packets'][$k]['when']) ?> – or after 25 minutes.</li><?php endforeach; ?>
    <li>Agree on one accusation together. Then enter it online for your score and the solution.</li>
  </ol>
  <h3>Questions to guide you</h3><ol><?php foreach ($c['questions'] as $q) echo '<li>' . e($q) . '</li>'; ?></ol>
  <div class="gn-online"><div class="qr" data-url="<?= e($play) ?>"></div><p><b>Online helper</b><br>Checkpoints, hints and your score:<br><?= e(preg_replace('#^https?://#', '', $play)) ?></p></div>
</div></div>

<?php if ($c['cast'] ?? true): ?>
<div class="sheet gn-sheet"><div class="gn-doc">
  <header class="gn-doc-head"><span class="gn-id">CAST</span><span class="gn-packet">START</span><span class="gn-caseno">CASE <?= e($c['caseref']) ?></span></header>
  <h2>The people in the case</h2>
  <div class="gn-body"><div class="gn-castgrid"><?php foreach ($c['suspects'] as $p) echo '<div>' . gn_portrait($slug, $p) . '<b>' . e($p['name']) . '</b><span>' . e($p['role']) . '</span></div>'; ?></div>
  <p class="note">Everyone may know something. A suspicious act is not necessarily the crime you are looking for.</p></div>
  <footer class="gn-doc-foot">SIX CLUES · <?= e(strtoupper($c['title'])) ?> · FICTIONAL CASE PROP</footer>
</div></div>
<?php endif; ?>

<?php foreach ($c['packets'] as $pk => $p):
  if ($pk !== 'START'): ?>
<div class="sheet gn-sheet gn-envelope"><div class="gn-doc"><p class="gn-kicker">CUT OUT AND STICK ON THE ENVELOPE</p>
  <div class="gn-env-label"><b>ENVELOPE <?= e($pk) ?></b><span><?= e($c['title']) ?> · documents <?= e(gn_doc_range($p['docs'])) ?></span>
  <em>Do not open until <?= e($p['when']) ?> – or 25 minutes have passed.</em></div>
</div></div>
  <?php endif;
  foreach ($p['docs'] as $id) { $d = $c['docs'][$id]; $sheet($p['label'], $id, $d['title'], gn_doc_body($d), $d['meta'] ?? '', $d['kind']); }
endforeach; ?>

<div class="sheet gn-sheet gn-worksheet"><div class="gn-doc">
  <header class="gn-doc-head"><span class="gn-id">FINAL</span><span class="gn-packet">Investigation sheet</span></header>
  <h2>Our conclusion</h2>
  <?php foreach ($c['worksheet'] as $q): ?>
    <p class="gn-q"><?= e($q) ?></p><div class="gn-line"></div><div class="gn-line"></div>
  <?php endforeach; ?>
  <p class="gn-q">Which documents prove your case?</p><p class="gn-boxes">____ &nbsp; ____ &nbsp; ____ &nbsp; ____ &nbsp; ____</p>
  <p class="gn-stop">STOP. Enter your accusation online for your score and the solution:<br><?= e(preg_replace('#^https?://#', '', $play)) ?></p>
</div></div>
<script src="/assets/js/qrcode.js"></script><script src="/assets/js/app.js?v=6"></script>
</body></html>
<?php
}

function gn_play(string $slug): void {
    $c = gn_case($slug);
    if (!$c) { not_found(); return; }
    $u = current_user();
    if (!$u) redirect('/login?next=/game-night/' . $slug . '/play');
    $uid = (int)$u['id'];
    $s = gn_session($uid, $slug);
    $pdo = db();
    $items = gn_items($c);
    $keys = array_keys($c['packets']);   // START, B, C
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        csrf_check();
        $do = (string)($_POST['do'] ?? '');
        $advance = function () use ($pdo, $s) {
            $pdo->prepare('UPDATE gn_sessions SET phase = ? WHERE id = ?')->execute([$s['phase'] === 'A' ? 'B' : 'final', $s['id']]);
            $_SESSION['ga_event'] = 'gn_checkpoint_advanced';
        };
        if ($do === 'start' || ($do === 'restart' && $s)) {
            if ($s) $pdo->prepare('UPDATE gn_sessions SET active = 0 WHERE id = ?')->execute([$s['id']]);
            $name = mb_substr(trim((string)preg_replace('/[^\p{L}\p{N} \'&._\-]/u', '', (string)($_POST['group_name'] ?? ''))), 0, 40);
            $pdo->prepare('INSERT INTO gn_sessions (user_id, slug, group_name, phase, hints, started_at) VALUES (?,?,?,?,?,?)')->execute([$uid, $slug, $name, 'A', '{}', now()]);
            $_SESSION['ga_event'] = 'gn_session_started';
        } elseif ($s && $do === 'hint' && isset($c['checkpoints'][$s['phase']])) {
            $cp = $s['phase']; $h = $s['hints'];
            $h[$cp] = min(count($c['checkpoints'][$cp]['hints']), (int)($h[$cp] ?? 0) + 1);
            $pdo->prepare('UPDATE gn_sessions SET hints = ? WHERE id = ?')->execute([json_encode($h), $s['id']]);
            $_SESSION['ga_event'] = 'gn_hint_revealed';
        } elseif ($s && $do === 'gate' && in_array($s['phase'], ['A', 'B'], true) && isset($c['checkpoints'][$s['phase']]['gate'])) {
            $g = $c['checkpoints'][$s['phase']]['gate'];
            if ((string)($_POST['answer'] ?? '') === (string)$g['answer']) { $advance(); flash('Correct! ' . $g['ok']); }
            else { flash('Not quite. Look at the documents again – or take a hint.'); $_SESSION['ga_event'] = 'gn_checkpoint_wrong'; }
        } elseif ($s && $do === 'advance' && in_array($s['phase'], ['A', 'B'], true)) {
            $advance();
        } elseif ($s && $do === 'accuse' && $s['phase'] === 'final') {
            $ids = array_column($c['suspects'], 'id');
            $ev = array_values(array_unique(array_filter((array)($_POST['evidence'] ?? []), fn($x) => isset($c['docs'][$x]))));
            $sub = ['culprit' => (string)($_POST['culprit'] ?? ''), 'evidence' => $ev];
            $ok = in_array($sub['culprit'], $ids, true) && count($ev) >= 4;
            foreach ($items as $k => $_) { $sub[$k] = (string)($_POST[$k] ?? ''); $ok = $ok && isset($c['choices'][$k][$sub[$k]]); }
            if (!$ok) {
                flash('Fill in every part of the accusation and tick at least four documents.');
                redirect('/game-night/' . $slug . '/play#accuse');
            }
            $r = gn_score($c, $sub, gn_hints_used($s));
            if ($s['score'] === null) {   // the first accusation is the one that counts
                $pdo->prepare('UPDATE gn_sessions SET phase = ?, submission = ?, score = ?, breakdown = ?, culprit_ok = ?, finished_at = ?, tries = tries + 1 WHERE id = ?')
                    ->execute(['done', json_encode($sub), $r['score'], json_encode($r['breakdown']), $r['culprit_ok'] ? 1 : 0, now(), $s['id']]);
            } else {
                $pdo->prepare('UPDATE gn_sessions SET phase = ?, culprit_ok = ?, tries = tries + 1 WHERE id = ?')->execute(['done', $r['culprit_ok'] ? 1 : 0, $s['id']]);
            }
            $_SESSION['ga_event'] = 'gn_final_submitted';
        } elseif ($s && $do === 'retry' && $s['phase'] === 'done') {
            $pdo->prepare('UPDATE gn_sessions SET phase = ? WHERE id = ?')->execute(['final', $s['id']]);
        } elseif ($s && $do === 'reveal' && !empty($_POST['confirm'])) {
            $pdo->prepare('UPDATE gn_sessions SET revealed = 1, phase = ?, finished_at = COALESCE(finished_at, ?) WHERE id = ?')->execute(['done', now(), $s['id']]);
            $_SESSION['ga_event'] = 'gn_solution_revealed';
        }
        redirect('/game-night/' . $slug . '/play');
    }
    page_start(['title' => $c['title'] . ' – Game Night', 'noindex' => true, 'path' => '/game-night/' . $slug . '/play']);
    $steps = ['A' => $c['packets'][$keys[0]]['label'], 'B' => $c['packets'][$keys[1]]['label'], 'final' => $c['packets'][$keys[2]]['label'], 'done' => 'Verdict'];
    $order = array_keys($steps);
    $nextPk = ['A' => $keys[1], 'B' => $keys[2]];
    ?>
<section class="wrap case gn-play">
  <nav class="crumbs"><a href="/game-night">Game Night</a> › <a href="/game-night/<?= e($slug) ?>"><?= e($c['title']) ?></a> › Investigation</nav>
  <?php if (!$s): ?>
    <div class="gn-panel">
      <h1>Ready, detectives?</h1>
      <p class="lead">Have you printed the case file and sorted it into the START folder and envelopes <?= e(implode(' and ', array_slice($keys, 1))) ?>? Then gather round.</p>
      <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="do" value="start">
        <label>Name your table (optional – shown in the hall of fame)<input name="group_name" maxlength="40" placeholder="e.g. The Saturday Sleuths"></label>
        <button class="btn btn-big">Start the investigation</button></form>
      <p class="small"><a href="/game-night/<?= e($slug) ?>/print">Haven't printed it yet? Get the case file.</a></p>
    </div>
  <?php else:
    $idx = array_search($s['phase'], $order, true); ?>
    <ol class="gn-rail" aria-label="Progress">
      <?php foreach ($steps as $k => $label): $i = array_search($k, $order, true); ?>
        <li class="<?= $i < $idx ? 'done' : ($i === $idx ? 'now' : '') ?>"><span><?= $i + 1 ?></span><?= e($label) ?></li>
      <?php endforeach; ?>
    </ol>
    <p class="gn-table">🕵️ <?= e(gn_table_name($s + ['name' => $u['name']])) ?> · hints used: <?= gn_hints_used($s) ?></p>

    <?php if (in_array($s['phase'], ['A', 'B'], true)): $cp = $c['checkpoints'][$s['phase']]; $used = (int)($s['hints'][$s['phase']] ?? 0); $pk = $nextPk[$s['phase']]; ?>
      <?php if ($s['phase'] === 'B'): ?><div class="gn-open">✉️ <b>Envelope <?= e($keys[1]) ?> is open</b> – documents <?= e(gn_doc_range($c['packets'][$keys[1]]['docs'])) ?> join the investigation.</div><?php endif; ?>
      <div class="gn-panel">
        <p class="kicker">Checkpoint <?= $s['phase'] === 'A' ? 1 : 2 ?> · <?= e($cp['title']) ?></p>
        <h1 class="gn-prompt"><?= e($cp['prompt']) ?></h1>
        <?php if (isset($cp['gate'])): ?>
          <form method="post" class="gn-gate"><?= csrf_field() ?><input type="hidden" name="do" value="gate">
            <p><b><?= e($cp['gate']['q']) ?></b></p>
            <div class="gn-choices"><?php foreach ($cp['gate']['choices'] as $i => $t): ?><label><input type="radio" name="answer" value="<?= $i ?>" required> <?= e($t) ?></label><?php endforeach; ?></div>
            <button class="btn">✉️ Check our answer and open envelope <?= e($pk) ?></button>
          </form>
        <?php else: ?>
          <p>Talk it through at the table. When you can answer, open the next envelope.</p>
        <?php endif; ?>
        <?php for ($i = 0; $i < $used; $i++): ?><div class="gn-hint"><b>Hint <?= $i + 1 ?>:</b> <?= e($cp['hints'][$i]) ?></div><?php endfor; ?>
        <div class="gn-actions">
          <?php if ($used < count($cp['hints'])): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="hint"><button class="btn btn-ghost">Show hint <?= $used + 1 ?> <small>(−1 point)</small></button></form><?php endif; ?>
          <?php if (!isset($cp['gate'])): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="advance"><button class="btn">✉️ <?= e($cp['button']) ?></button></form><?php endif; ?>
        </div>
        <?php if (isset($cp['gate'])): ?><form method="post" class="gn-skip"><?= csrf_field() ?><input type="hidden" name="do" value="advance"><button class="linkbtn">Stuck for 25 minutes? Open envelope <?= e($pk) ?> anyway</button></form>
        <?php else: ?><p class="small muted"><?= e($cp['fallback']) ?></p><?php endif; ?>
      </div>

    <?php elseif ($s['phase'] === 'final'): $cp = $c['checkpoints']['final']; $used = (int)($s['hints']['final'] ?? 0); ?>
      <div class="gn-open">✉️ <b>Open envelope <?= e($keys[2]) ?></b> – documents <?= e(gn_doc_range($c['packets'][$keys[2]]['docs'])) ?>. You now have everything.</div>
      <div class="gn-panel">
        <p class="kicker">Final · <?= e($cp['title']) ?></p>
        <h1 class="gn-prompt"><?= e($cp['prompt']) ?></h1>
        <?php for ($i = 0; $i < $used; $i++): ?><div class="gn-hint"><b>Hint <?= $i + 1 ?>:</b> <?= e($cp['hints'][$i]) ?></div><?php endfor; ?>
        <?php if ($used < count($cp['hints'])): ?><form method="post" class="gn-actions"><?= csrf_field() ?><input type="hidden" name="do" value="hint"><button class="btn btn-ghost">Show hint <?= $used + 1 ?> <small>(−1 point)</small></button></form><?php endif; ?>
        <?php if ($s['score'] !== null): ?><p class="flash">Your score is locked from your first accusation (<?= (int)$s['score'] ?>/20). This attempt is just for the satisfaction of getting it right.</p><?php endif; ?>
      </div>
      <form id="accuse" method="post" class="gn-accuse"><?= csrf_field() ?><input type="hidden" name="do" value="accuse">
        <fieldset><legend><span>1</span> <?= e($c['accuse']['culprit_q']) ?> <small>6 points</small></legend><div class="suspect-pick">
          <?php foreach ($c['suspects'] as $p): ?><label><input type="radio" name="culprit" value="<?= e($p['id']) ?>" required> <?= gn_portrait($slug, $p) ?> <b><?= e($p['name']) ?></b> <span><?= e($p['role']) ?></span></label><?php endforeach; ?></div></fieldset>
        <?php $n = 1; foreach ($items as $k => [, $q, $pts]): $n++; ?>
          <fieldset><legend><span><?= $n ?></span> <?= e($q) ?> <small><?= $pts ?> points</small></legend><div class="gn-choices">
            <?php foreach ($c['choices'][$k] as $v => $t): ?><label><input type="radio" name="<?= e($k) ?>" value="<?= e($v) ?>" required> <?= e($t) ?></label><?php endforeach; ?></div></fieldset>
        <?php endforeach; $n++; ?>
        <fieldset><legend><span><?= $n ?></span> Which documents prove it? <small>Tick at least four · 3 points</small></legend><div class="gn-docs">
          <?php foreach ($c['docs'] as $id => $d): if (!empty($d['aid'])) continue; ?><label><input type="checkbox" name="evidence[]" value="<?= e($id) ?>"> <b><?= e($id) ?></b> <span><?= e($d['title']) ?></span></label><?php endforeach; ?></div></fieldset>
        <button class="btn btn-big">Make the accusation</button>
      </form>

    <?php else: /* done */ ?>
      <?php if (!$s['revealed']): ?>
        <div class="gn-panel gn-verdict <?= $s['culprit_ok'] ? 'ok' : 'no' ?>">
          <?php if ($s['score'] !== null): ?><div class="gn-score"><b><?= (int)$s['score'] ?></b><span>/ 20</span></div><?php endif; ?>
          <?php if ($s['culprit_ok']): ?>
            <h1>Case closed, detectives! 🎉</h1><p class="lead">You named the right culprit. Here's how your table scored:</p>
          <?php else: ?>
            <h1>The accusation doesn't hold up.</h1><p class="lead"><?= e($c['accuse']['wrong']) ?> Your score is locked in – but you can keep investigating, or reveal the solution.</p>
          <?php endif; ?>
          <?php if ($s['breakdown']): ?><table class="gn-break"><?php foreach ($s['breakdown'] as $row): ?><tr><td><?= e($row[0]) ?></td><td class="num"><?= $row[2] ? (int)$row[1] . ' / ' . (int)$row[2] : (int)$row[1] ?></td></tr><?php endforeach; ?></table><?php endif; ?>
          <div class="gn-actions">
            <?php if (!$s['culprit_ok']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="retry"><button class="btn">Keep investigating</button></form><?php endif; ?>
          </div>
          <form method="post" class="gn-reveal"><?= csrf_field() ?><input type="hidden" name="do" value="reveal">
            <label class="check"><input type="checkbox" name="confirm" value="1" required> Our table has finished investigating. Show the full solution.</label>
            <button class="btn btn-ghost">Reveal the solution</button></form>
        </div>
      <?php else: $sol = gn_solution($slug); ?>
        <div class="gn-panel gn-solution">
          <?php if ($s['score'] !== null): ?><div class="gn-score"><b><?= (int)$s['score'] ?></b><span>/ 20</span></div><?php endif; ?>
          <p class="kicker">The solution</p><h1><?= e($c['solution_title']) ?></h1>
          <?php foreach ($sol['summary'] as $p) echo '<p>' . $p . '</p>'; ?>
          <h2>The answers</h2>
          <ul class="gn-answers"><li><b><?= e($c['accuse']['culprit_q']) ?></b> <?= e(array_column($c['suspects'], 'name', 'id')[$sol['culprit']]) ?></li>
          <?php foreach ($items as $k => [, $q]) echo '<li><b>' . e($q) . '</b> ' . e($c['choices'][$k][$sol[$k]]) . '</li>'; ?>
          <li><b>Key documents:</b> <?= e(implode(', ', $sol['evidence'])) ?></li></ul>
          <h2>The chain of evidence</h2>
          <table class="gn-timeline"><?php foreach ($sol['timeline'] as [$t, $what, $src]): ?><tr><td class="mono"><?= e($t) ?></td><td><?= e($what) ?></td><td class="mono"><?= e($src) ?></td></tr><?php endforeach; ?></table>
          <h2>The conclusions</h2><ol><?php foreach ($sol['conclusions'] as [$t, $src]) echo '<li>' . e($t) . ' <span class="muted">(' . e($src) . ')</span></li>'; ?></ol>
          <h2>Why not the others?</h2><ul><?php foreach ($sol['others'] as $o) echo '<li>' . $o . '</li>'; ?></ul>
          <p class="note"><?= e($sol['fairness']) ?></p>
          <?php if ($s['breakdown']): ?><h2>Your table's score</h2><table class="gn-break"><?php foreach ($s['breakdown'] as $row): ?><tr><td><?= e($row[0]) ?></td><td class="num"><?= $row[2] ? (int)$row[1] . ' / ' . (int)$row[2] : (int)$row[1] ?></td></tr><?php endforeach; ?></table><?php endif; ?>
        </div>
      <?php endif; ?>
      <div class="share-box" data-share data-url="<?= e(url('/game-night/' . $slug)) ?>" data-text="<?= e($s['score'] !== null ? 'Our table scored ' . (int)$s['score'] . '/20 on the Game Night mystery "' . $c['title'] . '" 🕵️ Can your friends beat that?' : 'We just played the Game Night mystery "' . $c['title'] . '" 🕵️') ?>" data-mystery="gn-<?= e($slug) ?>">
        <h2>Challenge another table</h2><p>Send the case to friends and see who tops the hall of fame.</p>
        <button class="btn btn-big" data-share-native>Share the case</button>
        <div class="share-links"><a class="btn btn-ghost btn-small" target="_blank" rel="noopener" data-share-ch="whatsapp" href="https://wa.me/?text=<?= rawurlencode('Game Night mystery: ' . $c['title'] . ' ' . url('/game-night/' . $slug)) ?>">WhatsApp</a><button class="btn btn-ghost btn-small" data-copy>Copy link</button></div>
        <p class="small muted" data-copied hidden>Link copied!</p>
      </div>
      <?php if ($nx = gn_next($c, $u)): ?><div class="next-up"><h2>Your next case</h2><p><?= $s['score'] !== null && (int)$s['score'] >= 14 && (int)$nx['level'] > (int)$c['level'] ? 'Your table did well – ready for a harder one?' : 'Another evening, another case file.' ?></p><div class="grid gn-next"><?= gn_card($nx, $u) ?></div></div><?php endif; ?>
      <p><a href="/game-night">All Game Night cases →</a></p>
      <form method="post" class="gn-restart" onsubmit="return confirm('Start a new game with another table? Your result stays in the hall of fame.');"><?= csrf_field() ?><input type="hidden" name="do" value="restart"><button class="linkbtn">Start a new game for another table</button></form>
    <?php endif; ?>
  <?php endif; ?>
</section>
<?php
    page_end();
}

// ===================== ESCAPE ROOMS =====================

function escape_index(): void {
    if (($cu = current_user()) && guest_id()) merge_guest_escapes((int)$cu['id']);
    page_start(['title' => 'Free Online Escape Rooms – ' . count(escape_rooms()) . ' Escape Games to Play in Your Browser', 'path' => '/escape',
        'jsonld' => [['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Free online escape rooms',
            'itemListElement' => array_values(array_map(fn($s, $k) => ['@type' => 'ListItem', 'position' => $k + 1, 'url' => url('/escape/' . $s), 'name' => escape_rooms()[$s]['title']], array_keys(escape_rooms()), array_keys(array_keys(escape_rooms()))))]],
        'description' => 'Free online escape rooms: ' . count(escape_rooms()) . ' point-and-click escape games you play in your browser at home – no download, hints included, for kids, families and adults. Search the rooms, crack the locks and escape before time runs out.']);
    ?>
<section class="gn-hero esc-hero" style="background-image:linear-gradient(90deg,rgba(20,17,14,.92) 0%,rgba(20,17,14,.7) 50%,rgba(20,17,14,.2) 100%),url('<?= e(escape_cover('the-sealed-tomb') ?? '') ?>')">
  <div class="wrap">
    <p class="kicker">Sixty minutes. Can you get out?</p>
    <h1>Free online escape rooms</h1>
    <p class="lead"><b><?= count(escape_rooms()) ?> free online escape rooms</b> you play in your browser – nothing to download and no sign-up: press play and start. Each room takes 30–60 minutes, has built-in hints, works on a laptop, tablet or TV, and suits players from about 7 to adult – alone, as a family around one screen, or as a class on the board. Search the rooms, combine what you find, crack the locks and beat the clock; sign in only if you want your time on the leaderboard.</p>
  </div>
</section>
<section class="wrap">
  <p>Browse: <a href="/free-escape-rooms-for-kids">escape rooms for kids</a> · <a href="/christmas-escape-room">Christmas escape rooms</a> · <a href="/classroom-escape-room">for the classroom</a></p>
  <?php $doneE = escape_done_slugs(); $rooms = escape_rooms(); if ($doneE) { uksort($rooms, fn($a, $b) => isset($doneE[$a]) <=> isset($doneE[$b])); } ?>
  <?php if ($doneE): ?><p class="small">✓ <?= count($doneE) ?> room<?= count($doneE) === 1 ? '' : 's' ?> escaped – those are moved to the end of the list.</p><?php endif; ?>
  <div class="grid">
  <?php foreach ($rooms as $slug => $r): ?>
    <?php $cv = escape_cover($slug); ?><article class="card<?= $cv ? ' has-cover' : '' ?><?= isset($doneE[$slug]) ? ' is-done' : '' ?>"><?php if (isset($doneE[$slug])): ?><span class="done-tick" title="You escaped this room">✓ Escaped</span><?php endif; ?><?php if ($cv): ?><a class="card-cover" href="/escape/<?= e($slug) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e($cv) ?>" alt="" loading="lazy"></a><?php endif; ?><div class="card-top"><span class="badge">Level <?= (int)($r['level'] ?? 1) ?></span><span class="badge badge-crime">Escape room</span><span class="badge"><?= e($r['status']) ?></span></div>
      <h3><a href="/escape/<?= e($slug) ?>"><?= e($r['title']) ?></a></h3><p><?= e($r['teaser']) ?></p>
      <p class="card-stats"><?= $r['minutes'] ?> min · <?= e($r['players']) ?> players · <?= $r['rooms'] ?> rooms · <?= $r['puzzles'] ?> puzzles</p></article>
  <?php endforeach; ?>
  </div>
</section>
<?php
?>
<?= faq_block([
  ['Are these online escape rooms free?', 'Yes, every escape room on Six Clues is free to play in your browser. There is nothing to download and no sign-up: press play and start. Your progress is saved on your device; sign in (free) only if you want your time on the leaderboard.'],
  ['How long does an online escape room take?', 'Most rooms are designed for about 60 minutes. You can pause and come back later – your progress is saved to your free account.'],
  ['Can I play an escape room at home with friends?', 'Yes. Gather around one screen – a laptop, tablet or TV – and solve the puzzles together. They work on phones too.'],
  ['What if we get stuck?', 'Every room has hints. Use as many as you like – but the fewer you use, the better your time.'],
  ['Are there free escape rooms for kids?', 'Yes – the level 1 rooms are made for children from about 7 and for families. See <a href="/free-escape-rooms-for-kids">escape rooms for kids</a>.'],
  ['Are there Christmas escape rooms?', 'Yes – Santa’s locked workshop, a gingerbread house, a Christmas market heist and more. See <a href="/christmas-escape-room">free Christmas escape rooms</a>.'],
  ['Can two people play on two phones?', 'Yes. In our rooms for two, each player sees a different part of the room and you have to talk to get out. Try <a href="/escape/the-two-cabins">The Two Cabins</a>.'],
  ['Can I use an escape room in class?', 'Yes – put it on the whiteboard and let the class vote on every move. See <a href="/classroom">Six Clues for schools</a>.'],
]) ?>
<?php
    page_end();
}

function escape_landing(string $slug): void {
    $r = escape_room($slug);
    if (!$r) { not_found(); return; }
    $u = current_user();
    // Escapes this browser finished while (silently) signed out belong to the account that is signed in now.
    if ($u && guest_id()) merge_guest_escapes((int)$u['id']);
    $run = $u ? escape_run((int)$u['id'], $slug) : escape_run(0, $slug, guest_id());
    // Friends arriving from a shared escape-room result (bots and reloads not counted).
    if (($_GET['src'] ?? '') === 'share' && empty($_SESSION['esc_share'][$slug]) && !preg_match('/bot|crawl|spider|preview|facebookexternalhit|whatsapp|slack|telegram|discord|skype|linkedin|embedly|vkshare|pinterest|google-|headless/i', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''))) {
        $_SESSION['esc_share'][$slug] = 1;
        log_event('escape_share_opened', $slug);
    }
    $board = escape_board($slug);
    $chT = ($_GET['src'] ?? '') === 'share' ? (int)($_GET['t'] ?? 0) : 0;
    $chN = $chT ? clean_alias((string)($_GET['n'] ?? '')) : '';
    page_start(['title' => $r['title'] . ' – free online escape room (level ' . (int)($r['level'] ?? 1) . ')', 'path' => '/escape/' . $slug, 'description' => $r['teaser'] . ' A free ' . $r['minutes'] . '-minute online escape room for ' . $r['players'] . ' players – play in your browser.',
        'og_image' => is_file(__DIR__ . '/assets/img/escape/' . $slug . '/og.jpg') ? '/assets/img/escape/' . $slug . '/og.jpg' : escape_cover($slug),
        'jsonld' => [['@context' => 'https://schema.org', '@type' => 'Game', 'name' => $r['title'], 'description' => $r['teaser'], 'url' => url('/escape/' . $slug), 'genre' => 'Escape room', 'isAccessibleForFree' => true, 'inLanguage' => 'en', 'publisher' => ['@type' => 'Organization', 'name' => cfg('site_name')]]]]);
    ?>
<?php $cv = escape_cover($slug); ?>
<section class="gn-hero esc-hero"<?= $cv ? ' style="background-image:linear-gradient(90deg,rgba(20,17,14,.92) 0%,rgba(20,17,14,.75) 45%,rgba(20,17,14,.25) 100%),url(\'' . e($cv) . '\')"' : '' ?>>
  <div class="wrap">
    <nav class="crumbs crumbs-light"><a href="/escape">Escape rooms</a> › <?= e($r['title']) ?></nav>
    <h1><?= e($r['title']) ?></h1>
    <?php if ($chT > 0 && $chT < 36000000): ?><p class="esc-challenge">🔓 <b><?= e($chN !== '' ? $chN : 'Your friend') ?></b> escaped in <b><?= escape_clock($chT) ?></b>. Can you beat that?</p><?php endif; ?>
    <p class="gn-tagline"><?= e($r['tagline']) ?></p>
    <ul class="gn-facts"><li>⭐ Level <?= (int)($r['level'] ?? 1) ?></li><li>⏱ <?= $r['minutes'] ?> minutes</li><li>👥 <?= e($r['players']) ?> players</li><li>🚪 <?= $r['rooms'] ?> rooms</li><li>🔒 <?= $r['puzzles'] ?> puzzles</li></ul>
    <p class="cta-row">
      <?php if (!empty($r['partner'])): ?>
        <form method="post" action="/escape/<?= e($slug) ?>/partner" style="display:inline"><?= csrf_field() ?><button class="btn btn-big">👥 Play with a partner</button></form>
        <a class="btn btn-ghost-l" href="/escape/<?= e($slug) ?>/play">🕵️ Play solo</a>
        <br><small class="esc-note">Two phones, two rooms: you each see only your side and have to talk. No sign-up needed to play with a partner.</small>
      <?php else: ?><a class="btn btn-big" href="/escape/<?= e($slug) ?>/play"><?= $run && !$run['finished_at'] ? 'Continue your escape' : 'Play now – free' ?></a>
        <?php if (!$u): ?><br><small class="esc-note">No sign-up needed. Sign in afterwards if you want your time on the leaderboard.</small><?php endif; ?><?php endif; ?>
    </p>
  </div>
</section>
<section class="wrap narrow case">
  <h2>The story</h2>
  <p><?= e($r['teaser']) ?></p>
  <?php if ($cv): ?><img class="esc-shot" src="<?= e($cv) ?>" alt="<?= e($r['title']) ?> – the first room" loading="lazy"><?php endif; ?>
  <h2>How to play</h2>
  <ul>
    <li>Click things in the room to look closer. Pick up what you find – it goes into your inventory at the bottom.</li>
    <li>To use an item, tap it in the inventory and then tap where to use it. Tap one item and then another to combine them.</li>
    <li>Everything you read is saved in your notebook. Stuck? A hint costs 3 minutes, the answer 5.</li>
    <li>Need a break? Press pause – the screen goes dark and the clock stops.</li>
  </ul>
  <h2>Fastest escapes</h2>
  <?php if ($board): ?>
  <div class="table-wrap"><table><thead><tr><th class="num">#</th><th>Detective</th><th class="num">Time</th></tr></thead><tbody>
  <?php foreach ($board as $n => $b): ?><tr><td class="num"><?= $n + 1 ?></td><td><?= e($b['alias'] ?: (first_name((string)$b['name']) ?: 'A detective')) ?></td><td class="num"><?= escape_clock((int)$b['t']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <?php else: ?><p>Nobody has escaped yet. Will you be the first?</p><?php endif; ?>
  <?php if (is_admin()) { $diag = escape_admin_diag($slug); echo $diag['html']; } ?>
  <?php $recent = escape_my_runs($slug); if ($recent): ?>
    <p class="small">Your recent runs: <?= implode(' · ', array_map(fn($x) => e(substr((string)$x['finished_at'], 5, 11)) . ' UTC – ' . ($x['time_ms'] !== null ? '<b>' . escape_clock((int)$x['time_ms']) . '</b>' : 'not timed'), $recent)) ?><?= $u ? '' : ' – played without signing in' ?>.</p>
  <?php endif; ?>
  <?php $mine = escape_my_best($slug); if ($mine && !in_array((int)($u['id'] ?? -1), array_map(fn($b) => (int)$b['user_id'], $board), true)): ?>
    <p class="small">Your best: <b><?= escape_clock((int)$mine['t']) ?></b><?= $mine['rank'] ? ' – #' . (int)$mine['rank'] . ' on the leaderboard' : '' ?><?= $u ? '' : ' · <a href="/login?next=/escape/' . e($slug) . '">sign in</a> to put it on the leaderboard' ?>.</p>
  <?php endif; ?>
</section>
<?= classroom_box('/escape/' . $slug, $r['title'], 'escape room') ?>
<?= pin_box('esc-' . $slug, '/escape/' . $slug, 'Free online escape room: ' . $r['title'] . ' – play in your browser.') ?>
<?php
    page_end();
}

function escape_play(string $slug): void {
    $r = escape_room($slug);
    if (!$r) { not_found(); return; }
    $u = current_user();
    $uid = $u ? (int)$u['id'] : 0;
    if ($u && guest_id()) merge_guest_escapes($uid);
    $gid = $u ? null : guest_id(true);   // guests play too; sign-in only to save a time on the leaderboard
    $pdo = db();
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        header('Content-Type: application/json');
        $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
        // An expired session gets a fresh token back (readable only by our own page), and the room retries once.
        if (!hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($in['csrf'] ?? ''))) { http_response_code(403); echo json_encode(['ok' => false, 'csrf' => csrf_token()]); return; }
        // Release the session lock: otherwise every save waits for the one before it, and on a slow host they pile up.
        if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
        $run = escape_run($uid, $slug, $gid);
        $do = (string)($in['do'] ?? '');
        if ($do === 'restart') {
            if ($run) $pdo->prepare('UPDATE escape_runs SET active = 0 WHERE id = ?')->execute([$run['id']]);
            $run = null;
        }
        if (!$run && in_array($do, ['save', 'restart', 'finish'], true)) {
            $pdo->prepare('INSERT INTO escape_runs (user_id, guest_id, slug, state, started_at, updated_at) VALUES (?,?,?,?,?,?)')->execute([$uid, $gid, $slug, '{}', now(), now()]);
            $run = escape_run($uid, $slug, $gid);
            if (!empty($_SESSION['esc_share'][$slug]) && $_SESSION['esc_share'][$slug] === 1) { $_SESSION['esc_share'][$slug] = 2; log_event('escape_run_via_share', $slug); }
        }
        $state = json_encode($in['state'] ?? new stdClass());
        if (strlen($state) > 60000) { http_response_code(413); echo '{"ok":false}'; return; }
        if ($do === 'save' || $do === 'finish') $pdo->prepare('UPDATE escape_runs SET state = ?, updated_at = ? WHERE id = ?')->execute([$state, now(), $run['id']]);
        if ($do === 'finish' && !$run['finished_at']) {
            $t = (int)($in['time_ms'] ?? 0);
            $real = (time() - strtotime($run['started_at'] . ' UTC')) * 1000;
            // A finish counts if it took at least 30 seconds and was inside the time limit (a replay with known answers can take < 3 min). (No upper wall-time check: the run row
            // can be created long after the clock started – e.g. first save failed or the room was opened in another tab –
            // and that wrongly kept first-time finishers off the leaderboard.)
            $ok = $t >= 30000 && $t <= ESCAPE_LIMIT_MS && empty($in['overtime']);
            $pdo->prepare('UPDATE escape_runs SET finished_at = ?, time_ms = ?, hints = ? WHERE id = ?')->execute([now(), $ok ? $t : null, (int)($in['hints'] ?? 0), $run['id']]);
            log_event('escape_finished', $slug);
            echo json_encode(['ok' => true, 'counted' => $ok && $uid > 0, 'guest' => $uid === 0, 'reason' => $ok ? '' : (!empty($in['overtime']) || $t > ESCAPE_LIMIT_MS ? 'overtime' : 'short')]);
            return;
        }
        echo json_encode(['ok' => true]);
        return;
    }
    if (!escape_run($uid, $slug, $gid) && empty($_SESSION['esc_open'][$slug])) { $_SESSION['esc_open'][$slug] = 1; log_event('escape_opened', $slug); }
    $run = escape_run($uid, $slug, $gid);
    $state = $run ? (json_decode($run['state'], true) ?: new stdClass()) : new stdClass();
    if ($run && $run['finished_at']) $state = new stdClass();   // finished: a new run starts fresh
    if ($run && $run['finished_at']) { $pdo->prepare('UPDATE escape_runs SET active = 0 WHERE id = ?')->execute([$run['id']]); }
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($r['title']) ?> – Six Clues escape room</title><meta name="robots" content="noindex">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/css/escape.css?v=6">
</head><body>
<?php $nx = escape_next($slug); ?><div id="escape" data-slug="<?= e($slug) ?>" data-level="<?= (int)(ESCAPE_ROOMS[$slug]['level'] ?? 1) ?>"<?= $nx ? ' data-next="' . e(json_encode($nx, JSON_UNESCAPED_UNICODE)) . '"' : '' ?> data-csrf="<?= e(csrf_token()) ?>" data-name="<?= e($u ? first_name((string)$u['name']) : (($_SESSION['alias'] ?? '') ?: 'detective')) ?>"<?= $u ? '' : ' data-guest="1"' ?>></div>
<script>window.ESCAPE_STATE = <?= json_encode($state, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="/assets/js/escape-engine.js?v=14"></script>
<script src="/assets/js/escape-<?= e($slug) ?>.js?v=<?= (int)@filemtime(__DIR__ . '/assets/js/escape-' . $slug . '.js') ?>"></script>
</body></html>
<?php
}


// ===================== LIBRARY (/mysteries) =====================
function library(): void {
    $u = current_user();
    $prog = player_progress();
    $all = mysteries();
    // Cases already played go to the end, so new ones are at the top.
    usort($all, fn($a, $b) => isset($prog[$a['slug']]['solved_at']) <=> isset($prog[$b['slug']]['solved_at']));
    page_start(['title' => t('Free Murder Mystery Games – Whodunit Puzzles to Play or Print'), 'path' => '/mysteries',
        'description' => is_en() ? count($all) . ' free murder mystery games and detective puzzles. Play each whodunit online clue by clue, or print the six clue posters for a mystery party at home, school or the office.'
            : t('{n} free murder mystery games and detective puzzles. Play each whodunit online clue by clue – the fewer clues you need, the more points you score.', ['n' => count($all)]),
        'jsonld' => [['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => t('Free murder mystery games'),
            'itemListElement' => array_map(fn($m, $k) => ['@type' => 'ListItem', 'position' => $k + 1, 'url' => url(lpath('/mysteries/' . $m['slug'])), 'name' => $m['title']], $all, array_keys($all))]]]);
    ?>
<section class="wrap">
  <h1><?= e(t('Free murder mystery games')) ?></h1>
  <?php if (is_en()): ?>
  <p class="lead">Every case is a complete whodunit: six clues, a handful of suspects and one culprit. Play online clue by clue – the fewer clues you need, the more points you score – or print the six clue posters and turn your living room, classroom or office into a crime scene.</p>
  <p>Easy cases (level 1) take 5–10 minutes; level 3 “Mastermind” cases hide the truth across four or more documents. New cases arrive as the <a href="/daily">daily mystery</a>, and there are longer <a href="/game-night">Game Night</a> cases for 2–6 players and free <a href="/escape">online escape rooms</a>.</p>
  <?php else: ?>
  <p class="lead"><?= e(t('Every case is a complete whodunit: six clues, a handful of suspects and one culprit. Play online clue by clue – the fewer clues you need, the more points you score.')) ?></p>
  <p><?= e(t('Easy cases (level 1) take 5–10 minutes; level 3 “Mastermind” cases hide the truth across four or more documents. We are translating new cases every week.')) ?></p>
  <?php endif; ?>
  <?php filter_bar((bool)$u); ?>
  <div class="grid" data-grid><?php foreach ($all as $m) echo mystery_card($m, $prog); ?></div>
  <p class="empty" data-empty hidden><?= e(t('No cases match – try another search or filter.')) ?></p>
</section>
<?php
    page_end();
}

// ---------- partner mode (two players, two devices, half the evidence each) ----------
function partner_start(string $slug): void {
    $m = need_mystery($slug);
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { redirect('/mysteries/' . $slug . '/play'); }
    csrf_check();
    $code = create_pair('mystery', $m['slug']);
    $_SESSION['ga_event'] = 'partner_created';
    log_event('partner_created', $m['slug']);
    redirect('/p/' . $code);
}

function partner_opened(array $p, string $ref): void {
    if (empty($_SESSION['pl_open'][$p['code']]) && !preg_match('/bot|crawl|spider|preview|facebookexternalhit|whatsapp|slack|telegram|discord|skype|linkedin|embedly|headless/i', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''))) {
        $_SESSION['pl_open'][$p['code']] = 1; log_event('partner_link_opened', $ref);
    }
}

function partner_state(string $code): void {
    $p = pair($code);
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    if (!$p) { echo '{}'; return; }
    echo json_encode(['joined' => (bool)$p['mate'], 'a' => (bool)$p['host_guess'], 'b' => (bool)$p['mate_guess'], 'done' => (bool)$p['done_at']]);
}

function partner_page(string $code): void {
    $p = pair($code);
    if ($p && $p['kind'] === 'escape') { partner_escape_lobby($p); return; }
    if (!$p || !($m = mystery($p['slug']))) { not_found(); return; }
    $side = pair_side($p);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'POST') {
        csrf_check();
        $do = (string)($_POST['do'] ?? '');
        if ($do === 'join' && !$side && !$p['mate']) {
            $me = me_key(true);
            $name = clean_alias((string)($_POST['alias'] ?? '')) ?: null;
            db()->prepare('UPDATE pairs SET mate = ?, mate_name = ?, joined_at = ? WHERE code = ? AND mate IS NULL')->execute([$me, $name, now(), $p['code']]);
            record_invite($p['host'], $me, 'partner', $p['slug']);
            $_SESSION['ga_event'] = 'partner_joined';
            log_event('partner_joined', $p['slug']);
        } elseif ($do === 'name' && $side === 'A') {
            $name = clean_alias((string)($_POST['alias'] ?? '')) ?: null;
            db()->prepare('UPDATE pairs SET host_name = ? WHERE code = ?')->execute([$name, $p['code']]);
        } elseif ($do === 'accuse' && $side && !$p['done_at']) {
            $guess = (string)($_POST['guess'] ?? '');
            if (in_array($guess, array_column($m['suspects'], 'name'), true)) {
                $col = $side === 'A' ? 'host_guess' : 'mate_guess';
                db()->prepare("UPDATE pairs SET $col = ? WHERE code = ? AND $col IS NULL")->execute([$guess, $p['code']]);
                $p = pair($p['code']);
                if ($p['host_guess'] && $p['mate_guess']) {
                    $ok = $p['host_guess'] === $m['solution']['killer'] && $p['mate_guess'] === $m['solution']['killer'];
                    db()->prepare('UPDATE pairs SET done_at = ?, correct = ? WHERE code = ? AND done_at IS NULL')->execute([now(), $ok ? 1 : 0, $p['code']]);
                    log_event('partner_done', $p['slug']);
                }
            }
        }
        redirect('/p/' . $p['code']);
    }
    $p = pair($p['code']);
    $side = pair_side($p);
    $link = url('/p/' . $p['code']);
    $hostName = key_name($p['host'], $p['host_name']);
    $mateName = $p['mate'] ? key_name($p['mate'], $p['mate_name']) : null;
    page_start(['title' => 'Partner case: ' . $m['title'], 'path' => '/p/' . $p['code'], 'noindex' => true,
        'description' => $hostName . ' wants you as detective partner on ' . $m['title'] . '. You each see half the evidence – talk it through and crack it together.',
        'og_image' => mystery_cover_url($m['slug']) ? '/assets/img/m/' . $m['slug'] . '/cover.jpg' : null]);
    $mine = $side ? pair_clues($side) : [];
    $answer = url('/answer/' . $m['slug'] . '?src=partner');
    ?>
<section class="wrap case play partner" data-pair="<?= e($p['code']) ?>" data-state="<?= (int)(bool)$p['mate'] ?><?= (int)(bool)$p['host_guess'] ?><?= (int)(bool)$p['mate_guess'] ?><?= (int)(bool)$p['done_at'] ?>">
  <p class="kicker">Partner case · two players, two phones</p>
  <h1><?= e($m['title']) ?></h1>
  <p class="small"><?= badge_row($m) ?></p>

  <?php if (!$side && $p['mate']): ?>
    <p class="lead">This partner case already has two detectives.</p>
    <p><a class="btn" href="/mysteries/<?= e($m['slug']) ?>/play">Play it yourself</a></p>

  <?php elseif (!$side): partner_opened($p, $m['slug']); ?>
    <p class="lead"><b><?= e($hostName) ?></b> wants you as their detective partner. You each get <b>half of the evidence</b> on your own phone – talk it through on a call or across the table and agree on the culprit.</p>
    <form method="post" class="partner-join"><?= csrf_field() ?><input type="hidden" name="do" value="join">
      <label>Your detective name <small>(optional)</small> <input name="alias" maxlength="24" placeholder="e.g. Yaryna" autocomplete="nickname"></label>
      <button class="btn btn-big">Join as partner</button></form>
    <p class="small muted">Free · no sign-up · about 15 minutes</p>
    <?php if (mystery_cover_url($m['slug'])): ?><img class="ch-cover" src="/assets/img/m/<?= e($m['slug']) ?>/cover.jpg" alt="" width="800" height="600" loading="lazy"><?php endif; ?>
    <p class="intro-text"><?= $m['intro'] ?></p>

  <?php elseif ($side === 'A' && !$p['mate']): ?>
    <div class="partner-wait">
      <h2>Invite your partner</h2>
      <p>As soon as your partner joins, you both get your half of the evidence.</p>
      <div class="qr-near"><div class="qr-code" data-qr="<?= e($link) ?>"></div><div><b>Sitting next to each other?</b><br>Your partner scans this with their phone – no link needed.</div></div>
      <p class="small muted or-sep">– or send the link –</p>
      <div class="share-box" data-share data-url="<?= e($link) ?>" data-text="<?= e('🕵️ I need a detective partner for \u201c' . $m['title'] . '\u201d – you get half the clues, I get the other half, and we only crack it together. Free, no sign-up, 15 min:') ?>" data-mystery="<?= e($m['slug']) ?>">
        <button class="btn btn-big" data-share-native>Send invite</button>
        <div class="share-links">
          <a class="btn btn-ghost btn-small" target="_blank" rel="noopener" data-share-ch="whatsapp" href="https://wa.me/?text=<?= rawurlencode('🕵️ I need a detective partner for \u201c' . $m['title'] . '\u201d – you get half the clues, I get the other half, and we only crack it together. Free, no sign-up, 15 min:' . ' ' . $link) ?>">WhatsApp</a>
          <a class="btn btn-ghost btn-small mobile-only" data-share-ch="messenger" href="fb-messenger://share/?link=<?= rawurlencode($link) ?>">Messenger</a>
          <a class="btn btn-ghost btn-small mobile-only" data-share-ch="sms" href="sms:?&amp;body=<?= rawurlencode('🕵️ I need a detective partner for \u201c' . $m['title'] . '\u201d – you get half the clues, I get the other half, and we only crack it together. Free, no sign-up, 15 min:' . ' ' . $link) ?>">SMS</a>
          <button class="btn btn-ghost btn-small" data-copy>Copy link</button>
        </div>
        <p class="small muted copy-out" data-copied hidden>Link copied!</p>
        <p class="partner-link"><code><?= e($link) ?></code></p>
      </div>
      <?php if ($prev = array_filter(my_partners(), fn($r) => $r['k'])): ?>
        <p class="small">Played with before: <?= e(implode(', ', array_map(fn($r) => key_name($r['k'], $r['n']), $prev))) ?> – send them the link.</p>
      <?php endif; ?>
      <form method="post" class="alias-form"><?= csrf_field() ?><input type="hidden" name="do" value="name">
        <label>Your detective name <small>(so your partner knows it's you)</small>
        <span><input name="alias" maxlength="24" value="<?= e((string)$p['host_name']) ?>" placeholder="e.g. Dennis" autocomplete="nickname"><button class="btn btn-small btn-ghost">Save</button></span></label></form>
      <p class="partner-status" aria-live="polite">⏳ Waiting for your partner to join …</p>
    </div>

  <?php else: ?>
    <?php if ($p['done_at']): $ok = (int)$p['correct'] === 1; ?>
      <div class="result-card">
        <h2><?= $ok ? '🏆 Case cracked – together!' : 'Not this time' ?></h2>
        <p class="lead"><?= e($hostName) ?> accused <b><?= e((string)$p['host_guess']) ?></b>, <?= e((string)$mateName) ?> accused <b><?= e((string)$p['mate_guess']) ?></b>.
          <?= $ok ? 'You both named the right ' . e($m['who']) . '.' : 'The ' . e($m['who']) . ' was <b>' . e($m['solution']['killer']) . '</b>.' ?></p>
        <p class="result-links"><a class="btn" href="/answer/<?= e($m['slug']) ?>?src=partner">Read the full solution</a>
        <form method="post" action="/mysteries/<?= e(partner_next_slug($m['slug'])) ?>/partner" style="display:inline"><?= csrf_field() ?><button class="btn btn-ghost">Play another case together</button></form></p>
        <?php if ($ok) true_story_block($m); ?>
      </div>
    <?php else: ?>
      <p class="lead">Partner: <b><?= e($side === 'A' ? (string)$mateName : $hostName) ?></b>. You see clues <?= implode(', ', array_map(fn($i) => $i + 1, $mine)) ?> – your partner sees the others. Tell each other what your clues say.</p>
      <details class="intro-card" open><summary><b>The case</b></summary><p><?= $m['intro'] ?></p></details>
    <?php endif; ?>
    <div id="board" class="clue-tabs" role="tablist" aria-label="Your clues">
      <?php foreach (($p['done_at'] ? range(0, 5) : $mine) as $j => $i): $cl = $m['clues'][$i]; ?>
        <button role="tab" class="clue-tab" data-clue="<?= $i ?>" aria-selected="false"><b><?= $i + 1 ?></b><span><?= e($cl['name']) ?></span></button>
      <?php endforeach; ?>
    </div>
    <?php $vis = $p['done_at'] ? range(0, 5) : $mine; ?>
    <div class="board" data-start="<?= $vis[0] ?>">
      <?php foreach ($vis as $i): ?>
        <div class="poster-fit" data-poster="<?= $i ?>" <?= $i !== $vis[0] ? 'hidden' : '' ?>><div class="poster-inner"><?= poster_html($m['clues'][$i]['poster'], $answer) ?></div></div>
      <?php endforeach; ?>
    </div>
    <details class="clue-texts">
      <summary>Hard to read? Show this clue as text</summary>
      <?php foreach ($vis as $i): $cl = $m['clues'][$i]; ?>
        <article class="clue" data-text="<?= $i ?>" <?= $i !== $vis[0] ? 'hidden' : '' ?>><header><span class="clue-no">Clue <?= $i + 1 ?> of 6</span><h2><?= e($cl['name']) ?> <small><?= e($cl['role']) ?></small></h2></header>
        <blockquote>”<?= e($cl['quote']) ?>”</blockquote><p class="ev-label">Evidence #<?= $i + 1 ?> · <?= e($cl['label']) ?></p><div class="evidence"><?= photo_html($cl['evidence']) ?></div></article>
      <?php endforeach; ?>
    </details>
    <?php if (!$p['done_at']): $myGuess = $side === 'A' ? $p['host_guess'] : $p['mate_guess']; ?>
      <?php if ($myGuess): ?>
        <p class="partner-status" aria-live="polite">You accused <b><?= e((string)$myGuess) ?></b>. ⏳ Waiting for your partner's accusation …</p>
      <?php else: ?>
        <form id="accuse" method="post" class="answer-form accuse-box"><?= csrf_field() ?><input type="hidden" name="do" value="accuse">
          <fieldset><legend>Who is the <?= e($m['who']) ?>? <small>Agree with your partner first – you only win if you both name the right person.</small></legend>
            <div class="suspect-pick">
            <?php foreach ($m['suspects'] as $s): ?>
              <label><input type="radio" name="guess" value="<?= e($s['name']) ?>" required> <b><?= e($s['name']) ?></b> <span><?= e($s['role']) ?></span></label>
            <?php endforeach; ?>
            </div></fieldset>
          <button class="btn btn-big">Lock in my accusation</button>
          <p class="small muted"><?= ($side === 'A' ? $p['mate_guess'] : $p['host_guess']) ? 'Your partner has already locked in.' : 'Your partner hasn\'t locked in yet.' ?></p>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  <?php endif; ?>
</section>
<script src="/assets/js/qrcode.js"></script>
<script>document.querySelectorAll('[data-qr]').forEach(function(el){try{var q=qrcode(0,'M');q.addData(el.getAttribute('data-qr'));q.make();el.innerHTML=q.createSvgTag({cellSize:4,margin:2,scalable:true});}catch(e){el.remove();}});</script>
<script>
(function(){var s=document.querySelector('[data-pair]');if(!s)return;var code=s.getAttribute('data-pair'),st=s.getAttribute('data-state');
  if(st.slice(3)==='1')return;
  setInterval(function(){fetch('/p/'+code+'/state',{cache:'no-store'}).then(function(r){return r.json()}).then(function(j){
    var now=(j.joined?1:0)+''+(j.a?1:0)+(j.b?1:0)+(j.done?1:0); if(now!==st && !document.querySelector('form#accuse input:checked')) location.reload();}).catch(function(){});},4000);})();
</script>
<?php
    page_end();
}

/** A sensible next case for a pair: an unplayed level-1/2 case. */
function partner_next_slug(string $after): string {
    $pool = array_values(array_filter(mysteries(), fn($x) => $x['slug'] !== $after && (int)$x['level'] <= 2));
    return $pool ? $pool[random_int(0, count($pool) - 1)]['slug'] : $after;
}

function admin_network(): void {
    if (!is_admin()) { not_found(); return; }
    [$roots, $kids] = invite_tree();
    $pairs = (int)db()->query('SELECT COUNT(*) FROM pairs')->fetchColumn();
    $joined = (int)db()->query('SELECT COUNT(*) FROM pairs WHERE mate IS NOT NULL')->fetchColumn();
    $solved = (int)db()->query('SELECT COUNT(*) FROM pairs WHERE correct = 1')->fetchColumn();
    page_start(['title' => 'Network', 'path' => '/admin/network', 'noindex' => true]);
    $label = fn(string $k) => $k[0] === 'u' ? player_name((int)substr($k, 1)) : 'Guest ' . substr($k, 1, 5);
    $draw = function (string $k, int $depth, array $seen) use (&$draw, $kids, $label): void {
        if ($depth > 12 || isset($seen[$k])) return;
        $seen[$k] = true;
        echo '<li><b>' . e($label($k)) . '</b>';
        if (!empty($kids[$k])) {
            echo ' <small class="muted">brought ' . count($kids[$k]) . '</small><ul>';
            foreach ($kids[$k] as $r) { echo '<li class="via-' . e($r['via']) . '"><small class="muted">' . e($r['via']) . ' · ' . e(substr($r['created_at'], 0, 10)) . '</small><ul>'; $draw($r['invitee'], $depth + 1, $seen); echo '</ul></li>'; }
            echo '</ul>';
        }
        echo '</li>';
    };
    ?>
<section class="wrap">
  <h1>Network – who brought whom</h1>
  <?php $opened = (int)db()->query("SELECT COUNT(*) FROM events WHERE type = 'partner_link_opened'")->fetchColumn(); ?>
  <p>Partner cases: <?= $pairs ?> created · <?= $opened ?> invite links opened (since 4 Dec) · <?= $joined ?> joined · <?= $solved ?> cracked together. Links come from partner invites and challenge links (first inviter counts).</p>
  <?php if (!$roots): ?><p class="muted">No invites yet.</p><?php else: ?>
  <ul class="net-tree"><?php foreach ($roots as $r) $draw($r, 0, []); ?></ul>
  <?php endif; ?>
  <p><a href="/admin/growth">← Growth dashboard</a></p>
</section>
<?php
    page_end();
}

// ---------- partner escape rooms ----------
function escape_partner_start(string $slug): void {
    $r = escape_room($slug);
    if (!$r || empty($r['partner']) || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { not_found(); return; }
    csrf_check();
    $code = create_pair('escape', $slug);
    log_event('partner_created', 'esc-' . $slug);
    redirect('/p/' . $code);
}

function partner_escape_lobby(array $p): void {
    $r = escape_room($p['slug']);
    if (!$r) { not_found(); return; }
    $side = pair_side($p);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        csrf_check();
        $do = (string)($_POST['do'] ?? '');
        if ($do === 'join' && !$side && !$p['mate']) {
            $me = me_key(true);
            db()->prepare('UPDATE pairs SET mate = ?, mate_name = ?, joined_at = ? WHERE code = ? AND mate IS NULL')->execute([$me, clean_alias((string)($_POST['alias'] ?? '')) ?: null, now(), $p['code']]);
            record_invite($p['host'], $me, 'partner', 'esc-' . $p['slug']);
            log_event('partner_joined', 'esc-' . $p['slug']);
        } elseif ($do === 'name' && $side === 'A') {
            db()->prepare('UPDATE pairs SET host_name = ? WHERE code = ?')->execute([clean_alias((string)($_POST['alias'] ?? '')) ?: null, $p['code']]);
        }
        redirect('/p/' . $p['code']);
    }
    if ($side && $p['mate']) redirect('/p/' . $p['code'] . '/escape');
    $link = url('/p/' . $p['code']);
    $host = key_name($p['host'], $p['host_name']);
    $msg = !empty($r['invite']) ? $r['invite'] : '🔓 I\'m locked in one room of \u201c' . $r['title'] . '\u201d – you\'re in the other. We only get out if we talk to each other. Free, no sign-up, two phones:';
    page_start(['title' => 'Partner escape: ' . $r['title'], 'path' => '/p/' . $p['code'], 'noindex' => true,
        'description' => $host . ' wants you as partner in the escape room ' . $r['title'] . '. Two rooms, two phones – talk your way out together.', 'og_image' => escape_cover($p['slug'])]);
    ?>
<section class="wrap narrow case partner" data-pair="<?= e($p['code']) ?>" data-state="<?= (int)(bool)$p['mate'] ?>000">
  <p class="kicker">Escape room for two</p>
  <h1><?= e($r['title']) ?></h1>
  <?php if (!$side && $p['mate']): ?>
    <p class="lead">This room already has two players.</p><p><a class="btn" href="/escape/<?= e($p['slug']) ?>">Start your own</a></p>
  <?php elseif (!$side): partner_opened($p, 'esc-' . $p['slug']); ?>
    <p class="lead"><b><?= e($host) ?></b> is waiting for you in the escape room. You'll be locked in different rooms and see only your own side – talk on a call or across the table and get out together.</p>
        <form method="post" class="partner-join"><?= csrf_field() ?><input type="hidden" name="do" value="join">
      <label>Your name <small>(optional)</small> <input name="alias" maxlength="24" placeholder="e.g. Yaryna" autocomplete="nickname"></label>
      <button class="btn btn-big"><?= stripos($host, 'detective') === false ? 'Join ' . e($host) . ' now' : 'Join now' ?></button></form>
    <p class="small muted">Free · no sign-up · takes 5 seconds to join · about 45 minutes to escape</p>
    <img class="ch-cover" src="<?= e(escape_cover($p['slug'])) ?>" alt="" width="800" height="450" loading="lazy">
  <?php else: ?>
    <h2>Invite your partner</h2>
    <p>When they join, you're both taken into your own room.</p>
    <div class="qr-near"><div class="qr-code" data-qr="<?= e($link) ?>"></div><div><b>Sitting next to each other?</b><br>Your partner scans this with their phone – no link needed.</div></div>
      <p class="small muted or-sep">– or send the link –</p>
    <div class="share-box" data-share data-url="<?= e($link) ?>" data-text="<?= e($msg) ?>" data-mystery="esc-<?= e($p['slug']) ?>">
      <button class="btn btn-big" data-share-native>Send invite</button>
      <div class="share-links">
        <a class="btn btn-ghost btn-small" target="_blank" rel="noopener" data-share-ch="whatsapp" href="https://wa.me/?text=<?= rawurlencode($msg . ' ' . $link) ?>">WhatsApp</a>
        <a class="btn btn-ghost btn-small mobile-only" data-share-ch="messenger" href="fb-messenger://share/?link=<?= rawurlencode($link) ?>">Messenger</a>
        <a class="btn btn-ghost btn-small mobile-only" data-share-ch="sms" href="sms:?&amp;body=<?= rawurlencode($msg . ' ' . $link) ?>">SMS</a>
        <button class="btn btn-ghost btn-small" data-copy>Copy link</button>
      </div>
      <p class="small muted copy-out" data-copied hidden>Link copied!</p>
      <p class="partner-link"><code><?= e($link) ?></code></p>
    </div>
    <?php if ($prev = array_filter(my_partners(), fn($x) => $x['k'])): ?><p class="small">Played with before: <?= e(implode(', ', array_map(fn($x) => key_name($x['k'], $x['n']), $prev))) ?></p><?php endif; ?>
    <form method="post" class="alias-form"><?= csrf_field() ?><input type="hidden" name="do" value="name">
      <label>Your name <small>(so your partner knows it's you)</small> <span><input name="alias" maxlength="24" value="<?= e((string)$p['host_name']) ?>" placeholder="e.g. Dennis"><button class="btn btn-small btn-ghost">Save</button></span></label></form>
    <p class="partner-status" aria-live="polite">⏳ Waiting for your partner to join …</p>
  <?php endif; ?>
</section>
<script src="/assets/js/qrcode.js"></script>
<script>
document.querySelectorAll('[data-qr]').forEach(function(el){try{var q=qrcode(0,'M');q.addData(el.getAttribute('data-qr'));q.make();el.innerHTML=q.createSvgTag({cellSize:4,margin:2,scalable:true});}catch(e){el.remove();}});
(function(){var s=document.querySelector('[data-pair]');if(!s)return;var code=s.getAttribute('data-pair');if(s.getAttribute('data-state')[0]==='1')return;
  setInterval(function(){fetch('/p/'+code+'/state',{cache:'no-store'}).then(function(r){return r.json()}).then(function(j){if(j.joined)location.reload();}).catch(function(){});},3000);})();
</script>
<?php
    page_end();
}

function partner_sync(string $code): void {
    $p = pair($code);
    header('Content-Type: application/json'); header('Cache-Control: no-store');
    if (!$p || !($side = pair_side($p))) { http_response_code(404); echo '{}'; return; }
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
        if (!hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($in['csrf'] ?? ''))) { http_response_code(403); echo '{}'; return; }
        $k = (string)($in['key'] ?? '');
        if (preg_match('/^[a-zA-Z0-9_]{1,24}$/', $k)) {
            $pdo = db();
            $pdo->beginTransaction();
            $st = $pdo->prepare('SELECT shared FROM pairs WHERE code = ?'); $st->execute([$p['code']]);
            $sh = json_decode((string)$st->fetchColumn(), true) ?: [];
            $v = $in['val'] ?? null;
            if ($v === null) unset($sh[$k]); else $sh[$k] = $v;
            $js = json_encode($sh);
            if (strlen($js) < 4000) $pdo->prepare('UPDATE pairs SET shared = ? WHERE code = ?')->execute([$js, $p['code']]);
            $pdo->commit();
            if ($k === 'won' && !$p['done_at']) { $pdo->prepare('UPDATE pairs SET done_at = ?, correct = 1 WHERE code = ?')->execute([now(), $p['code']]); log_event('partner_done', 'esc-' . $p['slug']); }
        }
        $p = pair($p['code']);
    }
    echo json_encode(['shared' => (object)(json_decode((string)$p['shared'], true) ?: []), 'joined' => (bool)$p['mate']]);
}

function partner_escape(string $code): void {
    $p = pair($code);
    if (!$p || $p['kind'] !== 'escape' || !($r = escape_room($p['slug']))) { not_found(); return; }
    $side = pair_side($p);
    if (!$side || !$p['mate']) redirect('/p/' . $p['code']);
    $col = $side === 'A' ? 'state_a' : 'state_b';
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        header('Content-Type: application/json');
        $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
        if (!hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($in['csrf'] ?? ''))) { http_response_code(403); echo '{"ok":false}'; return; }
        $do = (string)($in['do'] ?? '');
        if ($do === 'restart') db()->prepare("UPDATE pairs SET $col = NULL WHERE code = ?")->execute([$p['code']]);
        elseif ($do === 'save' || $do === 'finish') {
            $state = json_encode($in['state'] ?? new stdClass());
            if (strlen($state) < 60000) db()->prepare("UPDATE pairs SET $col = ? WHERE code = ?")->execute([$state, $p['code']]);
        }
        // A partner escape counts on the room's leaderboard too – once per player per pair.
        if ($do === 'finish' && empty($_SESSION['pair_fin'][$p['code']])) {
            $_SESSION['pair_fin'][$p['code']] = 1;
            $t = (int)($in['time_ms'] ?? 0); $ok = $t >= 30000 && $t <= ESCAPE_LIMIT_MS && empty($in['overtime']);
            $u = current_user();
            db()->prepare('INSERT INTO escape_runs (user_id, guest_id, slug, state, started_at, updated_at, finished_at, time_ms, hints, active) VALUES (?,?,?,?,?,?,?,?,?,0)')
                ->execute([$u ? (int)$u['id'] : 0, $u ? null : guest_id(true), $p['slug'], '{}', now(), now(), now(), $ok ? $t : null, (int)($in['hints'] ?? 0)]);
            log_event('escape_finished', $p['slug']);
        }
        echo '{"ok":true}'; return;
    }
    $state = json_decode((string)$p[$col], true) ?: new stdClass();
    $shared = json_decode((string)$p['shared'], true) ?: new stdClass();
    $mate = $side === 'A' ? key_name($p['mate'], $p['mate_name']) : key_name($p['host'], $p['host_name']);
    $me = $side === 'A' ? key_name($p['host'], $p['host_name']) : key_name($p['mate'], $p['mate_name']);
    $v = (int)@filemtime(__DIR__ . '/assets/js/escape-' . $p['slug'] . '.js');
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($r['title']) ?> – escape room for two – Six Clues</title><meta name="robots" content="noindex">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/css/escape.css?v=6">
</head><body>
<div id="escape" data-slug="<?= e($p['slug']) ?>" data-level="<?= (int)(ESCAPE_ROOMS[$p['slug']]['level'] ?? 1) ?>" data-csrf="<?= e(csrf_token()) ?>" data-name="<?= e($me === 'A detective' ? 'Detective' : $me) ?>" data-pair="<?= e($p['code']) ?>" data-side="<?= $side ?>" data-mate="<?= e($mate === 'A detective' ? 'your partner' : $mate) ?>"></div>
<script>window.ESCAPE_STATE = <?= json_encode($state, JSON_HEX_TAG | JSON_HEX_AMP) ?>; window.ESCAPE_SHARED = <?= json_encode($shared, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="/assets/js/escape-engine.js?v=14"></script>
<script src="/assets/js/escape-<?= e($p['slug']) ?>.js?v=<?= $v ?>"></script>
</body></html>
<?php
}

/** What a signed-up player has actually played (admin sign-up table). */
function signup_activity(int $uid): string {
    $one = function (string $sql) use ($uid) { try { $st = db()->prepare($sql); $st->execute([$uid]); return (int)$st->fetchColumn(); } catch (Throwable $e) { return 0; } };
    $out = [];
    if ($n = $one('SELECT COUNT(*) FROM plays WHERE user_id = ?')) $out[] = $n . ' mystery';
    if ($n = $one('SELECT COUNT(*) FROM escape_runs WHERE user_id = ?')) $out[] = $n . ' escape';
    if ($n = $one('SELECT COUNT(*) FROM gn_sessions WHERE user_id = ?')) $out[] = $n . ' game night';
    return $out ? implode(', ', $out) : 'nothing yet';
}
