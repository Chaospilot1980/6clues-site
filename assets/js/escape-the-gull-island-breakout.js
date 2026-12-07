/* Six Clues escape room – The Gull Island Breakout (level 2, built for TWO players). Uses escape-engine.js.
 * Inspired by a real prison escape from an island penitentiary (names, places and dates changed – see the bonus question).
 * Side A: cell 150 + the utility corridor behind the cells. Side B: cell 152 (next door) + the roof.
 * A gap behind the sinks lets small things pass between the cells (shared `gap` = {i, to}); a ventilator shaft lets
 * big things go from the corridor up to the roof (shared `shaft` = {i, to}). Solo: one player switches between the sides. */
EscapeEngine(E => {
const F = () => E.F, SF = () => E.SF, L = E.label;
const solo = E.solo;
const cell = c => `<rect width="1600" height="900" fill="${c}"/>${Array.from({ length: 9 }, (_, i) => `<rect x="0" y="${i * 80}" width="1600" height="4" fill="#00000022"/>`).join('')}<rect y="680" width="1600" height="220" fill="#4a4a48"/>${Array.from({ length: 9 }, (_, i) => `<rect x="${200 + i * 140}" y="0" width="16" height="680" fill="#2a2a2a" opacity=".0"/>`).join('')}`;
const ITEMS = {
  hair: ['💇', 'Hair clippings', 'A paper envelope of real hair clippings, smuggled out of the prison barbershop.'],
  paint: ['🎨', 'Paint set', 'A tin of hobby-class paints – flesh tone, brown, a little red.'],
  soap: ['🧼', 'Soap & toilet paper', 'A cake of soap and a roll of toilet paper – mashed together they set like plaster.'],
  blank: ['🗿', 'Blank head (A)', 'A plaster head shaped from soap and paper. Still bald, still grey.'],
  dummyA: ['🙂', 'Dummy head (A)', 'Hair glued on, face painted. In a dark cell it would pass for you, asleep.'],
  headB: ['🗿', 'Unpainted head (B)', 'A plaster head with hair already glued on – but grey as a ghost. It needs paint.'],
  dummyB: ['🙂', 'Dummy head (B)', 'Painted and with hair. In a dark cell it would pass for you, asleep.'],
  spoon: ['🥄', 'Sharpened spoon', 'A mess-hall spoon, filed to an edge on the cell floor.'],
  chisel: ['🔨', 'Cold chisel', 'A short steel chisel from the maintenance toolbox.'],
  raft: ['🧥', 'Raincoat raft', 'Fifty-two prison raincoats stitched and glued into a flat, folded raft.'],
  paddles: ['🛶', 'Paddles', 'Two paddles cut from plywood and taped.'],
  concertina: ['🪗', 'Concertina', 'A small squeeze-box from the music room. Squeeze it backwards and it pumps air.'],
  boat: ['🚣', 'Inflated raft', 'Full of air and ready for the water. Hopefully.'],
};
const SMALL = ['hair', 'paint', 'spoon', 'chisel', 'blank', 'headB', 'soap'];
const gapSide = r => r === 'cellA' ? 'A' : 'B';
function gapSpot(room, ph) {
  return { id: 'gap', photo: ph, keep: true, x: room === 'cellA' ? 1360 : 60, y: 380, w: 180, h: 160,
    art: () => { const t = SF().gap, here = t && t.to === gapSide(room); if (E.photo) return here ? `<circle cx="${ph[0] + ph[2] / 2}" cy="${ph[1] - 30}" r="34" fill="#f4d27a" opacity=".9"/><text x="${ph[0] + ph[2] / 2}" y="${ph[1] - 16}" font-size="40" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''; const x = room === 'cellA' ? 1380 : 80; return `<rect x="${x}" y="400" width="140" height="110" fill="#222"/>${here ? `<text x="${x + 70}" y="475" font-size="50" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''}${L(x + 70, 560, 'Gap behind the sink')}`; },
    act: () => {
      const t = SF().gap;
      if (t && t.to === gapSide(room)) { E.give(t.i); E.share('gap', null); return E.say(`You fish the ${ITEMS[t.i][1].toLowerCase()} out of the gap behind the sink.`); }
      if (t) return E.say(solo ? 'Something is waiting in the gap on the other side of the wall.' : `It’s in the gap – tell ${E.mate} to reach behind their sink.`);
      E.say('Behind the sink a pipe runs through the wall into the next cell. Around it there is a gap just big enough for small things.');
    },
    use: Object.fromEntries(SMALL.map(i => [i, () => { E.take(i); E.share('gap', { i, to: room === 'cellA' ? 'B' : 'A' }); E.say(solo ? `You push the ${ITEMS[i][1].toLowerCase()} through to the next cell.` : `You push the ${ITEMS[i][1].toLowerCase()} through. Whisper to ${E.mate} to reach behind the sink.`); return true; }])) };
}
const shaftSide = r => r === 'corridor' ? 'A' : 'B';
function shaftSpot(room, ph) {
  return { id: 'shaft', photo: ph, keep: true, x: 700, y: 40, w: 220, h: 300,
    art: () => { const t = SF().shaft, here = t && t.to === shaftSide(room); if (E.photo) return here ? `<circle cx="${ph[0] + ph[2] / 2}" cy="${ph[1] + ph[3] + 30}" r="34" fill="#f4d27a" opacity=".9"/><text x="${ph[0] + ph[2] / 2}" y="${ph[1] + ph[3] + 44}" font-size="40" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''; return `<rect x="720" y="60" width="180" height="260" fill="#333" stroke="#777" stroke-width="8"/>${here ? `<text x="810" y="210" font-size="60" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''}${L(810, 360, 'Ventilator shaft')}`; },
    act: () => {
      const t = SF().shaft;
      if (t && t.to === shaftSide(room)) { E.give(t.i); E.share('shaft', null); return E.say(room === 'roof' ? `You haul up the rope. Tied to the end: the ${ITEMS[t.i][1].toLowerCase()}.` : `The ${ITEMS[t.i][1].toLowerCase()} comes down the rope.`); }
      if (t) return E.say(solo ? 'Something is hanging on the rope at the other end of the shaft.' : `It’s on the rope – tell ${E.mate} to pull.`);
      E.say(room === 'roof' ? 'The ventilator shaft drops straight down into the utility corridor. A rope runs down it.' : 'The ventilator shaft goes straight up to the roof. A rope hangs down it – you can tie things on.');
    },
    use: Object.fromEntries(Object.keys(ITEMS).map(i => [i, () => { E.take(i); E.share('shaft', { i, to: room === 'corridor' ? 'B' : 'A' }); E.say(solo ? `You tie the ${ITEMS[i][1].toLowerCase()} to the rope.` : `You tie the ${ITEMS[i][1].toLowerCase()} to the rope. Tell ${E.mate} to pull it ${room === 'corridor' ? 'up' : 'down'}.`); return true; }])) };
}
const walk = (to, label, x, y) => ({ id: 'walk-' + to, keep: true, x, y, w: 300, h: 120, hide: () => !solo, art: () => E.exit(label, x + 10, y + 70), act: () => E.go(to) });
const needDummies = () => !(SF().dA && SF().dB);

return {
  start: 'cellA', v: 1,
  sides: { A: ['cellA', 'corridor'], B: ['cellB', 'roof'] },
  starts: { A: 'cellA', B: 'cellB' },
  items: ITEMS,
  rooms: {
    cellA: {
      name: 'Cell 150',
      bg: () => cell('#5f6a62'),
      spots: [
        { id: 'roster', photo: [60, 120, 220, 300], x: 60, y: 120, w: 240, h: 300, art: () => `${E.paper(80, 140, 200, 240, 6)}${L(180, 420, 'Duty roster')}`,
          act: () => { E.note('roster', 'Duty roster pinned outside cell 150 (you can just read it through the bars): night shift, cell block B – catwalk: Officer ODELL · floor: Officer PRATT · count at 21:30.'); E.modal('<h2>Duty roster</h2><p class="paper">NIGHT SHIFT – BLOCK B<br>Catwalk: Officer <b>ODELL</b><br>Floor: Officer PRATT<br>Counts: see wall chart</p><p class="small">Pinned to the corridor wall – you can just read it through the bars.</p>'); } },
        { id: 'locker', photo: [320, 220, 240, 300], x: 320, y: 220, w: 240, h: 300, art: () => `<rect x="340" y="240" width="200" height="260" fill="${F().locker ? '#2a2a28' : '#556'}" stroke="#222" stroke-width="6"/>${L(440, 540, 'Locker')}`,
          act: () => F().locker ? E.say('The locker is empty apart from a library book.') : E.numLock('Locker', 'Your locker has a little combination lock. You set it to something only your neighbour keeps on his wall: <i>“the time of the first night count”</i>. You can never remember it.', 4, c => { if (c !== '2130') return false; F().locker = 1; E.give('spoon'); E.give('paint'); E.say('Click. Inside: your sharpened spoon and the hobby-class paint set.'); return true; }) },
        { id: 'sink', photo: [600, 330, 260, 260], x: 600, y: 330, w: 260, h: 260, art: () => `<rect x="620" y="380" width="220" height="90" fill="#ddd"/>${L(730, 520, 'Sink & shelf')}`,
          act: () => { if (F().soap) return E.say('A dripping tap and a tin mug.'); F().soap = 1; E.give('soap'); E.say('On the shelf above the sink: a cake of soap and a roll of toilet paper. Mashed together and dried, they set like plaster…'); } },
        { id: 'bunk', photo: [880, 440, 420, 260], x: 880, y: 440, w: 420, h: 220, art: () => `<rect x="900" y="500" width="380" height="110" fill="#8a8a7a"/>${SF().dA ? '<circle cx="960" cy="520" r="34" fill="#c9a27a"/>' : ''}${L(1090, 650, SF().dA ? 'Your bunk (dummy in place)' : 'Your bunk')}`,
          act: () => E.say(SF().dA ? 'Your dummy head lies on the pillow under the blanket. From the corridor it looks just like you, asleep.' : 'Your bunk. The guard shines a torch on every pillow at the night count – if he sees an empty bed, it’s over.'),
          use: { dummyA: () => { E.take('dummyA'); E.share('dA', 1); E.say('You tuck the dummy head under the blanket. In the gloom it looks exactly like you asleep.' + (SF().dB ? ' Both bunks are ready.' : ' Your neighbour needs one too.')); return true; } } },
        { id: 'vent', photo: [1050, 120, 220, 200], x: 1050, y: 120, w: 220, h: 200, art: () => `<rect x="1070" y="140" width="180" height="140" fill="${F().ventA ? '#111' : '#666'}"/>${L(1160, 320, F().ventA ? 'Open vent' : 'Air vent')}`,
          act: () => { if (F().ventA) return needDummies() ? E.say('Not yet! The count is due – if the guard sees an empty bunk in either cell, you’re both finished. Dummy heads first.') : E.go('corridor'); E.say('The grille of the air vent sits in crumbly concrete. With something sharp you could dig it out.'); },
          use: { spoon: () => { F().ventA = 1; E.say('Scrape, scrape… The crumbly concrete gives way and the grille comes out. Behind it: the dark utility corridor. You keep the spoon.'); return true; } } },
        gapSpot('cellA', [1340, 380, 200, 160]),
        walk('cellB', 'Next cell →', 300, 770),
      ],
    },
    corridor: {
      name: 'The utility corridor',
      bg: () => cell('#2a2a2c'),
      spots: [
        { id: 'back', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('← Cell 150'), act: () => E.go('cellA') },
        { id: 'stash', photo: [80, 300, 380, 360], x: 80, y: 300, w: 380, h: 360, art: () => `<rect x="100" y="380" width="340" height="240" fill="#3a3a30"/>${L(270, 660, 'Hidden workshop')}`,
          act: () => { if (F().stash) return E.say('Glue tins, thread, scraps of raincoat.'); F().stash = 1; E.give('raft'); E.give('paddles'); E.note('stash', 'Hidden workshop on top of the cell block: the folded raincoat raft and two paddles. A tally on the wall: 52 raincoats.'); E.say('Behind a tarpaulin: your secret workshop. The folded raincoat raft and two plywood paddles! Too big for the gap – but the ventilator shaft goes up to the roof.'); } },
        { id: 'toolbox', photo: [500, 520, 260, 180], x: 500, y: 520, w: 260, h: 160, art: () => `<rect x="520" y="560" width="220" height="100" fill="#a33"/>${L(630, 700, 'Toolbox')}`,
          act: () => F().tool ? E.say('Spanners and a broken torch.') : E.numLock('Maintenance toolbox', 'A three-wheel padlock. Scratched on the lid by someone who was here before you: <i>“code = how many raincoats it took”</i>. The count is chalked in the next cell.', 3, c => { if (c !== '052') return false; F().tool = 1; E.give('chisel'); E.say('The padlock opens. Inside: a short steel cold chisel.'); return true; }) },
        shaftSpot('corridor', [720, 40, 200, 300]),
        { id: 'ventB', photo: [980, 260, 260, 240], x: 980, y: 260, w: 260, h: 240, art: () => `<rect x="1000" y="280" width="220" height="180" fill="${SF().ventB ? '#111' : '#777'}"/>${L(1110, 500, SF().ventB ? 'Cell 152 vent – open' : 'Back of cell 152’s vent')}`,
          act: () => E.say(SF().ventB ? 'The back of cell 152’s vent is open. Your neighbour can climb out.' : 'From back here you can see your neighbour’s vent. The concrete around it is rock hard – he filled the cracks with fresh cement last week to hide his digging, and now it has set. He can’t dig it from his side.'),
          use: { chisel: () => { E.share('ventB', 1); E.take('chisel'); E.say('Tock – tock – tock. The cement cracks and the grille of cell 152 falls inward. Your neighbour can get out!'); return true; } } },
        { id: 'map', photo: [1280, 120, 280, 320], x: 1280, y: 120, w: 280, h: 320, art: () => `${E.paper(1300, 140, 240, 260, 5)}${L(1420, 440, 'Scratched map')}`,
          act: () => { E.note('map', 'Map scratched into the wall of the utility corridor: “Launch on the ebb, NW corner. Paddle for BELL island – the light at Bell Point. NOT the city.”'); E.modal('<h2>Scratched into the wall</h2><p class="paper">LAUNCH ON THE EBB – NW CORNER<br>PADDLE FOR <b>BELL</b> ISLAND – THE LIGHT AT BELL POINT<br>NOT THE CITY (current too strong)</p>'); } },
      ],
    },
    cellB: {
      name: 'Cell 152',
      bg: () => cell('#626a5f'),
      spots: [
        gapSpot('cellB', [60, 380, 200, 160]),
        { id: 'wall', photo: [300, 100, 260, 300], x: 300, y: 100, w: 260, h: 300, art: () => `${E.paper(320, 120, 220, 240, 6)}${L(430, 400, 'Wall chart')}`,
          act: () => { E.note('wall', 'Chalk on the wall of cell 152: night counts 21:30 · 00:30 · 03:30 – and a tally of raincoats collected: 52.'); E.modal('<h2>Chalk on the wall</h2><p>Behind your calendar, where the guards never look:</p><p class="paper">NIGHT COUNTS: 21:30 · 00:30 · 03:30<br>RAINCOATS: <span style="letter-spacing:.2em">卌卌卌卌卌卌卌卌卌卌 ||</span> (52)</p>'); } },
        { id: 'box', photo: [600, 440, 240, 200], x: 600, y: 440, w: 240, h: 200, art: () => `<rect x="620" y="480" width="200" height="120" fill="${F().box ? '#3a2a1a' : '#6a4a2a'}"/>${L(720, 640, 'Cigar box')}`,
          act: () => F().box ? E.say('Just cigarette papers now.') : E.wordLock('Cigar box', 'Your cigar box has a five-letter lock. You set it to the name of the officer on tonight’s catwalk – “so I’d have to find out who he is first”. You can’t see the roster from your cell.', 5, w => { if (w !== 'ODELL') return false; F().box = 1; E.give('hair'); E.give('headB'); E.say('The box opens: an envelope of hair clippings from the barbershop – and your plaster head, hair already glued on, but still grey.'); return true; }) },
        { id: 'music', photo: [880, 300, 200, 200], x: 880, y: 300, w: 200, h: 200, art: () => `<rect x="900" y="340" width="160" height="110" fill="#8a3a2a"/>${L(980, 500, 'Concertina')}`,
          act: () => { if (F().conc) return E.say('An empty shelf.'); F().conc = 1; E.give('concertina'); E.say('Your little concertina from the music room. Squeeze it backwards and it pumps air like bellows…'); } },
        { id: 'bunk', photo: [1100, 440, 440, 260], x: 1100, y: 440, w: 440, h: 220, art: () => `<rect x="1120" y="500" width="380" height="110" fill="#8a8a7a"/>${SF().dB ? '<circle cx="1180" cy="520" r="34" fill="#c9a27a"/>' : ''}${L(1310, 650, SF().dB ? 'Your bunk (dummy in place)' : 'Your bunk')}`,
          act: () => E.say(SF().dB ? 'Your dummy head is on the pillow.' : 'Your bunk. At the count the torch beam checks every pillow.'),
          use: { dummyB: () => { E.take('dummyB'); E.share('dB', 1); E.say('The painted head goes under the blanket. Perfect.' + (SF().dA ? ' Both bunks are ready.' : ' Your neighbour needs one too.')); return true; } } },
        { id: 'vent', photo: [1260, 120, 220, 200], x: 1260, y: 120, w: 220, h: 200, art: () => `<rect x="1280" y="140" width="180" height="140" fill="${SF().ventB ? '#111' : '#777'}"/>${L(1370, 320, SF().ventB ? 'Open vent' : 'Air vent (cemented)')}`,
          act: () => { if (!SF().ventB) return E.say('Your vent. Last week you filled the crumbling edges with cement to hide the digging – and now it has set rock hard. You can’t move it from in here. Someone behind the wall could chip it out…'); if (needDummies()) return E.say('Not yet – dummy heads in both bunks first, or the 21:30 count will give you away.'); E.go('roof'); } },
        walk('cellA', '← Next cell', 300, 770),
      ],
    },
    roof: {
      name: 'The roof',
      bg: () => `<rect width="1600" height="900" fill="#101828"/>${Array.from({ length: 40 }, (_, i) => `<circle cx="${(i * 173) % 1600}" cy="${(i * 47) % 380}" r="2" fill="#fff" opacity=".6"/>`).join('')}<rect y="560" width="1600" height="340" fill="#2a2a2a"/>`,
      spots: [
        { id: 'down', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('↓ Cell 152'), act: () => E.go('cellB') },
        shaftSpot('roof', [700, 380, 220, 240]),
        { id: 'searchlight', photo: [80, 80, 360, 380], x: 80, y: 80, w: 360, h: 380, art: () => `<path d="M200 380 L120 120 L300 120 Z" fill="#ffffff22"/>${L(240, 430, 'Searchlight')}`,
          act: () => E.say('The searchlight on the water tower sweeps the roof every forty seconds. Stay low.') },
        { id: 'edge', photo: [1000, 300, 560, 420], x: 1000, y: 300, w: 560, h: 420, art: () => `<rect x="1020" y="520" width="520" height="40" fill="#555"/>${L(1280, 600, 'Drainpipe & the bay')}`,
          act: () => launch() },
      ],
    },
  },
  combine: (a, b) => {
    const has = (x, y) => (a === x && b === y) || (a === y && b === x);
    if (has('soap', 'soap')) return false;
    if (has('soap', 'hair')) { E.say('You need to shape the head first – mash the soap and paper into a head and let it set.'); return true; }
    if (has('blank', 'hair')) { E.take('blank'); E.take('hair'); E.give('blank'); F().hairA = 1; E.say('You glue the hair on the plaster head. Now it needs a face.'); return true; }
    if (has('blank', 'paint')) { if (!F().hairA) { E.say('Paint first? Hair first – it hides the seams.'); return true; } E.take('blank'); E.give('dummyA'); E.say('Flesh tone, brown eyebrows, a touch of red on the cheeks. It looks unnervingly like you.'); return true; }
    if (has('headB', 'paint')) { E.take('headB'); E.take('paint'); E.give('dummyB'); E.say('A few strokes of paint and the grey head becomes a sleeping face.'); return true; }
    if (has('raft', 'concertina')) { E.take('raft'); E.take('concertina'); E.give('boat'); E.say('You squeeze the concertina backwards, again and again. Slowly the raincoat raft swells into a boat.'); return true; }
    return false;
  },
  stages: [
    ['locker', () => F().locker, ['Your locker code is the time of the first night count. Where is that written?', 'Your neighbour has the counts chalked on his wall.', '21:30 → 2130.'], 'A'],
    ['box', () => F().box, ['The cigar box wants the name of tonight’s catwalk officer.', 'Cell 150 can read the duty roster through the bars.', 'ODELL.'], 'B'],
    ['heads', () => SF().dA && SF().dB, ['Before anyone leaves, both bunks need a dummy head.', 'Cell 150: soap + paper is in the cupboard over your sink; the hair is in cell 152’s cigar box. Cell 152: your head needs the paint from cell 150. Swap through the gap behind the sink.', 'A: tap the sink (soap), cell 152 sends the HAIR, combine blank head + hair, then + paint. Send the PAINT to cell 152 first or after – B combines head + paint. Put each dummy on its bunk.']],
    ['ventA', () => F().ventA, ['Cell 150’s vent sits in crumbly concrete.', 'The sharpened spoon from your locker digs it out.', 'Use the spoon on the vent.'], 'A'],
    ['tool', () => F().tool, ['The toolbox wants the number of raincoats.', 'The tally is chalked on the wall of cell 152.', '52 → 052.'], 'A'],
    ['ventB', () => SF().ventB, ['Cell 152’s vent is cemented solid.', 'From the corridor you can reach the back of it – a chisel would do it.', 'Use the cold chisel from the toolbox on “Back of cell 152’s vent”.']],
    ['raft', () => E.has('boat') || SF().won, ['The raft and paddles are in the corridor – the way out is the roof.', 'Send them up the ventilator shaft, then pump the raft up.', 'Corridor: use raft and paddles on the shaft. Roof: pull them up, combine raft + concertina.']],
    ['launch', () => SF().won, ['Which way do you paddle?', 'The corridor wall has a scratched map.', 'BELL island.'], 'B'],
  ],
  intro: ['Gull Island Penitentiary · 9 June 1959 · 21:10', 'The Gull Island Breakout',
    solo ? `<p>Gull Island: the prison nobody escapes. For months you and your neighbour have dug at the vents with spoons, stitched a raft from raincoats and built plaster heads to fool the guards. Tonight is the night.</p><p>Playing alone, you switch between cell 150 and cell 152 – and later between the corridor and the roof. Be in the water before the 00:30 count!</p>`
      : `<p>Gull Island: the prison nobody escapes. For months you and ${E.mate} have dug at your vents with spoons, stitched a raft from raincoats and built plaster heads to fool the guards. ${E.side === 'A' ? 'You are in <b>cell 150</b>.' : 'You are in <b>cell 152</b>.'} Your partner is on the other side of the wall – a gap behind the sinks is all that connects you.</p><p><b>Whisper to each other.</b> Every lock needs something only the other cell knows. Be in the water before the 00:30 count!</p>`,
    solo ? 'Cell 150. Lights out. The first count is at 21:30.' : (E.side === 'A' ? 'Cell 150. Lights out. Whisper to your neighbour.' : 'Cell 152. Lights out. Whisper to your neighbour.')],
  timesUp: ['00:30.', 'The torch beam lingers on a pillow a second too long. A whistle shrieks, the sirens wail – and the breakout of Gull Island ends before it began.'],
  win: ['Into the dark water', 'The raft slides off the rocks at the north-west corner and the ebb tide carries it out towards the light at Bell Point. At the 03:30 count a guard pokes a sleeping head – and it rolls onto the floor. Nobody ever finds out what happened to the two men from cells 150 and 152.'],
};

function launch() {
  if (SF().won) return E.say('The raft is out on the water.');
  if (!E.has('boat')) return E.say('The drainpipe runs down to the rocks and the black water of the bay. Without a boat you wouldn’t last ten minutes in that cold.');
  if (!E.has('paddles')) return E.say('A boat – but nothing to paddle with. The paddles were in the corridor.');
  E.wordLock('Which way?', 'You lower the raft down the drainpipe to the rocks. Fog on the water, lights everywhere. Your partner in the corridor saw the plan on the wall: <i>which island do you paddle for?</i>', 4, w => { if (w !== 'BELL') return false; E.say('You push off into the dark…'); E.win(); return true; });
}
});
