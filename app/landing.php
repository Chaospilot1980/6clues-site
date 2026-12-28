<?php
/**
 * Keyword landing pages: each collects the live games that fit one search intent
 * (kids, classroom, Christmas, adults, printable…). Only live content is listed –
 * drafts and cases without art stay hidden, exactly as on the main pages.
 */

const CHRISTMAS_RE = '/christmas|santa|snow|winter|festive|frost|mince|carol|sleigh|holly|gingerbread|north pole/i';

function escape_card(string $slug, array $r): string {
    $cv = escape_cover($slug);
    return '<article class="card' . ($cv ? ' has-cover' : '') . '">'
        . ($cv ? '<a class="card-cover" href="/escape/' . e($slug) . '" tabindex="-1" aria-hidden="true"><img src="' . e($cv) . '" alt="" loading="lazy"></a>' : '')
        . '<div class="card-top"><span class="badge">Level ' . (int)($r['level'] ?? 1) . '</span><span class="badge badge-crime">Escape room</span></div>'
        . '<h3><a href="/escape/' . e($slug) . '">' . e($r['title']) . '</a></h3><p>' . e($r['teaser']) . '</p>'
        . '<p class="card-stats">' . (int)$r['minutes'] . ' min · ' . e($r['players']) . ' players · ' . (int)$r['rooms'] . ' rooms</p></article>';
}

/** Plays per mystery slug (all time), cached per request – used to show the most-played cases first. */
function mystery_play_counts(): array {
    static $c = null;
    if ($c !== null) return $c;
    $c = [];
    try { foreach (db()->query('SELECT slug, COUNT(*) n FROM plays GROUP BY slug')->fetchAll() as $r) $c[$r['slug']] = (int)$r['n']; } catch (Throwable $e) {}
    return $c;
}

/** slug => [title, h1, kicker, description, lead html, sections (callable returning html), faq] */
function landings(): array {
    $esc = fn(callable $f) => array_filter(escape_rooms(), fn($r, $s) => $f($r, $s), ARRAY_FILTER_USE_BOTH);
    $mys = function (callable $f) {
        $list = array_values(array_filter(mysteries(), $f)); $pc = mystery_play_counts(); $ix = array_flip(array_column($list, 'slug'));
        usort($list, fn($a, $b) => [($pc[$b['slug']] ?? 0), -$ix[$b['slug']]] <=> [($pc[$a['slug']] ?? 0), -$ix[$a['slug']]]);
        return $list;
    };
    $escGrid = fn(array $rooms) => $rooms ? '<div class="grid">' . implode('', array_map(fn($s) => escape_card($s, $rooms[$s]), array_keys($rooms))) . '</div>' : '';
    $mysGrid = function (array $ms) { $u = current_user(); $prog = $u ? user_progress((int)$u['id']) : []; return $ms ? '<div class="grid">' . implode('', array_map(fn($m) => mystery_card($m, $prog), $ms)) . '</div>' : ''; };
    $gnGrid = function (callable $f) { $u = current_user(); $c = array_values(array_filter(array_map('gn_case', gn_slugs()), fn($c) => $c && $f($c))); return $c ? '<div class="grid">' . implode('', array_map(fn($x) => gn_card($x, $u), $c)) . '</div>' : ''; };
    $isXmas = fn(string $t) => (bool)preg_match(CHRISTMAS_RE, $t);

    return [
        'free-escape-rooms-for-kids' => [
            'title' => 'Free Online Escape Rooms for Kids – Play in Your Browser',
            'h1' => 'Free online escape rooms for kids',
            'kicker' => 'Family escape games · free',
            'description' => 'Free online escape rooms for kids and families: friendly point-and-click puzzles with pirates, dinosaurs, space stations and Santa’s workshop. Nothing to download.',
            'lead' => '<b>Six Clues has ' . count($esc(fn($r) => (int)($r['level'] ?? 1) === 1)) . ' free online escape rooms for kids</b> – no download and no sign-up: press play and start. Each takes 30–60 minutes, works on a laptop, tablet or TV, and suits ages 7 and up. Gentle escape games for children, and for families playing together around one screen. No scary stuff – just pirates, dinosaurs, robots, reindeer and a lot of clever locks. Every room has hints, so nobody gets stuck for long. New: <a href="/escape/the-two-cabins">The Two Cabins</a> is played on two phones – one child in each cabin, and they only get out by talking to each other.',
            'sections' => fn() => [
                ['Which escape room should we play first?', 'A quick pick by age and by what your child loves. Every room is free, has hints built in and runs in the browser – nothing to print.', '<ul class="agepick">'
                    . '<li><b>Ages 5–7, with a grown-up reading along:</b> <a href="/escape/the-zoo-after-dark">The Zoo After Dark</a> (animals), <a href="/escape/the-candy-factory">The Candy Factory</a> (sweets) or <a href="/escape/the-snowmans-secret">The Snowman’s Secret</a> (winter) – the gentlest rooms.</li>'
                    . '<li><b>Ages 7–10 who love adventure:</b> <a href="/escape/the-pirates-cove">The Pirate’s Cove</a>, <a href="/escape/the-dinosaur-dig">The Dinosaur Dig</a>, <a href="/escape/countdown-on-the-space-station">Countdown on the Space Station</a> or <a href="/escape/the-castaway-island">The Castaway Island</a>.</li>'
                    . '<li><b>Kids who love books and puzzles:</b> <a href="/escape/the-enchanted-library">The Enchanted Library</a> and <a href="/escape/the-detective-academy">The Detective Academy</a> – a first taste of detective work.</li>'
                    . '<li><b>For New Year’s Eve:</b> <a href="/escape/the-midnight-balloons">The Midnight Balloons</a> – start the village hall’s countdown clock before midnight. Gentle and short, for the whole family.</li>'
                    . '<li><b>Two kids, two tablets:</b> <a href="/escape/the-two-cabins">The Two Cabins</a> and <a href="/escape/the-frostwick-sleigh">The Frostwick Sleigh</a> – one child in each room; they only get out by talking to each other. New for winter: <a href="/escape/the-snowbound-lodge">The Snowbound Lodge</a> – snowed in at Granny’s lodge, one downstairs and one upstairs, passing things up and down the food lift (also playable solo).</li>'
                    . '<li><b>Ages 10–12 ready for a step up:</b> <a href="/escape/the-clockmakers-last-hour">The Clockmaker’s Last Hour</a> – the room teachers use most with their classes – then try the level 2 rooms on the <a href="/escape">escape rooms</a> page.</li>'
                    . '</ul>'],
                ['Escape rooms for kids', 'Level 1 rooms – short, friendly and full of hints.', $escGrid($esc(fn($r) => (int)($r['level'] ?? 1) === 1))],
                ['Ready for more?', 'Older kids can try the level 1 detective cases: six clues, one culprit.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 1), 0, 6))],
            ],
            'faq' => [
                ['What age are these escape rooms for?', 'The level 1 rooms work well from about age 7 with a grown-up, and from 9–10 on their own. Reading is needed, so younger children (5–7) enjoy them most as a family – start with The Zoo After Dark or The Candy Factory.'],
                ['Is there an escape room for two kids at once?', 'Yes. The Two Cabins and The Frostwick Sleigh are played on two tablets or phones – one child in each room, swapping clues and items. They also work for a child and a grandparent in different houses.'],
                ['Are they really free?', 'Yes. Every escape room is free to play in the browser – no sign-up needed. Your progress is saved on your device; sign in (free) only if you want your time on the leaderboard.'],
                ['Do we need to create an account?', 'No. Press play and start. An account is optional and only keeps your escape times on the leaderboard and across devices.'],
                ['Can we play on a tablet?', 'Yes – the rooms work on tablets, phones, laptops and on a TV screen.'],
            ],
        ],
        'classroom-escape-room' => [
            'title' => 'Free Classroom Escape Rooms & Detective Games for Students',
            'h1' => 'Free classroom escape rooms and detective games',
            'kicker' => 'For teachers · free',
            'description' => 'Free digital escape rooms and printable detective mysteries for the classroom. Logic, reading and teamwork – play on the board or print the clues. No sign-up for mysteries.',
            'lead' => 'Looking for a free escape room or detective activity for your class? Put a room on the interactive whiteboard and let the class vote on every move, or print a mystery case and let teams work through the six clues. Great for the last lesson before a holiday, reading practice and logical reasoning.',
            'sections' => fn() => [
                ['New: the whole class solves a mystery', 'Create a class in one minute. Pupils join with a code (no email), solve a case on their own device and must prove their answer with evidence. You get a live leaderboard, a winner and printable certificates.', '<p><a class="btn btn-big" href="/classroom">Start a class game – free</a></p>'],
                ['Escape rooms for the whiteboard', 'Short level 1 rooms – about 30–45 minutes as a class.', $escGrid($esc(fn($r) => (int)($r['level'] ?? 1) === 1))],
                ['Printable detective cases', 'Each case is one page per clue: print a set per team. Level 1 is ideal for ages 9–12.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 1), 0, 9))],
            ],
            'faq' => [
                ['How do I run an escape room with a whole class?', 'Show the room on the board. Split the class into teams that each research one part of the room, then vote on what to try. One pupil “drives” the mouse.'],
                ['Do pupils need accounts?', 'No. Printable mysteries and escape rooms need no account at all. For the live class mystery, pupils join with a class code, their first name and a 4-digit PIN – no email.'],
                ['Which subjects do they fit?', 'Reading comprehension, logic and maths reasoning, and history – several rooms are set in the past, from a medieval castle to 1920s Chicago.'],
            ],
        ],
        'christmas-murder-mystery-for-kids' => [
            'title' => 'Christmas Murder Mystery for Kids – Free Printable Detective Games',
            'h1' => 'Christmas mystery games for kids',
            'kicker' => 'Festive whodunits for kids · free',
            'description' => 'Free Christmas mystery games for kids: who sabotaged the snowman, stole the nativity star or ate the gingerbread? Printable family-friendly whodunits and Christmas escape rooms.',
            'lead' => 'A Christmas murder mystery for kids without the murder: these festive cases are about sabotaged snowmen, missing presents and stolen nativity stars. Six clues, one culprit – print the clue cards for a Christmas party, or solve them together on the sofa.',
            'sections' => fn() => [
                ['Christmas mysteries for kids', 'Level 1 festive cases – thefts and pranks, nothing scary. Great from about age 8.', $mysGrid($mys(fn($m) => (int)$m['level'] === 1 && $isXmas($m['title'] . ' ' . $m['teaser'])))],
                ['Christmas escape rooms for families', 'Short, friendly rooms with hints – play on a tablet or the TV. Older kids and adults: see all <a href="/christmas-murder-mystery">Christmas murder mysteries</a> and <a href="/christmas-escape-room">Christmas escape rooms</a>.', $escGrid($esc(fn($r, $s) => (int)($r['level'] ?? 1) === 1 && $isXmas($r['title'] . ' ' . $r['teaser'] . ' ' . $s)))],
            ],
            'faq' => [
                ['Is a Christmas murder mystery OK for kids?', 'Our kids’ cases have no murders at all – the “crimes” are things like a sabotaged snowman or a missing nativity star. They are written for ages 8 and up.'],
                ['How do we play at a Christmas party?', 'Print a case, hide the six clue cards around the room and let the children hunt for them. When all six are found, they compare the clues and name the culprit.'],
                ['Are they free?', 'Yes. Every mystery and escape room on Six Clues is free to play and print.'],
            ],
        ],
        'christmas-classroom-activities' => [
            'title' => 'Christmas Classroom Activities – Free Christmas Escape Rooms & Mystery Games for Students',
            'h1' => 'Christmas activities for the classroom',
            'kicker' => 'Last lessons before the holidays · free',
            'description' => 'Free Christmas classroom activities: Christmas escape rooms for the whiteboard, a whole-class Christmas mystery with a live leaderboard and printable certificates, and printable festive detective cases. No sign-up for pupils.',
            'lead' => 'The last lessons before Christmas, sorted: put a Christmas escape room on the whiteboard and let the class vote on every move, or run a festive mystery where every pupil solves the case on their own device and must prove it with evidence – with a live leaderboard and a winner’s certificate at the end. Everything is free and works on a classroom computer, tablets and Chromebooks.',
            'sections' => fn() => [
                ['A Christmas mystery for the whole class', 'Pick a festive case, show the join code, and every pupil solves it on their own device. You get a live leaderboard, printable certificates and a lesson sheet. Pupils only need a first name – no email.', '<p><a class="btn btn-big" href="/classroom#create">Start a class game – free</a></p>' . $mysGrid(array_slice($mys(fn($m) => $isXmas($m['title'] . ' ' . $m['teaser']) && stripos($m['crime'], 'murder') === false), 0, 6))],
                ['Christmas escape rooms for the whiteboard', 'One pupil drives the mouse, the class votes on what to try. 30–60 minutes. Level 1 rooms suit ages 7–11.', $escGrid($esc(fn($r, $s) => $isXmas($r['title'] . ' ' . $r['teaser'] . ' ' . $s)))],
                ['A Christmas case for group work', 'A full case file for groups of 3–6 – witness statements, documents and evidence. Print it or play it on one screen per group; split it over two lessons if you like.', $gnGrid(fn($c) => $isXmas(($c['title'] ?? '') . ' ' . ($c['teaser'] ?? '')) && (int)($c['level'] ?? 1) <= 2 && stripos($c['title'] ?? '', 'secret santa') === false)],
            ],
            'faq' => [
                ['What about the first lessons after the holidays?', 'See our <a href="/new-year-classroom-activities">New Year and January classroom activities</a> – winter escape rooms and a class mystery for the first week back.'],
                ['What can I do with my class in the last lesson before Christmas?', 'Run a Christmas escape room on the whiteboard (30–60 minutes) or a whole-class Christmas mystery where pupils solve the case on their own devices and the winner gets a printable certificate. Both are free on Six Clues.'],
                ['Do pupils need accounts or email addresses?', 'No. For the class mystery pupils type a class code and their first name and get a 4-digit PIN. Escape rooms can be played from the teacher’s computer.'],
                ['Which ages are the Christmas activities for?', 'From about 7. The level 1 escape rooms and the mysteries without murders suit ages 7–11; level 2 rooms suit ages 11 and up.'],
                ['Can I print the Christmas mysteries?', 'Yes. Every mystery prints as six clue posters you can hang around the classroom.'],
            ],
        ],
        'new-year-classroom-activities' => [
            'title' => 'New Year & January Classroom Activities – Free Escape Rooms and Mystery Games',
            'h1' => 'New Year and January activities for the classroom',
            'kicker' => 'First week back · free',
            'description' => 'Free activities for the first lessons after the holidays: winter and New Year escape rooms for the whiteboard, a whole-class mystery with a live leaderboard and certificates, and printable detective cases. No sign-up for pupils.',
            'lead' => '<b>Back after the holidays?</b> Start the new term with a puzzle the whole class talks about: a winter escape room on the whiteboard, or a class mystery where every pupil solves the case on their own device and must back it up with evidence – with a live leaderboard and a winner’s certificate. Everything is free, needs no pupil accounts and works on a classroom computer, tablets and Chromebooks.',
            'sections' => fn() => [
                ['A class mystery for the first lesson back', 'Pick a case, show the join code and let every pupil solve it on their own device. You get a live leaderboard, printable certificates and a lesson sheet. Pupils only need a first name – no email. A good way to get reading, reasoning and talking going again after the break.', '<p><a class="btn btn-big" href="/classroom#create">Start a class game – free</a></p>' . $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] <= 2 && stripos($m['crime'], 'murder') === false && preg_match('/new year|winter|snow|frost|ice|firework/i', $m['title'] . ' ' . $m['teaser'])), 0, 6))],
                ['Winter and New Year escape rooms for the whiteboard', 'One pupil drives the mouse, the class votes on every move. 45–60 minutes with hints built in. Level 1 rooms suit ages 7–11; level 2 rooms suit ages 11 and up.', $escGrid($esc(fn($r, $s) => preg_match('/new year|winter|snow|polar|frost|midnight balloons/i', $r['title'] . ' ' . $r['teaser'] . ' ' . $s) && !preg_match('/christmas|santa|sleigh|gingerbread/i', $r['title'] . ' ' . $r['teaser'] . ' ' . $s)))],
                ['Detective cases for group work', 'Short cases for pairs or groups of 3–4: six clues, one culprit, 10–30 minutes. Print the six clue posters and hang them around the room, or play on one screen per group.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 2 && stripos($m['crime'], 'murder') === false), 0, 6))],
            ],
            'faq' => [
                ['What can I do with my class in the first lesson after the holidays?', 'Run a winter escape room on the whiteboard (45–60 minutes) or a whole-class mystery where every pupil solves the case on their own device and the winner gets a printable certificate. Both are free on Six Clues and need no pupil accounts.'],
                ['Do pupils need accounts or email addresses?', 'No. For the class mystery pupils type a class code and their first name and get a 4-digit PIN. Escape rooms can be played from the teacher’s computer.'],
                ['Which ages are these activities for?', 'From about 7. Level 1 escape rooms and the mysteries without murders suit ages 7–11; level 2 rooms and cases suit ages 11 and up.'],
                ['Can I print the mysteries?', 'Yes. Every mystery prints as six clue posters you can hang around the classroom, with a code to scan for the answer.'],
            ],
        ],
        'christmas-escape-room' => [
            'title' => 'Free Christmas Escape Rooms Online – No Download, for Kids, Families & Classrooms',
            'h1' => 'Free Christmas escape rooms',
            'kicker' => 'Holiday escape games · free',
            'description' => 'Play free Christmas escape rooms online: Santa’s locked workshop, a gingerbread house, a Christmas market heist and more. For kids, families and adults – no download.',
            'lead' => (function () use ($esc, $isXmas) { $x = $esc(fn($r, $s) => $isXmas($r['title'] . ' ' . $r['teaser'] . ' ' . $s)); $k = count(array_filter($x, fn($r) => (int)($r['level'] ?? 1) === 1));
                return '<b>Six Clues has ' . count($x) . ' free Christmas escape rooms</b> you play in the browser – no download and no sign-up to start. Each takes 30–60 minutes with hints built in; ' . $k . ' are gentle level 1 rooms for kids from about 7, the rest suit teens and adults. They work on a laptop, tablet, TV or classroom whiteboard. Festive escape games for the whole family: a locked toy workshop at the North Pole, a snowy village that needs its Christmas lights, and a country house on Christmas Eve where the diamond star has been stolen from the tree. New for two players on two phones: <a href="/escape/the-frostwick-sleigh">The Frostwick Sleigh</a> – one of you in the post office, the other in the toy workshop, and the sleigh only leaves if you talk to each other.'; })(),
            'sections' => fn() => [
                ['Which Christmas escape room for which age?', 'A quick pick – every room is free, has hints built in and runs in the browser on a laptop, tablet or TV. Nothing to print, no pencil needed.', '<ul class="agepick">'
                    . '<li><b>Ages 5–7 (read it aloud together):</b> <a href="/escape/the-snowmans-secret">The Snowman’s Secret</a> – the gentlest room: give the snowman his nose back and find the key for the village lights. Then <a href="/escape/the-north-pole-post-office">The North Pole Post Office</a>.</li>'
                    . '<li><b>Ages 7–10:</b> <a href="/escape/santas-locked-workshop">Santa’s Locked Workshop</a> – a little elf locked in the toy workshop on Christmas Eve – and <a href="/escape/the-gingerbread-house">The Gingerbread House</a>.</li>'
                    . '<li><b>Two kids, two tablets:</b> <a href="/escape/the-frostwick-sleigh">The Frostwick Sleigh</a> – one in the post office, one in the toy workshop; they only get out by talking to each other. Great for siblings in different rooms of the house.</li>'
                    . '<li><b>Ages 11+ and families with teens:</b> <a href="/escape/the-christmas-market-heist">The Christmas Market Heist</a> and <a href="/escape/the-misers-christmas-eve">The Miser’s Christmas Eve</a> – level 2, with alibis to check.</li>'
                    . '<li><b>Teens and adults:</b> <a href="/escape/christmas-eve-at-holly-manor">Christmas Eve at Holly Manor</a> – a 1920s country house where one guest is lying. For New Year’s Eve: <a href="/escape/the-new-years-eve-express">The New Year’s Eve Express</a> for two players.</li>'
                    . '</ul>'],
                ['Christmas escape rooms', 'From family-friendly to tricky.', $escGrid($esc(fn($r, $s) => $isXmas($r['title'] . ' ' . $r['teaser'] . ' ' . $s)))],
                ['Christmas murder mysteries', 'Printable festive whodunits – see all on our <a href="/christmas-murder-mystery">Christmas murder mystery</a> page.', $mysGrid(array_slice($mys(fn($m) => $isXmas($m['title'] . ' ' . $m['teaser'])), 0, 9))],
            ],
            'faq' => [
                ['Are the Christmas escape rooms free?', 'Yes, all of them. Play in the browser – no download.'],
                ['Can I play a Christmas escape room with my class?', 'Yes – put a room on the whiteboard and let the class vote on every move. See our <a href="/christmas-classroom-activities">Christmas classroom activities</a>.'],
                ['Are they suitable for kids?', 'Yes – The Snowman’s Secret and The North Pole Post Office suit ages 5–7 with a grown-up reading along; Santa’s Locked Workshop, The Gingerbread House and The Frostwick Sleigh are level 1 rooms for ages 7–10. Christmas Eve at Holly Manor is level 2 – better for teens and adults.'],
                ['Is there a Christmas escape room for two players?', 'Yes. <a href="/escape/the-frostwick-sleigh">The Frostwick Sleigh</a> is played on two phones or computers – one player in each room – and works across different houses or cities too. It can also be played solo.'],
                ['How long does a Christmas escape room take?', 'Most take 30–60 minutes. You can pause and come back later in the same browser.'],
            ],
        ],
        'murder-mystery-games-for-adults' => [
            'title' => 'Murder Mystery Games for Adults – Free, Hard Whodunits Online',
            'h1' => 'Murder mystery games for adults',
            'kicker' => 'Hard cases · free',
            'description' => 'Free murder mystery games for adults: hard level 3 whodunits with alibis, timelines and red herrings. Play online or print the case files for a dinner party or game night.',
            'lead' => '<b>Six Clues has ' . count($mys(fn($m) => (int)$m['level'] === 3)) . ' hard (level 3) murder mysteries for adults</b>, free to play in the browser – no sign-up and no download needed to start. Each takes 20–30 minutes: break the alibis, rebuild the timeline and spot the red herring. For a 3–4 hour challenge, try our premium <a href="/case-files/lot-47">Case File Lot 47</a> – a printable police dossier plus an online evidence room. These are the cases written to fool grown-ups: six clues, five suspects, one culprit – and no hints unless you ask.',
            'sections' => fn() => [
                ['Hardest murder mysteries (level 3)', 'Full murders with timelines, phone records and alibis to break. Best for experienced armchair detectives. See <a href="/mysteries">all mysteries</a> for the full list.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 3), 0, 24))],
                ['For a dinner party: Game Night case files', 'Full case files for 2–6 players and 90–150 minutes – witness statements, phone records, CCTV stills and a sealed solution. Print them or deal the evidence out on your phones. New for New Year’s Eve: The Last Countdown.', $gnGrid(fn($c) => (int)($c['level'] ?? 1) >= 3)],
                ['Warm-up cases (level 2)', 'Trickier than they look – a good place to start a game night before the hard ones. For printed party versions, see our <a href="/printable-murder-mystery-games">printable murder mystery games</a> and <a href="/how-to-host-a-murder-mystery-party">how to host a murder mystery party</a>.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 2), 0, 12))],
                ['Hard escape rooms', 'Point-and-click escape rooms for adults – codes, locks and a story to unravel. More in our <a href="/escape-room-at-home">escape room at home</a> collection.', $escGrid($esc(fn($r, $s) => (int)($r['level'] ?? 1) >= 2))],
            ],
            'faq' => [
                ['Are these murder mystery games really for adults?', 'Yes. Level 3 cases involve real murders, false alibis and deliberate red herrings. They contain no graphic violence, but they are written to challenge adults rather than children.'],
                ['Can we play as a group at a dinner party?', 'Yes. Print the case file, give each guest a suspect statement to read out, and let the table argue over the clues before revealing the solution.'],
                ['Are they free?', 'Yes. Every mystery and escape room on Six Clues is free to play online and to print.'],
                ['Can you just guess the killer?', 'Not on level 3. You can only accuse once four of the six clues are open, and the first clues are written to point at more than one suspect – so a lucky guess does not work.'],
                ['What is the hardest murder mystery game on Six Clues?', 'Our Case Files. Lot 47 is a full police dossier with 30+ documents, CCTV, phone data and an online evidence room with locked folders – it takes a team of 1–6 players 3–4 hours.'],
                ['How long does a murder mystery game for adults take?', 'A level 3 online case takes 20–30 minutes. A printable game night takes 90–120 minutes, and a Case File 3–4 hours.'],
            ],
        ],
        'murder-mystery-for-kids' => [
            'title' => 'Free Mystery Games for Kids – Printable & Online Detective Puzzles',
            'h1' => 'Printable mystery games for kids',
            'kicker' => 'Kids’ whodunits · free',
            'description' => 'Free printable mystery games for kids: family-friendly whodunits with stolen cakes, missing pets and sabotaged snowmen. Print the six clue cards or play online.',
            'lead' => 'No gore, no fear – just proper detective work. These level 1 cases are about stolen trophies, sabotaged snowmen and missing guinea pigs. Each case has six clues and one culprit: read the statements, spot the lie and name the guilty one.',
            'sections' => fn() => [
                ['Family-friendly mysteries', 'Level 1 cases – great from about age 8. In December, try our <a href="/christmas-murder-mystery-for-kids">Christmas mystery games for kids</a>.', $mysGrid($mys(fn($m) => (int)$m['level'] === 1))],
                ['Detective escape room', 'Can your young detective pass the final exam?', $escGrid($esc(fn($r, $s) => $s === 'the-detective-academy'))],
            ],
            'faq' => [
                ['What age is a kids’ murder mystery for?', 'Our level 1 cases are written for ages 8 and up – the “crimes” are thefts and pranks, never anything scary.'],
                ['Can I print them for a party?', 'Yes. Every case has a print version: hide the six clue cards around the room and let the kids hunt for them.'],
            ],
        ],
        'whodunit-puzzles-for-adults' => [
            'title' => 'Hard Whodunit Puzzles for Adults – Free Murder Mysteries',
            'h1' => 'Hard whodunit puzzles for adults',
            'kicker' => 'Mastermind cases · free',
            'description' => 'Hard, fair-play whodunit puzzles for adults: timelines, alibis and evidence that only fits one suspect. Free murder mysteries to solve online or print.',
            'lead' => '<b>In short:</b> Six Clues has ' . count($mys(fn($m) => (int)$m['level'] === 3)) . ' free level 3 whodunits for adults – six clues each, 15–30 minutes, online or printed – plus the Case Files <a href="/case-files/lot-47">Lot 47</a> and <a href="/case-files/villa-nordlys">Villa Nordlys</a> for a 2–4 hour challenge. For readers who always guess the killer by chapter three. These level 3 cases are built like proper fair-play mysteries: every alibi can be checked against a log, a receipt or a timetable – and exactly one suspect’s story falls apart.',
            'sections' => fn() => [
                ['Mastermind cases', 'Level 3 – timelines, decoys and one lie.', $mysGrid($mys(fn($m) => (int)$m['level'] === 3))],
                ['Hard escape rooms', 'Level 2 rooms with false trails.', $escGrid($esc(fn($r) => (int)($r['level'] ?? 1) >= 2))],
            ],
            'faq' => [
                ['Are the puzzles fair?', 'Yes. Every solution follows from the six clues alone – no hidden information and no trick endings.'],
                ['How long does a level 3 case take?', 'Usually 15–30 minutes. Check the timelines carefully – the lie is always in the details.'],
                ['How is the score worked out?', 'The fewer of the six clues you open before you name the culprit, the better your score. Solve it with two clues and you beat almost everyone.'],
                ['What is the hardest case on Six Clues?', 'The Case File <a href="/case-files/villa-nordlys">Villa Nordlys</a>: a printable police dossier, a digital evidence room and interrogations, for 1–6 players and 2–3 hours.'],
                ['Can I play with friends?', 'Yes. Solve a case together on one screen, or send the challenge link after you solve it and see who needs the fewest clues.'],
            ],
        ],
        'printable-murder-mystery-games' => [
            'title' => 'Free Printable Murder Mystery & Detective Games (PDF-Ready)',
            'h1' => 'Free printable murder mystery and detective games',
            'kicker' => 'Print & play · free',
            'description' => 'Free printable murder mystery and detective games: ' . count(gn_slugs()) . ' full case files with sealed envelopes for game night, plus ' . count($mys(fn($m) => true)) . ' short whodunits you can print clue by clue.',
            'lead' => '<b>In short:</b> <b>Six Clues has ' . count(gn_slugs()) . ' free printable murder mystery games</b> for 2–8 players (about 1–2½ hours each, with sealed envelopes per round) and ' . count($mys(fn($m) => true)) . ' short printable cases – free PDF, no sign-up, no kit to buy. Christmas, family and adult cases included. Everything on Six Clues can be printed. Game Night case files are complete printable murder mystery games for 2–8 players with sealed envelopes. The short cases print one page per clue – perfect for a party, a classroom or a rainy afternoon.',
            'sections' => fn() => [
                ['Game Night case files', 'Full printable cases with envelopes, for 2–8 players. Want a real challenge? Try our <a href="/murder-mystery-games-for-adults">murder mystery games for adults</a>.', $gnGrid(fn($c) => true)],
                gn_case('the-last-countdown') ? ['Printable New Year’s Eve murder mystery', '<a href="/game-night/the-last-countdown">The Last Countdown</a> is a hard case file for 2–6 adults that ends just before midnight – print it or deal the evidence out on your phones. More in <a href="/new-years-eve-murder-mystery">New Year’s Eve murder mysteries</a>.', $gnGrid(fn($c) => $c['slug'] === 'the-last-countdown')] : null,
                ['Short printable cases', 'Six clues each – the newest ones first.', $mysGrid(array_slice(array_reverse(mysteries()), 0, 12))],
            ],
            'faq' => [
                ['How do I print a case?', 'Open any case and choose “Print”. Your browser can save it as a PDF too.'],
                ['How many players?', 'Short cases work for 1–6 players. Game Night case files are designed for 2–8.'],
                ['Where can I get a free printable murder mystery game with answers?', 'Every Six Clues game night comes with the solution in a sealed final envelope, and every short case shows the answer after you accuse – all free to print as a PDF.'],
                ['Is there a free printable New Year’s Eve murder mystery?', 'Yes – <a href="/game-night/the-last-countdown">The Last Countdown</a> is a free printable New Year’s Eve murder mystery for 2–6 adults, timed so the solution is revealed just before midnight.'],
                ['How long does a printable murder mystery game take?', 'A Game Night case file takes about 1 to 2½ hours, depending on the case and the group. A short six-clue case takes 5–30 minutes.'],
                ['Is there a free printable Christmas murder mystery?', 'Yes – see our <a href="/christmas-murder-mystery">Christmas murder mysteries</a>, including printable game nights for the whole family.'],
                ['What is the hardest printable murder mystery on Six Clues?', 'The Case Files: <a href="/case-files/villa-nordlys">Villa Nordlys</a> and <a href="/case-files/the-night-crossing">The Night Crossing</a> are printable dossiers of 60+ pages with three sealed envelopes, logs, receipts, CCTV stills, interviews and plenty of false leads, plus an online evidence room. They are made for 1–6 adults and take 2–3 hours.'],
                ['Do I need to buy a kit?', 'No. Every Six Clues game – game nights, short cases and Case Files – is free to print at home. You only need a printer, some envelopes and a pen.'],
            ],
        ],
        'how-to-host-a-murder-mystery-party' => [
            'title' => 'How to Host a Murder Mystery Party (Free Printable Game Inside)',
            'h1' => 'How to host a murder mystery party',
            'kicker' => 'Party guide · free printable games',
            'description' => 'How to host a murder mystery party at home in 6 easy steps: pick a case, print it, set the scene and solve it together. Includes free printable murder mystery games.',
            'lead' => '<b>In short:</b> pick a printable case file, print it and seal the envelopes the day before, set the scene, read the briefing aloud, open the envelopes as the evidence builds up, and make the accusation together. Six Clues has ' . count(gn_slugs()) . ' free printable case files for 2–8 players that take 1½–2½ hours. You don’t need actors, costumes or a big budget – just a printer, a table, a few friends and a good case.',
            'sections' => fn() => [
                ['The 6 steps', 'From invitation to “It was the butler!”', '<ol class="howto">'
                    . '<li><b>Pick a case for your group.</b> Easy cases suit families and first-timers; hard cases suit puzzle lovers. Game Night case files work for 2–8 players.</li>'
                    . '<li><b>Print it the day before.</b> Print the case file and put each envelope’s pages in a real envelope. Write the envelope number on the front and seal it.</li>'
                    . '<li><b>Set the scene.</b> Dim the lights, put on some quiet jazz or a crackling-fire video, and lay the case file in the middle of the table. A themed drink or snack helps a lot.</li>'
                    . '<li><b>Read the briefing aloud.</b> The host reads the opening page so everyone starts with the same facts. Then hand out the documents and let people split them up.</li>'
                    . '<li><b>Open envelopes as the evidence builds up.</b> Only open the next envelope when the group has a theory. Arguing about the timeline is half the fun.</li>'
                    . '<li><b>Make the accusation.</b> Everyone writes down a name, a motive and the clue that proves it – then open the solution together.</li>'
                    . '</ol>'],
                ['Free printable murder mystery games to start with', 'Full cold case files with sealed envelopes.', $gnGrid(fn($c) => true)],
                ['Short on time?', 'These short whodunits take 15–30 minutes – a great warm-up or a party for kids.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] <= 2), 0, 6))],
            ],
            'faq' => [
                ['How many people do I need for a murder mystery party?', 'Two is enough, but 4–6 is the sweet spot: enough people to split up the documents and argue about the suspects.'],
                ['How long does a murder mystery party take?', 'Plan 1½–2½ hours for a Game Night case file, including food and the big reveal.'],
                ['Do guests have to dress up or act?', 'No. With our case files everyone plays the detectives together – no scripts or roles to learn. Dressing up is a fun extra, not a must.'],
                ['Can I host one for kids?', 'Yes – choose an easy case, or one of the level 1 mysteries for kids: thefts and pranks, nothing scary.'],
                ['How much does it cost?', 'Nothing. Every Game Night case file on Six Clues is free to print, with no sign-up needed to start – you only pay for paper and ink.'],
                ['Is there a murder mystery for New Year’s Eve or Christmas?', 'Yes. The Last Countdown is a printable New Year’s Eve case that ends just before midnight, and The Secret Santa is set at an office Christmas party. See also our <a href="/new-years-eve-murder-mystery">New Year’s Eve murder mysteries</a>.'],
            ],
        ],
        'black-friday-murder-mystery' => [
            'title' => 'Black Friday Murder Mystery & Escape Room – Free',
            'h1' => 'Black Friday mysteries and escape rooms',
            'kicker' => 'Black Friday · free',
            'description' => 'Free Black Friday murder mystery games and a Black Friday escape room: stolen deals, fake orders and a midnight sale that ends in murder. Play online or print.',
            'lead' => 'The best Black Friday deal is free: a stolen teddy, ten vanished half-price TVs and a murder at the midnight sale – plus an escape room where you’re locked inside the mall after closing.',
            'sections' => fn() => [
                ['Black Friday escape room', 'Locked in after closing – find a way out.', $escGrid($esc(fn($r, $s) => (bool)preg_match(seasons()['black-friday'][4], $r['title'] . ' ' . $s)))],
                ['Black Friday mysteries', 'From family-friendly to fiendish.', $mysGrid($mys(fn($m) => (bool)preg_match(seasons()['black-friday'][4], $m['title'] . ' ' . $m['teaser'])))],
            ],
            'faq' => [
                ['Is this really free on Black Friday?', 'Yes – and every other day. No sign-up needed for the mysteries.'],
                ['Is it suitable for kids?', 'The Black Friday Teddy and Locked In the Mall are level 1 and made for families. Death at the Midnight Sale is a level 3 murder for adults.'],
            ],
        ],
        'detective-games-online' => [
            'title' => 'Free Detective & Mystery Games Online – Solve Cases in Your Browser',
            'h1' => 'Free detective and mystery games online',
            'kicker' => 'Detective games · free',
            'description' => 'Free online mystery and detective games: whodunit cases with six clues, a daily case, point-and-click escape rooms and printable cold case files. No download needed.',
            'lead' => '<b>In short:</b> Six Clues has ' . count($mys(fn($m) => true)) . ' free detective cases you play in the browser, ' . count(escape_rooms()) . ' point-and-click escape rooms and ' . count(gn_slugs()) . ' printable case files for a game night – no download, and no sign-up needed to start. There is a new daily logic & deduction case every day, full case files at three levels, and premium <a href="/case-files">Case Files</a> with a police dossier and an online evidence room. Most cases take 10–20 minutes. Read the statements, check the evidence, catch the lie and name the culprit. Every Six Clues case is a short detective game you can play in your browser – from easy thefts for beginners to fiendish murders for seasoned sleuths. A new case comes out every day.',
            'sections' => fn() => [
                ['Start here: easy detective cases', 'Short and fair – perfect for your first case.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 1), 0, 6))],
                ['Which level should I start with?', 'Three levels, so a family can play the same game together and move up as they get better.', '<ul class="agepick">'
                    . '<li><b>Level 1 – first cases (from about age 8):</b> one clear contradiction to spot; 5–10 minutes. Great for kids and for a warm-up.</li>'
                    . '<li><b>Level 2 – a real step up:</b> alibis to check against times and receipts; a little longer than level 1.</li>'
                    . '<li><b>Level 3 – mastermind cases:</b> full murders with timelines, phone records and red herrings; 20–30 minutes. You can only accuse once four clues are open, and the first clues point at more than one suspect – no lucky guesses.</li>'
                    . '</ul>'],
                ['Next step: level 2 cases', 'Alibis that only fall apart when you line up the times.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 2), 0, 6))],
                ['For experienced detectives', 'Harder cases with tighter alibis and more red herrings.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 3), 0, 6))],
                ['Point-and-click detective escape rooms', 'Search the room, find the clues, crack the locks.', $escGrid($esc(fn($r, $s) => (bool)preg_match('/detective|heist|bank|safehouse|codebreak|séance|seance|market|museum|train/i', $r['title'] . ' ' . $s)))],
                ['Detective cases to print', 'Cold case files with sealed envelopes – for a game night at home.', $gnGrid(fn($c) => true)],
            ],
            'faq' => [
                ['How does a Six Clues detective game work?', 'Each case has six clues: witness statements and evidence like receipts, logs and notes. One statement contradicts the evidence – find it, and you have your culprit.'],
                ['Are the detective games free?', 'Yes. Every case and escape room is free in the browser. A free account saves your progress and streak.'],
                ['Is there a daily detective game?', 'Yes – a new case unlocks every day, the same for everyone, so you can compare with friends.'],
                ['Can I play on my phone?', 'Yes, the games work on phones, tablets and computers.'],
                ['What are the best free online investigation games for adults?', 'Start with the level 3 cases – full murders with timelines, phone records and red herrings, 20–30 minutes each. For a real investigation, the Case Files (<a href="/case-files/villa-nordlys">Villa Nordlys</a>, <a href="/case-files/the-night-crossing">The Night Crossing</a>) give you a police dossier, door logs, Wi-Fi logs, CCTV stills, interviews and a locked evidence room – 2–3 hours of real crime solving, free.'],
                ['How long does a detective case take?', 'A level 1 case takes 5–10 minutes, level 2 a little longer and level 3 20–30. Escape rooms take 45–60 minutes, and a printable Game Night case file 90–150 minutes for 2–6 players.'],
                ['Can I play detective games with friends?', 'Yes. Put a case on the TV and argue it out together, send a friend a challenge link to the same case, or print a Game Night case file for 2–6 players. Some escape rooms are made for two players on two phones.'],
            ],
        ],
        'escape-room-at-home' => [
            'title' => 'Escape Room at Home – Free Online & Printable Games',
            'h1' => 'Escape room at home – free',
            'kicker' => 'Play at home · free',
            'description' => 'Do an escape room at home for free: ' . count(escape_rooms()) . ' online escape rooms to play in your browser on a TV or laptop, plus printable mystery case files for the kitchen table. Hints included.',
            'lead' => '<b>In short:</b> <b>Six Clues has ' . count(escape_rooms()) . ' free online escape rooms you can play at home</b> – in the browser on a TV, laptop or tablet, no download and no sign-up. Each takes 45–60 minutes and has hints built in. No booking, no travel, no cost. Put an online escape room on the TV, gather the family on the sofa and solve it together – or print a cold case file and spread the evidence across the kitchen table. Every game has built-in hints, so nobody gets stuck for long. For two people in different rooms (or different cities), play <a href="/escape/the-two-cabins">The Two Cabins</a>, <a href="/escape/the-frostwick-sleigh">The Frostwick Sleigh</a> or, for New Year’s Eve, <a href="/escape/the-new-years-eve-express">The New Year’s Eve Express</a> – one of you on each phone.',
            'sections' => fn() => [
                ['Escape rooms for the whole family', 'Easy rooms – great for kids and first-timers.', $escGrid($esc(fn($r, $s) => (int)$r['level'] === 1))],
                ['Harder escape rooms for teens and adults', 'More rooms, trickier locks.', $escGrid($esc(fn($r, $s) => (int)$r['level'] >= 2))],
                ['Printable mystery games for the table', 'Cold case files with sealed envelopes – print, play, solve.', $gnGrid(fn($c) => true)],
                ['Every room at a glance', 'Players, time and difficulty for each free room. Level 1 = easy (families, kids 7+), level 2 = harder (teens and adults), level 3 = hard.', '<div style="overflow-x:auto"><table class="glance"><thead><tr><th>Escape room</th><th>Level</th><th>Players</th><th>Minutes</th><th>Mode</th></tr></thead><tbody>' . implode('', array_map(fn($slug, $r) => '<tr><td><a href="/escape/' . htmlspecialchars($slug) . '">' . htmlspecialchars($r['title']) . '</a></td><td>' . (int)$r['level'] . '</td><td>' . htmlspecialchars((string)($r['players'] ?? '1–4')) . '</td><td>' . (int)($r['minutes'] ?? 60) . '</td><td>' . (!empty($r['partner']) ? 'Two players, two screens' : 'Solo or together on one screen') . '</td></tr>', array_keys(escape_rooms()), escape_rooms())) . '</tbody></table></div>'],
            ],
            'faq' => [
                ['How do I do an escape room at home?', 'Open one of the online rooms on a laptop or put it on the TV, and solve it together. One person clicks, everyone else shouts ideas. A room takes 45–60 minutes, and the built-in hints keep you moving.'],
                ['Is it really free?', 'Yes – all escape rooms and mysteries on Six Clues are free, with no sign-up needed to play.'],
                ['How many people can play?', 'Any number – it works for one player, a couple or a whole family around the TV. For bigger groups, a printable case file lets everyone hold a piece of evidence.'],
                ['Can we play an escape room together from different houses?', 'Yes. The Two Cabins, The Frostwick Sleigh and The New Year’s Eve Express are made for two players on two phones: each of you sees a different room, and you only get out by talking and passing items between you. One of you sends the other an invite link.'],
                ['Are the escape rooms suitable for kids?', 'Level 1 rooms are made for families with children around 7 and up. Level 2 rooms suit teens and adults.'],
            ],
        ],
        'true-crime-mystery-games' => [
            'title' => 'True Crime Game – Free Murder Mystery Games Based on Real Cases',
            'h1' => 'Free true crime games – murder mysteries based on real cases',
            'kicker' => 'Based on a true story · free',
            'description' => 'Free true crime mystery games based on real historical cases: solve the whodunit, then guess which real crime inspired it and see how the story was changed. Play online or print.',
            'lead' => '<b>In short:</b> Six Clues has ' . count($mys(fn($m) => !empty($m['true_story']))) . ' free true crime games – whodunits based on real crimes from the early 1900s, at three difficulty levels, each taking 5–30 minutes in the browser or on paper. Every case here is built on a real crime from history – a poisoning, a phone call to a chess club, a gold robbery on a moving train, the theft of the most famous painting in the world. Names, places and years are changed, but the tricks are real. Solve the mystery first, then answer the bonus question: which real case was it? Afterwards you see side by side how real life became the game, with sources to read more.',
            'sections' => fn() => [
                ['Mysteries based on a true story', 'Solve the case, then guess the real crime behind it. All cases are historic – at least 80 years old – and family-friendly, with no gore.', $mysGrid($mys(fn($m) => !empty($m['true_story'])))],
                ['More classic whodunits', 'Fictional cases with the same kind of evidence – alibis, timetables and small lies. See all <a href="/mysteries">free murder mystery games</a> or the <a href="/murder-mystery-games-for-adults">hard cases for adults</a>.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] >= 2 && empty($m['true_story'])), 0, 8))],
            ],
            'faq' => [
                ['Are these real murder cases?', 'They are inspired by real historical crimes – such as the Crippen case of 1910 and the Wallace case of 1931 – with new names, places and years. After solving each case you can see exactly what was real and what was changed.'],
                ['Why only old cases?', 'We only use cases that are at least 80 years old, where everyone involved died long ago, and we leave out crimes against children and sexual violence. The fun is in the detective work, not in the crime.'],
                ['Do I need to know the real case to solve it?', 'No. Each mystery is a complete puzzle on its own, and the real case is only revealed after you have solved it – as a bonus question with six options.'],
                ['Is it free?', 'Yes – every true crime mystery on Six Clues is free to play online or print, with no download or sign-up needed to play.'],
                ['How does a true crime game work?', 'You open six clues – witness statements and evidence such as telegrams, timetables and receipts – and name the culprit. The fewer clues you need, the higher you score. Then a bonus question asks which of six real cases inspired the story, and you see what was real and what was changed.'],
                ['How long does it take?', 'A level 1 case takes about 5–10 minutes, a level 3 case up to half an hour. You can play alone, or put the case on a TV and solve it together.'],
            ],
        ],
        'murder-mystery-for-teens' => [
            'title' => 'Free Murder Mystery Games for Teens – Online & Printable Whodunits',
            'h1' => 'Murder mystery games for teens – free',
            'kicker' => 'Teens · 12–17 · free',
            'description' => 'Free murder mystery games for teenagers: whodunit cases to solve online or print, online escape rooms and party kits for sleepovers and birthdays. No gore, no download.',
            'lead' => '<b>In short:</b> Six Clues has ' . count($mys(fn($m) => (int)$m['level'] >= 2)) . ' free murder mystery games that suit teens aged about 12–17 – short whodunits of 15–30 minutes with six clues each (level 2 medium, level 3 hard), playable online or printed, plus ' . count(gn_slugs()) . ' printable party kits for 2–8 players (1½–2½ hours) for sleepovers and birthdays. No gore, no sign-up, no download. Too old for treasure hunts, too young for gory crime shows? These cases are real logic puzzles: read the statements, compare the alibis, spot the lie and name the culprit – alone, with friends at a sleepover, or as a team race at a birthday party.',
            'sections' => fn() => [
                ['Whodunits for teens (medium)', 'Proper mysteries with suspects, alibis and a twist – solvable in 15–20 minutes. Younger players can start with <a href="/murder-mystery-for-kids">murder mysteries for kids</a>.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 2), 0, 12))],
                ['Hard cases for sharp minds', 'For teens who want a real challenge – and a chance to beat the adults. More in <a href="/murder-mystery-games-for-adults">murder mystery games for adults</a>.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 3), 0, 8))],
                ['Party kits for sleepovers and birthdays', 'Printable case files with sealed envelopes, so a group can play together. Tips in <a href="/how-to-host-a-murder-mystery-party">how to host a murder mystery party</a>.', $gnGrid(fn($c) => true)],
            ],
            'faq' => [
                ['Are these murder mysteries suitable for teenagers?', 'Yes. The cases are family-friendly with no gore or graphic violence – the fun is in the logic, not in the crime scene.'],
                ['What age are they for?', 'Most teens from about 12 can solve the medium cases; the hard cases suit strong puzzlers from 14 and adults.'],
                ['Can a group of teens play together?', 'Yes. Share one screen or print the case, or split into teams and race to name the culprit with the fewest clues.'],
                ['Is it free?', 'Yes – every case, escape room and party kit on Six Clues is free, with no download or app.'],
                ['What is a good murder mystery for a teen sleepover or birthday party?', 'A printable game night for 2–8 players: print the case, seal envelopes B and C, and let the group investigate for 1½–2½ hours. For a quicker game, split the guests into teams and race through the same short whodunit – fewest clues to the right culprit wins.'],
                ['Do teens need an account to play?', 'No. Every case can be played straight away in the browser on a phone or laptop. An optional free account only saves times for the leaderboard.'],
                ['Are there online escape rooms for teens too?', 'Yes – free <a href="/escape-room-at-home">online escape rooms</a> of 30–60 minutes, including two-player rooms where each friend sees a different room on their own phone.'],
            ],
        ],
        'office-murder-mystery-party' => [
            'title' => 'Free Office Murder Mystery Game – Party & Team Building Whodunits',
            'h1' => 'Office murder mystery game & party – free',
            'kicker' => 'Office party · team building',
            'description' => 'Free office murder mystery game for the Christmas party or team building: The Secret Santa (a case set at an office party), printable case files and team-vs-team whodunits. 4–40 colleagues, no kit to buy.',
            'lead' => '<b>A free office murder mystery game for 4–40 colleagues:</b> ' . count(gn_slugs()) . ' printable whodunits (90–120 minutes, sealed envelopes per round) and ' . count($mys(fn($m) => (int)$m['level'] >= 2)) . ' short online cases for team-vs-team play (20–30 minutes) – no kit to buy, no actors and no sign-up needed. For a half-day team building challenge, try the Case File <a href="/case-files/lot-47">Lot 47</a> (3–4 hours, teams of 1–6). Split the office into teams, hand each team the same case file and see who names the culprit first. No costumes, no actors, no budget – just evidence, alibis and a lot of arguing over the coffee machine. Set in an office: <a href="/game-night/the-secret-santa">The Secret Santa</a>, a whodunit at an office Christmas party – and for a new-year kick-off, the hard Case Files <a href="/case-files/lot-47">Lot 47</a> and <a href="/case-files/villa-nordlys">Villa Nordlys</a>.',
            'sections' => fn() => [
                ['Printable case files for the office party', 'Each file has sealed envelopes to open round by round, so it works during a Christmas lunch or an after-work event. Tips in <a href="/how-to-host-a-murder-mystery-party">how to host a murder mystery party</a>.', $gnGrid(fn($c) => true)],
                ['Team-vs-team whodunits (20–30 minutes)', 'Short cases for teams of 3–6. Everyone opens the same clues; the team that needs the fewest clues to name the culprit wins. Harder ones in <a href="/murder-mystery-games-for-adults">murder mystery games for adults</a>.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] >= 2), 0, 12))],
                ['Pick a format: 30 minutes, 2 hours or a half day', 'Match the game to the time you have. Every format is free and works with any number of teams.', '<div style="overflow-x:auto"><table class="glance"><thead><tr><th>Time you have</th><th>Game</th><th>Team size</th><th>How it works</th></tr></thead><tbody>'
                    . '<tr><td>20–30 min (lunch, stand-up, warm-up)</td><td>A short level 2–3 whodunit</td><td>3–6 per team</td><td>Every team opens the same six clues; fewest clues to the right answer wins.</td></tr>'
                    . '<tr><td>90–120 min (Christmas party, after-work)</td><td>A printable game night</td><td>2–8 per team</td><td>Print one copy per team; open envelope B and C as the evidence builds; teams hand in a written accusation.</td></tr>'
                    . '<tr><td>2–4 hours (kick-off, team day)</td><td>A Case File (<a href="/case-files/lot-47">Lot 47</a>, <a href="/case-files/villa-nordlys">Villa Nordlys</a>, <a href="/case-files/the-night-crossing">The Night Crossing</a>)</td><td>1–6 per team</td><td>A printed police dossier with three sealed envelopes plus an online evidence room; full of false leads.</td></tr>'
                    . '<tr><td>45 min, remote teams</td><td>A two-player <a href="/escape-room-at-home">online escape room</a></td><td>Pairs</td><td>Each colleague sees a different room on their own phone; you only get out by talking.</td></tr>'
                    . '</tbody></table></div>'],
                ['How to run it – step by step', 'A plan that works for 8 people or 80.', '<ol><li><b>Choose the format</b> from the table above and print one copy of the case per team (or share the link for online cases).</li><li><b>Make teams of 3–6</b> – mix departments; people who never talk at work make the best detectives together.</li><li><b>Brief everyone in two minutes:</b> read the case introduction aloud and set a timer.</li><li><b>Let the teams investigate.</b> In printable cases, a facilitator hands out envelope B and C when a team has answered the question on the envelope.</li><li><b>Collect one written accusation per team:</b> culprit, how it was done, and the document numbers that prove it.</li><li><b>Reveal the solution</b> together and award the team with the right answer and the best evidence. A small prize helps.</li></ol>'],
            ],
            'faq' => [
                ['How do we play a murder mystery at the office?', 'Split into teams of 3–6, give each team the same case, and set a timer. Teams read the evidence, argue, and submit one accusation. Fewest clues used wins.'],
                ['How many people can play?', 'Anything from 4 to 40 or more – just add teams. Every team plays the same case at the same time. More ideas on <a href="/team-building-murder-mystery">murder mystery team building</a>.'],
                ['Is it free for companies?', 'Yes. Every case on Six Clues is free to print and play, including at work.'],
                ['Is it suitable for colleagues?', 'Yes – the cases are family-friendly with no gore, so they work for mixed teams and office Christmas parties.'],
                ['What is a good whodunit team building game?', 'Give each team of 3–6 the same Six Clues case and a timer. Teams must agree on one accusation and the evidence for it – it trains reading carefully, debating and deciding together. A short online case takes 20–30 minutes; a printable game night 90–120 minutes.'],
                ['What works for a January kick-off or a team day?', 'A Case File: a printed police dossier plus a digital evidence room, built for teams of 1–6 and 2–4 hours of work. Start with <a href="/case-files/lot-47">Lot 47</a>; <a href="/case-files/villa-nordlys">Villa Nordlys</a> is our hardest case.'],
                ['Is there a murder mystery game set in an office?', 'Yes. <a href="/game-night/the-secret-santa">The Secret Santa</a> takes place at an office Christmas party: the finance director opens his Secret Santa gift, drinks a toast and collapses (he recovers). Who swapped the name tag? Free, for 2–6 players, about 90–120 minutes.'],
            ],
        ],
        'team-building-murder-mystery' => [
            'title' => 'Murder Mystery Team Building – Free Whodunit Game for Work Teams',
            'h1' => 'Murder mystery team building – free whodunit games for teams',
            'kicker' => 'Team building · free',
            'description' => 'Free murder mystery team building: whodunit games for 6–80+ colleagues in teams of 3–6 – 30-minute warm-ups, 2-hour printable cases or a half-day Case File. No facilitator, no kit, no cost.',
            'lead' => '<b>In short:</b> Six Clues is a free whodunit team building game for work teams. Split into teams of 3–6, give every team the same case, and the first team to name the culprit – with the evidence to prove it – wins. Choose a 20–30 minute online case, a 90–120 minute printable game night (' . count(gn_slugs()) . ' to choose from) or a 2–4 hour Case File with a police dossier and a digital evidence room. No facilitator to hire, no kit to buy, no sign-up needed to play. A good mystery makes people do exactly what a team needs: read carefully, share what they found, argue about it and agree on one answer under time pressure.',
            'sections' => fn() => [
                ['Why a whodunit works for team building', 'No single person can solve a hard case alone – the clues are spread over logs, receipts, statements and photos, and somebody always spots the detail the others missed.', '<ul><li><b>Everyone contributes:</b> the quiet colleague who reads the small print is often the one who cracks it.</li><li><b>It trains real work skills:</b> checking facts against sources, spotting contradictions, presenting an argument and deciding together.</li><li><b>It is fair:</b> every case is built so the answer can be proven from the documents – no guessing, no acting, no embarrassment.</li><li><b>It scales:</b> 6 people or 80 – just add teams. All teams play the same case at the same time.</li></ul>'],
                ['Half-day challenge: the Case Files', 'For a kick-off or a team day. Each team gets the printed dossier and works through three sealed envelopes and a locked online evidence room. Our hardest cases – most teams need 2–4 hours.', '<p><a href="/case-files/lot-47">Lot 47</a> · <a href="/case-files/villa-nordlys">Villa Nordlys</a> · <a href="/case-files/the-night-crossing">The Night Crossing</a></p>'],
                ['Two-hour team game: printable game nights', 'One copy per team, envelopes opened round by round. Set in an office: <a href="/game-night/the-secret-santa">The Secret Santa</a>.', $gnGrid(fn($c) => true)],
                ['30-minute warm-ups: short whodunits', 'Perfect for a stand-up, a lunch or the first half hour of an off-site. Fewest clues to the right answer wins.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] >= 2), 0, 9))],
            ],
            'faq' => [
                ['What is a whodunit team building game?', 'A murder mystery that teams solve against each other. Each team of 3–6 gets the same case – statements, logs, receipts and photos – and must agree on who did it and prove it with the evidence. On Six Clues the cases are free and take 20 minutes to 4 hours.'],
                ['How many people can play?', 'From about 6 to 80 or more. Make teams of 3–6; every team plays the same case at the same time.'],
                ['Do we need a facilitator or actors?', 'No. One person prints the cases and hands out the sealed envelopes; the cases explain themselves and include the solution.'],
                ['Does it work for remote teams?', 'Yes. Short cases and Case Files have an online part every team member can open on their own laptop during a video call, and our two-player escape rooms put each colleague in a different room on their own phone.'],
                ['Is it really free for companies?', 'Yes. All games on Six Clues are free to print and play, including at work and for company events.'],
                ['Is the content suitable for work?', 'Yes – no gore and no adult content. Mysteries are about alibis, timelines and evidence, so they suit mixed teams.'],
            ],
        ],
        'murder-mystery-dinner-party' => [
            'title' => 'Free Murder Mystery Dinner Party Games – Printable & Ready to Host',
            'h1' => 'Murder mystery dinner party – free',
            'kicker' => 'Dinner party · free',
            'description' => 'Host a murder mystery dinner party for free: printable case files with sealed envelopes to open between courses, plus whodunit puzzles for 2–20 guests. No kit to buy.',
            'lead' => '<b>In short:</b> Six Clues has ' . count(gn_slugs()) . ' free printable murder mystery case files for a dinner party – 2–8 players, 1½–2½ hours, with sealed envelopes to open between the courses. No kit, no costumes required, no cost. Print a case file, put the sealed envelopes next to the plates and open one between each course. By dessert, everyone names the killer – and the last envelope reveals who got it right.',
            'sections' => fn() => [
                ['Printable case files for the dinner table', 'Each file has evidence for several courses and a sealed solution. Read <a href="/how-to-host-a-murder-mystery-party">how to host a murder mystery party</a> for a step-by-step plan.', $gnGrid(fn($c) => true)],
                ['Whodunits to solve over coffee', 'Short cases the whole table can crack together on a phone or printed out. More in the <a href="/printable-murder-mystery-games">printable murder mystery games</a> collection.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] >= 2), 0, 12))],
            ],
            'faq' => [
                ['How does a murder mystery dinner party work?', 'Guests eat and play at the same time. Before each course, open the next envelope and read the new evidence aloud. Discuss over the food, and make the final accusation with dessert.'],
                ['How many guests do I need?', 'Any number from 2. With more than 6 guests, split into teams that compete to name the culprit first – the same format works for an <a href="/office-murder-mystery-party">office murder mystery party</a>.'],
                ['Do I need to buy a kit?', 'No. Every Game Night case file on Six Clues is free – print the pages at home, and you are ready.'],
                ['How long does a murder mystery dinner take?', 'Plan 1½–2½ hours for a case file – about the length of a three-course dinner. For a shorter evening, solve one or two of the 15–30 minute whodunits over coffee instead.'],
                ['Is there one for a New Year’s Eve dinner?', 'Yes – The Last Countdown is a printable case set on New Year’s Eve that ends just before midnight. More ideas on our <a href="/new-years-eve-murder-mystery">New Year’s Eve murder mystery</a> page.'],
                ['Is it suitable for adults only?', 'The cases are family-friendly with no gore, so they work for adult dinner parties and family dinners alike. For harder puzzles, see <a href="/murder-mystery-games-for-adults">murder mystery games for adults</a>.'],
            ],
        ],
        'easter-murder-mystery' => [
            'title' => 'Easter Murder Mystery & Egg Hunt Detective Games – Free',
            'h1' => 'Easter mystery games',
            'kicker' => 'Easter · for the whole family · free',
            'description' => 'Free Easter mystery games: a stolen simnel cake, a vanished market cash box and a murder at a chocolate factory. Detective puzzles for kids and adults – play online or print the clues for an Easter egg hunt.',
            'lead' => 'Egg hunts with a twist: a prize cake that vanishes from the judges’ table, a charity cash box gone from the Easter market and a murder on the busiest night of the year at an old chocolate factory. These free Easter mysteries take 5–30 minutes, work on a phone or printed out – and the clues make a brilliant egg hunt: hide one clue in each egg.',
            'sections' => fn() => array_values(array_filter([
                ['Easter mysteries for the family', 'Level 1 cases with no murder – for children from about age 8.', $mysGrid($mys(fn($m) => (int)$m['level'] === 1 && (bool)preg_match('/easter|egg hunt|simnel|hot cross|bunny/i', $m['title'] . ' ' . $m['teaser'])))],
                ['Harder Easter cases', 'For older kids and adults – compare every time and every alibi.', $mysGrid($mys(fn($m) => (int)$m['level'] >= 2 && (bool)preg_match('/easter|egg hunt|simnel|hot cross|good friday|chocolate works/i', $m['title'] . ' ' . $m['teaser'])))],
                ['Escape rooms for the Easter holidays', 'Put one on the TV and race the clock together.', $escGrid($esc(fn($r, $s) => empty($r['draft']) && (int)($r['level'] ?? 1) === 1))],
                ['Printable case files', 'A longer game with sealed envelopes for an evening over Easter.', $gnGrid(fn($c) => true)],
            ])),
            'faq' => [
                ['How do I turn a mystery into an Easter egg hunt?', 'Print the case, cut out the six clues, fold each one into a plastic egg and hide the eggs. The children find the eggs, read the clues and work out who did it – the answer sheet is at the end.'],
                ['Are the Easter mysteries suitable for kids?', 'Yes. Level 1 cases have no murder at all and work for children from about 8. Level 2 is for older kids and adults, and level 3 is really hard.'],
                ['Is it free?', 'Yes – every mystery and escape room on Six Clues is free to play online or print, with no sign-up.'],
                ['How long does it take?', 'A level 1 case takes about 10 minutes, a level 3 case up to half an hour. As an egg hunt, allow 20–30 minutes.'],
            ],
        ],
        'valentines-murder-mystery' => [
            'title' => 'Valentine’s Day Murder Mystery & Escape Room for Two – Free',
            'h1' => 'Valentine’s Day murder mystery games',
            'kicker' => 'Valentine’s Day · date night · free',
            'description' => 'Free Valentine’s Day murder mystery games and an escape room for couples: solve a whodunit together on date night. Play online on your phones or print the clues – no sign-up.',
            'lead' => (isset(ESCAPE_ROOMS['a-table-for-two']) && empty(ESCAPE_ROOMS['a-table-for-two']['draft']) ? '<b>New for Valentine’s Day: <a href="/escape/a-table-for-two">A Table for Two</a></b> – a free escape room for couples, played on two phones. One of you is in the florist’s, the other in the café next door, and you have to set up a marriage proposal on the roof before nine o’clock. ' : '') . 'Looking for something different for date night? Solve a mystery together: read the statements, compare the evidence and agree on who did it. Every case is free, takes 5–30 minutes and works on a phone, a tablet or printed out on the table between you.',
            'sections' => fn() => array_values(array_filter([
                ['Escape rooms for two', 'Built for couples: you each see a different room and only get out if you talk. They also work when you are in different cities – just call each other.', $escGrid($esc(fn($r, $s) => !empty($r['partner']) && empty($r['draft'])))],
                ['Valentine’s mysteries', 'Love letters, florists, weddings and one person with something to hide.', $mysGrid($mys(fn($m) => (bool)preg_match('/valentine|wedding|love letter|lovebird|florist|engagement|proposal|bride|groom/i', $m['title'] . ' ' . $m['teaser'])))],
                ['A harder case for after dinner', 'Level 3 whodunits for two sharp detectives – compare every time and every alibi.', $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] >= 3), 0, 6))],
                ['A printable murder mystery for the table', 'Case files with sealed envelopes – open one between the courses of a Valentine’s dinner.', $gnGrid(fn($c) => true)],
            ])),
            'faq' => [
                ['Is there a murder mystery game for two people?', 'Yes. Every case on Six Clues can be played by two: read the clues together and agree on the culprit. For a real two-player game, try an escape room for two such as <a href="/escape/a-table-for-two">A Table for Two</a>, where each of you sees a different room.'],
                ['Can we play if we are in different places?', 'Yes. The escape rooms for two are played on two phones, so you can be on a call in different cities – perfect for a long-distance Valentine’s Day.'],
                ['Is it free?', 'Yes – every mystery and escape room on Six Clues is free, with no download and no sign-up.'],
                ['How long does it take?', 'A mystery takes 5–30 minutes, an escape room about 45–60 minutes, and a printable game-night case file about two hours – long enough for a dinner.'],
            ],
        ],
        'halloween-murder-mystery' => [
            'title' => 'Halloween Murder Mystery & Escape Room – Free, Not Gory',
            'h1' => 'Halloween murder mystery games',
            'kicker' => 'Halloween · spooky, never gory · free',
            'description' => 'Free Halloween murder mystery games and escape rooms: haunted hotels, ghost walks, pumpkin sabotage and a Victorian séance. Spooky but never gory – play online or print the clues.',
            'lead' => 'Haunted hotels, ghost trains, a prize pumpkin gone wrong and a séance in 1888 – these free Halloween mysteries are spooky but never gory, so they work for a family Halloween night as well as an adult party. Play on a phone or the TV, or print the clues and hand them out.',
            'sections' => fn() => array_values(array_filter([
                ['Halloween escape rooms', 'Race the clock in the dark.', $escGrid($esc(fn($r, $s) => empty($r['draft']) && (bool)preg_match('/halloween|haunted|ghost|pumpkin|séance|seance|witch/i', $r['title'] . ' ' . $r['teaser'] . ' ' . $s)))],
                ['Spooky mysteries for the family', 'Level 1 cases with no murder – for children from about age 8.', $mysGrid($mys(fn($m) => (int)$m['level'] === 1 && !preg_match(CHRISTMAS_RE, $m['title'] . ' ' . $m['teaser']) && (bool)preg_match('/halloween|haunted|ghost|pumpkin|witch|spooky|skeleton|bat\b/i', $m['title'] . ' ' . $m['teaser'])))],
                ['Halloween murder mysteries for adults', 'Ghost walks, haunted hotels and alibis that don’t quite add up.', $mysGrid($mys(fn($m) => (int)$m['level'] >= 2 && !preg_match(CHRISTMAS_RE, $m['title'] . ' ' . $m['teaser']) && (bool)preg_match('/halloween|haunted|ghost|pumpkin|séance|seance|witch|spooky|graveyard/i', $m['title'] . ' ' . $m['teaser'])))],
                ['Printable party games', 'Case files with sealed envelopes for a Halloween party – dim the lights and open one at a time.', $gnGrid(fn($c) => true)],
            ])),
            'faq' => [
                ['Are the Halloween mysteries scary?', 'They are spooky, not scary: ghosts, haunted houses and pumpkins, but no gore. Level 1 cases have no murder at all, so they are fine for younger children.'],
                ['How do we play at a Halloween party?', 'Put a case on the TV and solve it together, or print the six clues and hide them around the room for the guests to find. For a long game, use a printable game-night case file with sealed envelopes.'],
                ['Is it free?', 'Yes – every mystery and escape room on Six Clues is free to play online or print, with no sign-up.'],
                ['What age is it for?', 'Level 1 is for children from about 8, level 2 for older kids and adults, and level 3 is really hard – for adults.'],
            ],
        ],
        'summer-mystery-games' => [
            'title' => 'Summer Mystery Games for Kids & Adults – Free Detective Puzzles',
            'h1' => 'Summer mystery games',
            'kicker' => 'Summer holidays · free',
            'description' => 'Free summer mystery games: beach clubs, kite festivals, hotels and summer fairs. Detective puzzles for kids and adults – play on a phone on holiday or print the clues for a rainy day.',
            'lead' => 'Holiday at last – and a rainy afternoon, a long car journey or a quiet evening at the campsite. These free summer mysteries are set at beach clubs, kite festivals, hotels and village fairs, take 5–30 minutes and work on a phone with no download. Easy cases for children, hard ones for adults.',
            'sections' => fn() => array_values(array_filter([
                ['Summer mysteries', 'Beach huts, festivals and holiday hotels – and one person who isn’t telling the truth.', $mysGrid($mys(fn($m) => (bool)preg_match('/summer|beach|holiday|camp|ice cream|festival|fair\b|pool|seaside|kite|picnic|sandcastle|hotel/i', $m['title'] . ' ' . $m['teaser'])))],
                ['Escape rooms for a rainy day', 'Put one on the TV and race the clock together.', $escGrid($esc(fn($r, $s) => empty($r['draft']) && (bool)preg_match('/island|beach|dinosaur|zoo|pirate|castaway|temple|dive/i', $r['title'] . ' ' . $r['teaser'] . ' ' . $s)))],
                ['Printable case files for the holiday', 'Print a case before you leave – no Wi-Fi needed at the campsite.', $gnGrid(fn($c) => true)],
            ])),
            'faq' => [
                ['Can we play without internet on holiday?', 'Print a case before you go: every mystery has a printable version, and the game-night case files are made for the table. Online play needs only a phone and a little data.'],
                ['Is it good for a long car journey?', 'Yes. One person reads the clues aloud and everyone discusses who did it – a level 1 case takes about 10 minutes.'],
                ['Is it free?', 'Yes – all games on Six Clues are free, with no download and no sign-up.'],
                ['What age is it for?', 'Level 1 is for children from about 8, level 2 for older kids and adults, and level 3 is really hard – for adults.'],
            ],
        ],
        'new-years-eve-murder-mystery' => [
            'title' => 'New Year’s Eve Murder Mystery & Escape Room – Free Party Games',
            'h1' => 'New Year’s Eve murder mystery games',
            'kicker' => 'New Year’s Eve · free',
            'description' => 'Free New Year’s Eve murder mystery games and escape rooms: count down to midnight with a whodunit. Play online or print the clues for your NYE party.',
            'lead' => (gn_case('the-last-countdown') ? '<b>New for New Year’s Eve: <a href="/game-night/the-last-countdown">The Last Countdown</a></b> – a free, printable murder mystery for 2–6 adults (about two hours, hard): the owner of a harbour club is found dead after the countdown, and every suspect says “I was in the midnight photo”. ' : '') . (isset(ESCAPE_ROOMS['the-new-years-eve-express']) && empty(ESCAPE_ROOMS['the-new-years-eve-express']['draft']) ? 'For two: <a href="/escape/the-new-years-eve-express">The New Year’s Eve Express</a> is a free escape room played on two phones – one of you in the station, the other on the last train of the year, and you only leave before midnight if you talk. ' : '') . 'Looking for something to do before the countdown? Solve a murder while the clock ticks towards midnight. These free mysteries and escape rooms fit a New Year’s Eve party perfectly – print the clues for the table, or put an escape room on the TV and race the clock together.',
            'sections' => fn() => array_values(array_filter([
                gn_case('the-last-countdown') ? ['The New Year’s Eve game night', 'A full case file with three sealed envelopes – open one between the courses and make your accusation before midnight.', $gnGrid(fn($c) => $c['slug'] === 'the-last-countdown')] : null,
                gn_case('the-last-countdown') ? ['Plan the evening: a murder mystery that ends at midnight', 'The Last Countdown takes 2–2½ hours, so it fits neatly between dinner and the fireworks.', '<ul class="agepick">'
                    . '<li><b>About 21:30 – the start folder.</b> Print the case (or share it on your phones) and hand out the eight documents of the start folder: police report, statements, photos and messages.</li>'
                    . '<li><b>Over dessert – envelope B.</b> Each envelope says on the front what you must work out before you may open it, so nobody skips ahead.</li>'
                    . '<li><b>Around 23:15 – envelope C.</b> The last evidence narrows the suspects down.</li>'
                    . '<li><b>Before 23:50 – the accusation.</b> Everyone names the killer, the alibi trick, the giveaway clue and the motive – then open the solution and count down to midnight.</li>'
                    . '</ul>'] : null,
                isset(ESCAPE_ROOMS['the-midnight-balloons']) && empty(ESCAPE_ROOMS['the-midnight-balloons']['draft']) ? ['For the whole family', 'Kids can play too: a gentle New Year’s Eve escape room, and short level 1 cases from about age 8.', $escGrid($esc(fn($r, $s) => $s === 'the-midnight-balloons')) . $mysGrid(array_slice($mys(fn($m) => (int)$m['level'] === 1 && (bool)preg_match('/new year|midnight|countdown|fireworks/i', $m['title'] . ' ' . $m['teaser'])), 0, 3))] : null,
                ['New Year mysteries', 'Midnight, fireworks and one guest with something to hide.', $mysGrid($mys(fn($m) => (bool)preg_match('/new year|midnight|countdown|fireworks|champagne|clock/i', $m['title'] . ' ' . $m['teaser'])))],
                ['Race-the-clock escape rooms', 'Beat the timer before midnight strikes.', $escGrid($esc(fn($r, $s) => (bool)preg_match('/clock|midnight|countdown|last hour|night/i', $r['title'] . ' ' . $r['teaser'] . ' ' . $s)))],
                ['Printable party games for the table', 'Cold case files with sealed envelopes – open one at each toast.', $gnGrid(fn($c) => $c['slug'] !== 'the-last-countdown')],
            ])),
            'faq' => [
                ['How do I run a murder mystery on New Year’s Eve?', 'Print a case file, put the envelopes on the table and open one every half hour. Make the accusation just before midnight and reveal the culprit with the countdown.'],
                ['Is it free?', 'Yes – all games on Six Clues are free to play online or print.'],
                ['What time should we start a New Year’s Eve murder mystery?', 'For The Last Countdown, start around 21:30: the case takes 2–2½ hours for 2–6 players, so you can accuse the killer just before midnight. A short online case from the list below takes 5–30 minutes and fits in anywhere.'],
                ['Does it work for a big party?', 'Yes. Split guests into teams of 3–5, give each team a copy of the evidence and see who names the culprit first.'],
                ['Is there a New Year’s Eve game for kids?', 'Yes. <a href="/escape/the-midnight-balloons">The Midnight Balloons</a> is a gentle, free escape room for families (level 1, 1–4 players, about 45 minutes): the countdown clock in the village hall has stopped, and you have to start it before midnight. Nothing to print and no sign-up.'],
                ['Is there a New Year’s Eve game for just two people?', 'Yes. <a href="/escape/the-new-years-eve-express">The New Year’s Eve Express</a> is a free online escape room for two players on two phones – one in the station, one on the last train of the year. It takes about 50 minutes, needs no download or sign-up and also works when you are in different cities.'],
            ],
        ],
    ];
}

function landing_page(string $slug): void {
    if (!is_en() && landing_i18n_page($slug)) return;
    $L = landings()[$slug] ?? null;
    if (!$L) { not_found(); return; }
    page_start(['title' => $L['title'], 'path' => '/' . $slug, 'description' => $L['description']]);
    echo '<section class="gn-hero"><div class="wrap"><p class="kicker">' . e($L['kicker']) . '</p><h1>' . e($L['h1']) . '</h1><p class="lead">' . $L['lead'] . '</p></div></section>';
    foreach (array_filter(($L['sections'])()) as [$h, $intro, $html]) {
        if ($html === '') continue;
        echo '<section class="wrap"><h2>' . e($h) . '</h2><p>' . $intro . '</p>' . $html . '</section>';
    }
    $others = array_diff(array_keys(landings()), [$slug]);
    echo '<section class="wrap"><p>More free games: ' . implode(' · ', array_map(fn($s) => '<a href="/' . e($s) . '">' . e(landings()[$s]['h1']) . '</a>', $others)) . ' · <a href="/christmas-murder-mystery">Christmas murder mysteries</a> · <a href="/escape">all escape rooms</a> · <a href="/mysteries">all mysteries</a></p></section>';
    echo pin_box('page-' . $slug, '/' . $slug, $L['description']);
    echo faq_block($L['faq'], $L['h1'] . ' – questions');
    page_end();
}

/** Pinterest-friendly tall image + save button (only if the pin image exists). */
function pin_box(string $name, string $path, string $desc): string {
    $f = '/assets/img/pins/' . $name . '.jpg';
    if (!is_file(dirname(__DIR__) . $f)) return '';
    $href = 'https://www.pinterest.com/pin/create/button/?url=' . rawurlencode(url($path)) . '&media=' . rawurlencode(url($f)) . '&description=' . rawurlencode($desc);
    return '<section class="wrap pinbox"><a href="' . e($href) . '" target="_blank" rel="noopener"><img src="' . e($f) . '" alt="' . e($desc) . '" width="200" height="300" loading="lazy"></a><div><h2>Save it for later</h2><p>Planning a game night, a party or a rainy afternoon? Save this to Pinterest so you can find it again.</p><p><a class="btn btn-ghost" href="' . e($href) . '" target="_blank" rel="noopener">Save to Pinterest</a></p></div></section>';
}

/** Teachers already share our games through Google Classroom – make it one click. */
function classroom_box(string $path, string $title, string $kind): string {
    $u = url($path);
    $href = 'https://classroom.google.com/share?url=' . rawurlencode($u) . '&title=' . rawurlencode($title . ' – free ' . $kind . ' (Six Clues)');
    return '<section class="wrap classroom-share"><div><h2>Using this in class?</h2><p>Share it to Google Classroom in one click – pupils open it straight from the assignment, with no sign-up and no download. More ideas for teachers on <a href="/classroom">Six Clues Classroom</a>.</p></div><p><a class="btn btn-ghost" href="' . e($href) . '" target="_blank" rel="noopener" data-share-ch="classroom">Share to Google Classroom</a></p></section>';
}

/** Seasonal hub: every season with live content, ordered so the current/next season comes first. */
function seasons(): array {
    return [
        'black-friday' => ['Black Friday', '11-15', '11-30', '/black-friday-murder-mystery', '/black.friday|doorbuster|midnight sale|locked in the mall/i',
            'Bargain-hunting gone wrong: stolen deals, fake orders and a midnight sale that ends in murder.'],
        'christmas' => ['Christmas', '11-15', '12-26', '/christmas-murder-mystery', CHRISTMAS_RE,
            'Festive whodunits and Christmas escape rooms – from Santa’s workshop to a stolen star on Christmas Eve.'],
        'new-year' => ['New Year’s Eve', '12-20', '01-05', '/new-years-eve-murder-mystery', '/new year/i',
            'Count down to midnight with a puzzle – perfect for a New Year’s Eve party.'],
        'valentine' => ['Valentine’s Day', '01-25', '02-15', '/valentines-murder-mystery', '/valentine|wedding|love letter|lovebird|a table for two/i',
            'Love letters, wedding dramas and broken hearts – mysteries for date night.'],
        'easter' => ['Easter', '03-10', '04-25', '/easter-murder-mystery', '/easter|egg hunt|simnel|hot cross|good friday/i',
            'Egg hunts with a twist – Easter mysteries for the whole family.'],
        'halloween' => ['Halloween', '10-01', '11-01', '/halloween-murder-mystery', '/halloween|haunted|ghost|pumpkin|séance|seance|witch/i',
            'Spooky (but never gory) mysteries and escape rooms for Halloween night.'],
        'summer' => ['Summer holidays', '06-15', '08-31', '/summer-mystery-games', '/summer|beach club|kite festival|seaside|ice cream|sandcastle/i',
            'Beach clubs, kite festivals and holiday hotels – mysteries for a rainy afternoon or a long car journey.'],
    ];
}

function season_content(string $re): array {
    $esc = array_filter(escape_rooms(), fn($r, $s) => preg_match($re, $r['title'] . ' ' . $r['teaser'] . ' ' . $s), ARRAY_FILTER_USE_BOTH);
    $mys = array_values(array_filter(mysteries(), fn($m) => preg_match($re, $m['title'] . ' ' . $m['teaser'])));
    $gns = array_values(array_filter(array_map('gn_case', gn_slugs()), fn($c) => $c && preg_match($re, $c['title'] . ' ' . $c['teaser'])));
    return [$esc, $mys, $gns];
}

/** Days until the season starts (0 if it is on now). */
function season_distance(string $from, string $to): int {
    $md = date('m-d'); $on = $from <= $to ? ($md >= $from && $md <= $to) : ($md >= $from || $md <= $to);
    if ($on) return 0;
    $start = strtotime(date('Y') . '-' . $from); if ($start < time()) $start = strtotime((date('Y') + 1) . '-' . $from);
    return (int)ceil(($start - time()) / 86400);
}

function seasonal_page(): void {
    $u = current_user(); $prog = $u ? user_progress((int)$u['id']) : [];
    $list = [];
    foreach (seasons() as $k => $s) { [$esc, $mys, $gns] = season_content($s[4]); if ($esc || $mys || $gns) $list[$k] = [$s, $esc, $mys, $gns, season_distance($s[1], $s[2])]; }
    uasort($list, fn($a, $b) => $a[4] <=> $b[4]);
    page_start(['title' => 'Seasonal Mystery Games – Christmas, Black Friday, Halloween & More', 'path' => '/seasonal',
        'description' => 'Free seasonal murder mystery games and escape rooms: Christmas, Black Friday, New Year’s Eve, Valentine’s Day, Easter and Halloween. Play online or print.']);
    echo '<section class="gn-hero"><div class="wrap"><p class="kicker">Seasonal · free</p><h1>Seasonal mysteries & escape rooms</h1><p class="lead">A puzzle for every party of the year. Here you’ll find our holiday specials – the season that’s on right now comes first.</p>';
    echo '<p>' . implode(' · ', array_map(fn($k) => '<a href="#' . $k . '">' . e(seasons()[$k][0]) . '</a>', array_keys($list))) . '</p></div></section>';
    foreach ($list as $k => [$s, $esc, $mys, $gns, $d]) {
        $badge = $d === 0 ? '<span class="badge">On now</span> ' : ($d <= 45 ? '<span class="badge">In ' . $d . ' days</span> ' : '');
        echo '<section class="wrap" id="' . $k . '"><h2>' . $badge . e($s[0]) . '</h2><p>' . e($s[5]) . ($s[3] ? ' <a href="' . e($s[3]) . '">See all ' . e($s[0]) . ' games →</a>' : '') . '</p>';
        $cards = '';
        foreach (array_slice($esc, 0, 6, true) as $slug => $r) $cards .= escape_card($slug, $r);
        foreach ($gns as $c) $cards .= gn_card($c, $u);
        foreach (array_slice($mys, 0, max(3, 9 - count($esc))) as $m) $cards .= mystery_card($m, $prog);
        echo '<div class="grid">' . $cards . '</div></section>';
    }
    echo faq_block([
        ['Are the seasonal games free?', 'Yes – every mystery and escape room on Six Clues is free to play online or print.'],
        ['Which seasonal games work for kids?', 'Look for level 1: those are family-friendly, with thefts and pranks instead of anything scary.'],
        ['Do you add new seasonal games?', 'Yes – new holiday mysteries and escape rooms appear before each season.'],
    ], 'Seasonal games – questions');
    page_end();
}
