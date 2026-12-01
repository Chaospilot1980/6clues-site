/* Six Clues escape room – The Two Cabins (level 1–2, built for TWO players). Uses escape-engine.js.
 * Side A: Cabin 7 + the promenade deck. Side B: the steward's pantry (cabin 8) + the engine room.
 * Every lock needs something only the other side can see – talk to each other. A brass letterbox in the wall
 * between cabin 7 and the pantry passes small items across (shared flag `hatch` = {i: item, to: 'A'|'B'}).
 * Solo: one player plays both sides and can walk between them through the steward's door. */
EscapeEngine(E => {
const F = () => E.F, SF = () => E.SF, L = E.label;
const solo = E.solo;
const panel = (c1, c2) => `<rect width="1600" height="900" fill="${c1}"/>${Array.from({ length: 9 }, (_, i) => `<rect x="${i * 180 + 10}" y="40" width="160" height="560" rx="8" fill="${c2}"/>`).join('')}<rect y="640" width="1600" height="260" fill="#3a2418"/><rect y="640" width="1600" height="10" fill="#c9a24a"/>`;
const sea = () => `<rect width="1600" height="900" fill="#0e1a2e"/>${Array.from({ length: 60 }, (_, i) => `<circle cx="${(i * 137) % 1600}" cy="${(i * 53) % 360}" r="2" fill="#e8eef8" opacity=".6"/>`).join('')}<rect y="420" width="1600" height="200" fill="#16283f"/><rect y="600" width="1600" height="300" fill="#7a5a3a"/>${Array.from({ length: 16 }, (_, i) => `<rect x="${i * 100}" y="600" width="4" height="300" fill="#5a4028"/>`).join('')}`;
const iron = () => `<rect width="1600" height="900" fill="#2a2a2c"/>${Array.from({ length: 8 }, (_, i) => `<rect x="0" y="${i * 112}" width="1600" height="6" fill="#3a3a3e"/>`).join('')}<rect y="680" width="1600" height="220" fill="#1c1c1e"/>`;
const ITEMS = { screwdriver: ['🪛', 'Screwdriver', 'A steward’s screwdriver with a brass ferrule.'], binoculars: ['🔭', 'Binoculars', 'Lady Ashford’s opera binoculars – surprisingly strong.'], key: ['🗝️', 'Lifeboat key', 'A brass key on a tag: “LIFEBOAT 4 – LOCKER”.'] };

/* the letterbox in the wall between cabin 7 (A) and the pantry (B) */
const myHatchSide = room => room === 'cabin' ? 'A' : 'B';
function hatchSpot(room, x, ph) {
  return { id: 'hatch', photo: ph, keep: true, x, y: 300, w: 160, h: 140,
    art: () => { const h = SF().hatch, here = h && h.to === myHatchSide(room); if (E.photo) return here ? `<circle cx="${ph[0] + ph[2] / 2}" cy="${ph[1] - 30}" r="34" fill="#f4d27a" opacity=".9"/><text x="${ph[0] + ph[2] / 2}" y="${ph[1] - 16}" font-size="40" text-anchor="middle">${ITEMS[h.i][0]}</text>` : ''; return `<rect x="${x}" y="320" width="160" height="100" rx="8" fill="#c9a24a"/><rect x="${x + 20}" y="350" width="120" height="20" fill="#1a1a1a"/>${here ? `<text x="${x + 80}" y="345" font-size="40" text-anchor="middle">${ITEMS[h.i][0]}</text>` : ''}${L(x + 80, 460, 'Brass letterbox')}`; },
    act: () => {
      const h = SF().hatch;
      if (h && h.to === myHatchSide(room)) { E.give(h.i); E.share('hatch', null); return E.say(`You pull the ${ITEMS[h.i][1].toLowerCase()} through the letterbox.`); }
      if (h) return E.say(solo ? 'Something is waiting in the letterbox on the other side of the wall.' : `It’s on its way to ${E.mate}. Tell them to look in the letterbox.`);
      E.say(room === 'cabin' ? 'A little brass letterbox in the wall – it opens into the steward’s pantry next door. Small things fit through.' : 'A brass letterbox in the wall – it opens into cabin 7 next door. Small things fit through.');
    },
    use: Object.fromEntries(Object.keys(ITEMS).map(i => [i, () => { E.take(i); E.share('hatch', { i, to: room === 'cabin' ? 'B' : 'A' }); E.say(solo ? `You push the ${ITEMS[i][1].toLowerCase()} through the letterbox into the ${room === 'cabin' ? 'pantry' : 'cabin'}.` : `You push the ${ITEMS[i][1].toLowerCase()} through. Tell ${E.mate} to take it from the letterbox.`); return true; }])) };
}
const walk = (to, label, x, y) => ({ id: 'walk-' + to, keep: true, x, y, w: 300, h: 120, hide: () => !solo, art: () => E.exit(label, x + 10, y + 70), act: () => E.go(to) });

return {
  start: 'cabin', v: 2,
  sides: { A: ['cabin', 'deck'], B: ['pantry', 'engine'] },
  starts: { A: 'cabin', B: 'pantry' },
  items: ITEMS,
  rooms: {
    cabin: {
      name: 'Cabin 7',
      bg: () => panel('#5a3826', '#6a432c'),
      spots: [
        { id: 'lamp', photo: [60, 150, 160, 150], x: 70, y: 120, w: 200, h: 260, art: () => `<rect x="150" y="140" width="40" height="160" fill="#c9a24a"/><path d="M110 140 L230 140 L200 90 L140 90z" fill="${F().lamp ? '#ffd98a' : '#8a6a4a'}"/>${L(170, 410, 'Wall lamp')}`,
          act: () => { F().lamp = 1; E.say('Click. Warm light fills the cabin – and the coloured porthole beside you lights up.'); } },
        { id: 'porthole', photo: [255, 170, 295, 295], x: 300, y: 110, w: 260, h: 260, art: () => `<circle cx="430" cy="240" r="110" fill="#1a1a2a" stroke="#c9a24a" stroke-width="16"/>${F().lamp ? `<rect x="360" y="150" width="140" height="56" fill="#c4232b"/><rect x="360" y="212" width="140" height="56" fill="#d9a520"/><rect x="360" y="274" width="140" height="56" fill="#2a5aa8"/>` : ''}${L(430, 400, 'Stained-glass porthole')}`,
          act: () => { if (!F().lamp) return E.say('Three panes of coloured glass – but in this gloom you can’t be sure of the colours. Switch the lamp on first.'); E.note('glass', 'Stained-glass porthole in cabin 7, top to bottom: RED, GOLD, BLUE.'); E.say('With the lamp on you can see three panes, top to bottom: RED, GOLD, BLUE.'); } },
        hatchSpot('cabin', 620, [640, 320, 135, 90]),
        { id: 'vent', photo: [925, 40, 220, 110], x: 840, y: 90, w: 240, h: 160, art: () => `<rect x="860" y="110" width="200" height="120" fill="#555"/>${[0, 1, 2, 3, 4].map(i => `<line x1="870" y1="${125 + i * 22}" x2="1050" y2="${125 + i * 22}" stroke="#222" stroke-width="6"/>`).join('')}${F().vent ? '' : [870, 1050].flatMap(x => [118, 222].map(y => `<circle cx="${x}" cy="${y}" r="7" fill="#c9a24a"/>`)).join('')}${L(960, 280, F().vent ? 'Open vent' : 'Air vent')}`,
          act: () => F().vent ? E.say('Behind the vent: dust, and the place where the torn note was.') : E.say('An air vent held on by four brass screws. Something white is stuck behind the grille.'),
          use: { screwdriver: () => { F().vent = 1; E.take('screwdriver'); E.note('halfA', 'Torn half of a note from the vent in cabin 7: “A _ C _ O _” (every second letter is missing).'); E.modal('<h2>Behind the vent</h2><p class="paper">A torn strip of paper. Every second letter has been torn away:<br><br><b style="font-size:1.6em;letter-spacing:.4em">A _ C _ O _</b></p><p>Someone must have the other half.</p>'); return true; } } },
        { id: 'trunk', photo: [1210, 540, 380, 230], x: 1120, y: 420, w: 360, h: 220, art: () => `<rect x="1140" y="460" width="320" height="170" rx="12" fill="${F().trunk ? '#5a3020' : '#7a4a2a'}" stroke="#c9a24a" stroke-width="8"/>${L(1300, 670, 'Steamer trunk')}`,
          act: () => F().trunk ? E.say('The trunk is open. Silk dresses, a hat box – nothing else useful.') : E.wordLock('Steamer trunk', 'Six brass letter wheels on the trunk lock. A little card in the lid slot: <i>“What every ship drops when it stops.”</i>', 6, w => { if (w !== 'ANCHOR') return false; F().trunk = 1; E.give('binoculars'); E.say('The lock springs open. On top of the dresses: a pair of opera binoculars.'); return true; }) },
        { id: 'door', photo: [880, 170, 380, 560], x: 860, y: 430, w: 220, h: 220, art: () => `${E.door(880, 440, 180, 200, F().door, F().door ? 'Door to the deck' : 'Cabin door (bolted)')}`,
          act: () => F().door ? E.go('deck') : E.numLock('Brass code plate', 'The door has been bolted from outside. Beside it, a steward’s code plate with four wheels and a little engraved sign: <i>“Steward’s code: the bells that rang tonight, in order.”</i> The bell board is in the pantry next door.', 4, c => { if (c !== '3926') return false; F().door = 1; E.say('Clack – the bolt slides back. Cold sea air pours in from the promenade deck.'); return true; }) },
        walk('pantry', 'Steward’s door → pantry', 300, 760),
      ],
    },
    deck: {
      name: 'The promenade deck',
      bg: () => sea(),
      spots: [
        { id: 'back', keep: true, x: 20, y: 740, w: 280, h: 130, art: () => E.exit('← Cabin 7'), act: () => E.go('cabin') },
        { id: 'flags', photo: [1200, 40, 340, 220], x: 980, y: 40, w: 520, h: 300, art: () => `<line x1="1000" y1="60" x2="1480" y2="300" stroke="#bbb" stroke-width="4"/>${[0, 1, 2, 3].map(i => `<rect x="${1040 + i * 110}" y="${70 + i * 55}" width="60" height="40" fill="#999"/>`).join('')}${L(1240, 360, 'Signal flags on the mast')}`,
          act: () => openFlags(), use: { binoculars: () => { F().bino = 1; openFlags(); return true; } } },
        { id: 'log', photo: [80, 170, 310, 420], x: 100, y: 200, w: 300, h: 300, art: () => `${E.paper(120, 230, 240, 220, 6)}${L(240, 490, 'Captain’s orders')}`,
          act: () => { E.note('orders', 'Captain’s standing orders, pinned on the deck: “For an emergency stop the engine-room telegraph must be rung in this order: HALF AHEAD – SLOW AHEAD – STOP – FINISHED WITH ENGINES.”'); E.modal('<h2>Captain’s standing orders</h2><p class="paper">EMERGENCY STOP – ring the engine telegraph in this order:<br><br>1. HALF AHEAD<br>2. SLOW AHEAD<br>3. STOP<br>4. FINISHED WITH ENGINES</p><p class="small">The telegraph itself is down in the engine room.</p>'); } },
        { id: 'list', photo: [425, 215, 255, 360], x: 460, y: 220, w: 280, h: 280, art: () => `${E.paper(480, 240, 240, 220, 5)}${L(600, 490, 'Passenger list')}`,
          act: () => { E.note('list', 'First-class passenger list: cabin 12 – Mr Silas VANCE · cabin 14 – Mrs Opal GREY · cabin 16 – Dr Hugo PIKE · cabin 18 – Miss Ruby LANE.'); E.modal('<h2>First-class passengers</h2><p class="paper">Cabin 7 – Lady Ashford<br>Cabin 12 – Mr Silas VANCE<br>Cabin 14 – Mrs Opal GREY<br>Cabin 16 – Dr Hugo PIKE<br>Cabin 18 – Miss Ruby LANE</p>'); } },
        { id: 'locker', photo: [725, 485, 465, 300], x: 800, y: 420, w: 420, h: 220, art: () => `<rect x="820" y="450" width="380" height="170" rx="10" fill="${F().locker ? '#3a5a3a' : '#d8d0c0'}" stroke="#555" stroke-width="8"/>${L(1010, 670, F().locker ? 'Lifeboat 4 – alarm panel' : 'Lifeboat 4 locker')}`,
          act: () => openLocker(), use: { key: () => { if (!SF().stopped) { E.say('The key turns – but a red lamp flashes: “LOCKED WHILE ENGINES RUN.” Someone has to stop the engines first.'); return true; } F().locker = 1; E.take('key'); E.say('The locker swings open. Inside: the ship’s emergency alarm panel.'); openLocker(); return true; } } },
      ],
    },
    pantry: {
      name: 'The steward’s pantry',
      bg: () => panel('#4a3a2e', '#54432f'),
      spots: [
        { id: 'bells', photo: [180, 25, 430, 350], x: 80, y: 90, w: 360, h: 260, art: () => `<rect x="100" y="110" width="320" height="200" fill="#2a1a10" stroke="#c9a24a" stroke-width="8"/>${[0, 1, 2, 3, 4, 5, 6, 7, 8].map(i => `<circle cx="${140 + (i % 5) * 60}" cy="${160 + Math.floor(i / 5) * 80}" r="16" fill="#c9a24a"/>`).join('')}${L(260, 340, 'Bell board')}`,
          act: () => { E.note('bells', 'Bell board in the pantry: the little flags show which cabin bells rang tonight, in order – 3, 9, 2, 6.'); E.modal('<h2>The bell board</h2><p>Every cabin has a bell to call the steward. Little red flags drop when a bell rings, and the night steward has chalked the order underneath:</p><p class="paper" style="font-size:1.5em;letter-spacing:.3em">3 – 9 – 2 – 6</p>'); } },
        { id: 'cupboard', photo: [1140, 95, 440, 775], x: 1120, y: 90, w: 380, h: 520, art: () => `<rect x="1140" y="110" width="340" height="480" fill="${F().cup ? '#3a2416' : '#6a4a30'}" stroke="#2a1a10" stroke-width="8"/>${[0, 1, 2].map(i => `<circle cx="1310" cy="${220 + i * 80}" r="22" fill="#888"/>`).join('')}${L(1310, 640, 'Linen cupboard')}`,
          act: () => F().cup ? E.say('The cupboard is open: napkins, polish, a spare bell rope.') : E.cycler('Linen cupboard', 'Three little coloured dials on the door, top to bottom. A brass plate: <i>“Same colours as the glass in cabin 7.”</i>', [{ name: 'Top', opts: ['RED', 'GOLD', 'BLUE', 'GREEN'] }, { name: 'Middle', opts: ['RED', 'GOLD', 'BLUE', 'GREEN'] }, { name: 'Bottom', opts: ['RED', 'GOLD', 'BLUE', 'GREEN'] }], v => { if (v.join() !== 'RED,GOLD,BLUE') return false; F().cup = 1; E.give('screwdriver'); E.note('halfB', 'Torn half of a note from the linen cupboard: “_ N _ H _ R” (every second letter is missing).'); E.modal('<h2>Inside the cupboard</h2><p>A steward’s screwdriver – and, tucked under the napkins, a torn strip of paper:</p><p class="paper"><b style="font-size:1.6em;letter-spacing:.4em">_ N _ H _ R</b></p><p>Someone must have the other half.</p>'); return true; }, 'Click. Nothing.') },
        hatchSpot('pantry', 560, [440, 420, 160, 95]),
        { id: 'book', photo: [705, 45, 380, 255], x: 780, y: 120, w: 260, h: 260, art: () => `<rect x="800" y="150" width="220" height="180" fill="#2a4a6a"/>${L(910, 370, 'Signal flag chart')}`, act: () => openChart() },
        { id: 'back', photo: [750, 320, 280, 520], x: 820, y: 470, w: 260, h: 180, art: () => `${E.door(840, 480, 200, 160, F().back, F().back ? 'Stairs to the engine room' : 'Back door (locked)')}`,
          act: () => F().back ? E.go('engine') : E.wordLock('Back door', 'A four-letter lock on the door to the engine-room stairs. Scratched on the frame: <i>“The word flying from the mast tonight.”</i> You can’t see the mast from in here – but the porthole cabin can reach the deck.', 4, w => { if (w !== 'TIDE') return false; F().back = 1; E.say('The lock gives. Iron stairs lead down to the thumping engine room.'); return true; }) },
        walk('cabin', '← Steward’s door → cabin 7', 300, 780),
      ],
    },
    engine: {
      name: 'The engine room',
      bg: () => iron(),
      spots: [
        { id: 'up', photo: [0, 100, 380, 780], keep: true, x: 20, y: 740, w: 280, h: 130, art: () => E.exit('↑ Pantry'), act: () => E.go('pantry') },
        { id: 'telegraph', photo: [660, 150, 240, 670], x: 560, y: 120, w: 360, h: 500, art: () => `<rect x="720" y="300" width="40" height="300" fill="#c9a24a"/><circle cx="740" cy="250" r="130" fill="#e9dcb8" stroke="#c9a24a" stroke-width="16"/>${L(740, 650, SF().stopped ? 'Telegraph: FINISHED WITH ENGINES' : 'Engine telegraph')}`,
          act: () => SF().stopped ? E.say('The engines have stopped. The ship drifts quietly.') : E.orderer('Engine telegraph', 'Four positions on the brass dial. Ring them in the right order to stop the ship.', ['STOP', 'SLOW AHEAD', 'FINISHED WITH ENGINES', 'HALF AHEAD'], o => { if (o.join() !== 'HALF AHEAD,SLOW AHEAD,STOP,FINISHED WITH ENGINES') return false; E.share('stopped', 1); E.say('Ding-ding! The pistons slow, cough – and stop. Up on deck the lifeboat lockers unlock.'); return true; }) },
        { id: 'keylog', photo: [1090, 150, 200, 315], x: 1000, y: 160, w: 300, h: 300, art: () => `${E.paper(1020, 180, 260, 240, 6)}${L(1150, 460, 'Master key log')}`,
          act: () => { E.note('keylog', 'Master key log in the engine room: “23:10 – master key signed out by the passenger in CABIN 12. Signature: a scrawl.”'); E.modal('<h2>Master key log</h2><p class="paper">22:00 – returned by night steward<br>23:10 – signed out by passenger, <b>CABIN 12</b> – “to fetch my medicine”<br>(signature: a scrawl)</p><p class="small">So the person who bolted you in came from cabin 12. But who sleeps in cabin 12?</p>'); } },
        { id: 'toolbox', photo: [1165, 630, 335, 220], x: 1320, y: 520, w: 240, h: 160, art: () => `<rect x="1340" y="560" width="200" height="100" fill="#a33"/>${L(1440, 700, 'Toolbox')}`,
          act: () => { if (F().keyTaken) return E.say('Spanners and oily rags.'); F().keyTaken = 1; E.give('key'); E.say('Under the spanners: a brass key tagged “LIFEBOAT 4 – LOCKER”. The lifeboats are up on deck – you can’t get there from here.'); } },
      ],
    },
  },
  combine: () => false,
  stages: [
    ['lamp', () => F().lamp, ['It’s dark in here. Is there a light?', 'The wall lamp switches on.', 'Tap the wall lamp, then look at the porthole.'], 'A'],
    ['colours', () => F().cup, ['The cupboard wants three colours. You can’t see them from the pantry.', 'Your partner’s cabin has a coloured porthole – ask them.', 'RED, GOLD, BLUE from top to bottom.'], 'B'],
    ['screwdriver', () => F().vent, ['The vent has screws. Someone else found a screwdriver.', 'Small things go through the brass letterbox in the wall.', 'The pantry passes the screwdriver through the letterbox; take it and use it on the vent.']],
    ['anchor', () => F().trunk, ['You each have half a torn note.', 'Read your halves aloud and slot them together: A _ C _ O _ and _ N _ H _ R.', 'ANCHOR.'], 'A'],
    ['door', () => F().door, ['The cabin door needs the steward’s code: the bells that rang tonight.', 'The bell board is in the pantry – ask your partner.', '3926.'], 'A'],
    ['flags', () => F().back, ['The pantry back door wants the word flying from the mast.', 'The cabin player can see the flags from the deck with the binoculars; the pantry has the flag chart. Describe them to each other.', 'Red-white-blue stripes = T, yellow with a black ball = I, yellow-blue-yellow = D, blue over red = E: TIDE.'], 'B'],
    ['stop', () => SF().stopped, ['The lifeboat lockers stay locked while the engines run.', 'The engine telegraph has an order – the captain’s orders on deck give it.', 'HALF AHEAD, SLOW AHEAD, STOP, FINISHED WITH ENGINES.']],
    ['key', () => F().locker || SF().won, ['The lifeboat locker needs a key.', 'The engine-room toolbox has it – send it through the letterbox between the cabin and the pantry.', 'Take the key from the toolbox, go to the pantry letterbox, push it through; the cabin player takes it and uses it on the locker.']],
    ['name', () => SF().won, ['The alarm panel wants the name of the person who locked you in.', 'The master key log says which cabin; the passenger list on deck says who sleeps there.', 'Cabin 12 → VANCE.']],
  ],
  intro: ['RMS Aurelia, North Atlantic · 14 March 1926 · 23:40', 'The Two Cabins',
    solo ? `<p>Somebody has stolen the Ashford sapphire – and locked the two people who saw them into their cabins. One of you is in <b>Cabin 7</b>, the other in the <b>steward’s pantry</b> next door. A brass letterbox in the wall is all that connects you.</p><p>Playing alone, you can switch between the two rooms through the steward’s door. Raise the alarm before the thief slips off the ship at Southampton.</p>`
      : `<p>Somebody has stolen the Ashford sapphire – and locked the two of you into neighbouring rooms. ${E.side === 'A' ? 'You are in <b>Cabin 7</b>.' : 'You are in the <b>steward’s pantry</b>.'} Your partner, ${E.mate}, is on the other side of the wall. A brass letterbox is all that connects you.</p><p><b>You can’t see what your partner sees.</b> Talk to each other – every lock needs something from the other side. Raise the alarm before the thief slips off the ship.</p>`,
    solo ? 'Cabin 7. The light is dim, and the door is bolted from outside.' : (E.side === 'A' ? 'Cabin 7. The light is dim, and the door is bolted from outside. Call out to your partner.' : 'The steward’s pantry. The back door is locked. Call out to your partner.')],
  timesUp: ['Dawn.', 'The ship docks at Southampton, and somewhere in the crowd on the gangway the Ashford sapphire walks ashore.'],
  win: ['The alarm bells ring all over the ship', 'The purser’s men find Silas Vance in cabin 12 with the Ashford sapphire sewn into his coat lining – and a master key in his pocket. The captain sends his compliments to the two cleverest passengers aboard.'],
};

function openFlags() {
  if (!F().bino && !E.has('binoculars')) return E.say('Four little flags flutter high on the mast. Too far to make out – you’d need something to see them better.');
  F().bino = 1;
  E.note('flagsSeen', 'Signal flags on the mast, top to bottom: 1) three upright stripes red–white–blue · 2) yellow with a black ball · 3) yellow–blue–yellow bands · 4) blue over red.');
  E.modal(`<h2>Through the binoculars</h2><p>Four flags, top to bottom:</p><svg viewBox="0 0 480 130" style="max-width:480px">
    <rect x="10" y="20" width="30" height="90" fill="#c4232b"/><rect x="40" y="20" width="30" height="90" fill="#fff"/><rect x="70" y="20" width="30" height="90" fill="#2a5aa8"/>
    <rect x="130" y="20" width="90" height="90" fill="#e8c020"/><circle cx="175" cy="65" r="24" fill="#111"/>
    <rect x="250" y="20" width="90" height="30" fill="#e8c020"/><rect x="250" y="50" width="90" height="30" fill="#2a5aa8"/><rect x="250" y="80" width="90" height="30" fill="#e8c020"/>
    <rect x="370" y="20" width="90" height="45" fill="#2a5aa8"/><rect x="370" y="65" width="90" height="45" fill="#c4232b"/></svg>
    <p class="small">You don’t know what they mean – but the steward’s pantry has a flag chart.</p>`);
}
function openChart() {
  E.note('chart', 'Signal flag chart (pantry): A = white/blue swallowtail · D = yellow–blue–yellow bands · E = blue over red · I = yellow with black ball · N = blue-and-white chequers · O = red/yellow diagonal · R = red with yellow cross · T = red–white–blue upright stripes.');
  E.modal(`<h2>Signal flag chart</h2><p class="paper">A – white and blue, swallow-tailed<br>D – yellow, blue, yellow (lying bands)<br>E – blue over red<br>I – yellow with a black ball<br>N – blue and white chequers<br>O – red and yellow, split corner to corner<br>R – red with a yellow cross<br>T – red, white, blue (upright stripes)</p><p class="small">You can’t see the mast from the pantry. Someone on deck could.</p>`);
}
function openLocker() {
  if (!F().locker) return E.say('Lifeboat 4’s locker is shut tight. A brass keyhole – and a small sign: “Locked while engines run.”');
  if (SF().won) return E.say('The alarm is ringing all over the ship.');
  E.wordLock('Emergency alarm panel', 'A big red lever behind a letter lock. The purser’s note: <i>“To ring the alarm, enter the SURNAME of the person you accuse.”</i>', 5, w => { if (w !== 'VANCE') return false; E.say('You heave the lever. Alarm bells ring from stem to stern!'); E.win(); return true; });
}
});
