/* Six Clues escape room – A Table for Two (level 2, built for TWO players). Uses escape-engine.js.
 * Valentine's Day, 20:40. Leo wants to propose to Mia at 21:00 on the café roof – but he's stuck in traffic,
 * the ring is locked in the florist's workshop and the roof is locked.
 * Side A: the florist's shop + the workshop. Side B: Café Amour + the roof terrace.
 * The florist and the café share a serving hatch (shared flag `hatch` = {i, to}); the café orders table flowers through it.
 * Solo: one player plays both sides and walks along the pavement between the shop and the café. */
EscapeEngine(E => {
const F = () => E.F, SF = () => E.SF, L = E.label;
const solo = E.solo;
const wall = (c1, c2) => `<rect width="1600" height="900" fill="${c1}"/>${Array.from({ length: 8 }, (_, i) => `<rect x="${i * 200}" y="0" width="190" height="620" fill="${i % 2 ? c2 : c1}"/>`).join('')}<rect y="620" width="1600" height="280" fill="#4a2e2a"/><rect y="620" width="1600" height="8" fill="#d8a6a0"/>`;
const ITEMS = {
  roofkey: ['🗝️', 'Silver roof key', 'A small silver key on a pink ribbon: “CAFÉ AMOUR – ROOF”.'],
  bouquet: ['💐', 'Bouquet', 'Tulips, roses and daisies, tied with a red ribbon. A card: “For Mia – L.”'],
  ring: ['💍', 'Ring box', 'A little velvet box. You don’t open it – it isn’t yours to open.'],
};
const FLOWERS = ['🌷 TULIP', '🌹 ROSE', '🌼 DAISY', '🌸 ORCHID', '💮 LILY'];
const SWITCHES = ['A · Candles on the tables', 'B · Lanterns on the railing', 'C · Fairy lights in the vine', 'D · The big light-up sign'];

/* the serving hatch between the florist (A) and the café (B) */
const hatchSide = room => room === 'shop' ? 'A' : 'B';
function hatchSpot(room, ph) {
  return { id: 'hatch', photo: ph, keep: true, x: 640, y: 220, w: 320, h: 260,
    art: () => { const t = SF().hatch, here = t && t.to === hatchSide(room); if (E.photo) return here ? `<circle cx="${ph[0] + ph[2] / 2}" cy="${ph[1] - 30}" r="34" fill="#f4c2c2" opacity=".9"/><text x="${ph[0] + ph[2] / 2}" y="${ph[1] - 16}" font-size="40" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''; return `<rect x="660" y="240" width="280" height="200" rx="10" fill="#3a1e24" stroke="#d8a6a0" stroke-width="8"/>${here ? `<text x="800" y="370" font-size="54" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''}${L(800, 480, room === 'shop' ? 'Serving hatch to the café' : 'Serving hatch to the florist')}`; },
    act: () => {
      const t = SF().hatch;
      if (t && t.to === hatchSide(room)) { E.give(t.i); E.share('hatch', null); return E.say(`You take the ${ITEMS[t.i][1].toLowerCase()} from the hatch.`); }
      if (t) return E.say(solo ? 'Something is waiting on the other side of the hatch.' : `It’s on ${E.mate}’s side of the hatch. Tell them to take it.`);
      E.say(room === 'shop' ? 'A little serving hatch in the wall. The café next door orders its table flowers through it. Small things fit through.' : 'A little serving hatch in the wall to the florist next door – that’s where the table flowers come from. Small things fit through.');
    },
    use: Object.fromEntries(Object.keys(ITEMS).map(i => [i, () => { E.take(i); E.share('hatch', { i, to: room === 'shop' ? 'B' : 'A' }); E.say(solo ? `You put the ${ITEMS[i][1].toLowerCase()} in the hatch.` : `You pass the ${ITEMS[i][1].toLowerCase()} through the hatch. Tell ${E.mate} to take it.`); return true; }])) };
}
const walk = (to, label, x, y) => ({ id: 'walk-' + to, keep: true, x, y, w: 300, h: 120, hide: () => !solo, art: () => E.exit(label, x + 10, y + 70), act: () => E.go(to) });

return {
  start: 'shop', v: 1,
  sides: { A: ['shop', 'workshop'], B: ['cafe', 'roof'] },
  starts: { A: 'shop', B: 'cafe' },
  items: ITEMS,
  rooms: {
    shop: {
      name: 'The florist’s shop',
      bg: () => wall('#3e5a3a', '#44613f'),
      spots: [
        { id: 'counter', photo: [60, 420, 420, 260], x: 60, y: 420, w: 420, h: 240, art: () => `<rect x="70" y="460" width="400" height="160" fill="#6a4a30"/>${E.paper(150, 430, 200, 90, -3)}${L(270, 650, 'Shop counter')}`,
          act: () => { E.note('leo1', 'Leo’s note on the florist’s counter: “Stuck in traffic!! The workshop code is the time I booked our table PLUS the 15 minutes you need to make the bouquet. The ring is in the workshop safe. – Leo”'); E.modal('<h2>A note on the counter</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.4em">Stuck in traffic!!<br>Workshop code = the time I booked our table <u>plus</u> the 15 minutes you need for the bouquet.<br>The ring is in the workshop safe. Please, please help. – Leo</p>'); } },
        { id: 'cooler', photo: [80, 80, 360, 330], x: 80, y: 80, w: 360, h: 320, art: () => `<rect x="90" y="90" width="340" height="300" rx="10" fill="${F().cooler ? '#cfe8f0' : '#a8c8d8'}" stroke="#eee" stroke-width="6"/>${L(260, 410, F().cooler ? 'Flower cooler (open)' : 'Flower cooler')}`,
          act: () => F().cooler ? E.say('The cooler is open. Buckets of flowers – and an empty space where Leo’s bouquet stood.') : E.cycler('Flower cooler', 'Three flower dials on the cooler door. A tag in Leo’s writing: <i>“Mia’s bouquet – her three favourite flowers, in the order she says them.”</i>', [{ name: '1st', opts: FLOWERS }, { name: '2nd', opts: FLOWERS }, { name: '3rd', opts: FLOWERS }], v => { if (v.join() !== '🌷 TULIP,🌹 ROSE,🌼 DAISY') return false; F().cooler = 1; E.give('bouquet'); E.give('roofkey'); E.say('The cooler door clicks open. Inside: a finished bouquet with a red ribbon – and, tied to it, a small silver key: “CAFÉ AMOUR – ROOF”.'); return true; }, 'The dials spin back. Not her favourites in that order.') },
        hatchSpot('shop', [620, 220, 360, 300]),
        { id: 'orders', photo: [1040, 420, 300, 220], x: 1040, y: 420, w: 300, h: 220, art: () => `${E.paper(1060, 440, 260, 160, 2)}${L(1190, 650, 'Order book')}`,
          act: () => { E.note('orders', 'Florist’s order book, 14 Feb: 12 red roses for Mrs Patel; table flowers for Café Amour (daisies); “Leo – surprise bouquet, ready 20:45, NOT roses only – ask the café!”'); E.modal('<h2>Order book – 14 February</h2><p class="paper">• 12 red roses – Mrs Patel, collect 17:00<br>• Table flowers, daisies – Café Amour<br>• <b>Leo – surprise bouquet, ready 20:45.</b> NOT just roses! Her favourites are written on her table card at the café.</p>'); } },
        { id: 'wsdoor', photo: [1360, 120, 220, 620], x: 1380, y: 140, w: 200, h: 480, art: () => E.door(1390, 160, 180, 440, F().ws, F().ws ? 'Workshop' : 'Workshop (locked)'),
          act: () => F().ws ? E.go('workshop') : E.numLock('Workshop door', 'A four-number lock. <i>“Code = Leo’s table time + 15 minutes.”</i>', 4, c => { if (c !== '2045') return false; F().ws = 1; E.say('Click. The workshop smells of ribbons and cut stems.'); return true; }) },
        walk('cafe', 'Pavement → café', 300, 770),
      ],
    },
    workshop: {
      name: 'The workshop',
      bg: () => wall('#5a4030', '#62462f'),
      spots: [
        { id: 'back', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('← Shop'), act: () => E.go('shop') },
        { id: 'plan', photo: [80, 90, 440, 330], x: 80, y: 90, w: 440, h: 330, art: () => `${E.paper(100, 110, 400, 280, -2)}${L(300, 420, 'Lighting plan')}`,
          act: () => { E.note('plan', 'Leo’s lighting plan for the roof: “When she sits down: first the fairy lights in the vine, then the candles, then the lanterns – and the big sign LAST, so she sees it at the very end.”'); E.modal('<h2>Leo’s lighting plan</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.35em">When she sits down:<br>1. the fairy lights in the vine ✨<br>2. then the candles 🕯️<br>3. then the lanterns 🏮<br>4. and the big sign LAST – so she sees it at the very end!</p><p class="small">The switches are on the roof.</p>'); } },
        { id: 'safe', photo: [620, 300, 420, 380], x: 620, y: 300, w: 420, h: 360, art: () => `<rect x="640" y="320" width="380" height="300" rx="12" fill="${F().safe ? '#2a2a2a' : '#555'}" stroke="#999" stroke-width="8"/><circle cx="830" cy="470" r="60" fill="#888"/>${L(830, 650, F().safe ? 'Safe (open)' : 'Small safe')}`,
          act: () => { if (F().safe) return E.say('The safe is empty now.'); E.wordLock('Small safe', 'A four-letter lock. Stuck to it: <i>“The word on our love lock. – L.”</i>', 4, w => { if (w !== 'STAR') return false; F().safe = 1; E.give('ring'); E.say('The safe opens. Inside: a small velvet ring box. Now it has to get to the roof before nine.'); return true; }); } },
        { id: 'ribbons', photo: [1120, 200, 420, 400], x: 1120, y: 200, w: 420, h: 400, art: () => `${[0, 1, 2, 3, 4].map(i => `<circle cx="${1200 + i * 70}" cy="400" r="30" fill="${['#c4232b', '#e88', '#fff', '#c9a24a', '#8a2a6a'][i]}"/>`).join('')}${L(1330, 600, 'Ribbon wall')}`,
          act: () => E.say('Spools of ribbon in every shade of red and pink. Leo has already used the red one.') },
      ],
    },
    cafe: {
      name: 'Café Amour',
      bg: () => wall('#6a2a34', '#73303a'),
      spots: [
        { id: 'table7', photo: [60, 420, 420, 280], x: 60, y: 420, w: 420, h: 260, art: () => `<ellipse cx="270" cy="520" rx="200" ry="60" fill="#f4e8e0"/>${E.paper(200, 440, 140, 70, 4)}${L(270, 640, 'Table 7')}`,
          act: () => { E.note('card', 'Table card at table 7 (“Reserved – Mia & Leo”): Mia once wrote on it: “My favourite flowers? Tulips, roses and daisies – in that order!”'); E.modal('<h2>Table 7 – Reserved</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.4em">Mia &amp; Leo ♥<br><br>(on the back, in Mia’s writing, from their first date here:)<br>“My favourite flowers? <b>Tulips, roses and daisies</b> – in that order!”</p>'); } },
        { id: 'book', photo: [80, 80, 380, 300], x: 80, y: 80, w: 380, h: 300, art: () => `${E.paper(100, 100, 340, 240, -2)}${L(270, 380, 'Reservations book')}`,
          act: () => { E.note('book', 'Café reservations, 14 Feb: Table 3 – Patel, 19:00. Table 7 – Leo, 20:30 (“roof at 21:00 – SECRET!”). Table 9 – Okafor, 21:15.'); E.modal('<h2>Reservations – 14 February</h2><p class="paper">Table 3 – Patel – 19:00<br><b>Table 7 – Leo – 20:30</b> &nbsp;<i>(roof at 21:00 – SECRET!)</i><br>Table 9 – Okafor – 21:15</p>'); } },
        hatchSpot('cafe', [620, 200, 380, 320]),
        { id: 'cake', photo: [1040, 440, 280, 220], x: 1040, y: 440, w: 280, h: 220, art: () => `<rect x="1080" y="500" width="200" height="100" rx="20" fill="#f4c2c2"/>${L(1180, 650, 'Cake stand')}`,
          act: () => E.say('A heart-shaped chocolate cake under a glass dome. A tag: “Table 7 – after the big question.”') },
        { id: 'roofdoor', photo: [1360, 120, 220, 620], x: 1380, y: 140, w: 200, h: 480, art: () => E.door(1390, 160, 180, 440, F().roof, F().roof ? 'Stairs to the roof' : 'Roof door (locked)'),
          act: () => F().roof ? E.go('roof') : E.say('The door to the roof terrace is locked. A small silver keyhole.'),
          use: { roofkey: () => { F().roof = 1; E.take('roofkey'); E.say('The silver key turns. Narrow stairs lead up to the roof terrace.'); return true; } } },
        walk('shop', '← Pavement → florist', 300, 790),
      ],
    },
    roof: {
      name: 'The roof terrace',
      bg: () => wall('#1c1a30', '#221f38'),
      spots: [
        { id: 'down', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('↓ Café'), act: () => E.go('cafe') },
        { id: 'locks', photo: [60, 120, 420, 360], x: 60, y: 120, w: 420, h: 360, art: () => `<rect x="80" y="160" width="380" height="20" fill="#888"/>${[0, 1, 2, 3, 4].map(i => `<rect x="${110 + i * 70}" y="190" width="40" height="55" rx="8" fill="${i === 2 ? '#c4232b' : '#c9a24a'}"/>`).join('')}${L(270, 500, 'Love locks on the railing')}`,
          act: () => { E.note('locks', 'Love locks on the roof railing. The red one: “L + M – STAR – our first night here”.'); E.modal('<h2>Love locks</h2><p>Dozens of padlocks on the railing, each with initials. One red lock is newer than the rest:</p><p class="paper" style="font-size:1.3em"><b>L + M</b><br>“STAR”<br>our first night here</p>'); } },
        { id: 'switches', photo: [560, 140, 440, 360], x: 560, y: 140, w: 440, h: 360, art: () => `<rect x="580" y="160" width="400" height="300" rx="12" fill="#2a2a2a"/>${[0, 1, 2, 3].map(i => `<rect x="${620 + i * 90}" y="${SF().lights ? 230 : 300}" width="40" height="110" rx="6" fill="${SF().lights ? '#f4d27a' : '#666'}"/>`).join('')}${L(780, 500, SF().lights ? 'Lights on' : 'Light switches')}`,
          act: () => SF().lights ? E.say('The roof glows: fairy lights, candles, lanterns – and the big sign.') : E.orderer('The light switches', 'Four switches. If they’re pressed in the wrong order, everything goes dark again.', SWITCHES, o => { if (o.map(x => x[0]).join('') !== 'CABD') return false; E.share('lights', 1); E.say('The vine sparkles, the candles flicker, the lanterns glow – and last of all the big sign lights up: “MIA, WILL YOU MARRY ME?”'); return true; }) },
        { id: 'table', photo: [1060, 420, 480, 300], x: 1060, y: 420, w: 480, h: 300, art: () => `<ellipse cx="1300" cy="560" rx="220" ry="70" fill="#f4e8e0"/>${F().bq ? '<text x="1230" y="560" font-size="60">💐</text>' : ''}${F().rg ? '<text x="1340" y="560" font-size="50">💍</text>' : ''}${L(1300, 700, 'Table for two')}`,
          act: () => finish(),
          use: { bouquet: () => { F().bq = 1; E.take('bouquet'); E.say('You set the bouquet on the table.'); finish(); return true; }, ring: () => { F().rg = 1; E.take('ring'); E.say('You hide the ring box under Leo’s napkin.'); finish(); return true; } } },
      ],
    },
  },
  combine: () => false,
  stages: [
    ['cooler', () => F().cooler, ['The flower cooler wants Mia’s three favourite flowers, in her order.', 'Her table card at the café says it – ask your partner to read it.', 'Tulip, rose, daisy.'], 'A'],
    ['roof', () => F().roof, ['The café roof is locked with a silver key.', 'The key was tied to the bouquet in the florist’s cooler.', 'Pass the silver key through the serving hatch; the café side uses it on the roof door.'], 'B'],
    ['workshop', () => F().ws, ['The workshop code is Leo’s table time plus 15 minutes.', 'The café’s reservations book has the time.', 'Table 7 at 20:30 + 15 = 20:45 → 2045.'], 'A'],
    ['safe', () => F().safe, ['The safe wants the word on their love lock.', 'The love locks are on the café roof.', 'STAR.'], 'A'],
    ['lights', () => SF().lights, ['The light switches on the roof need Leo’s order.', 'His lighting plan is on the workshop wall.', 'Fairy lights (C), candles (A), lanterns (B), sign last (D): C – A – B – D.'], 'B'],
    ['table', () => SF().won, ['The table for two still needs the bouquet and the ring.', 'Both are on the florist’s side – pass them through the hatch.', 'Pass the bouquet and the ring box through the hatch, carry them up and use both on the table on the roof.'], 'B'],
  ],
  intro: ['Rosemary Lane · Valentine’s Day · 20:40', 'A Table for Two',
    solo ? `<p>Leo has booked table 7 at Café Amour and plans to propose to Mia at nine o’clock on the roof terrace. But he’s stuck in traffic, the ring is locked in the florist’s workshop next door, and the roof door is locked.</p><p>Playing alone, you can walk along the pavement between the florist and the café. Get everything ready before nine!</p>`
      : `<p>Leo has booked table 7 at Café Amour and plans to propose to Mia at nine o’clock on the roof terrace. But he’s stuck in traffic, the ring is locked away and the roof door is locked. ${E.side === 'A' ? 'You are in the <b>florist’s shop</b>.' : 'You are in <b>Café Amour</b>.'} ${E.mate} is ${E.side === 'A' ? 'in the café next door' : 'in the florist’s next door'}. A little serving hatch connects the two.</p><p><b>You can’t see what your partner sees.</b> Talk to each other – on a call, across the table, or from two different cities. Get everything ready before nine!</p>`,
    solo ? 'The florist’s shop on Rosemary Lane. Buckets of roses, and a note on the counter.' : (E.side === 'A' ? 'The florist’s shop. A note on the counter, and the serving hatch to the café. Say hello to your partner!' : 'Café Amour. Candles on every table – and table 7 still empty. Say hello to your partner!')],
  timesUp: ['Nine o’clock.', 'Mia arrives at table 7, Leo runs in out of breath – and the roof is still dark. Maybe next year…'],
  win: ['She said yes!', 'At nine o’clock Leo leads Mia up to the roof. The vine sparkles, the candles flicker, the lanterns glow – and then the sign lights up: “MIA, WILL YOU MARRY ME?” There are tulips, roses and daisies on the table, and a little velvet box under the napkin. She said yes. Happy Valentine’s Day!'],
};

function finish() {
  if (SF().won) return E.say('The table is ready – and so is Leo.');
  if (!F().bq || !F().rg) return E.say(`A table for two under the stars. Still missing: ${[!F().bq ? 'the bouquet' : '', !F().rg ? 'the ring' : ''].filter(Boolean).join(' and ')}.`);
  if (!SF().lights) return E.say('Bouquet and ring are in place – but the roof is still dark. The light switches!');
  E.win();
}
});
