<?php
declare(strict_types=1);
/* Escape rooms: point-and-click puzzle rooms played in the browser. Sign-in required, free.
 * The room itself (scenes, puzzles, hints) lives in assets/js/escape-<slug>.js; the server stores progress and finish times. */

const ESCAPE_ROOMS = [
    'the-clockmakers-last-hour' => [
        'title' => 'The Clockmaker’s Last Hour',
        'tagline' => 'One hour until midnight. Find the heart of the house.',
        'teaser' => 'Copenhagen, New Year’s Eve 1931. A master clockmaker has died, and his will hides his workshop behind ten riddles. You have until the great clock strikes twelve.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 10, 'status' => 'New', 'level' => 1,
    ],
    'the-last-night-train' => [
        'title' => 'The Last Night Train',
        'tagline' => 'A courier vanishes on the Orient Express. One hour to the frontier.',
        'teaser' => 'Simplon-Orient-Express, 1934. The courier you were sent to meet has vanished from compartment 7, leaving a briefcase with three dials. At 06:00 the customs men board. Harder: three trails at once, and decoys along the way.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 13, 'status' => 'New', 'level' => 2,
    ],
    'the-lighthouse-at-gull-rock' => [
        'title' => 'The Lighthouse at Gull Rock',
        'tagline' => 'A storm, a dark tower, a ship due at the reef at two.',
        'teaser' => 'Cornwall, 15 November 1912. The keeper has vanished, the light is out and the steamer Marigold passes the reef at 02:00. Not everything written in this cottage is true.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 13, 'status' => 'New', 'level' => 2,
    ],
    'after-hours-at-the-museum' => [
        'title' => 'After Hours at the Museum',
        'tagline' => 'Locked in with the dinosaurs. The meteorite is a fake.',
        'teaser' => 'London, November 1958. You hid in the museum at closing time to prove the famous Kensington meteorite has been swapped for a fake. At 23:00 the thief comes back for the real one.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 13, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-alchemists-attic' => [
        'title' => 'The Alchemist’s Attic',
        'tagline' => 'The emperor was poisoned. Your master is in chains. Dawn is coming.',
        'teaser' => 'Prague Castle, 1610. A poison recipe in your master’s name, a chest only the four elements can open – and one hour before the guards come for the apprentice.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 13, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-sealed-tomb' => [
        'title' => 'The Sealed Tomb',
        'tagline' => 'Someone rolled the stone back. Your lamp has an hour of oil.',
        'teaser' => 'Valley of the Kings, November 1922. A rival expedition has sealed you inside a newly opened tomb. Somewhere, the workmen of three thousand years ago left another way out.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 13, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-polar-night' => [
        'title' => 'The Polar Night',
        'tagline' => 'No sun for weeks. No power. One plane, at one o’clock.',
        'teaser' => 'Svalbard, January 1958. The station chief went out to check the aerial and never came back – then the lights died. The last plane of the winter flies over at 01:00.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 13, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-last-airship' => [
        'title' => 'The Last Airship',
        'tagline' => 'The navigator is gone, the crew is locked in, and the ship is turning in the dark.',
        'teaser' => 'Over the North Atlantic, May 1936. The giant airship Valkyrie is drifting off course with her ballast draining away. One passenger aboard is not who he says.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 12, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-frostwick-sleigh' => [
        'title' => 'The Frostwick Sleigh',
        'tagline' => 'A Christmas escape room for two – even if you’re miles apart.',
        'teaser' => 'Christmas Eve in Frostwick. A snowstorm has knocked out the lights and the last sleigh can’t leave. One of you is in the post office, the other in the toy workshop – only a brass mail tube connects you. Talk, swap items and get the sleigh in the air before midnight.',
        'minutes' => 45, 'players' => '2 (or solo)', 'rooms' => 4, 'puzzles' => 8, 'status' => 'New', 'level' => 1, 'engine' => true, 'invite' => '🎄 I\'m in the Frostwick post office – you\'re in the toy workshop across the square. We have to work together to get the sleigh in the air before midnight! Free, no sign-up, one phone each:', 'partner' => true,
    ],
    'the-snowbound-lodge' => [
        'title' => 'The Snowbound Lodge',
        'tagline' => 'Snowed in at Granny’s mountain lodge – call the snowplough before dark.',
        'teaser' => 'Granny Ingrid has gone to the village for milk, and now the snow is too deep for her to get back. The phone line is down and it gets dark at five. One of you is downstairs, the other upstairs, with only Granny’s little food lift between you. Find the old radio and call the snowplough!',
        'minutes' => 30, 'players' => '2 (or solo)', 'rooms' => 4, 'puzzles' => 6, 'status' => 'New', 'level' => 1, 'engine' => true, 'invite' => '❄️ We’re snowed in at Granny’s lodge! I’m downstairs, you’re upstairs – let’s call the snowplough before dark. Free, no sign-up, one phone each:', 'partner' => true,
    ],
    'a-table-for-two' => [
        'title' => 'A Table for Two',
        'tagline' => 'A Valentine’s escape room for two – the proposal is at nine.',
        'teaser' => 'Valentine’s Day, 20:40. Leo wants to propose to Mia on the roof of Café Amour at nine – but he’s stuck in traffic, the ring is locked in the florist’s workshop next door and the roof is locked. One of you is in the florist’s, the other in the café, with only a serving hatch between you.',
        'minutes' => 45, 'players' => '2 (or solo)', 'rooms' => 4, 'puzzles' => 8, 'status' => 'New', 'level' => 2, 'engine' => true, 'invite' => '💐 I\'m in the florist\'s on Rosemary Lane – you\'re in the café next door. We have to set up Leo\'s proposal before nine! Free, no sign-up, one phone each:', 'partner' => true,
    ],
    'the-new-years-eve-express' => [
        'title' => 'The New Year’s Eve Express',
        'tagline' => 'A New Year’s Eve escape room for two – the fireworks start at midnight.',
        'teaser' => 'New Year’s Eve, 23:12. The last train to the Harbour City fireworks is stuck at Hollow Pines: the signalman has gone home and the driver has vanished. One of you is in the station, the other on the train – with only the ticket window between you.',
        'minutes' => 50, 'players' => '2 (or solo)', 'rooms' => 4, 'puzzles' => 9, 'status' => 'New', 'level' => 2, 'engine' => true, 'invite' => '🎆 I\'m in the Hollow Pines ticket office – you\'re on the last train, right outside my window. We have to get it to the fireworks before midnight! Free, no sign-up, one phone each:', 'partner' => true,
    ],
    'the-two-cabins' => [
        'title' => 'The Two Cabins',
        'tagline' => 'Two rooms, two players, one brass letterbox between you.',
        'teaser' => 'RMS Aurelia, 1926. A thief has stolen the Ashford sapphire and locked you and your partner into neighbouring rooms. You each see only your side – talk, swap items through the letterbox and raise the alarm.',
        'minutes' => 60, 'players' => '2 (or solo)', 'rooms' => 4, 'puzzles' => 9, 'status' => 'New', 'level' => 1, 'engine' => true, 'invite' => '🔓 I\'m locked in cabin 7 – you\'re in the steward\'s pantry next door. We only get out if we talk to each other. Free, no sign-up, two phones:', 'partner' => true,
    ],
    'the-codebreakers-hut' => [
        'title' => 'The Codebreakers’ Hut',
        'tagline' => 'A convoy at sea, a mole in the hut and one hour until six.',
        'teaser' => 'Buckinghamshire, May 1943. The Commander ran out into the night with an intercept and never came back. Somebody has sabotaged the machines – and a convoy is sailing into a trap.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 12, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-seance' => [
        'title' => 'The Séance',
        'tagline' => 'At midnight the spirits will ask for a fortune. You know it’s a trick.',
        'teaser' => 'Belgravia, Halloween 1888. A famous medium will make Lady Ashworth’s dead husband speak – and at midnight she signs away everything. You have been locked in the parlour for asking questions.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 12, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'santas-locked-workshop' => [
        'title' => 'Santa’s Locked Workshop',
        'tagline' => 'The sleigh leaves at seven. You are locked in.',
        'teaser' => 'The North Pole, Christmas Eve. Santa has a cold, the elves are at the party, and the newest elf is locked in the workshop. Find the key, the map and the bells before the sleigh is late. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 9, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-pirates-cove' => [
        'title' => 'The Pirate’s Cove',
        'tagline' => 'The tide is coming in. The treasure is somewhere in the dark.',
        'teaser' => 'Cornwall, 1721. You followed an old map into a smugglers’ cave and the tide has cut you off. Find Captain Blackwater’s treasure and his rowing boat before the cave floods. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 10, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'countdown-on-the-space-station' => [
        'title' => 'Countdown on the Space Station',
        'tagline' => 'The last capsule leaves in one hour. The power is out.',
        'teaser' => 'Star Station Lyra, 2049. A meteor storm has cut the power and the crew have gone home without you. Get the lights back, find the navigation chip and fly the last capsule home. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 9, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-enchanted-library' => [
        'title' => 'The Enchanted Library',
        'tagline' => 'When the last candle goes out, you stay for a hundred years.',
        'teaser' => 'A rainy afternoon in the old town library – and the door has vanished behind you. Talking owls, back-to-front writing and a magic circle: find the spell that takes you home. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 8, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-dinosaur-dig' => [
        'title' => 'The Dinosaur Dig',
        'tagline' => 'A sandstorm is coming. The jeep key is locked away.',
        'teaser' => 'The badlands, high summer. The professor has gone to town and a sandstorm is rolling in. Dig up the fossils, get the radio working and find the jeep key before the storm hits. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 7, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-speakeasy-raid' => [
        'title' => 'The Speakeasy Raid',
        'tagline' => 'The Feds raid at one. The real ledger is still hidden.',
        'teaser' => 'Chicago, February 1927. You are an undercover reporter at the Blue Parrot, the speakeasy where the mayor’s men drink for free. Find the boss’s real ledger and get out through the tunnel before the police storm in. Harder: decoy menus and a fake account book.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 10, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-last-dive' => [
        'title' => 'The Last Dive',
        'tagline' => 'A hundred metres down. One hour of air.',
        'teaser' => 'North Atlantic, October 1962. A gas leak has knocked out the crew of HMS Narwhal and the submarine lies on the seabed, slowly flooding. Seal the leak, restore the power and blow the right ballast tanks. Harder: old orders and crossed-out diagrams.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 9, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-inventors-laboratory' => [
        'title' => 'The Inventor’s Laboratory',
        'tagline' => 'At midnight the thieves come. The door needs lightning.',
        'teaser' => 'London, New Year’s Eve 1895. Professor Thornbury’s rival is coming for her great invention at midnight – and the door only opens when lightning drives the gears. Rebuild her machine in time. Harder: wrong cards, wrong lights, wrong order.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 8, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-sheriffs-jail' => [
        'title' => 'The Sheriff’s Jail',
        'tagline' => 'Framed for a bank robbery. The judge arrives at noon.',
        'teaser' => 'Copper Creek, Arizona, 1881. You woke up in jail for a robbery you didn’t commit, and the hanging judge rides in at noon. Escape the cell, find the real robber and the stolen gold, and ride for the marshal. Harder: three wanted posters, one robber.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 7, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'christmas-eve-at-holly-manor' => [
        'title' => 'Christmas Eve at Holly Manor',
        'tagline' => 'The diamond star is gone. The thief leaves at midnight.',
        'teaser' => 'Yorkshire, Christmas Eve 1923. The lights went out at nine, and the family’s diamond brooch vanished from the top of the tree. Find the star, unmask the lying guest and open the locked front door before the midnight sleigh. Harder: one guest’s story doesn’t add up.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 7, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-candy-factory' => [
        'title' => 'The Candy Factory',
        'tagline' => 'The gates open in an hour. The recipe is locked away.',
        'teaser' => 'Fizzwhistle’s Sweet Factory, opening day. The owner has vanished and the secret Rainbow Chew recipe is locked in his office. Dig through a sugar mountain, mix the syrups and crack the gumball safe. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 6, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-zoo-after-dark' => [
        'title' => 'The Zoo After Dark',
        'tagline' => 'Locked in the zoo at night. The alarm goes on in an hour.',
        'teaser' => 'You stayed too long at the penguin pool and the City Zoo has closed behind you. Feed the penguins, brave the dark reptile house and find the keeper’s keycard before the night alarm comes on. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 6, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-midnight-balloons' => [
        'title' => 'The Midnight Balloons',
        'tagline' => 'The countdown clock has stopped. Midnight is coming.',
        'teaser' => 'Hollyhock Village Hall, New Year’s Eve. The big countdown clock has stopped, and without it the balloons can’t fall at midnight. Find the clock key and start the countdown. A short, gentle New Year’s Eve room for families.',
        'minutes' => 45, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 5, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-snowmans-secret' => [
        'title' => 'The Snowman’s Secret',
        'tagline' => 'The village lights go on at six. The golden key is missing.',
        'teaser' => 'Little Frostwick, Christmas Eve. The golden key for the village Christmas lights has gone missing, and the whole village gathers at six. Give the snowman his nose back and follow the clues. A short, gentle room for families.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 5, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-detective-academy' => [
        'title' => 'The Detective Academy',
        'tagline' => 'Final exam: find out who stole the Golden Badge.',
        'teaser' => 'Exam day at the Detective Academy, and the Golden Badge has been stolen from its case. Use your magnifying glass, read the evidence and name the thief to pass. A family room for first-timers and young detectives.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 6, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-castaway-island' => [
        'title' => 'The Castaway Island',
        'tagline' => 'A ship passes once a day. Light the signal fire.',
        'teaser' => 'Shipwrecked on a tiny tropical island, you have one hour before the daily ship sails past. Trade with a cheeky monkey, open the parrot door and build a signal fire that shines for miles. A family room for first-timers.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 6, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-venetian-masquerade' => [
        'title' => 'The Venetian Masquerade',
        'tagline' => 'At midnight the masks come off – and the guards come for you.',
        'teaser' => 'Venice, Carnival 1756. A masked guest snatched the Doge’s sealed letter from your hands, and now you are the suspect. Unmask the spy, crack the cipher and escape by gondola before midnight. Harder: crossed-out music and a ballroom full of masks.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 7, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-berlin-safehouse' => [
        'title' => 'The Berlin Safehouse',
        'tagline' => 'A wall is going up tonight. At dawn the last way out closes.',
        'teaser' => 'East Berlin, 13 August 1961. Soldiers are building a wall through the city and your contact never came. Find the microfilm, develop it, forge your papers and reach the tunnel before dawn. Harder: test broadcasts and the wrong records.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 6, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-jaguar-temple' => [
        'title' => 'The Jaguar Temple',
        'tagline' => 'The door shut behind you. The river floods at sunset.',
        'teaser' => 'Yucatán, 1925. Your mentor vanished searching for the lost Jaguar Temple – and its stone door has just sealed behind you. Read Maya numbers, turn the great calendar and wake the jaguar before the river floods. Harder: looters left false signs.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 6, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-castle-under-siege' => [
        'title' => 'The Castle Under Siege',
        'tagline' => 'A traitor opens the gate at midnight. Light the beacon first.',
        'teaser' => 'Castle Ravenmoor, 1450. An army camps below the walls and one of the four knights plans to open the gate at midnight. Read the heraldry, open the first lord’s tomb, light the beacon and name the traitor. Harder: four knights, one boar.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 6, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-midnight-bank-job' => [
        'title' => 'The Midnight Bank Job',
        'tagline' => 'A gang is tunnelling into the vault. The alarm is dead.',
        'teaser' => 'New York, 1935. You are the night watchman, the phone is cut, the alarm fuse is gone – and someone is digging into the vault. Lock the time lock, fix the alarm and call the police before the gang breaks through. Harder: there is an inside man.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 7, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-north-pole-post-office' => [
        'title' => 'The North Pole Post Office',
        'tagline' => 'A lost letter, a golden stamp and a sleigh that leaves at midnight.',
        'teaser' => 'Find a lost letter to Santa, get it stamped and onto the sleigh before midnight – a free Christmas escape room for families.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 6, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-gingerbread-house' => [
        'title' => 'The Gingerbread House',
        'tagline' => 'Locked inside a life-size gingerbread house – and the judges come at noon.',
        'teaser' => 'Trapped inside Grandma Ginny’s giant gingerbread house: mend the stairs, crack the cookie code and find the sugar key. Free family escape room.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 7, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
    'the-christmas-market-heist' => [
        'title' => 'The Christmas Market Heist',
        'tagline' => 'Someone stole the golden star off the market tree. One stallholder is lying.',
        'teaser' => 'The golden star is gone from the Christmas market tree. Check the alibis, crack the carousel and find the thief before the lights go on.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 4, 'puzzles' => 5, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'the-misers-christmas-eve' => [
        'title' => 'The Miser’s Christmas Eve',
        'tagline' => 'London, 1843. The clerks’ Christmas wages are locked in a miser’s safe.',
        'teaser' => 'Victorian London, Christmas Eve: open old Mr Grimble’s safe and get the clerks’ wages home before midnight. A free online escape room.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 7, 'status' => 'New', 'level' => 2, 'engine' => true,
    ],
    'locked-in-the-mall' => [
        'title' => 'Locked In the Mall',
        'tagline' => 'Black Friday night: the shutters are down and you are still inside.',
        'teaser' => 'Shopped too long on Black Friday? Get out of the locked mall before the cleaners arrive – a free family escape room to play online.',
        'minutes' => 60, 'players' => '1–4', 'rooms' => 3, 'puzzles' => 5, 'status' => 'New', 'level' => 1, 'engine' => true,
    ],
];
const ESCAPE_LIMIT_MS = 3600000;

/* Draft rooms (no artwork yet) are only visible to admins. */
function escape_rooms(): array { return array_filter(ESCAPE_ROOMS, fn($r) => empty($r['draft']) || is_admin()); }
function escape_room(string $slug): ?array { return escape_rooms()[$slug] ?? null; }

function escape_migrate(PDO $pdo, string $id, string $engine): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS escape_runs (
        id $id,
        user_id INT NOT NULL,
        slug VARCHAR(100) NOT NULL,
        state TEXT NOT NULL,
        started_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL,
        finished_at DATETIME NULL,
        time_ms INT NULL,
        hints INT NULL,
        active TINYINT NOT NULL DEFAULT 1
    )$engine");
    $pdo->exec('CREATE INDEX IF NOT EXISTS escape_user ON escape_runs (user_id, slug)');
    // Guests can play too: user_id = 0 and the browser's guest id. Their runs move to the account on sign-in.
    try { $pdo->query('SELECT guest_id FROM escape_runs LIMIT 1'); }
    catch (Throwable $e) { $pdo->exec('ALTER TABLE escape_runs ADD COLUMN guest_id VARCHAR(40) NULL'); }
}

/** The active run for a signed-in player ($uid > 0) or, with $uid = 0, for this browser's guest id. */
function escape_run(int $uid, string $slug, ?string $gid = null): ?array {
    if ($uid > 0) { $st = db()->prepare('SELECT * FROM escape_runs WHERE user_id = ? AND slug = ? AND active = 1 ORDER BY id DESC LIMIT 1'); $st->execute([$uid, $slug]); }
    elseif ($gid) { $st = db()->prepare('SELECT * FROM escape_runs WHERE user_id = 0 AND guest_id = ? AND slug = ? AND active = 1 ORDER BY id DESC LIMIT 1'); $st->execute([$gid, $slug]); }
    else return null;
    return $st->fetch() ?: null;
}
/** After sign-in: this browser's guest escape runs become the account's (keeps finished times for the leaderboard). */
function merge_guest_escapes(int $uid): void {
    $g = guest_id(); if (!$g) return;
    db()->prepare('UPDATE escape_runs SET user_id = ? WHERE user_id = 0 AND guest_id = ?')->execute([$uid, $g]);
}

/** Fastest finished runs inside the time limit, best per player. */
function escape_board(string $slug, int $limit = 10): array {
    $st = db()->prepare('SELECT r.user_id, MIN(r.time_ms) t, u.name, l.alias FROM escape_runs r JOIN users u ON u.id = r.user_id
        LEFT JOIN leaderboard l ON l.user_id = r.user_id
        WHERE r.slug = ? AND r.time_ms IS NOT NULL AND r.time_ms <= ? GROUP BY r.user_id, u.name, l.alias ORDER BY t ASC LIMIT ' . (int)$limit);
    $st->execute([$slug, ESCAPE_LIMIT_MS]);
    return $st->fetchAll();
}
/** Admin-only diagnostics for a room: the last 12 runs (anyone) + the deployed commit; mailed once per deploy to the first admin. */
function escape_admin_diag(string $slug): array {
    $rows = db()->prepare('SELECT r.id, r.user_id, r.guest_id, r.started_at, r.updated_at, r.finished_at, r.time_ms, r.hints, r.active, u.email FROM escape_runs r LEFT JOIN users u ON u.id = r.user_id WHERE r.slug = ? ORDER BY r.id DESC LIMIT 12');
    $rows->execute([$slug]); $rows = $rows->fetchAll();
    $sha = substr(trim((string)@file_get_contents(dirname(__DIR__, 2) . '/data/deployed_sha')), 0, 7);
    $me = current_user();
    $txt = "Room: $slug\nDeployed: $sha\nViewer: " . ($me ? $me['id'] . ' ' . $me['email'] : 'guest') . " · guest cookie: " . (guest_id() ?: '-') . "\nNow (UTC): " . now() . "\n\nid | user | guest | started | updated | finished | time_ms | hints | active\n";
    foreach ($rows as $r) $txt .= implode(' | ', [$r['id'], $r['user_id'] . ($r['email'] ? ' ' . $r['email'] : ''), substr((string)$r['guest_id'], 0, 8), $r['started_at'], $r['updated_at'], $r['finished_at'] ?? '-', $r['time_ms'] ?? 'NULL', $r['hints'] ?? '-', $r['active']]) . "\n";
    $txt .= "\nBoard: " . json_encode(escape_board($slug)) . "\n";
    $ev = db()->query("SELECT created_at, who, ref FROM events WHERE type = 'escape_post_failed' ORDER BY id DESC LIMIT 25")->fetchAll();
    $txt .= "\nFailed saves/finishes (all rooms, newest first): " . count($ev) . "\n";
    foreach ($ev as $e) $txt .= $e['created_at'] . ' | ' . $e['who'] . ' | ' . $e['ref'] . "\n";
    $stamp = dirname(__DIR__, 2) . '/data/escdiag-' . $sha . '-' . preg_replace('/[^a-z0-9-]/', '', $slug) . '.stamp';
    if (!is_file($stamp) && function_exists('smtp_send')) {
        @touch($stamp);
        $to = ((array)cfg('admin_emails', []))[0] ?? '';
        if ($to) @smtp_send($to, 'Six Clues escape diagnostics: ' . $slug, $txt, [(string)cfg('contact_email'), 'Six Clues']);
    }
    return ['txt' => $txt, 'html' => '<details class="small" open><summary>Admin: last runs of this room (deploy ' . htmlspecialchars($sha) . ')</summary><pre style="white-space:pre-wrap;font-size:.75rem">' . htmlspecialchars($txt) . '</pre></details>'];
}
/** This player's last 3 finished runs of a room (account, or this browser as a guest). */
function escape_my_runs(string $slug): array {
    $u = current_user();
    try {
        if ($u) { $st = db()->prepare('SELECT finished_at, time_ms FROM escape_runs WHERE user_id = ? AND slug = ? AND finished_at IS NOT NULL ORDER BY id DESC LIMIT 3'); $st->execute([(int)$u['id'], $slug]); }
        elseif ($g = guest_id()) { $st = db()->prepare('SELECT finished_at, time_ms FROM escape_runs WHERE user_id = 0 AND guest_id = ? AND slug = ? AND finished_at IS NOT NULL ORDER BY id DESC LIMIT 3'); $st->execute([$g, $slug]); }
        else return [];
        return $st->fetchAll();
    } catch (Throwable $e) { return []; }
}
/** Rooms this player (account or this browser) has finished: slug => true. */
function escape_done_slugs(): array {
    $u = current_user();
    try {
        if ($u) { $st = db()->prepare('SELECT DISTINCT slug FROM escape_runs WHERE user_id = ? AND finished_at IS NOT NULL'); $st->execute([(int)$u['id']]); }
        elseif ($g = guest_id()) { $st = db()->prepare('SELECT DISTINCT slug FROM escape_runs WHERE user_id = 0 AND guest_id = ? AND finished_at IS NOT NULL'); $st->execute([$g]); }
        else return [];
        return array_fill_keys($st->fetchAll(PDO::FETCH_COLUMN), true);
    } catch (Throwable $e) { return []; }
}
/** This player's best valid time in a room and, for an account, its rank among all players. */
function escape_my_best(string $slug): ?array {
    $u = current_user();
    if ($u) { $st = db()->prepare('SELECT MIN(time_ms) FROM escape_runs WHERE user_id = ? AND slug = ? AND time_ms IS NOT NULL AND time_ms <= ?'); $st->execute([(int)$u['id'], $slug, ESCAPE_LIMIT_MS]); }
    elseif ($g = guest_id()) { $st = db()->prepare('SELECT MIN(time_ms) FROM escape_runs WHERE user_id = 0 AND guest_id = ? AND slug = ? AND time_ms IS NOT NULL AND time_ms <= ?'); $st->execute([$g, $slug, ESCAPE_LIMIT_MS]); }
    else return null;
    $t = $st->fetchColumn(); if (!$t) return null;
    $rank = 0;
    if ($u) { $r = db()->prepare('SELECT COUNT(*) FROM (SELECT user_id, MIN(time_ms) b FROM escape_runs WHERE slug = ? AND user_id > 0 AND time_ms IS NOT NULL AND time_ms <= ? GROUP BY user_id) x WHERE b < ?'); $r->execute([$slug, ESCAPE_LIMIT_MS, (int)$t]); $rank = (int)$r->fetchColumn() + 1; }
    return ['t' => (int)$t, 'rank' => $rank];
}
function escape_clock(int $ms): string { $s = intdiv($ms, 1000); return sprintf('%d:%02d', intdiv($s, 60), $s % 60); }

/** Cover picture for an escape room: its most striking scene (falls back to the first scene file). */
/** The room to suggest after a win: same season first (Christmas / New Year), then one level up, then any other room. */
function escape_next(string $slug): ?array {
    $all = escape_rooms(); $cur = $all[$slug] ?? null; if (!$cur) return null;
    $season = fn($r) => (bool)preg_match('/christmas|santa|snowman|new year|sleigh|advent|reindeer|gingerbread|holly|frostwick/i', $r['title'] . ' ' . $r['teaser']);
    $lvl = (int)($cur['level'] ?? 1); $c = array_filter($all, fn($r, $k) => $k !== $slug && empty($r['draft']), ARRAY_FILTER_USE_BOTH);
    $score = function ($r) use ($cur, $lvl, $season) {
        $s = 0; if ($season($cur) && $season($r)) $s += 4; $l = (int)($r['level'] ?? 1);
        if ($l === min(3, $lvl + 1)) $s += 3; elseif ($l === $lvl) $s += 2;
        if (!empty($r['partner']) && !empty($cur['partner'])) $s += 1; if (($r['status'] ?? '') === 'New') $s += 1; return $s;
    };
    uasort($c, fn($a, $b) => $score($b) <=> $score($a));
    $k = array_key_first($c); return $k ? ['slug' => $k, 'title' => $c[$k]['title'], 'tagline' => $c[$k]['tagline'], 'level' => (int)($c[$k]['level'] ?? 1)] : null;
}

function escape_cover(string $slug): ?string {
    $pick = ['the-clockmakers-last-hour' => 'tower', 'the-last-night-train' => 'compartment', 'the-lighthouse-at-gull-rock' => 'lamp',
             'after-hours-at-the-museum' => 'hall', 'the-alchemists-attic' => 'attic', 'the-sealed-tomb' => 'burial', 'the-polar-night' => 'hut',
             'the-last-airship' => 'lounge', 'the-new-years-eve-express' => 'dining', 'the-codebreakers-hut' => 'hut', 'the-seance' => 'parlour', 'santas-locked-workshop' => 'workshop', 'the-pirates-cove' => 'grotto', 'countdown-on-the-space-station' => 'cockpit', 'the-enchanted-library' => 'tower', 'the-dinosaur-dig' => 'pit', 'the-speakeasy-raid' => 'bar', 'the-last-dive' => 'control', 'the-inventors-laboratory' => 'workshop', 'the-sheriffs-jail' => 'office', 'christmas-eve-at-holly-manor' => 'drawing', 'the-candy-factory' => 'floor', 'the-zoo-after-dark' => 'pool', 'the-snowmans-secret' => 'square', 'the-midnight-balloons' => 'hall', 'the-detective-academy' => 'evidence', 'the-castaway-island' => 'beach', 'the-venetian-masquerade' => 'ballroom', 'the-berlin-safehouse' => 'flat', 'the-jaguar-temple' => 'throne', 'the-castle-under-siege' => 'tower', 'the-midnight-bank-job' => 'vault', 'the-north-pole-post-office' => 'sorting', 'the-gingerbread-house' => 'kitchen', 'the-christmas-market-heist' => 'square', 'the-misers-christmas-eve' => 'office', 'locked-in-the-mall' => 'atrium', 'the-two-cabins' => 'cabin', 'the-frostwick-sleigh' => 'postoffice', 'a-table-for-two' => 'cafe', 'the-snowbound-lodge' => 'kitchen'];
    $dir = dirname(__DIR__) . '/assets/img/escape/' . $slug . '/';
    $f = isset($pick[$slug]) && is_file($dir . $pick[$slug] . '.jpg') ? $pick[$slug] . '.jpg' : (basename((string)(glob($dir . '*.jpg')[0] ?? '')) ?: null);
    return $f ? '/assets/img/escape/' . $slug . '/' . $f : null;
}
