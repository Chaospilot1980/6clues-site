/* Six Clues escape room – The Last Train of the Year (level 2, built for TWO players). Uses escape-engine.js.
 * New Year's Eve, 23:12. The last train to the city fireworks is stuck at Hollow Pines – the signalman has gone home.
 * Side A: the ticket office + the signal box. Side B: the dining car + the driver's cab.
 * The dining car stands right outside the ticket window: things are passed through the ticket hatch (shared flag `hatch` = {i, to}).
 * Solo: one player plays both sides and walks along the platform between the station and the train. */
EscapeEngine(E => {
const F = () => E.F, SF = () => E.SF, L = E.label;
const solo = E.solo;
const wall = (c1, c2) => `<rect width="1600" height="900" fill="${c1}"/>${Array.from({ length: 8 }, (_, i) => `<rect x="${i * 200}" y="0" width="190" height="620" fill="${i % 2 ? c2 : c1}"/>`).join('')}<rect y="620" width="1600" height="280" fill="#3a2a1e"/><rect y="620" width="1600" height="8" fill="#c9a24a"/>`;
const ITEMS = {
  key: ['🗝️', 'Brass desk key', 'A small brass key on a red tag: “TICKET DESK – DO NOT REMOVE”.'],
  driverkey: ['🔑', 'Driver’s key', 'A heavy steel key with a leather fob: “CAB 4417 – DRIVER ONLY”.'],
  token: ['🪙', 'Line token', 'A brass single-line token stamped “HOLLOW PINES – HARBOUR CITY”. No train may leave the station without it.'],
};

/* the ticket hatch between the ticket office (A) and the dining car window (B) */
const hatchSide = room => room === 'office' ? 'A' : 'B';
function hatchSpot(room, ph) {
  return { id: 'hatch', photo: ph, keep: true, x: 640, y: 220, w: 320, h: 260,
    art: () => { const t = SF().hatch, here = t && t.to === hatchSide(room); if (E.photo) return here ? `<circle cx="${ph[0] + ph[2] / 2}" cy="${ph[1] - 30}" r="34" fill="#f4d27a" opacity=".9"/><text x="${ph[0] + ph[2] / 2}" y="${ph[1] - 16}" font-size="40" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''; return `<rect x="660" y="240" width="280" height="200" rx="10" fill="#1b2b3f" stroke="#c9a24a" stroke-width="8"/><rect x="700" y="400" width="200" height="40" fill="#6a4a30"/>${here ? `<text x="800" y="370" font-size="54" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''}${L(800, 480, room === 'office' ? 'Ticket window' : 'Window to the ticket office')}`; },
    act: () => {
      const t = SF().hatch;
      if (t && t.to === hatchSide(room)) { E.give(t.i); E.share('hatch', null); return E.say(`You take the ${ITEMS[t.i][1].toLowerCase()} from the little brass tray.`); }
      if (t) return E.say(solo ? 'Something is waiting on the other side of the ticket window.' : `It’s on the tray on ${E.mate}’s side. Tell them to take it.`);
      E.say(room === 'office' ? 'The ticket window. The dining car is parked right outside – its window is an arm’s length away. Small things can be passed across on the brass tray.' : 'The dining-car window opens onto the platform, right in front of the station’s ticket window. Small things can be passed across on the brass tray.');
    },
    use: Object.fromEntries(Object.keys(ITEMS).map(i => [i, () => { E.take(i); E.share('hatch', { i, to: room === 'office' ? 'B' : 'A' }); E.say(solo ? `You put the ${ITEMS[i][1].toLowerCase()} on the tray.` : `You slide the ${ITEMS[i][1].toLowerCase()} across. Tell ${E.mate} to take it from the window.`); return true; }])) };
}
const walk = (to, label, x, y) => ({ id: 'walk-' + to, keep: true, x, y, w: 300, h: 120, hide: () => !solo, art: () => E.exit(label, x + 10, y + 70), act: () => E.go(to) });
const SYMS = ['🥂 GLASSES', '🎆 FIREWORK', '🕛 CLOCK', '🎈 BALLOON', '🎉 POPPER'];
const LEVERS = ['1 · Harbour City signal', '2 · Bridge Street points', '3 · Platform 1 starter', '4 · Elm Junction points'];

return {
  start: 'office', v: 1,
  sides: { A: ['office', 'signalbox'], B: ['dining', 'cab'] },
  starts: { A: 'office', B: 'dining' },
  items: ITEMS,
  rooms: {
    office: {
      name: 'The ticket office',
      bg: () => wall('#24364a', '#2a3d52'),
      spots: [
        { id: 'board', photo: [40, 60, 420, 360], x: 60, y: 80, w: 380, h: 300, art: () => `<rect x="70" y="90" width="360" height="260" fill="#111" stroke="#c9a24a" stroke-width="6"/>${[0, 1, 2, 3].map(i => `<rect x="90" y="${115 + i * 55}" width="320" height="36" fill="#222"/>`).join('')}${L(250, 400, 'Departure board')}`,
          act: () => { E.note('board', 'Departure board: 23:40 to HARBOUR CITY, platform 1, calling at Elm Junction and Bridge Street – “DELAYED – NO SIGNALMAN”. Arrives 23:58, just before the fireworks.'); E.modal('<h2>Departures</h2><p class="paper" style="font-family:monospace;font-size:1.15em;line-height:1.7">23:40 &nbsp;HARBOUR CITY &nbsp;&nbsp;Plat. 1<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;calling at ELM JUNCTION, BRIDGE STREET<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;arr. 23:58 &nbsp;★ fireworks at midnight ★<br><b style="color:#c4232b">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;DELAYED – NO SIGNALMAN</b></p>'); } },
        { id: 'lost', photo: [40, 470, 420, 330], x: 60, y: 430, w: 360, h: 180, art: () => `<rect x="70" y="440" width="340" height="150" fill="#5a3a24"/>${[0, 1, 2].map(i => `<rect x="${90 + i * 105}" y="460" width="90" height="110" fill="#8a6a3a"/>`).join('')}${L(240, 630, 'Lost property')}`,
          act: () => { E.note('lost', 'Lost-property shelf, three tagged items: a party popper 🎉 (found 30 Dec), a pair of champagne glasses 🥂 (found 21 Dec), a toy clock 🕛 (found 27 Dec). The tags say: “Claim in date order.”'); E.modal('<h2>Lost property</h2><p>Three things left on trains this week, each with a brown tag:</p><p class="paper" style="font-size:1.2em">🎉 Party popper – found <b>30 Dec</b><br>🥂 Two champagne glasses – found <b>21 Dec</b><br>🕛 A toy alarm clock – found <b>27 Dec</b></p><p class="small">Stamped on every tag: “CLAIM IN DATE ORDER”.</p>'); } },
        hatchSpot('office', [640, 230, 330, 300]),
        { id: 'desk', photo: [990, 470, 330, 300], x: 1000, y: 440, w: 320, h: 200, art: () => `<rect x="1010" y="470" width="300" height="40" fill="#6a4a30"/><rect x="1030" y="510" width="260" height="110" fill="#5a3a24"/><rect x="1110" y="540" width="100" height="36" fill="${F().desk ? '#2a1a10' : '#c9a24a'}"/>${L(1160, 660, 'Ticket desk')}`,
          act: () => F().desk ? E.say('The drawer is open: an ink pad, ticket rolls, and the signalman’s note you already read.') : E.say('The ticket desk drawer is locked. A small brass keyhole.'),
          use: { key: () => { F().desk = 1; E.take('key'); E.note('signote', 'Signalman’s note in the ticket desk: “Gone home – flu. Signal box code = the time the last train will REALLY leave (four figures). The guard knows how late we are.” Also in the drawer: half a ticket “M _ D _ I _ H _”.'); E.modal('<h2>In the drawer</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.4em">Gone home – flu. Sorry!<br>Signal box code = the time the last train will <u>really</u> leave. Four figures.<br>The guard always knows how late we are. – Stan</p><p>Under the note: half a torn ticket. Every second letter is missing: <b style="letter-spacing:.35em">M _ D _ I _ H _</b></p>'); return true; } } },
        { id: 'door', photo: [1360, 110, 220, 640], x: 1380, y: 140, w: 200, h: 480, art: () => E.door(1390, 160, 180, 440, F().box, F().box ? 'Stairs to the signal box' : 'Signal box door (locked)'),
          act: () => F().box ? E.go('signalbox') : E.numLock('Signal box door', 'A four-wheel number lock: <i>“Code = the real departure time of the last train.”</i>', 4, c => { if (c !== '2352') return false; F().box = 1; E.say('Click. A steep wooden staircase leads up to the signal box.'); return true; }) },
        walk('dining', 'Platform → dining car', 300, 770),
      ],
    },
    signalbox: {
      name: 'The signal box',
      bg: () => wall('#3a2a1e', '#42301f'),
      spots: [
        { id: 'down', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('↓ Ticket office'), act: () => E.go('office') },
        { id: 'diagram', photo: [60, 60, 560, 300], x: 60, y: 60, w: 560, h: 280, art: () => `<rect x="70" y="70" width="540" height="240" fill="#e8dcc0" stroke="#3a2a1e" stroke-width="6"/><path d="M100 250 h160 l80 -80 h120 l60 60 h60" stroke="#c4232b" stroke-width="8" fill="none"/>${L(340, 350, 'Track diagram')}`,
          act: () => { E.note('plate', 'Lever plate in the signal box: 1 = Harbour City signal, 2 = Bridge Street points, 3 = Platform 1 starter, 4 = Elm Junction points. Rule: “Starter first – then the route in the order the train meets it – the destination signal last.”'); E.modal('<h2>The lever plate</h2><p class="paper" style="font-size:1.15em">1 · Harbour City signal<br>2 · Bridge Street points<br>3 · Platform 1 starter<br>4 · Elm Junction points</p><p class="paper">RULE: pull the <b>starter</b> first, then the points <b>in the order the train meets them</b>, and the <b>destination signal</b> last.</p><p class="small">The order the train meets the junctions is on the driver’s route card – in the cab.</p>'); } },
        { id: 'levers', photo: [640, 200, 560, 520], x: 650, y: 180, w: 540, h: 460, art: () => `${[0, 1, 2, 3].map(i => `<rect x="${700 + i * 120}" y="${SF().levers ? 230 : 300}" width="40" height="330" rx="8" fill="${['#c4232b', '#222', '#c4232b', '#222'][i]}"/><text x="${720 + i * 120}" y="620" font-size="36" text-anchor="middle" fill="#fff">${i + 1}</text>`).join('')}${L(920, 670, SF().levers ? 'Levers set' : 'Lever frame')}`,
          act: () => SF().levers ? E.say('All four levers are over. Out on the line, the signals glow green all the way to Harbour City.') : E.orderer('The lever frame', 'Four heavy levers. Pull them in the right order – one wrong pull and they all spring back.', LEVERS, o => { if (o.map(x => x[0]).join('') !== '3241') return false; E.share('levers', 1); E.say('CLUNK – CLUNK – CLUNK – CLUNK. Far down the line, four signals turn green. The token machine on the wall gives a click.'); return true; }) },
        { id: 'shelf', photo: [60, 420, 520, 300], x: 60, y: 400, w: 520, h: 240, art: () => `<rect x="80" y="420" width="480" height="20" fill="#6a4a30"/><rect x="80" y="520" width="480" height="20" fill="#6a4a30"/><rect x="120" y="470" width="60" height="50" fill="#555"/>${F().dk ? '' : `<rect x="300" y="480" width="70" height="30" rx="6" fill="#8a6a3a"/>`}${L(320, 600, 'Tool shelf')}`,
          act: () => { if (F().dk) return E.say('Oil cans, a lamp, a tin of biscuits. Nothing else useful.'); F().dk = 1; E.give('driverkey'); E.say('Behind a tin of biscuits: a heavy steel key on a leather fob – “CAB 4417 – DRIVER ONLY”. The driver must have left it here when he went to look for the signalman. The cab is on the train…'); } },
        { id: 'tokens', photo: [1230, 240, 330, 420], x: 1220, y: 220, w: 330, h: 400, art: () => `<rect x="1240" y="240" width="280" height="360" rx="14" fill="#7a1e1e" stroke="#c9a24a" stroke-width="8"/><circle cx="1380" cy="420" r="50" fill="#c9a24a"/>${L(1380, 640, 'Token machine')}`,
          act: () => { if (F().token) return E.say('The token machine is empty – the token is out for the last train.'); if (!SF().levers) return E.say('A red brass machine: “LINE TOKEN – released only when the route is set.” It’s locked.'); F().token = 1; E.give('token'); E.say('Ding! The machine releases a brass token: “HOLLOW PINES – HARBOUR CITY”. The driver can’t leave without it – and the cab is on the train.'); } },
      ],
    },
    dining: {
      name: 'The dining car',
      bg: () => wall('#5a1e22', '#621f24'),
      spots: [
        { id: 'cabinet', photo: [40, 80, 380, 600], x: 60, y: 100, w: 320, h: 460, art: () => `<rect x="80" y="120" width="280" height="420" fill="${F().cab ? '#2a1a10' : '#3a2416'}" stroke="#c9a24a" stroke-width="8"/>${[0, 1, 2].map(i => `<circle cx="220" cy="${230 + i * 100}" r="28" fill="#f4e3b0"/>`).join('')}${L(220, 580, 'Bar cabinet')}`,
          act: () => F().cab ? E.say('The cabinet is open: champagne flutes, napkins and party hats.') : E.cycler('Bar cabinet', 'Three picture dials on the cabinet door. A card: <i>“Lost something? The station keeps it. Same three pictures, oldest first.”</i>', [{ name: '1st', opts: SYMS }, { name: '2nd', opts: SYMS }, { name: '3rd', opts: SYMS }], v => { if (v.join() !== '🥂 GLASSES,🕛 CLOCK,🎉 POPPER') return false; F().cab = 1; E.give('key'); E.say('The doors swing open. On a hook between the glasses: a small brass key with a red tag – “TICKET DESK”. The ticket desk is in the station…'); return true; }, 'The dials spin back.') },
        { id: 'guard', photo: [430, 470, 240, 300], x: 430, y: 470, w: 220, h: 200, art: () => `${E.paper(450, 490, 180, 130, -4)}${L(540, 660, 'Guard’s notebook')}`,
          act: () => { E.note('guard', 'Guard’s notebook on a table: “Last train 23:40 – held 12 minutes for the late bus from Elm Junction.”'); E.modal('<h2>The guard’s notebook</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.45em">31 Dec – last train, 23:40.<br>Held <b>12 minutes</b> for the late bus from Elm Junction. Then off we go!</p><p class="small">The guard himself is asleep in the last carriage, a party hat over his eyes.</p>'); } },
        hatchSpot('dining', [700, 200, 340, 300]),
        { id: 'menu', photo: [1060, 460, 260, 240], x: 1060, y: 470, w: 240, h: 200, art: () => `${E.paper(1080, 480, 200, 140, 3)}${L(1180, 660, 'Torn menu')}`,
          act: () => { E.note('halfB', 'Torn half of a ticket tucked in the dining-car menu: “_ I _ N _ G _ T” – every second letter is missing.'); E.modal('<h2>The New Year menu</h2><p>Smoked salmon, roast pheasant, chocolate bombe. Tucked inside: half a torn ticket. Every second letter is missing:</p><p class="paper"><b style="font-size:1.6em;letter-spacing:.35em">_ I _ N _ G _ T</b></p>'); } },
        { id: 'cabdoor', photo: [1360, 100, 220, 660], x: 1380, y: 140, w: 200, h: 480, art: () => E.door(1390, 160, 180, 440, F().cabin, F().cabin ? 'To the driver’s cab' : 'Cab door (locked)'),
          act: () => { if (F().cabin) return E.go('cab'); E.wordLock('Cab door', 'An eight-letter lock. A brass plate: <i>“The password is the moment we are all waiting for.”</i> Someone has scribbled: “The two halves of the torn ticket fit together.”', 8, w => { if (w !== 'MIDNIGHT') return false; F().cabin = 1; E.say('The door slides open: the driver’s cab, dark and cold. The driver must have gone to fetch the signalman.'); return true; }); } },
        walk('office', '← Platform → ticket office', 300, 790),
      ],
    },
    cab: {
      name: 'The driver’s cab',
      bg: () => wall('#1c2430', '#202a38'),
      spots: [
        { id: 'back', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('← Dining car'), act: () => E.go('dining') },
        { id: 'route', photo: [60, 120, 360, 400], x: 60, y: 120, w: 340, h: 360, art: () => `${E.paper(80, 140, 280, 300, -3)}${L(220, 500, 'Route card')}`,
          act: () => { E.note('route', 'Driver’s route card: Hollow Pines (platform 1) → BRIDGE STREET → ELM JUNCTION → Harbour City. (Tonight the train runs the coast loop – Bridge Street first.)'); E.modal('<h2>Route card – train 23:40</h2><p class="paper" style="font-size:1.2em">Hollow Pines, platform 1<br>↓<br><b>Bridge Street</b><br>↓<br><b>Elm Junction</b><br>↓<br>Harbour City</p><p class="paper small">31 Dec: coast loop because of the bridge works – Bridge Street <u>before</u> Elm Junction.</p>'); } },
        { id: 'panel', photo: [520, 260, 600, 420], x: 520, y: 260, w: 580, h: 380, art: () => `<rect x="540" y="280" width="540" height="320" rx="16" fill="#2c2c2c" stroke="#c9a24a" stroke-width="8"/>${[0, 1, 2].map(i => `<circle cx="${640 + i * 170}" cy="380" r="46" fill="#111" stroke="#c9a24a" stroke-width="4"/>`).join('')}<rect x="760" y="480" width="100" height="60" fill="${F().keyin ? '#3a8a3a' : '#555'}"/>${L(810, 640, 'Control panel')}`,
          act: () => F().keyin ? E.say('The panel is alive: dials glowing, brakes hissing.') : E.say('Everything is dead. A keyhole marked “DRIVER’S KEY”.'),
          use: { driverkey: () => { F().keyin = 1; E.take('driverkey'); E.say('You turn the driver’s key. The panel lights up, the brakes hiss. A small screen: “INSERT LINE TOKEN – AWAITING ROUTE”.'); return true; } } },
        { id: 'regulator', photo: [1150, 300, 400, 420], x: 1150, y: 300, w: 380, h: 360, art: () => `<rect x="1180" y="340" width="300" height="260" rx="14" fill="#333"/><rect x="1300" y="300" width="40" height="200" fill="#c4232b"/>${L(1330, 640, 'Token slot & regulator')}`,
          act: () => finish(),
          use: { token: () => { if (!F().keyin) { E.say('The cab is dead – the token slot won’t take anything until the driver’s key is turned.'); return true; } F().tokenin = 1; E.take('token'); E.say('The token drops into the slot with a satisfying clunk. One question left on the little screen.'); finish(); return true; } } },
      ],
    },
  },
  combine: () => false,
  stages: [
    ['cabinet', () => F().cab, ['The bar cabinet wants three pictures. Who keeps lost things?', 'The ticket office has a lost-property shelf – ask your partner to read the tags.', 'Oldest first: 🥂 GLASSES (21 Dec), 🕛 CLOCK (27 Dec), 🎉 POPPER (30 Dec).'], 'B'],
    ['desk', () => F().desk, ['The ticket desk in the station is locked. Where is the key?', 'The key is in the dining car – pass it across through the ticket window.', 'Put the brass key on the window in the dining car; the station takes it and uses it on the ticket desk.']],
    ['signalbox', () => F().box, ['The signal box code is the time the last train will REALLY leave.', 'The departure board says 23:40 – but the guard’s notebook in the dining car says how late it is.', '23:40 + 12 minutes = 23:52 → 2352.'], 'A'],
    ['cabdoor', () => F().cabin, ['The cab door wants an eight-letter word. You each have half a torn ticket.', 'Read your halves aloud and fit them together: M _ D _ I _ H _ and _ I _ N _ G _ T.', 'MIDNIGHT.'], 'B'],
    ['levers', () => SF().levers, ['The lever plate tells you the rule – but the order of the junctions is on the train.', 'Starter (3) first, the destination signal (1) last. The route card in the cab says which junction comes first.', 'Bridge Street before Elm Junction: 3 – 2 – 4 – 1.'], 'A'],
    ['driverkey', () => F().keyin, ['The cab is dead. It needs the driver’s key.', 'The driver went to look for the signalman – check the signal box.', 'The driver’s key is on the tool shelf in the signal box; take it down to the ticket window, pass it across, and the train side uses it on the control panel in the cab.']],
    ['token', () => F().tokenin, ['No train may leave without the line token.', 'The token machine in the signal box releases it once the levers are set.', 'Take the token, carry it down to the ticket window, pass it across and put it in the token slot in the cab.']],
    ['depart', () => SF().won, ['The screen asks where you are going.', 'Look at the departure board in the ticket office.', 'HARBOUR (city).'], 'B'],
  ],
  intro: ['Hollow Pines Station · New Year’s Eve · 23:12', 'The Last Train of the Year',
    solo ? `<p>The last train to the Harbour City fireworks should have left at 23:40 – but the signalman has gone home with the flu and the driver is nowhere to be seen. The dining car is parked right outside the station’s ticket window.</p><p>Playing alone, you can walk along the platform between the station and the train. Get the train to the city before midnight!</p>`
      : `<p>The last train to the Harbour City fireworks should have left at 23:40 – but the signalman has gone home with the flu and the driver is nowhere to be seen. ${E.side === 'A' ? 'You are in the <b>station ticket office</b>.' : 'You are in the train’s <b>dining car</b>.'} ${E.mate} is ${E.side === 'A' ? 'in the dining car, parked right outside your ticket window' : 'in the ticket office, right outside your window'}. You can pass small things across on the brass ticket tray.</p><p><b>You can’t see what your partner sees.</b> Talk to each other – on a call, across the table, or from two different cities. Get the train to the city before midnight!</p>`,
    solo ? 'The ticket office. Snow falls past the window; the dining car glows on the platform.' : (E.side === 'A' ? 'The ticket office. The dining car glows outside your window. Say hello to your partner!' : 'The dining car. Party hats on every table – and nobody to drive the train. Say hello to your partner!')],
  timesUp: ['Midnight.', 'Far away over Harbour City the sky explodes in colour – and the last train of the year is still standing at platform 1 in Hollow Pines.'],
  win: ['All aboard!', 'The token is in, the signals are green and the last train of the year rolls out of Hollow Pines. At 23:58 it pulls into Harbour City, and as the clock strikes twelve the whole carriage watches the fireworks burst over the harbour. Happy New Year!'],
};

function finish() {
  if (SF().won) return E.say('The train is already rolling towards Harbour City!');
  if (!F().keyin) return E.say('The cab is dead. The control panel needs the driver’s key first.');
  if (!SF().levers) return E.say('A red lamp: “ROUTE NOT SET – SIGNALS AT DANGER”. Someone has to set the levers in the signal box.');
  if (!F().tokenin) return E.say('“INSERT LINE TOKEN”. The token comes from the signal box.');
  E.wordLock('Destination', 'Everything is green. The screen asks one last thing: <i>“Destination?”</i> (7 letters)', 7, w => { if (w !== 'HARBOUR') return false; E.say('You push the regulator forward…'); E.win(); return true; });
}
});
