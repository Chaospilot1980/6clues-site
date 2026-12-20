/* Six Clues escape room – The Midnight Balloons (level 1, family, New Year's Eve). Uses escape-engine.js. */
EscapeEngine(E => {
const F = () => E.F, L = E.label;
const COLOURS = ['Gold', 'Silver', 'Blue', 'Red'];
const hallBg = () => `<rect width="1600" height="900" fill="#241a3a"/>${Array.from({ length: 30 }, (_, i) => `<circle cx="${(i * 389) % 1600}" cy="${60 + (i * 97) % 200}" r="${18 + i % 3 * 6}" fill="${['#e0b84a', '#c8ccd4', '#4a7ad0'][i % 3]}" opacity=".85"/>`).join('')}<rect y="660" width="1600" height="240" fill="#5a3a24"/>`;

return {
  start: 'hall', v: 1,
  items: {
    stageKey: ['🗝️', 'Stage key', 'A small brass key on a red ribbon: “STAGE DOOR”.'],
    clockKey: ['🔑', 'Clock key', 'The big winding key for the hall clock, with a gold star on the handle.'],
  },
  rooms: {
    hall: {
      name: 'The village hall',
      bg: hallBg,
      spots: [
        { id: 'board', photo: [295, 210, 260, 305], x: 40, y: 120, w: 330, h: 300, art: () => `${E.paper(60, 140, 290, 240, 4)}${L(205, 410, 'Party plan')}`,
          act: () => { E.note('plan', 'Party plan: “Kitchen – 4 trays of sausage rolls, 1 big chocolate cake, 9 bowls of jelly. Keep the stage key in the kitchen cupboard!”'); E.say('The party plan: “Kitchen – 4 trays of sausage rolls, 1 big chocolate cake, 9 bowls of jelly. Keep the stage key in the kitchen cupboard!”'); } },
        { id: 'clock', photo: [600, 145, 315, 355], x: 640, y: 80, w: 320, h: 380, art: () => `<circle cx="800" cy="260" r="150" fill="#f4ecd8" stroke="#8a6a2a" stroke-width="14"/>${L(800, 450, F().wound ? 'Countdown clock (wound up)' : 'Countdown clock (stopped)')}`,
          act: () => clock(), use: { clockKey: () => { F().wound = 1; E.take('clockKey'); E.say('You wind the big clock – tick, tock, tick! It’s running again, but the hands are in the wrong place. You need to set the right time.'); return true; } } },
        { id: 'table', photo: [300, 560, 930, 250], x: 420, y: 520, w: 700, h: 200, art: () => `<rect x="440" y="560" width="660" height="40" fill="#e8e0f0"/>${L(770, 690, 'Party table')}`,
          act: () => { E.note('invite', 'Invitation on the table: “When the clock strikes twelve, the balloons fall in order: GOLD for luck, SILVER for friends, BLUE for dreams.”'); E.say('An invitation lies among the party poppers: “When the clock strikes twelve, the balloons fall in order: GOLD for luck, SILVER for friends, BLUE for dreams.”'); } },
        { id: 'poster', photo: [995, 230, 290, 275], x: 1150, y: 130, w: 230, h: 300, art: () => `${E.paper(1165, 150, 200, 250, 2)}${L(1265, 420, 'Poster')}`,
          act: () => { E.note('poster', 'Poster: “Countdown starts at FIVE TO MIDNIGHT – everybody into the hall!”'); E.say('“Countdown starts at FIVE TO MIDNIGHT – everybody into the hall!”'); } },
        { id: 'toKitchen', photo: [0, 280, 240, 470], x: 20, y: 760, w: 300, h: 120, art: () => E.exit('← Kitchen'), act: () => E.go('kitchen') },
        { id: 'toStage', photo: [1330, 300, 200, 445], x: 1240, y: 760, w: 340, h: 120, art: () => E.exit(F().stage ? 'Backstage →' : 'Backstage (locked)', 1260),
          act: () => F().stage ? E.go('stage') : E.say('The stage door is locked. Behind it you can hear the DJ’s music humming.'),
          use: { stageKey: () => { F().stage = 1; E.take('stageKey'); E.say('Click – the stage door swings open.'); return true; } } },
      ],
    },
    kitchen: {
      name: 'The kitchen',
      bg: () => `<rect width="1600" height="900" fill="#d8e4e0"/><rect y="640" width="1600" height="260" fill="#7a8a90"/>`,
      spots: [
        { id: 'back', photo: [1340, 130, 260, 600], x: 1240, y: 760, w: 340, h: 120, art: () => E.exit('Village hall →', 1260), act: () => E.go('hall') },
        { id: 'cupboard', photo: [30, 120, 320, 620], x: 80, y: 100, w: 420, h: 520, art: () => `<rect x="100" y="120" width="380" height="480" fill="#a0603a"/>${L(290, 640, F().cupboard ? 'Cupboard (open)' : 'Cupboard (3 numbers)')}`, act: () => cupboard() },
        { id: 'trays', photo: [350, 400, 710, 140], x: 560, y: 380, w: 520, h: 240, art: () => `<rect x="580" y="420" width="480" height="160" fill="#c89a5a"/>${L(820, 620, 'Food for the party')}`,
          act: () => E.say('Sausage rolls, a huge chocolate cake and wobbly jellies, all ready for midnight. Count them on the party plan, not here – someone has already eaten a few!') },
        { id: 'fridge', photo: [1085, 175, 245, 570], x: 1120, y: 120, w: 230, h: 520, art: () => `<rect x="1130" y="140" width="210" height="480" fill="#eef"/>${L(1235, 650, 'Fridge')}`,
          act: () => E.say('Lemonade, apple juice and a bottle of sparkling grape juice with a bow: “For the countdown!”') },
      ],
    },
    stage: {
      name: 'Backstage',
      bg: () => `<rect width="1600" height="900" fill="#1a1428"/><rect y="660" width="1600" height="240" fill="#2a2030"/>`,
      spots: [
        { id: 'back', photo: [0, 100, 270, 650], x: 20, y: 760, w: 300, h: 120, art: () => E.exit('← Village hall'), act: () => E.go('hall') },
        { id: 'net', photo: [415, 165, 255, 245], x: 300, y: 40, w: 700, h: 280, art: () => `<rect x="320" y="60" width="660" height="220" fill="none" stroke="#888" stroke-width="6"/>${L(650, 310, 'Balloon net controls')}`, act: () => balloons() },
        { id: 'rail', photo: [1190, 200, 400, 550], x: 1080, y: 140, w: 420, h: 470, art: () => `<rect x="1100" y="160" width="380" height="420" fill="#5a3a6a"/>${L(1290, 620, 'Costume rail')}`,
          act: () => E.say('Sparkly party hats, a top hat and a big cardboard “2027” for the countdown photo.') },
        { id: 'desk', photo: [280, 560, 595, 190], x: 300, y: 400, w: 700, h: 260, art: () => `<rect x="320" y="440" width="660" height="160" fill="#333"/>${L(650, 640, 'DJ desk')}`,
          act: () => E.say('The DJ’s desk, with a sticker: “Balloon net – the three switches on the wall box choose the colours. Get the order right and the clock key drops out!”') },
      ],
    },
  },
  combine: () => false,
  stages: [
    ['cupboard', () => F().cupboard, ['The kitchen cupboard wants three numbers.', 'The party plan in the hall lists the food.', 'Sausage rolls 4, cake 1, jelly 9: 419.']],
    ['stage', () => F().stage, ['You have the stage key.', 'The stage door is in the hall, on the right.', 'Use the stage key on the backstage door.']],
    ['balloons', () => F().balloons, ['The balloon net has three colour switches.', 'The invitation on the party table.', 'Gold, Silver, Blue.']],
    ['wound', () => F().wound, ['The clock has stopped.', 'The clock key fell from the balloon net.', 'Use the clock key on the countdown clock.']],
    ['time', () => F().won, ['The clock runs, but shows the wrong time.', 'The poster says when the countdown starts.', 'Five to midnight: 2355.']],
  ],
  intro: ['Hollyhock Village Hall · 31 December · 23:30', 'The Midnight Balloons',
    `<p>The whole village is coming to the New Year’s Eve party at Hollyhock Village Hall – but the big countdown clock has stopped, and without it the balloons can’t fall at midnight!</p><p>Find the clock key, start the clock again and set it in time for the countdown.</p><p>Level 1: perfect for families and first-time players.</p>`,
    'Music is playing and balloons hang from the ceiling. The big clock on the wall isn’t ticking. Look around.'],
  timesUp: ['The guests are waiting!', 'Everyone is looking at the clock… you can still start it!'],
  win: ['Happy New Year!', 'Tick, tock – the clock jumps to five to midnight. The whole hall counts down… 3… 2… 1… and thousands of gold, silver and blue balloons float down from the ceiling. Happy New Year!'],
};

function cupboard() {
  if (F().cupboard) return E.say('The cupboard is open – just paper plates left.');
  E.numLock('Kitchen cupboard', 'A cupboard with a three-number lock.', 3, c => { if (c !== '419') return false; F().cupboard = 1; E.give('stageKey'); E.say('The cupboard opens. On a hook: the stage key with a red ribbon!'); return true; });
}
function balloons() {
  if (F().balloons) return E.say('The balloon net is ready for midnight.');
  E.cycler('Balloon net', 'Three switches choose the order the balloons fall in – first, second, third.', ['1st', '2nd', '3rd'].map(n => ({ name: n, opts: COLOURS })), v => { if (v.join() !== 'Gold,Silver,Blue') return false; F().balloons = 1; E.give('clockKey'); E.say('Whirr! The net gives a little shake – and the big clock key drops out of the balloons and into your hands.'); return true; }, 'Pop! A red balloon bursts. Wrong order.', 'Test');
}
function clock() {
  if (!F().wound) return E.say('The big countdown clock has stopped at twenty past eleven. There’s a keyhole for winding it.');
  E.numLock('Set the clock', 'Four numbers: hours and minutes.', 4, c => { if (c !== '2355') return false; F().time = 1; E.win(); return true; });
}
});
