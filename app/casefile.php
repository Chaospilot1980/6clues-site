<?php
declare(strict_types=1);
// ---------------------------------------------------------------------
// Case Files – advanced printable dossier + online investigation room.
// All case text lives in app/casefiles/<slug>.json (translation-ready).
// ---------------------------------------------------------------------

const CASEFILES = [
    'lot-47' => [],
    'villa-nordlys' => [],
    'the-night-crossing' => ['draft' => true],
];

function cf_data(string $slug): ?array {
    if (!isset(CASEFILES[$slug])) return null;
    $f = __DIR__ . '/casefiles/' . $slug . '.json';
    if (!is_file($f)) return null;
    static $cache = [];
    return $cache[$slug] ??= json_decode((string)file_get_contents($f), true);
}

function cf_visible_case(string $slug): bool {
    return isset(CASEFILES[$slug]) && (empty(CASEFILES[$slug]['draft']) || is_admin());
}

function cf_migrate(): void {
    static $done = false; if ($done) return; $done = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS cf_team (code VARCHAR(12) NOT NULL PRIMARY KEY, slug VARCHAR(60) NOT NULL, owner INT NOT NULL, created_at DATETIME NOT NULL)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS cf_member (user_id INT NOT NULL, slug VARCHAR(60) NOT NULL, team VARCHAR(12) NOT NULL, joined_at DATETIME NOT NULL, PRIMARY KEY (user_id, slug))");
    $pdo->exec("CREATE TABLE IF NOT EXISTS cf_state (team VARCHAR(12) NOT NULL PRIMARY KEY, slug VARCHAR(60) NOT NULL, unlocked TEXT NULL, hints TEXT NULL, attempts INT NOT NULL DEFAULT 0, solved_at DATETIME NULL, gave_up INT NOT NULL DEFAULT 0, score INT NULL, board TEXT NULL, rev INT NOT NULL DEFAULT 0, updated_at DATETIME NOT NULL)");
}

function cf_code(int $n = 8): string {
    $a = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; $s = '';
    for ($i = 0; $i < $n; $i++) $s .= $a[random_int(0, strlen($a) - 1)];
    return $s;
}

function cf_norm(string $s): string { return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $s)); }

/** The team (shared progress) the signed-in user belongs to for this case, or null. */
function cf_team_of(int $uid, string $slug): ?string {
    cf_migrate();
    $st = db()->prepare('SELECT team FROM cf_member WHERE user_id = ? AND slug = ?');
    $st->execute([$uid, $slug]);
    $t = $st->fetchColumn();
    return $t ? (string)$t : null;
}

function cf_new_team(int $uid, string $slug): string {
    cf_migrate();
    $pdo = db(); $code = cf_code();
    $pdo->prepare('INSERT INTO cf_team (code, slug, owner, created_at) VALUES (?,?,?,?)')->execute([$code, $slug, $uid, now()]);
    $pdo->prepare('INSERT INTO cf_state (team, slug, unlocked, hints, board, updated_at) VALUES (?,?,?,?,?,?)')->execute([$code, $slug, '[]', '{}', null, now()]);
    $pdo->prepare('DELETE FROM cf_member WHERE user_id = ? AND slug = ?')->execute([$uid, $slug]);
    $pdo->prepare('INSERT INTO cf_member (user_id, slug, team, joined_at) VALUES (?,?,?,?)')->execute([$uid, $slug, $code, now()]);
    return $code;
}

function cf_state(string $team): array {
    $st = db()->prepare('SELECT * FROM cf_state WHERE team = ?'); $st->execute([$team]);
    $s = $st->fetch(PDO::FETCH_ASSOC) ?: [];
    $s['unlocked'] = json_decode((string)($s['unlocked'] ?? '[]'), true) ?: [];
    $s['hints'] = json_decode((string)($s['hints'] ?? '{}'), true) ?: [];
    $s['board'] = json_decode((string)($s['board'] ?? ''), true) ?: null;
    return $s;
}

function cf_save(string $team, array $fields): void {
    $sets = []; $vals = [];
    foreach ($fields as $k => $v) { $sets[] = "$k = ?"; $vals[] = is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : $v; }
    $sets[] = 'updated_at = ?'; $vals[] = now(); $vals[] = $team;
    db()->prepare('UPDATE cf_state SET ' . implode(', ', $sets) . ' WHERE team = ?')->execute($vals);
}

function cf_team_names(string $team): array {
    $st = db()->prepare('SELECT u.name FROM cf_member m JOIN users u ON u.id = m.user_id WHERE m.team = ? ORDER BY m.joined_at');
    $st->execute([$team]);
    return array_map(fn($n) => explode(' ', trim((string)$n))[0] ?: 'Detective', $st->fetchAll(PDO::FETCH_COLUMN));
}

/** Everything the team is allowed to see right now – nothing from locked stages leaks to the browser. */
function cf_payload(array $d, array $state): array {
    $un = $state['unlocked'];
    $img = $d['img'];
    $items = [];
    // Envelope A – always available
    $items['briefing'] = ['type' => 'letter', 'env' => 'A', 'title' => $d['briefing']['title'] ?? 'Briefing – DCI Ashby'] + $d['briefing'];
    $items['victim'] = ['type' => 'dossier', 'env' => 'A', 'title' => 'Victim – ' . $d['victim']['name'], 'img' => $img . 'people-' . $d['victim']['id'] . '.jpg', 'p' => $d['victim'], 'victim' => true];
    foreach ($d['suspects'] as $s) $items['suspect-' . $s['id']] = ['type' => 'dossier', 'env' => 'A', 'title' => $s['name'], 'img' => $img . 'people-' . $s['id'] . '.jpg', 'p' => $s];
    $names = array_column($d['suspects'], 'name', 'id');
    foreach ($d['statements_first'] as $st) $items[$st['id']] = ['type' => 'statement', 'env' => 'A', 'title' => 'Statement – ' . ($names[$st['who']] ?? $st['who']), 'who' => $names[$st['who']] ?? $st['who'], 'time' => $st['time'], 'text' => $st['text']];
    if (!empty($d['docs'])) {
        // Generic Case File: envelopes A/B/C are plain lists of typed documents.
        $mk = function (array $it, string $env) use ($img, $names) {
            foreach (['img', 'video', 'poster'] as $k) if (!empty($it[$k])) $it[$k] = $img . $it[$k];
            if (($it['type'] ?? '') === 'statement') { $w = $it['who']; $it['who'] = $names[$w] ?? $w; $it['title'] = $it['title'] ?? ('Statement – ' . $it['who']); }
            return $it + ['env' => $env];
        };
        foreach ($d['docs']['A'] ?? [] as $it) $items[$it['id']] = $mk($it, 'A');
        if (in_array('security', $un, true)) foreach ($d['docs']['B'] ?? [] as $it) $items[$it['id']] = $mk($it, 'B');
        if (in_array('phone', $un, true)) foreach ($d['docs']['C'] ?? [] as $it) $items[$it['id']] = $mk($it, 'C');
    } else {
    $items['memo'] = ['type' => 'memo', 'env' => 'A'] + $d['memo'];
    $items['catalogue'] = ['type' => 'catalogue', 'env' => 'A', 'title' => 'Auction catalogue – Nordic Masters', 'img' => $img . 'lot-47.jpg'] + $d['catalogue'];
    $items['cloakroom'] = ['type' => 'cloakroom', 'env' => 'A'] + $d['cloakroom'];
    $items['floorplan'] = ['type' => 'floorplan', 'env' => 'A', 'title' => 'Floor plan – Hale & Wren'] + $d['floorplan'];
    if (!empty($d['extra_a'])) {
        $x = $d['extra_a'];
        $items['newspaper'] = ['type' => 'newspaper', 'env' => 'A', 'title' => $x['newspaper']['paper'] . ' – ' . $x['newspaper']['date']] + $x['newspaper'];
        $items['contract'] = ['type' => 'contract', 'env' => 'A'] + $x['contract'];
        $items['tabloid'] = ['type' => 'tabloid', 'env' => 'A', 'title' => $x['tabloid']['site'] . ' – printout'] + $x['tabloid'];
        if (!empty($x['guestlist'])) $items['guestlist'] = ['type' => 'guestlist', 'env' => 'A', 'title' => 'Gala guest list – signed'] + $x['guestlist'];
    }
    if (in_array('security', $un, true)) {
        $b = $d['envelope_b'];
        $items['forensics'] = ['type' => 'list', 'env' => 'B', 'title' => $b['forensics']['title'], 'by' => $b['forensics']['by'], 'lines' => $b['forensics']['lines']];
        $items['notebook'] = ['type' => 'notebook', 'env' => 'B', 'title' => $b['notebook']['title'], 'lines' => $b['notebook']['lines']];
        $items[$b['bartender']['id']] = ['type' => 'statement', 'env' => 'B', 'title' => 'Statement – ' . $b['bartender']['who'], 'who' => $b['bartender']['who'], 'time' => $b['bartender']['time'], 'text' => $b['bartender']['text']];
        $items['receipt'] = ['type' => 'receipt', 'env' => 'B'] + $b['receipt'];
    }
    if (in_array('phone', $un, true)) {
        foreach ($d['envelope_c'] as $k => $st) if ($k === 'invoice') $items['invoice'] = ['type' => 'invoice', 'env' => 'C', 'title' => 'Invoice – Atelier Brandt (found in briefcase)'] + $st; else $items[$st['id']] = ['type' => 'statement', 'env' => 'C', 'title' => 'Interview – ' . ($names[$st['who']] ?? $st['who']), 'who' => $names[$st['who']] ?? $st['who'], 'time' => $st['time'], 'text' => $st['text']];
    }
    }
    $folders = [];
    foreach ($d['drive']['folders'] as $f) {
        $locked = !empty($f['lock']) && !in_array($f['lock'], $un, true);
        $fo = ['id' => $f['id'], 'title' => $f['title'], 'locked' => $locked, 'items' => []];
        if ($locked) { $L = $d['locks'][$f['lock']]; $fo['lock'] = $f['lock']; $fo['prompt'] = $L['prompt']; $fo['lockTitle'] = $L['title'];
            if (!empty($L['note'])) $fo['note'] = ['q' => $L['note']['q'], 'options' => $L['note']['options'], 'why' => $L['note']['why']]; }
        else foreach ($f['items'] as $id) {
            $it = $d['items'][$id];
            foreach (['img', 'video', 'poster'] as $k) if (!empty($it[$k])) $it[$k] = $img . $it[$k];
            $items[$id] = $it + ['env' => 'drive'];
            $fo['items'][] = $id;
        }
        $folders[] = $fo;
    }
    if (!empty($d['interrogations'])) {
        // Interrogation room: one card per suspect; questions/confrontations that need a locked folder appear once it is open.
        $ok = fn($x) => empty($x['need']) || in_array($x['need'], $un, true);
        $fo = ['id' => 'interro', 'title' => 'Interrogation room', 'locked' => false, 'items' => []];
        foreach ($d['interrogations'] as $sid => $iv) {
            $id = 'int-' . $sid;
            $items[$id] = ['type' => 'interrogation', 'env' => 'drive', 'title' => 'Interrogation – ' . ($names[$sid] ?? $sid), 'who' => $sid,
                'img' => $img . 'people-' . $sid . '.jpg', 'intro' => $iv['intro'], 'default' => $iv['default'],
                'questions' => array_values(array_map(fn($q) => ['q' => $q['q'], 'a' => $q['a']], array_filter($iv['questions'], $ok))),
                'confront' => array_values(array_map(fn($c) => ['ev' => $c['ev'], 'a' => $c['a']], array_filter($iv['confront'], $ok)))];
            $fo['items'][] = $id;
        }
        array_splice($folders, 1, 0, [$fo]);
    }
    $done = !empty($state['solved_at']) || !empty($state['gave_up']);
    $acc = $d['accuse'];
    return [
        'items' => $items,
        'folders' => $folders,
        'suspects' => array_map(fn($s) => ['id' => $s['id'], 'name' => $s['name'], 'img' => $img . 'people-' . $s['id'] . '.jpg'], $d['suspects']),
        'unlocked' => $un,
        'labels' => $d['labels'] ?? [],
        'hintsUsed' => $state['hints'],
        'hintStages' => array_keys($d['hints']),
        'accuse' => ['culprits' => $acc['culprits'], 'methods' => $acc['methods'], 'evidence' => $acc['evidence'], 'pick' => $acc['pick']],
        'attempts' => (int)($state['attempts'] ?? 0),
        'solved' => !empty($state['solved_at']),
        'gaveUp' => !empty($state['gave_up']),
        'score' => $state['score'] ?? null,
        'solution' => $done ? $d['solution'] : null,
        'board' => $state['board'],
        'rev' => (int)($state['rev'] ?? 0),
    ];
}

function cf_score(array $state): int {
    $h = array_sum(array_map('intval', $state['hints'] ?: []));
    return max(10, 100 - 8 * $h - 10 * (int)($state['attempts'] ?? 0));
}

// ---------------------------------------------------------------- pages

function cf_index(): void {
    $list = array_filter(array_keys(CASEFILES), 'cf_visible_case');
    page_start(['title' => 'Case Files – hard printable detective cases with a digital evidence room', 'path' => '/case-files', 'description' => 'Case Files are our hardest detective games: a printable police dossier with sealed envelopes, plus an online evidence drive with camera footage, phone data and an investigation board with red string.', 'noindex' => !$list]);
    echo '<section class="wrap"><p class="eyebrow">Case Files</p><h1>Case Files – for serious detectives</h1><p class="lead">A printed police dossier with suspect profiles, interrogations and sealed envelopes – and an online investigation room with camera footage, a seized phone and an evidence board with red string. Hard. Really hard.</p><div class="cf-grid">';
    foreach ($list as $slug) {
        $d = cf_data($slug);
        echo '<a class="cf-card" href="/case-files/' . e($slug) . '"><img src="' . e($d['img']) . 'cover.jpg" alt="" loading="lazy" onerror="this.remove()"><div><span class="cf-no">' . e($d['case_no']) . '</span><h2>' . e($d['title']) . '</h2><p>' . e($d['tagline']) . '</p><p class="small">' . e($d['level']) . ' · ' . e($d['players']) . ' players · ' . e($d['hours']) . ' hours</p></div></a>';
    }
    echo '</div></section>';
    page_end();
}

function cf_landing(string $slug): void {
    if (!cf_visible_case($slug) || !($d = cf_data($slug))) { not_found(); return; }
    $u = current_user();
    page_start(['title' => $d['title'] . ' – Case File ' . $d['case_no'] . ' (hard detective game)', 'path' => '/case-files/' . $slug, 'description' => $d['teaser'], 'og_image' => $d['img'] . 'cover.jpg', 'noindex' => !empty(CASEFILES[$slug]['draft'])]);
    echo '<link rel="stylesheet" href="/assets/css/casefile.css?v=9">';
    echo '<section class="wrap cf-land"><div class="cf-hero"><img src="' . e($d['img']) . 'cover.jpg" alt="" onerror="this.remove()"><div>';
    echo '<p class="eyebrow">Case File · ' . e($d['case_no']) . '</p><h1>' . e($d['title']) . '</h1><p class="lead">' . e($d['teaser']) . '</p>';
    echo '<p class="cf-facts"><span>🔥 ' . e($d['level']) . '</span><span>👥 ' . e($d['players']) . ' players</span><span>⏱ ' . e($d['hours']) . ' hours</span><span>🖨 Print + online</span></p>';
    echo '<p><a class="btn btn-big" href="/case-files/' . e($slug) . '/room">' . ($u ? 'Enter the investigation room' : 'Sign in and enter the investigation room') . '</a> <a class="btn btn-ghost" href="/case-files/' . e($slug) . '/dossier">Print the dossier (PDF)</a></p>';
    echo '</div></div><div class="cf-how"><div><h3>1 · Print the dossier</h3><p>' . e(ucfirst($d['env_a_desc'] ?? 'suspect profiles, first statements, the cloakroom log and the floor plan')) . ' go in envelope A. Envelopes B and C stay sealed until the evidence drive tells you to open them.</p></div>';
    echo '<div><h3>2 · Open the evidence drive</h3><p>Enter the access code from your dossier. Camera footage, the security system and the victim\'s phone are waiting – but two of them are locked.</p></div>';
    echo '<div><h3>3 · Build your board</h3><p>Pin suspects and evidence to the wall, connect them with red string, rule people out. Invite your team – everyone sees the same board.</p></div>';
    echo '<div><h3>4 · Make the accusation</h3><p>Who did it, ' . e($d['how_desc'] ?? 'how they got into the vault') . ' – and the four pieces of evidence that prove it. All three must be right.</p></div></div></section>';
    page_end();
}

function cf_room(string $slug): void {
    if (!cf_visible_case($slug) || !($d = cf_data($slug))) { not_found(); return; }
    $u = current_user();
    if (!$u) redirect('/login?next=' . rawurlencode('/case-files/' . $slug . '/room'));
    cf_migrate();
    $uid = (int)$u['id'];
    $err = '';
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        csrf_check();
        if (!empty($_POST['restart']) && ($_POST['sure'] ?? '') === 'yes' && cf_team_of($uid, $slug)) {
            cf_new_team($uid, $slug);
            log_event('casefile_restart', $slug);
            redirect('/case-files/' . $slug . '/room');
        }
        if (cf_norm((string)($_POST['code'] ?? '')) === cf_norm($d['access_code'])) {
            if (!cf_team_of($uid, $slug)) cf_new_team($uid, $slug);
            log_event('casefile_code', $slug);
            redirect('/case-files/' . $slug . '/room');
        }
        $err = 'That access code is not valid for this case. Check the access card in envelope A.';
    }
    $team = cf_team_of($uid, $slug);
    page_start(['title' => $d['title'] . ' – investigation room', 'path' => '/case-files/' . $slug . '/room', 'noindex' => true]);
    echo '<link rel="stylesheet" href="/assets/css/casefile.css?v=9">';
    if (!$team) {
        echo '<section class="wrap narrow cf-gate"><p class="eyebrow">Case File · ' . e($d['case_no']) . '</p><h1>Evidence drive – access</h1><p>Enter the access code printed on the access card in envelope A.</p>';
        if ($err) echo '<p class="cf-err">' . e($err) . '</p>';
        echo '<form method="post">' . csrf_field() . '<input class="cf-code" name="code" autocomplete="off" placeholder="XXX-XXXX-XXXX" required> <button class="btn">Open the drive</button></form>';
        echo '<p class="small">No dossier yet? <a href="/case-files/' . e($slug) . '/dossier">Print it here</a> – the code is on the access card.</p></section>';
        page_end(); return;
    }
    $state = cf_state($team);
    $boot = ['slug' => $slug, 'title' => $d['title'], 'caseNo' => $d['case_no'], 'team' => $team, 'teamNames' => cf_team_names($team), 'csrf' => csrf_token(), 'data' => cf_payload($d, $state)];
    echo '<div id="cf-app" class="cf-app"></div><script>window.CF=' . json_encode($boot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script><script src="/assets/js/casefile.js?v=9"></script>';
    echo '<section class="wrap narrow cf-restart"><details><summary>Start the case again</summary><form method="post">' . csrf_field() . '<input type="hidden" name="restart" value="1"><label class="check"><input type="checkbox" name="sure" value="yes" required> Yes – start a fresh investigation. Your current board, unlocked files and score are left behind, and your team will need the new invite link.</label> <button class="btn btn-ghost">Start again</button></form></details></section>';
    page_end();
}

function cf_join(string $slug, string $code): void {
    if (!cf_visible_case($slug) || !cf_data($slug)) { not_found(); return; }
    $u = current_user();
    if (!$u) redirect('/login?next=' . rawurlencode('/case-files/' . $slug . '/join/' . $code));
    cf_migrate();
    $st = db()->prepare('SELECT code FROM cf_team WHERE code = ? AND slug = ?'); $st->execute([strtoupper($code), $slug]);
    if (!$st->fetchColumn()) { not_found(); return; }
    db()->prepare('DELETE FROM cf_member WHERE user_id = ? AND slug = ?')->execute([(int)$u['id'], $slug]);
    db()->prepare('INSERT INTO cf_member (user_id, slug, team, joined_at) VALUES (?,?,?,?)')->execute([(int)$u['id'], $slug, strtoupper($code), now()]);
    log_event('casefile_join', $slug);
    redirect('/case-files/' . $slug . '/room');
}

function cf_api(string $slug): void {
    header('Content-Type: application/json');
    $out = function (array $a, int $code = 200) { http_response_code($code); echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; };
    if (!cf_visible_case($slug) || !($d = cf_data($slug)) || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') $out(['error' => 'not found'], 404);
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) $out(['error' => 'Your session expired – reload the page.'], 400);
    $u = current_user(); if (!$u) $out(['error' => 'Please sign in again.'], 401);
    $team = cf_team_of((int)$u['id'], $slug); if (!$team) $out(['error' => 'No access.'], 403);
    $state = cf_state($team);
    $act = (string)($_POST['action'] ?? '');
    $full = fn(array $extra = []) => $out($extra + ['data' => cf_payload($d, cf_state($team)), 'teamNames' => cf_team_names($team)]);

    if ($act === 'poll') {
        if ((int)($_POST['rev'] ?? -1) === (int)$state['rev'] && (string)($_POST['un'] ?? '') === implode(',', $state['unlocked'])) $out(['same' => true]);
        $full();
    }
    if ($act === 'unlock') {
        $lock = (string)($_POST['lock'] ?? '');
        if (!isset($d['locks'][$lock])) $out(['error' => 'Unknown lock.'], 400);
        $L = $d['locks'][$lock];
        if (!empty($L['note'])) {
            // Case Note: the right conclusion AND a piece of evidence that supports it.
            $ch = (int)($_POST['choice'] ?? -1); $ev = (string)($_POST['ev'] ?? '');
            if ($ch !== (int)$L['note']['answer']) $out(['ok' => false, 'msg' => 'ERROR – that conclusion does not fit the evidence. Think again.']);
            if (!in_array($ev, $L['note']['evidence'], true)) $out(['ok' => false, 'msg' => 'ERROR – right idea, but that evidence does not prove it. Which document shows it?']);
        } else {
            $ok = in_array(cf_norm((string)($_POST['answer'] ?? '')), array_map('cf_norm', $L['answers']), true);
            if (!$ok) $out(['ok' => false, 'msg' => 'Access denied.']);
        }
        if (!in_array($lock, $state['unlocked'], true)) { $state['unlocked'][] = $lock; cf_save($team, ['unlocked' => $state['unlocked'], 'rev' => $state['rev'] + 1]); log_event('casefile_unlock', $slug . ':' . $lock); }
        $full(['ok' => true, 'msg' => $d['locks'][$lock]['after']]);
    }
    if ($act === 'hint') {
        $stage = (string)($_POST['stage'] ?? '');
        if (!isset($d['hints'][$stage])) $out(['error' => 'Unknown stage.'], 400);
        $n = (int)($state['hints'][$stage] ?? 0);
        if ($n < count($d['hints'][$stage])) { $state['hints'][$stage] = ++$n; cf_save($team, ['hints' => $state['hints'], 'rev' => ++$state['rev']]); }
        $out(['hints' => array_slice($d['hints'][$stage], 0, $n), 'total' => count($d['hints'][$stage]), 'used' => $state['hints'], 'rev' => (int)$state['rev']]);
    }
    if ($act === 'hints') {
        $r = [];
        foreach ($d['hints'] as $stage => $hs) $r[$stage] = array_slice($hs, 0, (int)($state['hints'][$stage] ?? 0));
        $out(['hints' => $r]);
    }
    if ($act === 'board') {
        $b = json_decode((string)($_POST['board'] ?? ''), true);
        if (!is_array($b) || strlen((string)$_POST['board']) > 60000) $out(['error' => 'Board too large.'], 400);
        cf_save($team, ['board' => $b, 'rev' => $state['rev'] + 1]);
        $out(['ok' => true, 'rev' => $state['rev'] + 1]);
    }
    if ($act === 'accuse') {
        if (!empty($state['solved_at']) || !empty($state['gave_up'])) $full();
        $a = $d['accuse']['answer'];
        $culprit = (string)($_POST['culprit'] ?? ''); $method = (string)($_POST['method'] ?? '');
        $ev = array_values(array_unique(array_filter(explode(',', (string)($_POST['evidence'] ?? '')))));
        if (count($ev) !== (int)$d['accuse']['pick']) $out(['ok' => false, 'msg' => 'Choose exactly ' . (int)$d['accuse']['pick'] . ' pieces of evidence.']);
        $state['attempts'] = (int)$state['attempts'] + 1;
        $evOk = !array_diff($a['must'], $ev) && !array_diff($ev, $a['valid']);
        foreach ($a['one_of'] as $grp) if (!array_intersect($grp, $ev)) $evOk = false;
        if ($culprit !== $a['culprit']) $msg = $d['feedback']['culprit_wrong'];
        elseif ($method !== $a['method']) $msg = $d['feedback']['method_wrong'];
        elseif (!$evOk) $msg = $d['feedback']['evidence_wrong'];
        else {
            $state['attempts']--; // the winning accusation is free
            $score = cf_score($state);
            cf_save($team, ['solved_at' => now(), 'score' => $score, 'attempts' => $state['attempts'], 'rev' => $state['rev'] + 1]);
            log_event('casefile_solved', $slug);
            $full(['ok' => true, 'msg' => $d['feedback']['solved']]);
        }
        cf_save($team, ['attempts' => $state['attempts'], 'rev' => $state['rev'] + 1]);
        log_event('casefile_wrong', $slug);
        $out(['ok' => false, 'msg' => $msg, 'attempts' => $state['attempts'], 'rev' => $state['rev'] + 1]);
    }
    if ($act === 'giveup') {
        if (empty($state['solved_at'])) { cf_save($team, ['gave_up' => 1, 'rev' => $state['rev'] + 1]); log_event('casefile_giveup', $slug); }
        $full();
    }
    if ($act === 'newteam') { cf_new_team((int)$u['id'], $slug); $out(['ok' => true]); }
    $out(['error' => 'Unknown action.'], 400);
}

function cf_dossier(string $slug): void {
    if (!cf_visible_case($slug) || !cf_data($slug)) { not_found(); return; }
    $pdf = __DIR__ . '/../assets/casefiles/' . $slug . '.pdf';
    if (!is_file($pdf)) { not_found(); return; }
    log_event('casefile_pdf', $slug);
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="6clues-case-file-' . $slug . '.pdf"');
    readfile($pdf);
}
