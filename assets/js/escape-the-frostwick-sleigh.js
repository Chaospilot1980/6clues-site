/* Six Clues escape room – The Frostwick Sleigh (level 1, built for TWO players, family-friendly). Uses escape-engine.js.
 * Side A: the Post Office sorting room + the bell tower. Side B: the toy workshop + the reindeer stable.
 * A snowstorm has cut the lights; the sleigh can't leave until both halves of the village work together.
 * A brass pneumatic mail tube between the post office and the workshop passes small items (shared flag `tube` = {i, to}).
 * Made to be played at a distance too: grandparents and grandchildren, friends in two cities – on a call, one phone each.
 * Solo: one player plays both sides and walks between the post office and the workshop through the snowy lane. */
EscapeEngine(E => {
const F = () => E.F, SF = () => E.SF, L = E.label;
const solo = E.solo;
const snowWall = (c1, c2) => `<rect width="1600" height="900" fill="${c1}"/>${Array.from({ length: 12 }, (_, i) => `<rect x="${i * 134}" y="0" width="128" height="640" fill="${i % 2 ? c2 : c1}"/>`).join('')}<rect y="640" width="1600" height="260" fill="#5a3a26"/><rect y="640" width="1600" height="10" fill="#c9a24a"/>`;
const night = () => `<rect width="1600" height="900" fill="#0d1a33"/>${Array.from({ length: 70 }, (_, i) => `<circle cx="${(i * 149) % 1600}" cy="${(i * 61) % 600}" r="${1 + i % 3}" fill="#fff" opacity=".7"/>`).join('')}<rect y="640" width="1600" height="260" fill="#e8eef6"/>`;
const ITEMS = {
  key: ['🗝️', 'Little brass key', 'A tiny brass key with a red ribbon. A tag: “SORTING DESK”.'],
  carrots: ['🥕', 'Bag of carrots', 'A paper bag of crunchy carrots. On it, in a child’s writing: “For the reindeer, from Noah, age 6”.'],
};

/* the brass mail tube between the post office (A) and the workshop (B) */
const tubeSide = room => room === 'postoffice' ? 'A' : 'B';
function tubeSpot(room, ph) {
  return { id: 'tube', photo: ph, keep: true, x: 700, y: 200, w: 200, h: 260,
    art: () => { const t = SF().tube, here = t && t.to === tubeSide(room); if (E.photo) return here ? `<circle cx="${ph[0] + ph[2] / 2}" cy="${ph[1] - 30}" r="34" fill="#f4d27a" opacity=".9"/><text x="${ph[0] + ph[2] / 2}" y="${ph[1] - 16}" font-size="40" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''; return `<rect x="760" y="120" width="80" height="360" rx="30" fill="#c9a24a"/><rect x="730" y="300" width="140" height="110" rx="14" fill="#a8842e"/>${here ? `<text x="800" y="372" font-size="54" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''}${L(800, 500, 'Mail tube')}`; },
    act: () => {
      const t = SF().tube;
      if (t && t.to === tubeSide(room)) { E.give(t.i); E.share('tube', null); return E.say(`Whoosh-pop! A capsule drops out. Inside: the ${ITEMS[t.i][1].toLowerCase()}.`); }
      if (t) return E.say(solo ? 'A capsule is waiting at the other end of the tube.' : `The capsule is on its way to ${E.mate}. Tell them to open the mail tube.`);
      E.say(room === 'postoffice' ? 'A brass mail tube. Put something small in a capsule and it whooshes across the square to the toy workshop.' : 'A brass mail tube. Put something small in a capsule and it whooshes across the square to the post office.');
    },
    use: Object.fromEntries(Object.keys(ITEMS).map(i => [i, () => { E.take(i); E.share('tube', { i, to: room === 'postoffice' ? 'B' : 'A' }); E.say(solo ? `Whoosh! The ${ITEMS[i][1].toLowerCase()} flies off to the ${room === 'postoffice' ? 'workshop' : 'post office'}.` : `Whoosh! The ${ITEMS[i][1].toLowerCase()} flies off. Tell ${E.mate} to open the mail tube.`); return true; }])) };
}
const walk = (to, label, x, y) => ({ id: 'walk-' + to, keep: true, x, y, w: 300, h: 120, hide: () => !solo, art: () => E.exit(label, x + 10, y + 70), act: () => E.go(to) });
const SYMS = ['⭐ STAR', '🎁 PRESENT', '☃️ SNOWMAN', '🔔 BELL', '🎄 TREE'];

return {
  start: 'postoffice', v: 1,
  sides: { A: ['postoffice', 'tower'], B: ['workshop', 'stable'] },
  starts: { A: 'postoffice', B: 'workshop' },
  items: ITEMS,
  rooms: {
    postoffice: {
      name: 'The Post Office',
      bg: () => snowWall('#7a2a22', '#842f26'),
      spots: [
        { id: 'calendar', photo: [55, 30, 425, 425], x: 60, y: 100, w: 300, h: 380, art: () => `<rect x="80" y="120" width="260" height="340" fill="#1e5a3a" stroke="#c9a24a" stroke-width="8"/>${Array.from({ length: 24 }, (_, i) => `<rect x="${95 + (i % 4) * 60}" y="${135 + Math.floor(i / 4) * 52}" width="50" height="42" fill="${[5, 12, 18, 23].includes(i) ? '#f4e3b0' : '#2e7a52'}"/>`).join('')}${L(210, 500, 'Advent calendar')}`,
          act: () => { E.note('advent', 'Advent calendar in the post office: only three little doors are open – day 3: a STAR, day 11: a PRESENT, day 19: a SNOWMAN.'); E.modal('<h2>The advent calendar</h2><p>Twenty-four little doors. Only three of them are open, and behind each one is a tiny picture:</p><p class="paper" style="font-size:1.3em">Day 3 – ⭐ a star<br>Day 11 – 🎁 a present<br>Day 19 – ☃️ a snowman</p><p class="small">Pinned beside it: “Toy cupboard code – ask the post office!”</p>'); } },
        { id: 'desk', photo: [47, 553, 633, 247], x: 380, y: 430, w: 380, h: 220, art: () => `<rect x="400" y="470" width="340" height="40" fill="#6a4a30"/><rect x="420" y="510" width="300" height="120" fill="#5a3a24"/><rect x="520" y="540" width="100" height="40" fill="${F().desk ? '#2a1a10' : '#c9a24a'}"/>${L(570, 670, 'Sorting desk')}`,
          act: () => F().desk ? E.say('The drawer is open. Rubber stamps, string, and the half label you already took.') : E.say('The sorting desk drawer is locked. A tiny keyhole with a red ribbon tied next to it.'),
          use: { key: () => { F().desk = 1; E.take('key'); E.note('halfA', 'Torn luggage label from the sorting desk: “S _ E _ G _” – every second letter is missing.'); E.modal('<h2>In the drawer</h2><p class="paper">Half of a torn luggage label. Every second letter is missing:<br><br><b style="font-size:1.7em;letter-spacing:.4em">S _ E _ G _</b></p><p>Maybe the other half is somewhere in the workshop?</p>'); return true; } } },
        tubeSpot('postoffice', [722, 400, 140, 190]),
        { id: 'letters', photo: [873, 160, 420, 393], x: 1000, y: 90, w: 320, h: 360, art: () => `<rect x="1010" y="100" width="300" height="320" fill="#5a3a24"/>${Array.from({ length: 12 }, (_, i) => `<rect x="${1020 + (i % 4) * 72}" y="${110 + Math.floor(i / 4) * 102}" width="64" height="92" fill="#3a2416"/><rect x="${1028 + (i % 4) * 72}" y="${150 + Math.floor(i / 4) * 102}" width="48" height="30" fill="#f4ead2"/>`).join('')}${L(1160, 460, 'Pigeonholes')}`,
          act: () => { E.note('letter', 'The very last letter in the pigeonholes: “Dear Father Christmas, I only wish that Grandpa can come for Christmas. Love from E _ _ A” – the name is smudged by snow.'); E.modal('<h2>The very last letter</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.5em">Dear Father Christmas,<br>I don’t need a big present this year. I only wish that Grandpa can come for Christmas.<br>Love from <span style="filter:blur(2px)">E</span> _ _ <span style="filter:blur(1px)">A</span></p><p class="small">Snow has smudged the name. The sacks are packed in the stable – maybe her name is on one of them?</p>'); } },
        { id: 'parcel', photo: [933, 587, 293, 207], x: 1060, y: 470, w: 260, h: 170, art: () => `<rect x="1080" y="500" width="220" height="120" fill="#b88a5a"/><line x1="1190" y1="500" x2="1190" y2="620" stroke="#c4232b" stroke-width="8"/>${L(1190, 660, 'Parcel')}`,
          act: () => { if (F().carrots) return E.say('Just brown paper and red string now.'); F().carrots = 1; E.give('carrots'); E.say('A lumpy parcel addressed “To the reindeer, Frostwick”. Inside: a bag of carrots! The reindeer live across the square, in the stable.'); } },
        { id: 'door', photo: [1333, 113, 260, 647], x: 1380, y: 140, w: 200, h: 500, art: () => E.door(1390, 160, 180, 460, F().tower, F().tower ? 'Stairs to the bell tower' : 'Tower door (locked)'),
          act: () => F().tower ? E.go('tower') : E.numLock('Tower door', 'A four-wheel number lock. The postmaster’s note: <i>“Code = the stock list on the workshop toy shelf: TRAINS, DOLLS, DRUMS, TEDDIES – one number for each.”</i> You can’t see the workshop from here.', 4, c => { if (c !== '4719') return false; F().tower = 1; E.say('Click! The door opens onto a winding staircase up to the bell tower.'); return true; }) },
        walk('workshop', 'Snowy lane → workshop', 300, 770),
      ],
    },
    tower: {
      name: 'The bell tower',
      bg: () => night(),
      spots: [
        { id: 'down', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('↓ Post office'), act: () => E.go('postoffice') },
        { id: 'bells', photo: [420, 73, 753, 553], x: 420, y: 60, w: 700, h: 520, art: () => `${['C', 'D', 'E', 'G'].map((n, i) => `<path d="M${520 + i * 160} 160 q-60 0 -70 150 h140 q-10 -150 -70 -150z" fill="#c9a24a"/><text x="${520 + i * 160}" y="350" font-size="34" text-anchor="middle" fill="#fff">${n}</text><line x1="${520 + i * 160}" y1="310" x2="${520 + i * 160}" y2="560" stroke="#d8c9a0" stroke-width="4"/>`).join('')}${L(770, 610, SF().bells ? 'The bells are ringing' : 'Four bells')}`,
          act: () => SF().bells ? E.say('The bells are still humming. Down in the square, the runway lights glow all the way to the stable.') : E.orderer('The four bells', 'Four bells with letters on them: C, D, E and G. A brass plaque: <i>“To light the sleigh runway, ring each bell once – in the order the carol on the workshop music box first needs it.”</i>', ['C', 'D', 'E', 'G'], o => { if (o.join('') !== 'EGCD') return false; E.share('bells', 1); E.say('DING – DONG – DING – DONG! All over the village the lights flicker on, and a line of lanterns lights the runway to the stable.'); return true; }) },
        { id: 'window', photo: [67, 93, 307, 480], x: 40, y: 80, w: 340, h: 520, art: () => `<rect x="60" y="100" width="300" height="460" rx="150" fill="#13284a" stroke="#c9a24a" stroke-width="10"/>${L(210, 600, 'Window')}`,
          act: () => E.say(SF().bells ? 'Through the window: the runway lanterns are lit, all the way to the stable doors.' : 'Through the frosty window: the whole village is dark. The runway to the stable is pitch black.') },
        { id: 'panel', photo: [1207, 267, 360, 340], x: 1180, y: 320, w: 360, h: 300, art: () => `<rect x="1200" y="360" width="320" height="220" rx="12" fill="#3a2a1a" stroke="#c9a24a" stroke-width="8"/><rect x="1340" y="300" width="30" height="100" fill="#c4232b"/>${L(1360, 640, 'Launch panel')}`,
          act: () => openLaunch() },
      ],
    },
    workshop: {
      name: 'The toy workshop',
      bg: () => snowWall('#4a3420', '#523a24'),
      spots: [
        { id: 'shelf', photo: [13, 53, 260, 690], x: 40, y: 100, w: 340, h: 440, art: () => `<rect x="60" y="120" width="300" height="400" fill="#6a4a30"/>${[220, 320, 420].map(y => `<rect x="60" y="${y}" width="300" height="12" fill="#3a2416"/>`).join('')}${L(210, 560, 'Toy shelf')}`,
          act: () => { E.note('toys', 'Toy shelf in the workshop: 4 wooden TRAINS, 7 DOLLS, 1 DRUM and 9 TEDDY BEARS.'); E.modal('<h2>The toy shelf</h2><p>Finished toys, waiting to be wrapped – most of them are already in sacks. A stock list is pinned to the shelf:</p><p class="paper" style="font-size:1.3em">🚂 Trains: 4<br>🪆 Dolls: 7<br>🥁 Drums: 1<br>🧸 Teddy bears: 9</p>'); } },
        { id: 'cupboard', photo: [320, 40, 280, 733], x: 400, y: 120, w: 260, h: 500, art: () => `<rect x="420" y="140" width="220" height="460" fill="${F().cup ? '#2a1a10' : '#2e6a8a'}" stroke="#c9a24a" stroke-width="8"/>${[0, 1, 2, 3].map(i => `<circle cx="530" cy="${230 + i * 90}" r="26" fill="#f4e3b0"/>`).join('')}${L(530, 640, 'Toy cupboard')}`,
          act: () => F().cup ? E.say('The cupboard is open: ribbons, wrapping paper and glue.') : E.cycler('Toy cupboard', 'Three picture dials on the door, top to bottom (the fourth one is stuck). A note: <i>“Same pictures as the open doors on the post office advent calendar – first day at the top.”</i>', [{ name: '1st', opts: SYMS }, { name: '2nd', opts: SYMS }, { name: '3rd', opts: SYMS }], v => { if (v.join() !== '⭐ STAR,🎁 PRESENT,☃️ SNOWMAN') return false; F().cup = 1; E.give('key'); E.say('The doors swing open. Hanging on a hook inside: a little brass key with a tag – “SORTING DESK”. The sorting desk is in the post office…'); return true; }, 'The dials click back to the start.') },
        tubeSpot('workshop', [640, 380, 130, 150]),
        { id: 'musicbox', photo: [867, 347, 167, 180], x: 900, y: 330, w: 300, h: 260, art: () => `<rect x="920" y="460" width="260" height="110" fill="#8a5a3a"/>${E.paper(960, 340, 180, 120, 4)}${L(1050, 600, 'Music box')}`,
          act: () => { E.note('music', 'Music box sheet on the workbench: “Jingle Bells” – first line: E E E · E E E · E G C D E.'); E.modal('<h2>The music box</h2><p>It plays a jingly tune. The sheet music on the stand says:</p><p class="paper" style="font-size:1.4em;letter-spacing:.15em">JINGLE BELLS<br>E E E · E E E · E G C D E …</p>'); } },
        { id: 'tag', photo: [1070, 455, 140, 95], x: 1210, y: 470, w: 160, h: 120, art: () => `<rect x="1220" y="490" width="120" height="70" fill="#f4ead2"/>${L(1280, 600, 'Torn tag')}`,
          act: () => { E.note('halfB', 'Torn luggage label on the workbench: “_ L _ I _ H” – every second letter is missing.'); E.modal('<h2>A torn label</h2><p class="paper">Half of a luggage label. Every second letter is missing:<br><br><b style="font-size:1.7em;letter-spacing:.4em">_ L _ I _ H</b></p>'); } },
        { id: 'barn', photo: [1307, 80, 293, 680], x: 1380, y: 140, w: 200, h: 500, art: () => E.door(1390, 160, 180, 460, F().barn, F().barn ? 'Door to the stable' : 'Stable door (locked)'),
          act: () => F().barn ? E.go('stable') : E.wordLock('Stable door', 'A six-letter lock. Carved above it: <i>“What the reindeer pull.”</i> And someone has written: “The two torn labels fit together!”', 6, w => { if (w !== 'SLEIGH') return false; F().barn = 1; E.say('The big door creaks open. Warm hay, jingling harness – the reindeer stable.'); return true; }) },
        walk('postoffice', '← Snowy lane → post office', 300, 790),
      ],
    },
    stable: {
      name: 'The reindeer stable',
      bg: () => snowWall('#5a4030', '#634636'),
      spots: [
        { id: 'back', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('← Workshop'), act: () => E.go('workshop') },
        { id: 'reindeer', photo: [13, 93, 800, 650], x: 40, y: 80, w: 700, h: 470, art: () => `${Array.from({ length: 4 }, (_, i) => `<rect x="${60 + i * 170}" y="140" width="150" height="360" fill="#3a2416"/><circle cx="${135 + i * 170}" cy="260" r="40" fill="#8a5a3a"/>`).join('')}${L(390, 560, 'Reindeer stalls')}`,
          act: () => F().fed ? E.say('Eight happy reindeer, crunching carrots, ready to fly.') : E.say('Eight reindeer peer out of their stalls – Dasher, Dancer, Prancer, Vixen, Comet, Cupid, Donner and Blitzen. They’re hungry and won’t let anyone near the harness.'),
          use: { carrots: () => { F().fed = 1; E.take('carrots'); E.say('Crunch, crunch! Eight happy reindeer. Now they stand still to be harnessed.'); return true; } } },
        { id: 'harness', photo: [880, 227, 187, 333], x: 760, y: 150, w: 240, h: 380, art: () => `<path d="M800 180 q80 140 0 300" stroke="#8a2a1a" stroke-width="18" fill="none"/>${[0, 1, 2, 3].map(i => `<circle cx="${830 + (i % 2) * 20}" cy="${220 + i * 70}" r="10" fill="#c9a24a"/>`).join('')}${L(880, 560, 'Harness')}`,
          act: () => { if (SF().harness) return E.say('The reindeer are harnessed and stamping in the snow.'); if (!F().fed) return E.say('The reindeer back away every time you lift the harness. They’re hungry – they need a treat first.'); E.share('harness', 1); E.say('Jingle, jingle – all eight reindeer are harnessed to the sleigh. Now the runway needs lights and the sleigh needs a flight order from the bell tower.'); } },
        { id: 'sleigh', photo: [1067, 340, 533, 447], x: 1020, y: 300, w: 540, h: 360, art: () => `<path d="M1060 560 h440 q40 0 40 -40 v-140 h-60 v100 h-380 z" fill="#c4232b"/><path d="M1040 620 h500" stroke="#c9a24a" stroke-width="12"/><rect x="1200" y="360" width="160" height="120" fill="#8a6a3a"/>${L(1290, 690, 'Sleigh & sack')}`,
          act: () => { E.note('sack', 'Tag on the last sack on the sleigh: “Last stop: 17 Holly Lane – for ELLA, and her Grandpa”.'); E.modal('<h2>The last sack</h2><p>A big sack of presents on the sleigh, with a brown tag:</p><p class="paper" style="font-family:Caveat,cursive;font-size:1.6em">Last stop: 17 Holly Lane<br>For ELLA – and a ticket home for her Grandpa</p><p>' + (SF().harness ? 'The reindeer are ready.' : 'The sleigh can’t leave until the reindeer are harnessed.') + ' The launch order comes from the bell tower.</p>'); } },
      ],
    },
  },
  combine: () => false,
  stages: [
    ['symbols', () => F().cup, ['The toy cupboard wants three pictures. Where could they come from?', 'The post office has an advent calendar with three open doors – ask your partner.', 'STAR, PRESENT, SNOWMAN.'], 'B'],
    ['key', () => F().desk, ['The sorting desk in the post office is locked. The key is in the toy cupboard.', 'Small things travel through the brass mail tube.', 'Put the little key in the mail tube in the workshop; the post office opens the tube and uses the key on the desk.']],
    ['tower', () => F().tower, ['The tower door wants the numbers from the workshop stock list.', 'The stock list on the toy shelf has trains, dolls, drums and teddies – the workshop can read it to you.', '4 7 1 9 → 4719.'], 'A'],
    ['sleigh', () => F().barn, ['The stable door wants a six-letter word. You each have half a torn label.', 'Read your halves aloud and slot them together: S _ E _ G _ and _ L _ I _ H.', 'SLEIGH.'], 'B'],
    ['carrots', () => F().fed, ['The reindeer are hungry. Who has a treat for them?', 'There is a parcel “for the reindeer” in the post office – send it through the mail tube.', 'Take the parcel (carrots), put them in the mail tube, the workshop takes them out and gives them to the reindeer.']],
    ['harness', () => SF().harness, ['The reindeer are fed. Now what do they need to pull the sleigh?', 'Tap the harness in the stable.', 'Tap the harness after feeding the reindeer.'], 'B'],
    ['bells', () => SF().bells, ['The bell tower has four bells: C, D, E, G. In which order?', 'The workshop music box has the carol. Which order do the four notes first appear in?', 'E E E · E E E · E G C D – first time each note appears: E, G, C, D.'], 'A'],
    ['launch', () => SF().won, ['The launch panel wants a name.', 'The last letter is smudged – but the tag on the last sack in the stable says who it is for.', 'ELLA.'], 'A'],
  ],
  intro: ['Frostwick, the last village before the North Pole · Christmas Eve · 23:15', 'The Frostwick Sleigh',
    solo ? `<p>A snowstorm has knocked out every light in the village, and the last sleigh of the night can’t leave. The post office and the toy workshop are on opposite sides of the square – and only a brass <b>mail tube</b> connects them.</p><p>Playing alone, you can run between the two buildings along the snowy lane. Get the sleigh in the air before midnight!</p>`
      : `<p>A snowstorm has knocked out every light in the village, and the last sleigh of the night can’t leave. ${E.side === 'A' ? 'You are in the <b>post office</b>.' : 'You are in the <b>toy workshop</b>.'} ${E.mate} is across the square in the ${E.side === 'A' ? 'toy workshop' : 'post office'}. Only a brass <b>mail tube</b> connects you.</p><p><b>You can’t see what your partner sees.</b> Talk to each other – on a call, across the table, or Grandma on one phone and you on another. Every lock needs something only the other side knows. Get the sleigh in the air before midnight!</p>`,
    solo ? 'The post office. Snow is piling up against the windows.' : (E.side === 'A' ? 'The post office. Snow is piling up against the windows. Say hello to your partner!' : 'The toy workshop. The stable door is locked. Say hello to your partner!')],
  timesUp: ['Midnight.', 'The church clock strikes twelve and the sleigh is still on the ground. Somewhere in Holly Lane, Ella falls asleep by the window, waiting.'],
  win: ['The sleigh is flying!', 'Bells ring, lanterns glow, and eight reindeer leap into the snowy sky. The very last stop tonight is 17 Holly Lane – where Ella finds a train ticket under the tree, with Grandpa’s name on it. Merry Christmas, from two of the best elves Frostwick has ever had!'],
};

function openLaunch() {
  if (SF().won) return E.say('The sleigh is already flying over the village!');
  if (!SF().bells) return E.say('The launch panel is dark. The runway needs lights first – the bells must ring.');
  if (!SF().harness) return E.say('A red lamp blinks: “REINDEER NOT HARNESSED”. That happens in the stable.');
  E.wordLock('Launch panel', 'Everything is green. One last question on the brass panel: <i>“Who is the very last letter from?”</i> The letter in the post office is smudged.', 4, w => { if (w !== 'ELLA') return false; E.say('You pull the big red lever…'); E.win(); return true; });
}
});
