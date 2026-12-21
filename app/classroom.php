<?php
/**
 * Six Clues Classroom: a teacher sets up a class once, pupils get class accounts (first name + 4-digit PIN,
 * no email – safe for under-13s) and every lesson the teacher picks a case for the whole class.
 * Pupils solve on their own device: open clues, accuse, tick the clues that PROVE it and explain why in a
 * sentence (evidence-based reasoning is scored). The teacher's screen is projector-safe (no answers shown)
 * until "Reveal". Then: podium, the class league, printable certificates and a lesson sheet.
 * Teacher access = a secret key (cookie + bookmarkable link); if signed in, classes are also tied to the account.
 */

const CLS_EV_BONUS = 10;   // points per correctly ticked proof clue (max 2)

function classroom_migrate(PDO $pdo, string $id, string $engine): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS classes (
        code VARCHAR(8) NOT NULL PRIMARY KEY, name VARCHAR(60) NOT NULL, tkey VARCHAR(40) NOT NULL,
        user_id INT NULL, age VARCHAR(10) NULL, created_at DATETIME NOT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS class_pupils (
        id $id, class_code VARCHAR(8) NOT NULL, name VARCHAR(30) NOT NULL, pin VARCHAR(4) NOT NULL, created_at DATETIME NOT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS class_rounds (
        id $id, class_code VARCHAR(8) NOT NULL, slug VARCHAR(100) NOT NULL, started_at DATETIME NOT NULL, revealed_at DATETIME NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS class_plays (
        id $id, round_id INT NOT NULL, pupil_id INT NOT NULL, clues TINYINT NOT NULL DEFAULT 1, started_at DATETIME NOT NULL,
        answered_at DATETIME NULL, guess VARCHAR(255) NULL, correct TINYINT NULL, points INT NULL, ms INT NULL,
        evidence VARCHAR(20) NULL, ev_ok TINYINT NULL, reason VARCHAR(400) NULL
    )$engine");
    $pdo->exec('CREATE INDEX IF NOT EXISTS class_pupils_c ON class_pupils (class_code)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS class_rounds_c ON class_rounds (class_code)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS class_plays_r ON class_plays (round_id)');
}

// ---------- lookups ----------
function cls(string $code): ?array { $st = db()->prepare('SELECT * FROM classes WHERE code = ?'); $st->execute([strtoupper($code)]); return $st->fetch() ?: null; }
function cls_need(string $code): array { $c = cls($code); if (!$c) { http_response_code(404); page_start(['title' => 'Class not found', 'noindex' => true]); echo '<section class="wrap narrow"><h1>Class not found</h1><p>Check the code with your teacher. <a href="/class">Try again</a>.</p></section>'; page_end(); exit; } return $c; }
function cls_pupils(string $code): array { $st = db()->prepare('SELECT * FROM class_pupils WHERE class_code = ? ORDER BY name'); $st->execute([$code]); return $st->fetchAll(); }
function cls_round(string $code): ?array { $st = db()->prepare('SELECT * FROM class_rounds WHERE class_code = ? ORDER BY id DESC LIMIT 1'); $st->execute([$code]); return $st->fetch() ?: null; }
function cls_round_by_id(string $code, int $id): ?array { $st = db()->prepare('SELECT * FROM class_rounds WHERE class_code = ? AND id = ?'); $st->execute([$code, $id]); return $st->fetch() ?: null; }
function cls_plays(int $rid): array { $st = db()->prepare('SELECT * FROM class_plays WHERE round_id = ?'); $st->execute([$rid]); $o = []; foreach ($st->fetchAll() as $p) $o[(int)$p['pupil_id']] = $p; return $o; }
function cls_new_code(string $table, string $col, int $n): string {
    $a = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    do { $c = ''; for ($i = 0; $i < $n; $i++) $c .= $a[random_int(0, strlen($a) - 1)]; $st = db()->prepare("SELECT 1 FROM $table WHERE $col = ?"); $st->execute([$c]); } while ($st->fetchColumn());
    return $c;
}
function cls_pin(): string { return str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT); }
function cls_clean_name(string $s): string { return mb_substr(trim((string)preg_replace('/\s+/u', ' ', preg_replace('/[^\p{L}\p{N} \'.\-]/u', '', $s))), 0, 24); }
function cls_add_pupil(string $code, string $name): ?array {
    $name = cls_clean_name($name); if ($name === '') return null;
    $taken = array_map('mb_strtolower', array_column(cls_pupils($code), 'name'));
    $base = $name; $i = 2; while (in_array(mb_strtolower($name), $taken, true)) $name = $base . ' ' . $i++;
    db()->prepare('INSERT INTO class_pupils (class_code, name, pin, created_at) VALUES (?,?,?,?)')->execute([$code, $name, cls_pin(), now()]);
    $st = db()->prepare('SELECT * FROM class_pupils WHERE class_code = ? AND name = ?'); $st->execute([$code, $name]); return $st->fetch() ?: null;
}

/** Clue numbers (1–6) the solution's proof leans on. */
function cls_proof_clues(array $m): array {
    $t = implode(' ', (array)($m['solution']['proof'] ?? []));
    $n = [];
    if (preg_match_all('/clues?\s+((?:\d(?:\s*(?:,|and|&|–|-)\s*)?)+)/i', $t, $mm)) foreach ($mm[1] as $g) foreach (preg_split('/\D+/', $g, -1, PREG_SPLIT_NO_EMPTY) as $d) if ($d >= 1 && $d <= 6) $n[(int)$d] = 1;
    $n = array_keys($n); sort($n); return $n;
}

/** Cases offered to teachers, grouped by age. Under 11s get no murders. */
function cls_case_groups(): array {
    $g = ['8-11' => [], '11-14' => [], '14+' => []];
    foreach (mysteries() as $m) {
        $lv = (int)$m['level']; $murder = stripos($m['crime'], 'murder') !== false;
        if ($lv === 1 && !$murder) $g['8-11'][] = $m;
        if ($lv <= 2) $g['11-14'][] = $m;
        $g['14+'][] = $m;
    }
    return $g;
}
const CLS_AGES = ['8-11' => 'Ages 8–11 · thefts, pranks and sabotage (no murders)', '11-14' => 'Ages 11–14 · level 1–2', '14+' => 'Ages 14+ · all cases incl. level 3'];

// ---------- who is who ----------
function cls_teacher_ok(array $c): bool {
    $k = (string)($_GET['k'] ?? '');
    if ($k !== '' && hash_equals($c['tkey'], $k)) { setcookie('sc_t_' . $c['code'], $k, ['expires' => time() + 400 * 86400, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']); $_COOKIE['sc_t_' . $c['code']] = $k; return true; }
    if (hash_equals($c['tkey'], (string)($_COOKIE['sc_t_' . $c['code']] ?? ''))) return true;
    $u = current_user();
    return ($u && $c['user_id'] && (int)$u['id'] === (int)$c['user_id']) || is_admin();
}
function cls_teacher_need(string $code): array {
    $c = cls_need($code);
    if (!cls_teacher_ok($c)) { http_response_code(403); page_start(['title' => 'Teacher page', 'noindex' => true]); echo '<section class="wrap narrow"><h1>This is the teacher’s page</h1><p>Open it with the teacher link you got when you created the class, or sign in with the account that created it. Pupils join at <a href="/class/' . e($c['code']) . '">6clues.com/class/' . e($c['code']) . '</a>.</p></section>'; page_end(); exit; }
    return $c;
}
function cls_teacher_url(array $c): string { return url('/class/' . $c['code'] . '/teacher?k=' . $c['tkey']); }
function cls_me(array $c): ?array {
    $v = (string)($_COOKIE['sc_p_' . $c['code']] ?? '');
    if (!preg_match('/^(\d+)\.([a-f0-9]{16})$/', $v, $mm)) return null;
    $st = db()->prepare('SELECT * FROM class_pupils WHERE id = ? AND class_code = ?'); $st->execute([(int)$mm[1], $c['code']]);
    $p = $st->fetch();
    return $p && hash_equals(cls_sig($p), $mm[2]) ? $p : null;
}
function cls_sig(array $p): string { return substr(hash_hmac('sha256', 'pupil:' . $p['id'] . ':' . $p['pin'], app_secret()), 0, 16); }
function cls_login(array $c, ?array $p): void {
    setcookie('sc_p_' . $c['code'], $p ? $p['id'] . '.' . cls_sig($p) : '', ['expires' => $p ? time() + 200 * 86400 : 1, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']);
}
function cls_my_classes(): array {
    $codes = [];
    foreach ($_COOKIE as $k => $v) if (preg_match('/^sc_t_([A-Z0-9]{6})$/', (string)$k, $mm)) $codes[] = $mm[1];
    $out = [];
    if ($u = current_user()) { $st = db()->prepare('SELECT * FROM classes WHERE user_id = ? ORDER BY created_at DESC'); $st->execute([$u['id']]); foreach ($st->fetchAll() as $c) $out[$c['code']] = $c; }
    foreach ($codes as $cd) if (($c = cls($cd)) && hash_equals($c['tkey'], (string)$_COOKIE['sc_t_' . $cd])) $out[$c['code']] = $c;
    return array_values($out);
}

// ---------- scoring ----------
function cls_rank_round(array $pupils, array $plays): array {
    $rows = [];
    foreach ($pupils as $p) { $pl = $plays[(int)$p['id']] ?? null; $rows[] = ['p' => $p, 'pl' => $pl]; }
    usort($rows, function ($a, $b) {
        $pa = $a['pl'] && $a['pl']['answered_at'] ? (int)$a['pl']['points'] : -1; $pb = $b['pl'] && $b['pl']['answered_at'] ? (int)$b['pl']['points'] : -1;
        if ($pa !== $pb) return $pb <=> $pa;
        return ((int)($a['pl']['ms'] ?? PHP_INT_MAX)) <=> ((int)($b['pl']['ms'] ?? PHP_INT_MAX));
    });
    return $rows;
}
function cls_league(string $code): array {
    $st = db()->prepare('SELECT cp.pupil_id, SUM(COALESCE(cp.points,0)) pts, SUM(CASE WHEN cp.correct = 1 THEN 1 ELSE 0 END) solved, COUNT(cp.answered_at) played
        FROM class_plays cp JOIN class_rounds r ON r.id = cp.round_id WHERE r.class_code = ? AND r.revealed_at IS NOT NULL GROUP BY cp.pupil_id');
    $st->execute([$code]); $by = []; foreach ($st->fetchAll() as $r) $by[(int)$r['pupil_id']] = $r;
    $rows = [];
    foreach (cls_pupils($code) as $p) { $r = $by[(int)$p['id']] ?? ['pts' => 0, 'solved' => 0, 'played' => 0]; $rows[] = ['name' => $p['name'], 'pts' => (int)$r['pts'], 'solved' => (int)$r['solved'], 'played' => (int)$r['played']]; }
    usort($rows, fn($a, $b) => [$b['pts'], $b['solved']] <=> [$a['pts'], $a['solved']]);
    return $rows;
}
function cls_rank_title(int $solved): string {
    return $solved >= 10 ? 'Chief Inspector' : ($solved >= 6 ? 'Inspector' : ($solved >= 3 ? 'Detective Sergeant' : ($solved >= 1 ? 'Detective' : 'Trainee detective')));
}
function cls_mins(?int $ms): string { if (!$ms) return '–'; $s = (int)round($ms / 1000); return intdiv($s, 60) . ':' . str_pad((string)($s % 60), 2, '0', STR_PAD_LEFT); }

// ====================================================================================
// Teacher: /classroom – what it is + create a class
// ====================================================================================
function classroom_home(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        csrf_check();
        $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 60) ?: 'My class';
        $age = array_key_exists((string)($_POST['age'] ?? ''), CLS_AGES) ? (string)$_POST['age'] : '11-14';
        $slug = (string)($_POST['slug'] ?? '');
        $code = cls_new_code('classes', 'code', 6); $u = current_user();
        db()->prepare('INSERT INTO classes (code, name, tkey, user_id, age, created_at) VALUES (?,?,?,?,?,?)')->execute([$code, $name, bin2hex(random_bytes(12)), $u['id'] ?? null, $age, now()]);
        foreach (preg_split('/[\r\n,;]+/', (string)($_POST['pupils'] ?? '')) as $n) cls_add_pupil($code, $n);
        if (mystery($slug)) db()->prepare('INSERT INTO class_rounds (class_code, slug, started_at) VALUES (?,?,?)')->execute([$code, $slug, now()]);
        if (function_exists('log_event')) log_event('class_created', $code);
        $c = cls($code);
        redirect('/class/' . $code . '/teacher?k=' . $c['tkey'] . '&new=1');
    }
    $mine = cls_my_classes();
    $groups = cls_case_groups();
    page_start(['title' => 'Detective Games for Schools – Class Mysteries, Escape Rooms & Group Cases (Free)',
        'description' => 'Everything for teachers in one place: a live whole-class mystery with leaderboard and certificates, escape rooms for the whiteboard, group case files for a double lesson, printable mysteries and true-story cases for history. Free.',
        'path' => '/classroom',
        'jsonld' => [['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], cls_faq())]]]);
    ?>
<section class="wrap cls">
  <p class="kicker">Six Clues for schools · free</p>
  <h1>Detective games for the classroom</h1>
  <p class="lead">Everything for teachers in one place: a live mystery the whole class solves at once, escape rooms for the whiteboard, case files for group work over a double lesson, printable cases and true stories for history. Logic, close reading and arguing with evidence – disguised as a crime to solve.</p>
  <?php if ((int)date('n') === 12): ?><p class="cls-pinbox">🎄 <b>Last lessons before Christmas?</b> See our <a href="/christmas-classroom-activities">Christmas classroom activities</a> – festive escape rooms for the board and a Christmas mystery for the whole class.</p><?php endif; ?>
  <?php if ((int)date('n') === 1 || ((int)date('n') === 12 && (int)date('j') >= 20)): ?><p class="cls-pinbox">❄️ <b>First lessons back after the holidays?</b> See our <a href="/new-year-classroom-activities">New Year and January classroom activities</a> – winter escape rooms for the board and a class mystery with a live leaderboard.</p><?php endif; ?>
  <nav class="cls-chips" aria-label="For teachers">
    <a href="#live">🏫 Whole-class mystery <small>live · leaderboard</small></a>
    <a href="#escape">🔐 Escape rooms <small>on the board</small></a>
    <a href="#groups">🗂 Group case files <small>double lesson</small></a>
    <a href="#print">🖨 Print &amp; play <small>no devices</small></a>
    <a href="#history">📜 True stories <small>history</small></a>
    <a href="#pairs">👥 Pair work <small>2 devices</small></a>
  </nav>
  <h2 id="live">The whole class solves a mystery – you just press start</h2>
  <p>Pick a case, put the join code on the board and every pupil solves it on their own device. They don’t just guess: they have to <b>tick the clues that prove it and explain why in one sentence</b>. You get a live leaderboard, a winner, printable certificates and a ready-made lesson sheet.</p>
  <div class="cls-steps">
    <div><b>1</b><h3>Create the class</h3><p>Give it a name and pick a case. Paste your pupil list if you like – or let pupils add themselves.</p></div>
    <div><b>2</b><h3>Show the code</h3><p>Pupils go to <b>6clues.com/class</b>, type the code and pick their name. No emails, just a 4-digit PIN.</p></div>
    <div><b>3</b><h3>Reveal &amp; print</h3><p>Your screen shows who is working – never the answers. Press <i>Reveal</i> for the podium, then print certificates.</p></div>
  </div>
  <?php if ($mine): ?>
  <div class="cls-card"><h2>Your classes</h2><ul class="cls-list"><?php foreach ($mine as $c): ?><li><a class="btn btn-ghost" href="/class/<?= e($c['code']) ?>/teacher"><?= e($c['name']) ?></a> <span class="muted small">code <?= e($c['code']) ?></span></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="post" class="cls-card cls-create" id="create">
    <?= csrf_field() ?>
    <h2>Create a class <small class="muted">– takes 1 minute</small></h2>
    <label>Class name <input name="name" maxlength="60" placeholder="e.g. 6B or Year 7 English" required></label>
    <label>Age group
      <select name="age" id="cls-age"><?php foreach (CLS_AGES as $k => $t): ?><option value="<?= e($k) ?>"<?= $k === '11-14' ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></label>
    <label>Today’s case
      <select name="slug" id="cls-case">
      <?php foreach ($groups as $k => $ms): ?><optgroup label="<?= e(CLS_AGES[$k]) ?>" data-age="<?= e($k) ?>"><?php foreach ($ms as $m): ?><option value="<?= e($m['slug']) ?>"><?= e($m['title']) ?> – <?= e($m['crime']) ?>, level <?= (int)$m['level'] ?></option><?php endforeach; ?></optgroup><?php endforeach; ?>
      </select></label>
    <label>Pupils <small class="muted">(optional – one first name per line. You can also let pupils add themselves.)</small>
      <textarea name="pupils" rows="5" placeholder="Ada&#10;Ben&#10;Chloe"></textarea></label>
    <button class="btn btn-big">Create class</button>
    <p class="small muted">Free. Pupils only ever give a first name or nickname – no email, no personal data. <?= current_user() ? 'The class is saved to your account.' : '<a href="/login?next=/classroom">Sign in</a> first if you want the class saved to your account (optional).' ?></p>
  </form>
  <div class="cls-why">
    <h2>What pupils practise</h2>
    <ul>
      <li><b>Inference and evidence:</b> every statement can be true or false – pupils must find the facts that hold up.</li>
      <li><b>Close reading:</b> times, names and small details in witness statements decide the case.</li>
      <li><b>Argument writing:</b> after accusing, they justify it in one sentence – and get points for picking the right proof.</li>
      <li><b>Thinking before guessing:</b> the fewer clues they open, the more points – but a wrong guess scores nothing.</li>
    </ul>
  </div>
  <?php cls_hub_sections(); ?>
  <div class="cls-faq"><h2>Questions from teachers</h2><?php foreach (cls_faq() as [$q, $a]): ?><details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?></div>
</section>
<script>
(function(){var a=document.getElementById('cls-age'),s=document.getElementById('cls-case');function f(){var v=a.value,first=null;s.querySelectorAll('optgroup').forEach(function(g){var on=g.dataset.age===v;g.hidden=!on;g.disabled=!on;if(on&&!first)first=g.querySelector('option');});if(first&&(s.selectedOptions[0]||{}).parentNode&&s.selectedOptions[0].parentNode.disabled)s.value=first.value;}a.addEventListener('change',f);f();})();
</script>
<?php
    page_end();
}
/** Curated school content from every part of the site. */
const CLS_GN = ['the-dinosaur-egg' => '8+', 'the-burnt-showstopper' => '9+', 'the-christmas-market-cash-box' => '9+', 'the-glass-wall' => '11+', 'the-silicon-mole' => '11+',
    'the-empty-frame' => '11+', 'the-silent-stradivarius' => '11+', 'still-water' => '12+', 'the-blue-folder' => '13+', 'the-white-silence' => '14+'];
const CLS_ESC_HISTORY = ['the-codebreakers-hut', 'the-castle-under-siege', 'the-sealed-tomb', 'the-speakeasy-raid', 'the-berlin-safehouse', 'the-jaguar-temple', 'the-venetian-masquerade', 'the-last-airship', 'the-alchemists-attic'];
function cls_hub_sections(): void {
    $rooms = escape_rooms(); $u = current_user(); $prog = $u ? user_progress((int)$u['id']) : [];
    $eg = function (array $slugs) use ($rooms) { $h = ''; foreach ($slugs as $s) if (isset($rooms[$s])) $h .= escape_card($s, $rooms[$s]); return $h ? '<div class="grid">' . $h . '</div>' : ''; };
    $mg = fn(array $ms) => $ms ? '<div class="grid">' . implode('', array_map(fn($m) => mystery_card($m, $prog), $ms)) . '</div>' : '';
    $solo = array_keys(array_filter($rooms, fn($r) => empty($r['partner'])));
    $young = array_values(array_filter($solo, fn($s) => (int)($rooms[$s]['level'] ?? 1) === 1));
    $older = array_values(array_filter($solo, fn($s) => (int)($rooms[$s]['level'] ?? 1) >= 2 && !in_array($s, CLS_ESC_HISTORY, true)));
    $pairs = array_keys(array_filter($rooms, fn($r) => !empty($r['partner'])));
    $gn = []; foreach (CLS_GN as $s => $age) if (($c = gn_case($s)) && in_array($s, gn_slugs(), true)) $gn[] = [$c, $age];
    $kidsPrint = array_slice(array_values(array_filter(mysteries(), fn($m) => (int)$m['level'] === 1 && stripos($m['crime'], 'murder') === false)), 0, 6);
    $true = array_values(array_filter(mysteries(), fn($m) => !empty($m['true_story'])));
    ?>
  <section class="cls-sec" id="escape">
    <h2>🔐 Escape rooms on the whiteboard</h2>
    <p>Put a room on the board and let the class vote on every move – one pupil drives the mouse. 30–60 minutes. Great for the last lesson before a holiday.</p>
    <h3>Ages 7–11</h3><?= $eg(array_slice($young, 0, 6)) ?>
    <h3>Ages 11+</h3><?= $eg(array_slice($older, 0, 6)) ?>
    <p><a href="/classroom-escape-room">All classroom escape rooms →</a></p>
  </section>
  <section class="cls-sec" id="groups">
    <h2>🗂 Group case files – a double lesson of real detective work</h2>
    <p>Our Game Night cases aren’t only for evenings. Split the class into groups of 3–6: each group gets the case file (print it or play on one screen per group) and works through witness statements, documents and evidence in rounds. 60–120 minutes – split over two lessons if you like. Ages are our suggestion.</p>
    <?php if ($gn): ?><div class="grid"><?php foreach ($gn as [$c, $age]): ?><div class="cls-agewrap"><span class="cls-age"><?= e($age) ?></span><?= gn_card($c, $u) ?></div><?php endforeach; ?></div><?php endif; ?>
    <p><a href="/game-night">All Game Night cases →</a></p>
  </section>
  <section class="cls-sec" id="print">
    <h2>🖨 Print &amp; play – no devices needed</h2>
    <p>Every one of our <?= count(mysteries()) ?> mysteries prints as six clue posters. Hang them around the classroom (or the school yard) and let teams walk from clue to clue. Level 1 cases without murders, good from age 8:</p>
    <?= $mg($kidsPrint) ?>
    <p><a href="/murder-mystery-for-kids">More cases for kids →</a> · <a href="/printable-murder-mystery-games">All printable games →</a></p>
  </section>
  <?php if ($true): ?>
  <section class="cls-sec" id="history">
    <h2>📜 True stories – for history lessons</h2>
    <p>These cases are inspired by real historical crimes. After solving, pupils guess which real case it was, compare the fiction with the facts and follow the sources. A natural start for source criticism.</p>
    <?= $mg($true) ?>
    <h3>Escape rooms set in the past</h3>
    <?= $eg(CLS_ESC_HISTORY) ?>
  </section>
  <?php endif; ?>
  <?php if ($pairs): ?>
  <section class="cls-sec" id="pairs">
    <h2>👥 Pair work – two devices, one solution</h2>
    <p>In our partner rooms each pupil only sees half of the clues. They have to talk, describe and explain to each other to get out – communication practice that doesn’t feel like it. Every mystery can also be played in pairs: press <i>With a partner</i> on any case.</p>
    <?= $eg($pairs) ?>
  </section>
  <?php endif; ?>
<?php
}
function cls_faq(): array {
    return [
        ['Do pupils need an account or email?', 'No email. You create the class, and each pupil picks their first name and gets a 4-digit PIN. That is their class account: their points and detective rank build up lesson after lesson.'],
        ['How long does a case take?', 'Most cases take 15–25 minutes, plus 10 minutes to reveal and discuss the solution with the lesson sheet.'],
        ['Can pupils copy from each other or from the board?', 'Your teacher screen only shows who is working and who has answered – never the answers. Results appear when you press Reveal.'],
        ['Which age is it for?', 'From about 8 years. For ages 8–11 we only offer cases about thefts, pranks and sabotage – no murders.'],
        ['What does it cost?', 'Nothing. Six Clues Classroom is free.'],
    ];
}

/** /class – pupils type the code */
function class_enter(): void {
    $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($_GET['code'] ?? '')));
    if ($code !== '') { if (cls($code)) redirect('/class/' . $code); flash('No class with that code – check it with your teacher.'); }
    page_start(['title' => 'Join your class', 'path' => '/class', 'description' => 'Pupils: type the class code from your teacher to join your class detective game on Six Clues.']);
    ?>
<section class="wrap narrow cls cls-enter">
  <h1>Join your class</h1>
  <form method="get" action="/class" class="cls-card"><label>Class code from your teacher<input name="code" maxlength="6" autocomplete="off" autocapitalize="characters" class="cls-codein" required autofocus></label><button class="btn btn-big">Join</button></form>
  <p class="small muted">Are you a teacher? <a href="/classroom">Create a class here</a> – it’s free.</p>
</section>
<?php
    page_end();
}

// ====================================================================================
// Pupils: /class/CODE
// ====================================================================================
function class_pupil(string $code): void {
    $c = cls_need($code); $code = $c['code'];
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $me = cls_me($c);
    if ($method === 'POST') {
        csrf_check();
        $do = (string)($_POST['do'] ?? '');
        if ($do === 'login') {
            $st = db()->prepare('SELECT * FROM class_pupils WHERE id = ? AND class_code = ?'); $st->execute([(int)($_POST['pupil'] ?? 0), $code]); $p = $st->fetch();
            if ($p && hash_equals($p['pin'], trim((string)($_POST['pin'] ?? '')))) { cls_login($c, $p); redirect('/class/' . $code); }
            flash('That PIN doesn’t match. Ask your teacher – it’s on their page.'); redirect('/class/' . $code . ($p ? '?who=' . (int)$p['id'] : ''));
        }
        if ($do === 'new') {
            $p = cls_add_pupil($code, (string)($_POST['name'] ?? ''));
            if (!$p) { flash('Type your first name.'); redirect('/class/' . $code . '?new=1'); }
            cls_login($c, $p); $_SESSION['cls_newpin'] = $p['pin']; if (function_exists('log_event')) log_event('class_pupil_joined', $code);
            redirect('/class/' . $code);
        }
        if ($do === 'logout') { cls_login($c, null); redirect('/class/' . $code); }
        $r = cls_round($code);
        if (!$me || !$r) redirect('/class/' . $code);
        $m = mystery($r['slug']); $pl = cls_plays((int)$r['id'])[(int)$me['id']] ?? null;
        if ($do === 'start' && !$pl) db()->prepare('INSERT INTO class_plays (round_id, pupil_id, clues, started_at) VALUES (?,?,1,?)')->execute([$r['id'], $me['id'], now()]);
        elseif ($do === 'clue' && $pl && !$pl['answered_at'] && $pl['clues'] < 6) db()->prepare('UPDATE class_plays SET clues = clues + 1 WHERE id = ? AND answered_at IS NULL')->execute([$pl['id']]);
        elseif ($do === 'accuse' && $pl && !$pl['answered_at'] && !$r['revealed_at']) {
            $guess = (string)($_POST['guess'] ?? '');
            $reason = mb_substr(trim((string)($_POST['reason'] ?? '')), 0, 400);
            $ev = array_values(array_unique(array_filter(array_map('intval', (array)($_POST['ev'] ?? [])), fn($n) => $n >= 1 && $n <= (int)$pl['clues'])));
            if (!in_array($guess, array_column($m['suspects'], 'name'), true) || mb_strlen($reason) < 8 || count($ev) < 1 || count($ev) > 2) {
                flash('Pick a suspect, tick one or two clues that prove it, and write a sentence about why.'); redirect('/class/' . $code . '#accuse');
            }
            $ok = $guess === $m['solution']['killer'];
            $proof = cls_proof_clues($m); $evOk = $ok ? count(array_intersect($ev, $proof)) : 0;
            $pts = $ok ? POINTS[(int)$pl['clues']] + CLS_EV_BONUS * $evOk : 0;
            $ms = (int)((time() - strtotime($pl['started_at'] . ' UTC')) * 1000);
            db()->prepare('UPDATE class_plays SET answered_at = ?, guess = ?, correct = ?, points = ?, ms = ?, evidence = ?, ev_ok = ?, reason = ? WHERE id = ?')
                ->execute([now(), $guess, $ok ? 1 : 0, $pts, $ms, implode(',', $ev), $evOk, $reason, $pl['id']]);
        }
        redirect('/class/' . $code . ($do === 'clue' ? '#clues' : ''));
    }

    if (!$me) { cls_join_page($c); return; }
    $r = cls_round($code); $m = $r ? mystery($r['slug']) : null;
    $pl = $r ? (cls_plays((int)$r['id'])[(int)$me['id']] ?? null) : null;
    $newPin = $_SESSION['cls_newpin'] ?? null; unset($_SESSION['cls_newpin']);
    $lg = cls_league($code); $mine = null; foreach ($lg as $i => $row) if ($row['name'] === $me['name']) $mine = $row + ['pos' => $i + 1];
    page_start(['title' => $c['name'] . ' – class case', 'noindex' => true, 'path' => '/class/' . $code]);
    ?>
<section class="wrap case play cls cls-pupil">
  <div class="cls-bar"><span>🕵️ <b><?= e($me['name']) ?></b> · <?= e($c['name']) ?> · <?= e(cls_rank_title((int)($mine['solved'] ?? 0))) ?> · <?= (int)($mine['pts'] ?? 0) ?> pts</span>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="logout"><button class="linkbtn">Not <?= e($me['name']) ?>? Switch pupil</button></form></div>
  <?php if ($newPin): ?><div class="cls-pinbox">Your PIN is <b><?= e($newPin) ?></b>. Write it down – you need it to log in on another computer.</div><?php endif; ?>
  <?php if (!$m): ?>
    <h1>Waiting for your teacher…</h1><p class="lead">Your teacher hasn’t chosen a case yet. This page updates by itself.</p><script>setTimeout(function(){location.reload()},8000)</script>
  <?php elseif (!$pl): ?>
    <p class="kicker">Today’s case</p><h1><?= e($m['title']) ?></h1>
    <div class="intro-card"><p class="lead"><?= $m['intro'] ?></p>
      <h2>How it works</h2><ul class="rules">
        <li>Open the clues one at a time. Each clue is a statement and a piece of evidence – <b>someone is lying</b>.</li>
        <li>Accuse as soon as you are sure. Fewer clues = more points: 100 for 1 clue, then 85, 70, 55, 40, 25.</li>
        <li>Then tick the <b>clues that prove it</b> (+<?= CLS_EV_BONUS ?> points each if they really do) and explain why in one sentence.</li>
        <li>A wrong accusation scores 0, and you only get one go.</li></ul>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="start"><button class="btn btn-big">Open the case file</button></form></div>
  <?php elseif (!$pl['answered_at'] && !$r['revealed_at']): $shown = (int)$pl['clues']; ?>
    <div class="play-head"><div><p class="kicker">Today’s case</p><h1><?= e($m['title']) ?></h1></div><div class="points-now"><span>Worth now</span><b><?= POINTS[$shown] ?></b><span>points</span></div></div>
    <details class="cls-intro"><summary>The case</summary><p><?= $m['intro'] ?></p></details>
    <div id="clues" class="clue-tabs" role="tablist"><?php for ($i = 0; $i < 6; $i++): ?><?php if ($i < $shown): ?><button type="button" class="clue-tab" data-t="<?= $i ?>"><b><?= $i + 1 ?></b><span><?= e($m['clues'][$i]['name']) ?></span></button><?php else: ?><span class="clue-tab locked"><b><?= $i + 1 ?></b><span>🔒 Locked</span></span><?php endif; ?><?php endfor; ?></div>
    <?php for ($i = 0; $i < $shown; $i++): $cl = $m['clues'][$i]; ?>
      <article class="clue" data-c="<?= $i ?>"<?= $i !== $shown - 1 ? ' hidden' : '' ?>><header><span class="clue-no">Clue <?= $i + 1 ?> of 6</span><h2><?= e($cl['name']) ?> <small><?= e($cl['role']) ?></small></h2></header>
        <blockquote>”<?= e($cl['quote']) ?>”</blockquote><p class="ev-label">Evidence #<?= $i + 1 ?> · <?= e($cl['label']) ?></p><div class="evidence"><?= photo_html($cl['evidence']) ?></div></article>
    <?php endfor; ?>
    <div class="game-actions">
      <?php if ($shown < 6): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="clue"><button class="btn btn-ghost">Open clue <?= $shown + 1 ?> <small>(then worth <?= POINTS[$shown + 1] ?>)</small></button></form><?php endif; ?>
      <a class="btn" href="#accuse">I know who did it</a>
    </div>
    <form id="accuse" method="post" class="answer-form accuse-box cls-accuse"><?= csrf_field() ?><input type="hidden" name="do" value="accuse">
      <fieldset><legend>1. Who is the <?= e($m['who']) ?>?</legend><div class="suspect-pick"><?php foreach ($m['suspects'] as $s): ?><label><input type="radio" name="guess" value="<?= e($s['name']) ?>" required> <b><?= e($s['name']) ?></b> <span><?= e($s['role']) ?></span></label><?php endforeach; ?></div></fieldset>
      <fieldset><legend>2. Which clues prove it? <small>Tick one or two (+<?= CLS_EV_BONUS ?> each if right)</small></legend><div class="cls-evpick"><?php for ($i = 1; $i <= $shown; $i++): ?><label><input type="checkbox" name="ev[]" value="<?= $i ?>"> Clue <?= $i ?> <span class="muted"><?= e($m['clues'][$i - 1]['name']) ?></span></label><?php endfor; ?></div></fieldset>
      <fieldset><legend>3. Why? <small>One sentence</small></legend><textarea name="reason" rows="2" maxlength="400" minlength="8" required placeholder="It must be … because …"></textarea></fieldset>
      <button class="btn btn-big">Accuse!</button><p class="small muted">Your first accusation is final.</p>
    </form>
    <script>
    document.querySelectorAll('.clue-tab[data-t]').forEach(function(b){b.addEventListener('click',function(){document.querySelectorAll('article.clue').forEach(function(a){a.hidden=a.dataset.c!==b.dataset.t;});});});
    document.querySelectorAll('.cls-evpick input').forEach(function(x){x.addEventListener('change',function(){var on=document.querySelectorAll('.cls-evpick input:checked');if(on.length>2)x.checked=false;});});
    document.querySelector('.cls-accuse').addEventListener('submit',function(e){if(!document.querySelector('.cls-evpick input:checked')){e.preventDefault();alert('Tick at least one clue that proves it.');}});
    </script>
  <?php elseif (!$r['revealed_at']): ?>
    <h1>Answer locked in 🔒</h1><p class="lead">Well done, <?= e($me['name']) ?>. Don’t tell anyone what you answered! Your teacher will reveal the solution when everyone is done.</p>
    <p class="muted">This page updates by itself.</p><script>setTimeout(function(){location.reload()},10000)</script>
  <?php else: $rows = cls_rank_round(cls_pupils($code), cls_plays((int)$r['id'])); $pos = 0; foreach ($rows as $i => $row) if ((int)$row['p']['id'] === (int)$me['id']) $pos = $i + 1; ?>
    <p class="kicker">Solution · <?= e($m['title']) ?></p>
    <?php if ($pl && $pl['answered_at']): ?>
      <h1><?= (int)$pl['correct'] ? '✅ You cracked it!' : '❌ Not this time' ?></h1>
      <p class="lead"><?= (int)$pl['correct'] ? 'You used ' . (int)$pl['clues'] . ' of 6 clues and picked ' . (int)$pl['ev_ok'] . ' of the right proofs: <b>' . (int)$pl['points'] . ' points</b>. You came <b>#' . $pos . '</b> in the class.' : 'You accused ' . e($pl['guess']) . '. Read the solution below – what did you miss?' ?></p>
    <?php else: ?><h1>The solution</h1><?php endif; ?>
    <div class="solution"><h2>It was <?= e($m['solution']['killer']) ?></h2><p><b>Why:</b> <?= $m['solution']['motive'] ?></p><h3>The proof</h3><ul><?php foreach ((array)$m['solution']['proof'] as $pr): ?><li><?= $pr ?></li><?php endforeach; ?></ul></div>
    <?php if (function_exists('true_story_block')) true_story_block($m); ?>
  <?php endif; ?>
</section>
<?php
    page_end();
}

function cls_join_page(array $c): void {
    $pupils = cls_pupils($c['code']); $who = (int)($_GET['who'] ?? 0); $new = !empty($_GET['new']) || !$pupils;
    page_start(['title' => 'Join ' . $c['name'], 'noindex' => true, 'path' => '/class/' . $c['code']]);
    ?>
<section class="wrap narrow cls cls-join">
  <p class="kicker">Six Clues Classroom</p><h1><?= e($c['name']) ?></h1>
  <?php if ($who && ($p = current(array_filter($pupils, fn($x) => (int)$x['id'] === $who)))): ?>
    <form method="post" class="cls-card"><?= csrf_field() ?><input type="hidden" name="do" value="login"><input type="hidden" name="pupil" value="<?= (int)$p['id'] ?>">
      <h2>Hi <?= e($p['name']) ?>!</h2><label>Your 4-digit PIN <input name="pin" inputmode="numeric" pattern="\d{4}" maxlength="4" class="cls-codein" required autofocus></label>
      <button class="btn btn-big">Log in</button><p class="small"><a href="/class/<?= e($c['code']) ?>">← That’s not me</a> · Forgot your PIN? Your teacher can see it.</p></form>
  <?php elseif ($new): ?>
    <form method="post" class="cls-card"><?= csrf_field() ?><input type="hidden" name="do" value="new"><h2>New in the class?</h2>
      <label>Your first name or nickname <input name="name" maxlength="24" required autofocus autocomplete="off"></label>
      <button class="btn btn-big">Join the class</button><p class="small muted">Only your first name – nothing else.</p>
      <?php if ($pupils): ?><p class="small"><a href="/class/<?= e($c['code']) ?>">← I’m already on the list</a></p><?php endif; ?></form>
  <?php else: ?>
    <h2>Who are you?</h2>
    <div class="cls-names"><?php foreach ($pupils as $p): ?><a class="btn btn-ghost" href="?who=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a><?php endforeach; ?></div>
    <p><a href="?new=1">I’m not on the list</a></p>
  <?php endif; ?>
</section>
<?php
    page_end();
}

// ====================================================================================
// Teacher dashboard: /class/CODE/teacher
// ====================================================================================
function class_teacher(string $code): void {
    $c = cls_teacher_need($code); $code = $c['code'];
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        csrf_check(); $do = (string)($_POST['do'] ?? ''); $r = cls_round($code);
        if ($do === 'round' && mystery((string)($_POST['slug'] ?? ''))) { db()->prepare('INSERT INTO class_rounds (class_code, slug, started_at) VALUES (?,?,?)')->execute([$code, $_POST['slug'], now()]); if (function_exists('log_event')) log_event('class_round', $code); }
        elseif ($do === 'reveal' && $r && !$r['revealed_at']) db()->prepare('UPDATE class_rounds SET revealed_at = ? WHERE id = ?')->execute([now(), $r['id']]);
        elseif ($do === 'add') foreach (preg_split('/[\r\n,;]+/', (string)($_POST['pupils'] ?? '')) as $n) cls_add_pupil($code, $n);
        elseif ($do === 'remove') db()->prepare('DELETE FROM class_pupils WHERE id = ? AND class_code = ?')->execute([(int)($_POST['pupil'] ?? 0), $code]);
        elseif ($do === 'rename') { $n = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 60); if ($n !== '') db()->prepare('UPDATE classes SET name = ? WHERE code = ?')->execute([$n, $code]); }
        redirect('/class/' . $code . '/teacher' . ($do === 'add' || $do === 'remove' ? '#pupils' : ''));
    }
    $r = cls_round($code); $m = $r ? mystery($r['slug']) : null;
    $pupils = cls_pupils($code); $plays = $r ? cls_plays((int)$r['id']) : [];
    $join = url('/class/' . $code); $short = preg_replace('#^https?://(www\.)?#', '', url('/class'));
    $revealed = $r && $r['revealed_at'];
    page_start(['title' => 'Teacher: ' . $c['name'], 'noindex' => true, 'path' => '/class/' . $code . '/teacher']);
    ?>
<section class="wrap cls cls-teacher">
  <?php if (!empty($_GET['new'])): ?><div class="cls-pinbox">✅ Class created. <b>Bookmark this page</b> – it is your teacher page. Your private link: <input readonly value="<?= e(cls_teacher_url($c)) ?>" onclick="this.select()" class="cls-link"></div><?php endif; ?>
  <div class="cls-head">
    <div><p class="kicker">Teacher screen · safe to show on the board</p><h1><?= e($c['name']) ?></h1><?php if ($m): ?><p class="lead">Case: <b><?= e($m['title']) ?></b> <span class="muted">· <?= e($m['crime']) ?>, level <?= (int)$m['level'] ?></span></p><?php endif; ?></div>
    <div class="cls-joinbox"><div class="qr-code" data-qr="<?= e($join) ?>"></div><div><span class="muted">Pupils go to</span><br><b class="cls-url"><?= e($short) ?></b><br><span class="muted">and type</span><br><b class="cls-bigcode"><?= e($code) ?></b></div></div>
  </div>

  <?php if (!$m): ?>
    <?php cls_round_form($c, 'Choose the first case'); ?>
  <?php elseif (!$revealed): ?>
    <div class="cls-live" id="live" data-url="/class/<?= e($code) ?>/live">
      <div class="cls-counts"><span><b data-k="joined">0</b> joined</span><span><b data-k="working">0</b> working</span><span><b data-k="done">0</b> answered</span><span><b data-k="total"><?= count($pupils) ?></b> in class</span></div>
      <div class="cls-grid" data-k="grid"></div>
    </div>
    <form method="post" class="cls-reveal" onsubmit="return confirm('Reveal the solution and results to everyone now?')"><?= csrf_field() ?><input type="hidden" name="do" value="reveal"><button class="btn btn-big">Reveal the solution &amp; results</button><span class="muted small"> Pupils who haven’t answered can still read the solution afterwards, but can’t score.</span></form>
    <script>
    (function(){var box=document.getElementById('live');function tick(){fetch(box.dataset.url,{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(d){['joined','working','done','total'].forEach(function(k){box.querySelector('[data-k="'+k+'"]').textContent=d[k];});
      box.querySelector('[data-k=grid]').innerHTML=d.pupils.map(function(p){var s=p.state==='done'?'🔒 answered':p.state==='working'?'🔎 clue '+p.clues+'/6':'…';return '<div class="cls-tile cls-'+p.state+'"><b>'+p.name.replace(/[<>&]/g,'')+'</b><span>'+s+'</span></div>';}).join('');}).catch(function(){});}
      tick();setInterval(tick,5000);})();
    </script>
  <?php else: $rows = cls_rank_round($pupils, $plays); $proof = cls_proof_clues($m); ?>
    <div class="cls-podium"><?php foreach ([1, 0, 2] as $i): $row = $rows[$i] ?? null; if (!$row || !$row['pl'] || !(int)$row['pl']['correct']) { echo '<div class="cls-pod cls-pod' . ($i + 1) . ' empty"></div>'; continue; } ?>
      <div class="cls-pod cls-pod<?= $i + 1 ?>"><span class="cls-medal"><?= ['🥇', '🥈', '🥉'][$i] ?></span><b><?= e($row['p']['name']) ?></b><span><?= (int)$row['pl']['points'] ?> pts</span></div><?php endforeach; ?></div>
    <div class="solution"><h2>It was <?= e($m['solution']['killer']) ?></h2><p><b>Why:</b> <?= $m['solution']['motive'] ?></p><h3>The proof <small class="muted">(key clues: <?= e(implode(', ', $proof)) ?>)</small></h3><ul><?php foreach ((array)$m['solution']['proof'] as $pr): ?><li><?= $pr ?></li><?php endforeach; ?></ul></div>
    <h2>Results</h2>
    <table class="cls-table"><thead><tr><th>#</th><th>Pupil</th><th>Accused</th><th class="num">Clues</th><th class="num">Right proofs</th><th class="num">Time</th><th class="num">Points</th></tr></thead><tbody>
    <?php foreach ($rows as $i => $row): $pl = $row['pl']; ?><tr class="<?= $pl && $pl['answered_at'] ? ((int)$pl['correct'] ? 'ok' : 'bad') : 'none' ?>"><td><?= $pl && $pl['answered_at'] ? $i + 1 : '' ?></td><td><?= e($row['p']['name']) ?></td><td><?= $pl && $pl['answered_at'] ? ((int)$pl['correct'] ? '✅ ' : '❌ ') . e($pl['guess']) : '<span class="muted">didn’t answer</span>' ?></td><td class="num"><?= $pl ? (int)$pl['clues'] : '' ?></td><td class="num"><?= $pl && $pl['answered_at'] ? (int)$pl['ev_ok'] . '/' . count(array_filter(explode(',', (string)$pl['evidence']))) : '' ?></td><td class="num"><?= $pl ? cls_mins($pl['ms'] ? (int)$pl['ms'] : null) : '' ?></td><td class="num"><b><?= $pl && $pl['answered_at'] ? (int)$pl['points'] : '' ?></b></td></tr><?php endforeach; ?>
    </tbody></table>
    <details class="cls-reasons"><summary>Pupils’ explanations (good for discussion)</summary><ul><?php foreach ($rows as $row): if (!$row['pl'] || !$row['pl']['reason']) continue; ?><li><b><?= e($row['p']['name']) ?></b> <?= (int)$row['pl']['correct'] ? '✅' : '❌' ?> <span class="muted">(clues <?= e($row['pl']['evidence']) ?>)</span>: “<?= e($row['pl']['reason']) ?>”</li><?php endforeach; ?></ul></details>
    <p class="cls-actions"><a class="btn" target="_blank" href="/class/<?= e($code) ?>/certificates?r=<?= (int)$r['id'] ?>">🖨 Print certificates</a> <a class="btn btn-ghost" target="_blank" href="/class/<?= e($code) ?>/lesson?r=<?= (int)$r['id'] ?>">📄 Lesson sheet</a></p>
    <?php cls_round_form($c, 'Next case'); ?>
  <?php endif; ?>

  <?php if ($m && !$revealed): ?><p class="cls-actions"><a class="btn btn-ghost" target="_blank" href="/class/<?= e($code) ?>/lesson?r=<?= (int)$r['id'] ?>">📄 Lesson sheet for this case</a></p><?php endif; ?>

  <?php $lg = cls_league($code); if (array_sum(array_column($lg, 'played'))): ?>
  <h2>Class league <small class="muted">– all revealed cases</small></h2>
  <table class="cls-table"><thead><tr><th>#</th><th>Detective</th><th>Rank</th><th class="num">Solved</th><th class="num">Points</th></tr></thead><tbody><?php foreach ($lg as $i => $row): ?><tr><td><?= $i + 1 ?></td><td><?= e($row['name']) ?></td><td><?= e(cls_rank_title($row['solved'])) ?></td><td class="num"><?= $row['solved'] ?>/<?= $row['played'] ?></td><td class="num"><b><?= $row['pts'] ?></b></td></tr><?php endforeach; ?></tbody></table>
  <?php endif; ?>

  <details class="cls-card" id="pupils"><summary><b>Pupils &amp; PINs</b> (<?= count($pupils) ?>) – <i>don’t show on the board</i></summary>
    <p class="small muted">Pupils can also add themselves when they join. They need their PIN to log in on another device.</p>
    <table class="cls-table"><?php foreach ($pupils as $p): ?><tr><td><?= e($p['name']) ?></td><td><code><?= e($p['pin']) ?></code></td><td><form method="post" onsubmit="return confirm('Remove <?= e($p['name']) ?>?')"><?= csrf_field() ?><input type="hidden" name="do" value="remove"><input type="hidden" name="pupil" value="<?= (int)$p['id'] ?>"><button class="linkbtn">remove</button></form></td></tr><?php endforeach; ?></table>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="add"><label>Add pupils (one per line)<textarea name="pupils" rows="3"></textarea></label><button class="btn btn-ghost">Add</button></form>
    <p><a class="btn btn-ghost" target="_blank" href="/class/<?= e($code) ?>/cards">🖨 Print login cards</a></p>
  </details>
  <p class="small muted">Your private teacher link (works on any computer): <input readonly value="<?= e(cls_teacher_url($c)) ?>" onclick="this.select()" class="cls-link"></p>
</section>
<script src="/assets/js/qrcode.js"></script>
<script>document.querySelectorAll('[data-qr]').forEach(function(el){try{var q=qrcode(0,'M');q.addData(el.getAttribute('data-qr'));q.make();el.innerHTML=q.createSvgTag({cellSize:4,margin:2,scalable:true});}catch(e){el.remove();}});</script>
<?php
    page_end();
}
function cls_round_form(array $c, string $label): void {
    $g = cls_case_groups(); $age = $c['age'] ?: '11-14';
    $done = []; $st = db()->prepare('SELECT slug FROM class_rounds WHERE class_code = ?'); $st->execute([$c['code']]); foreach ($st->fetchAll() as $x) $done[$x['slug']] = 1;
    ?>
  <form method="post" class="cls-card cls-next"><?= csrf_field() ?><input type="hidden" name="do" value="round"><h2><?= e($label) ?></h2>
    <select name="slug"><?php foreach ($g[$age] as $m): ?><option value="<?= e($m['slug']) ?>"<?= isset($done[$m['slug']]) ? ' disabled' : '' ?>><?= e($m['title']) ?> – <?= e($m['crime']) ?>, level <?= (int)$m['level'] ?><?= isset($done[$m['slug']]) ? ' (played)' : '' ?></option><?php endforeach; ?></select>
    <button class="btn">Start this case</button></form>
<?php
}

function class_live(string $code): void {
    $c = cls_teacher_need($code); $r = cls_round($c['code']);
    $plays = $r ? cls_plays((int)$r['id']) : []; $out = ['joined' => 0, 'working' => 0, 'done' => 0, 'pupils' => []];
    $pupils = cls_pupils($c['code']); $out['total'] = count($pupils);
    foreach ($pupils as $p) {
        $pl = $plays[(int)$p['id']] ?? null; $s = $pl ? ($pl['answered_at'] ? 'done' : 'working') : 'idle';
        if ($pl) $out['joined']++; if ($s === 'working') $out['working']++; if ($s === 'done') $out['done']++;
        $out['pupils'][] = ['name' => $p['name'], 'state' => $s, 'clues' => $pl ? (int)$pl['clues'] : 0];
    }
    header('Content-Type: application/json'); header('Cache-Control: no-store'); echo json_encode($out); exit;
}

// ====================================================================================
// Printables
// ====================================================================================
function cls_print_head(string $title): void {
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="robots" content="noindex"><title><?= e($title) ?></title>
<style>
@font-face{font-family:'Special Elite';src:url(/assets/fonts/special-elite-latin-400-normal.woff2) format('woff2')}
@font-face{font-family:Inter;src:url(/assets/fonts/inter-latin-400-normal.woff2) format('woff2')}
body{font-family:Inter,Arial,sans-serif;color:#1b1b1b;margin:0;background:#eee}
.bar{background:#1b1b1b;color:#fff;padding:10px 16px;font-size:14px}.bar button{font-size:14px;padding:6px 14px;margin-right:10px;cursor:pointer}
.page{background:#fff;margin:16px auto;box-shadow:0 2px 8px #0003}
@media print{body{background:#fff}.bar{display:none}.page{margin:0;box-shadow:none;page-break-after:always}}
</style></head><body><div class="bar"><button onclick="print()">🖨 Print</button> Tip: choose “Fit to page”.</div>
<?php
}
function class_certificates(string $code): void {
    $c = cls_teacher_need($code); $r = cls_round_by_id($c['code'], (int)($_GET['r'] ?? 0)) ?: cls_round($c['code']);
    if (!$r || !($m = mystery($r['slug']))) redirect('/class/' . $c['code'] . '/teacher');
    $rows = cls_rank_round(cls_pupils($c['code']), cls_plays((int)$r['id']));
    $date = date('j F Y', strtotime($r['started_at'] . ' UTC'));
    cls_print_head('Certificates – ' . $m['title']);
    ?>
<style>
@page{size:A4 landscape;margin:0}
.cert{-webkit-print-color-adjust:exact;print-color-adjust:exact;width:297mm;height:210mm;box-sizing:border-box;padding:16mm;position:relative}
.cert .in{border:3px double #7a1c1c;height:100%;box-sizing:border-box;padding:14mm 18mm;text-align:center;background:radial-gradient(circle at 50% 40%,#fffaf0,#f6ecd7)}
.cert .k{font-family:'Special Elite',monospace;letter-spacing:.25em;color:#7a1c1c;font-size:15px}
.cert h1{font-family:'Special Elite',monospace;font-size:52px;margin:10mm 0 2mm}
.cert .nm{font-size:44px;font-weight:700;border-bottom:2px solid #1b1b1b;display:inline-block;padding:0 12mm 2mm;margin:6mm 0}
.cert p{font-size:18px;margin:3mm 0}.cert .badge{font-size:60px}
.cert .ft{position:absolute;left:34mm;right:34mm;bottom:28mm;display:flex;justify-content:space-between;font-size:14px}
.cert .ft span{border-top:1px solid #1b1b1b;padding-top:2mm;min-width:60mm}
</style>
<?php foreach ($rows as $i => $row): $pl = $row['pl']; $won = $i === 0 && $pl && (int)$pl['correct']; $ok = $pl && (int)$pl['correct'];
        $title = $won ? 'Chief Inspector of the Day' : ($ok ? 'Certified Detective' : 'Detective in Training'); ?>
<div class="page cert"><div class="in">
  <div class="k">SIX CLUES · DETECTIVE BUREAU · <?= e(mb_strtoupper($c['name'])) ?></div>
  <div class="badge"><?= $won ? '🏆' : ($i < 3 && $ok ? ['🥇', '🥈', '🥉'][$i] : '🕵️') ?></div>
  <h1><?= e($title) ?></h1>
  <p>This certifies that</p><div class="nm"><?= e($row['p']['name']) ?></div>
  <p><?= $ok ? 'solved the case <b>' . e($m['title']) . '</b> using ' . (int)$pl['clues'] . ' of 6 clues' . ((int)$pl['ev_ok'] ? ' and proved it with evidence' : '') . ' – <b>' . (int)$pl['points'] . ' points</b>' . ($i < 3 ? ', place #' . ($i + 1) . ' in the class.' : '.') : 'investigated the case <b>' . e($m['title']) . '</b> and is on the way to cracking the next one.' ?></p>
  <div class="ft"><span><?= e($date) ?></span><span>Teacher</span></div>
</div></div>
<?php endforeach; ?>
</body></html>
<?php
    exit;
}
function class_cards(string $code): void {
    $c = cls_teacher_need($code); $join = url('/class/' . $c['code']); $short = preg_replace('#^https?://(www\.)?#', '', url('/class'));
    cls_print_head('Login cards – ' . $c['name']);
    ?>
<style>@page{size:A4;margin:10mm}.page{width:190mm;padding:5mm;display:grid;grid-template-columns:1fr 1fr;gap:4mm}.card{border:1px dashed #999;padding:5mm;display:flex;gap:4mm;align-items:center;break-inside:avoid}.card .qr{width:26mm}.card .qr svg{width:100%;height:auto}.card b{font-size:20px}.card code{font-size:22px;letter-spacing:.2em}.card small{color:#555}</style>
<div class="page"><?php foreach (cls_pupils($c['code']) as $p): ?><div class="card"><div class="qr" data-qr="<?= e($join . '?who=' . $p['id']) ?>"></div><div><small><?= e($c['name']) ?> · <?= e($short) ?> · code <?= e($c['code']) ?></small><br><b><?= e($p['name']) ?></b><br>PIN <code><?= e($p['pin']) ?></code></div></div><?php endforeach; ?></div>
<script src="/assets/js/qrcode.js"></script>
<script>document.querySelectorAll('[data-qr]').forEach(function(el){var q=qrcode(0,'M');q.addData(el.getAttribute('data-qr'));q.make();el.innerHTML=q.createSvgTag({cellSize:3,margin:1,scalable:true});});</script>
</body></html>
<?php
    exit;
}
function class_lesson(string $code): void {
    $c = cls_teacher_need($code); $r = cls_round_by_id($c['code'], (int)($_GET['r'] ?? 0)) ?: cls_round($c['code']);
    if (!$r || !($m = mystery($r['slug']))) redirect('/class/' . $c['code'] . '/teacher');
    $proof = cls_proof_clues($m);
    cls_print_head('Lesson sheet – ' . $m['title']);
    ?>
<style>@page{size:A4;margin:14mm}.page{width:182mm;padding:14mm;font-size:13.5px;line-height:1.45}h1{font-family:'Special Elite',monospace;margin:0 0 2mm}h2{font-size:16px;border-bottom:1px solid #ccc;padding-bottom:1mm;margin:6mm 0 2mm}.k{color:#7a1c1c;letter-spacing:.15em;font-size:12px}.box{background:#f6f1e6;padding:3mm 4mm;border-radius:2mm}.spoiler{border:2px dashed #7a1c1c;padding:3mm 4mm}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccc;padding:1.5mm;text-align:left;vertical-align:top}</style>
<div class="page">
  <div class="k">SIX CLUES CLASSROOM · LESSON SHEET · <?= e(mb_strtoupper($c['name'])) ?></div>
  <h1><?= e($m['title']) ?></h1>
  <p><?= e($m['crime']) ?> · level <?= (int)$m['level'] ?> (<?= e(level_name((int)$m['level'])) ?>) · about 30–40 minutes including discussion</p>
  <div class="box"><?= $m['intro'] ?></div>
  <h2>Learning goals</h2>
  <ul><li>Tell the difference between a <b>claim</b> (what a witness says) and <b>evidence</b> (what can be checked).</li>
    <li>Read closely: compare times, names and details across several sources.</li>
    <li>Draw a conclusion and <b>justify it in writing</b> with the clues that prove it.</li>
    <li>Change your mind when new evidence appears – and know when you have enough.</li></ul>
  <h2>Lesson plan</h2>
  <table><tr><th style="width:22mm">5 min</th><td>Introduce the case (read the box above aloud). Show the class code. Remind: one accusation only, fewer clues = more points, the proof counts.</td></tr>
    <tr><th>15–25 min</th><td>Pupils investigate on their own (or in pairs on one device). Circulate and ask: “What would have to be true for this person to be innocent?”</td></tr>
    <tr><th>10 min</th><td>Press <i>Reveal</i>. Go through the proof below. Read out 2–3 pupil explanations from your screen – one strong, one that got close.</td></tr></table>
  <h2>Discussion questions</h2>
  <ol><li>Which statement did you trust first – and why? Was it right to trust it?</li>
    <li>Which single clue changed your mind the most?</li>
    <li>Find a detail that looked important but turned out not to matter (a “red herring”). Why did it fool people?</li>
    <li>How many clues did you need before you were <i>sure</i>? Was it worth the risk to answer earlier?</li>
    <li>Rewrite your one-sentence explanation so that it would convince someone who disagrees with you.</li></ol>
  <h2>Writing extension</h2>
  <p>Write the detective’s final report (100–150 words): who did it, why, and the three facts that prove it. Use “because”, “however” and “this shows that”.</p>
  <h2>Solution – teacher only</h2>
  <div class="spoiler"><p><b>Culprit:</b> <?= e($m['solution']['killer']) ?></p><p><b>Motive:</b> <?= $m['solution']['motive'] ?></p><p><b>Key clues:</b> <?= e(implode(', ', $proof)) ?></p><ul><?php foreach ((array)$m['solution']['proof'] as $pr): ?><li><?= $pr ?></li><?php endforeach; ?></ul></div>
  <?php if (!empty($m['true_story'])): ?><h2>Based on a true story</h2><p><?= e($m['true_story']['text']) ?></p><?php endif; ?>
  <p style="color:#777;font-size:11px;margin-top:8mm">Free from 6clues.com/classroom – more cases every week.</p>
</div>
</body></html>
<?php
    exit;
}
