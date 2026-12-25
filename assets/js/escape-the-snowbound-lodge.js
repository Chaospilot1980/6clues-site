/* Six Clues escape room – The Snowbound Lodge (level 1, family, built for TWO players – works solo too). Uses escape-engine.js.
 * Two children are snowed in at Granny Ingrid's mountain lodge. The phone line is down and it gets dark at five.
 * Side A: downstairs – the kitchen + the boot room. Side B: upstairs – the bunk room + the attic (radio).
 * A small food lift (dumbwaiter) connects the kitchen (A) and the bunk room (B): shared flag `lift` = {i, to}.
 * Solo: one player plays both sides and uses the stairs between the kitchen and the bunk room. */
EscapeEngine(E => {
const F = () => E.F, SF = () => E.SF, L = E.label;
const solo = E.solo;
const wall = (c1, c2) => `<rect width="1600" height="900" fill="${c1}"/>${Array.from({ length: 10 }, (_, i) => `<rect x="${i * 160}" y="0" width="150" height="620" fill="${i % 2 ? c2 : c1}"/>`).join('')}<rect y="620" width="1600" height="280" fill="#5a3d26"/><rect y="620" width="1600" height="8" fill="#c9a77a"/>`;
const ITEMS = {
  battery: ['🔋', 'Big radio battery', 'A heavy square battery with a label in Granny’s writing: “ATTIC RADIO”.'],
  atkey: ['🗝️', 'Attic key', 'A small iron key with a red wool tassel.'],
};
const FUSES = ['OFF', 'ON'];

const liftSide = room => room === 'kitchen' ? 'A' : 'B';
function liftSpot(room, ph) {
  return { id: 'lift', photo: ph, keep: true, x: 640, y: 200, w: 320, h: 300,
    art: () => { const t = SF().lift, here = t && t.to === liftSide(room); if (E.photo) return here ? `<circle cx="${ph[0] + ph[2] / 2}" cy="${ph[1] - 30}" r="34" fill="#fff" opacity=".9"/><text x="${ph[0] + ph[2] / 2}" y="${ph[1] - 16}" font-size="40" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''; return `<rect x="660" y="220" width="280" height="240" rx="8" fill="#3b2a1c" stroke="#c9a77a" stroke-width="8"/>${here ? `<text x="800" y="370" font-size="60" text-anchor="middle">${ITEMS[t.i][0]}</text>` : ''}${L(800, 490, 'Food lift')}`; },
    act: () => {
      const t = SF().lift;
      if (t && t.to === liftSide(room)) { E.give(t.i); E.share('lift', null); return E.say(`You take the ${ITEMS[t.i][1].toLowerCase()} out of the food lift.`); }
      if (t) return E.say(solo ? 'Something is in the food lift – on the other floor.' : `It’s on ${E.mate}’s floor now. Tell them to take it out!`);
      E.say(room === 'kitchen' ? 'A little wooden food lift. Granny sends breakfast up to the bunk room in it. Small things fit inside – pull the rope and it goes up.' : 'The little food lift from the kitchen. Small things fit inside – pull the rope and it goes down.');
    },
    use: Object.fromEntries(Object.keys(ITEMS).map(i => [i, () => { if (SF().lift) { E.say('The food lift is already full – take the other thing out first.'); return true; } E.take(i); E.share('lift', { i, to: room === 'kitchen' ? 'B' : 'A' }); E.say(solo ? `You put the ${ITEMS[i][1].toLowerCase()} in the food lift and pull the rope.` : `You put the ${ITEMS[i][1].toLowerCase()} in the food lift and pull the rope. Tell ${E.mate} it’s coming!`); return true; }])) };
}
const stairs = (to, label, x, y) => ({ id: 'stairs-' + to, keep: true, x, y, w: 300, h: 110, hide: () => !solo, art: () => E.exit(label, x + 10, y + 65), act: () => E.go(to) });

return {
  start: 'kitchen', v: 1,
  sides: { A: ['kitchen', 'bootroom'], B: ['bunkroom', 'attic'] },
  starts: { A: 'kitchen', B: 'bunkroom' },
  items: ITEMS,
  rooms: {
    kitchen: {
      name: 'The kitchen',
      bg: () => wall('#7a5a3a', '#83613f'),
      spots: [
        { id: 'note', photo: [320, 720, 200, 120], x: 60, y: 420, w: 400, h: 240, art: () => `<rect x="70" y="470" width="380" height="150" fill="#8a6a46"/>${E.paper(150, 440, 200, 90, -3)}${L(260, 650, 'Note on the table')}`,
          act: () => { E.note('granny', 'Granny Ingrid’s note on the kitchen table: “Gone to the village for milk – back before dark. If the snow gets bad, use the old radio in the attic to call the snowplough. The radio needs the big battery from the boot-room locker. Locker code: pairs of boots by the door, hats on the hooks, then mittens drying upstairs. Love, Granny.”'); E.modal('<h2>A note from Granny</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.35em">Gone to the village for milk – back before dark ❄️<br>If the snow gets bad, use the old radio in the attic to call the snowplough.<br>The radio needs the <b>big battery</b> from the boot-room locker.<br><b>Locker code:</b> pairs of boots by the door, hats on the hooks, then mittens drying upstairs.<br>Love, Granny</p>'); } },
        { id: 'fridge', photo: [1040, 170, 320, 600], x: 1100, y: 140, w: 260, h: 480, art: () => `<rect x="1110" y="150" width="240" height="460" rx="14" fill="#e8eef0"/><circle cx="1180" cy="260" r="22" fill="#f2a900"/>${L(1230, 640, 'Fridge')}`,
          act: () => { E.note('magnet', 'A yellow magnet on the fridge, shaped like a snowplough: “SNOWPLOUGH – radio channel 14”.'); E.modal('<h2>The fridge</h2><p>Drawings, a shopping list – and a yellow magnet shaped like a snowplough:</p><p class="paper" style="font-size:1.4em;text-align:center">🚜 SNOWPLOUGH<br><b>Radio channel 14</b></p>'); } },
        liftSpot('kitchen', [736, 236, 214, 244]),
        { id: 'window', photo: [1440, 90, 160, 360], x: 1400, y: 140, w: 190, h: 360, art: () => `<rect x="1410" y="150" width="170" height="330" fill="#cfe3f0" stroke="#5a3d26" stroke-width="10"/>${L(1495, 500, 'Window')}`,
          act: () => E.say('Snow up to the windowsill and still falling. The sky is already turning grey – it gets dark at five.') },
        { id: 'door-boot', keep: true, x: 20, y: 760, w: 300, h: 110, art: () => E.exit('→ Boot room', 30, 825), act: () => E.go('bootroom') },
        stairs('bunkroom', 'Stairs up ↑', 620, 780),
      ],
    },
    bootroom: {
      name: 'The boot room',
      bg: () => wall('#6a5a48', '#71604c'),
      spots: [
        { id: 'back', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('← Kitchen'), act: () => E.go('kitchen') },
        { id: 'boots', photo: [360, 580, 520, 220], x: 60, y: 440, w: 520, h: 220, art: () => `${[0, 1, 2].map(i => `<rect x="${90 + i * 160}" y="520" width="50" height="110" rx="10" fill="#3a2a1a"/><rect x="${145 + i * 160}" y="520" width="50" height="110" rx="10" fill="#3a2a1a"/>`).join('')}<text x="${170}" y="560" font-size="30">⭐</text>${L(320, 660, 'Boots by the door')}`,
          act: () => { if (!F().starboot && SF().wantkey) { F().starboot = 1; E.give('atkey'); return E.say('Three pairs of boots. One little boot has a gold star sticker – and inside it, a small iron key with a red tassel!'); } E.say('Three pairs of boots by the door: big black ones, red ones, and little ones with a gold star sticker.'); } },
        { id: 'hats', photo: [460, 170, 560, 150], x: 640, y: 100, w: 460, h: 260, art: () => `<rect x="660" y="150" width="420" height="16" fill="#3a2a1a"/>${[0, 1, 2, 3, 4].map(i => `<circle cx="${700 + i * 85}" cy="215" r="34" fill="${['#c4232b', '#2a6ab0', '#f2a900', '#3a8a3a', '#8a2a6a'][i]}"/>`).join('')}${L(870, 340, 'Hat hooks')}`,
          act: () => E.say('Woolly hats on the hooks: red, blue, yellow, green and purple. Five hats.') },
        { id: 'locker', photo: [1140, 140, 290, 680], x: 1180, y: 140, w: 260, h: 480, art: () => `<rect x="1190" y="150" width="240" height="460" rx="8" fill="${F().locker ? '#5a6a7a' : '#7a8a9a'}" stroke="#444" stroke-width="6"/>${L(1310, 640, F().locker ? 'Locker (open)' : 'Locker')}`,
          act: () => F().locker ? E.say('The locker is open. Skis, a rope – and an empty space where the battery was.') : E.numLock('Locker', 'A three-number lock. Granny’s note says: <i>pairs of boots by the door, hats on the hooks, then mittens drying upstairs.</i>', 3, c => { if (c !== '352') return false; F().locker = 1; E.give('battery'); E.say('Click! Inside: skis, a rope and a big square battery labelled “ATTIC RADIO”. Now it has to go upstairs.'); return true; }) },
        { id: 'fuses', photo: [570, 360, 360, 180], x: 640, y: 420, w: 400, h: 220, art: () => `<rect x="660" y="430" width="360" height="180" rx="8" fill="#2a2a2a"/>${[0, 1, 2, 3].map(i => `<rect x="${690 + i * 80}" y="${SF().porch ? 470 : 520}" width="40" height="70" rx="6" fill="${SF().porch ? '#f4d27a' : '#777'}"/>`).join('')}${L(840, 640, SF().porch ? 'Fuse box – porch lamp ON' : 'Fuse box')}`,
          act: () => SF().porch ? E.say('All set – the porch lamp is glowing orange in the snow.') : E.cycler('Fuse box', 'Four old switches, numbered 1 to 4. A label: <i>“Porch lamp – see the plan in the attic.”</i>', [{ name: '1', opts: FUSES }, { name: '2', opts: FUSES }, { name: '3', opts: FUSES }, { name: '4', opts: FUSES }], v => { if (v.join() !== 'ON,OFF,ON,ON') return false; E.share('porch', 1); E.say('Clunk! Outside, the porch lamp lights up – a warm orange glow in the snow.'); return true; }, 'Nothing happens. Wrong switches.') },
      ],
    },
    bunkroom: {
      name: 'The bunk room',
      bg: () => wall('#5a6a7a', '#61717f'),
      spots: [
        { id: 'radiator', photo: [40, 510, 310, 280], x: 60, y: 440, w: 440, h: 220, art: () => `<rect x="80" y="500" width="400" height="120" rx="10" fill="#d8d8d8"/>${[0, 1].map(i => `<path d="M${140 + i * 160} 470 l40 0 l0 40 l-40 0 z" fill="#c4232b"/>`).join('')}${L(280, 650, 'Radiator')}`,
          act: () => E.say('Two pairs of wet mittens drying on the warm radiator. Two pairs.') },
        { id: 'drawing', photo: [30, 170, 150, 210], x: 80, y: 90, w: 360, h: 300, art: () => `${E.paper(100, 110, 320, 240, 2)}<text x="240" y="250" font-size="70">👢⭐</text>${L(260, 380, 'Drawing on the wall')}`,
          act: () => { E.share('wantkey', 1); E.note('drawing', 'A child’s drawing pinned above the bunks, signed “Ingrid, age 7”: a little boot with a gold star, and underneath: “The attic key sleeps in the star boot!”'); E.modal('<h2>A drawing on the wall</h2><p class="paper" style="font-family:Caveat,cursive;font-size:1.4em;text-align:center">👢⭐<br>The attic key sleeps<br>in the <b>star boot</b>!<br><span style="font-size:.8em">– Ingrid, age 7</span></p>'); } },
        liftSpot('bunkroom', [752, 280, 198, 184]),
        { id: 'atticdoor', photo: [1380, 140, 200, 540], x: 1260, y: 120, w: 260, h: 500, art: () => E.door(1270, 140, 240, 460, F().attic, F().attic ? 'Attic stairs' : 'Attic door (locked)'),
          act: () => F().attic ? E.go('attic') : E.say('A narrow door to the attic stairs. Locked – there’s a small keyhole with a red thread caught in it.'),
          use: { atkey: () => { F().attic = 1; E.take('atkey'); E.say('The iron key turns. Steep wooden stairs lead up to the attic.'); return true; } } },
        stairs('kitchen', 'Stairs down ↓', 620, 780),
      ],
    },
    attic: {
      name: 'The attic',
      bg: () => wall('#4a3a2e', '#513f31'),
      spots: [
        { id: 'down', keep: true, x: 20, y: 760, w: 280, h: 110, art: () => E.exit('↓ Bunk room'), act: () => E.go('bunkroom') },
        { id: 'plan', photo: [90, 60, 320, 260], x: 80, y: 100, w: 420, h: 300, art: () => `${E.paper(100, 120, 380, 240, -2)}${L(290, 390, 'Wiring plan')}`,
          act: () => { E.note('plan', 'Grandpa’s old wiring plan pinned to a beam: “PORCH LAMP: switch 1 ON, switch 2 OFF, switch 3 ON, switch 4 ON (fuse box in the boot room).”'); E.modal('<h2>Grandpa’s wiring plan</h2><p class="paper">💡 <b>PORCH LAMP</b><br>Fuse box in the boot room:<br>1 = <b>ON</b> &nbsp; 2 = <b>OFF</b> &nbsp; 3 = <b>ON</b> &nbsp; 4 = <b>ON</b></p>'); } },
        { id: 'radio', photo: [620, 260, 400, 200], x: 620, y: 300, w: 520, h: 340, art: () => `<rect x="640" y="340" width="480" height="260" rx="16" fill="#6a4a2a"/><circle cx="760" cy="470" r="60" fill="#2a2a2a"/><rect x="860" y="420" width="220" height="60" fill="${F().batt ? '#a8e0a0' : '#333'}"/>${L(880, 650, F().batt ? 'Radio (on)' : 'Old radio')}`,
          act: () => {
            if (!F().batt) return E.say('A big old radio with a microphone. It’s dead – the battery holder at the back is empty.');
            if (!F().chan) return E.cycler('Radio', 'The radio hums. Turn the dial to the snowplough’s channel.', [{ name: 'Tens', opts: ['0', '1', '2'] }, { name: 'Ones', opts: ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'] }], v => { if (v.join('') !== '14') return false; F().chan = 1; E.say('Crackle… “Snowplough here! Who’s calling?” You explain. “I’ll come up the mountain road now – but in this snow I can’t see the houses. Switch on your porch lamp so I can find you!”'); return true; }, 'Only crackling on that channel.');
            if (!SF().porch) return E.say('“Snowplough here – I still can’t see your house! Switch on the porch lamp!” The fuse box is in the boot room.');
            E.win();
          },
          use: { battery: () => { F().batt = 1; E.take('battery'); E.say('The battery clicks into place. The radio lights up green and starts to hum. Now – which channel?'); return true; } } },
        { id: 'trunk', photo: [1090, 450, 290, 300], x: 1200, y: 380, w: 340, h: 260, art: () => `<rect x="1220" y="430" width="300" height="180" rx="10" fill="#7a4a2a"/>${L(1370, 640, 'Old trunk')}`,
          act: () => E.say('Grandpa’s old trunk: skates, a sledge and a photo of Granny skiing in 1972. Nothing you need right now.') },
      ],
    },
  },
  combine: () => false,
  stages: [
    ['locker', () => F().locker || F().batt, ['The battery is in the boot-room locker. Granny’s note tells you the code.', 'Count the pairs of boots and the hats in the boot room – and ask upstairs how many pairs of mittens are drying.', '3 pairs of boots, 5 hats, 2 pairs of mittens: 352.'], 'A'],
    ['key', () => F().attic, ['The attic door upstairs is locked.', 'Look at the drawing in the bunk room – then look at the boots downstairs.', 'The key is in the little boot with the gold star. Send it up in the food lift and use it on the attic door.'], 'A'],
    ['battery', () => F().batt, ['The radio in the attic needs the battery from the locker.', 'Put the battery in the food lift in the kitchen.', 'Kitchen: use the battery on the food lift. Bunk room: take it out, go up to the attic and use it on the radio.'], 'B'],
    ['channel', () => F().chan, ['The radio needs the snowplough’s channel.', 'Something in the kitchen shows the snowplough.', 'The fridge magnet says channel 14.'], 'B'],
    ['porch', () => SF().porch, ['The snowplough driver needs to see the porch lamp.', 'The fuse box is in the boot room, and the plan is in the attic.', 'Switches: 1 ON, 2 OFF, 3 ON, 4 ON.'], 'A'],
    ['call', () => SF().won, ['Everything is ready.', 'Go back to the radio.', 'Talk to the snowplough on the radio in the attic.'], 'B'],
  ],
  intro: ['Granny Ingrid’s lodge · 15:30 · snowing', 'The Snowbound Lodge',
    solo ? `<p>Granny has gone to the village for milk – and now the snow is so deep that she can’t get back up the mountain. The phone line is down, and it gets dark at five. Somewhere in the lodge there’s an old radio…</p><p>Playing alone, you can use the stairs between the kitchen and the bunk room. Call the snowplough before dark!</p>`
      : `<p>Granny has gone to the village for milk – and now the snow is so deep that she can’t get back up the mountain. The phone line is down, and it gets dark at five. ${E.side === 'A' ? 'You are <b>downstairs in the kitchen</b>.' : 'You are <b>upstairs in the bunk room</b>.'} ${E.mate} is ${E.side === 'A' ? 'upstairs' : 'downstairs'}. Granny’s little food lift goes between the kitchen and the bunk room.</p><p><b>You can’t see what your partner sees.</b> Talk to each other – across the table, on the phone, or shouting up the stairs. Call the snowplough before dark!</p>`,
    solo ? 'Granny’s cosy kitchen. A note on the table, and the snow is up to the window.' : (E.side === 'A' ? 'Granny’s kitchen. A note on the table – and a little food lift in the wall. Say hello to your partner!' : 'The bunk room under the roof. A drawing on the wall, and the food lift from the kitchen. Say hello to your partner!')],
  timesUp: ['It’s five o’clock.', 'It’s dark, and the snowplough drives past without seeing the lodge. Luckily Granny arrives on her skis an hour later – with the milk. Try again?'],
  win: ['The snowplough is here!', 'Through the snow comes the yellow glow of the snowplough, following the orange light of the porch lamp. And who is sitting next to the driver, holding a bottle of milk? Granny Ingrid! “I knew you two would work it out,” she says. Hot chocolate for everyone!'],
};
});
