<?php
// Game Night case 022: The Last Countdown. Server-side only. New Year's Eve, level 3 (hard, adults).
// Core trick: the DJ counted down from a laptop clock that was six minutes fast, so the "midnight" photo was taken at 23:54.
return [
 'slug' => 'the-last-countdown',
 'no' => '022',
 'title' => 'The Last Countdown',
 'tagline' => 'Everybody was in the midnight photo. That was the problem.',
 'teaser' => 'New Year’s Eve at a harbour club. Ten, nine, eight … the guests cheer, the photographer catches them all – and twenty minutes later the owner is found dead in the wine cellar. Every suspect has the same alibi: “I was in the midnight photo.” Hard case for adults.',
 'genre' => 'New Year’s Eve party',
 'level' => 3,
 'minutes' => [120, 150],
 'players' => [2, 6],
 'revision' => '1.0',
 'caseref' => 'NYE-2026-1231',
 'stamp' => 'COUNTDOWN',
 'envelope' => '#CFC8DC', 'flap' => '#AFA4C6',
 'cast' => true,
 'cover' => ['file' => 'the-last-countdown/cover.jpg', 'prompt' => 'Cinematic illustration of a New Year’s Eve party on the roof terrace of an old harbour club at night, fireworks bursting over a dark harbour, champagne glasses and gold balloons in the foreground, a heavy cellar door standing ajar in shadow on one side with a faint light below, elegant guests as blurred silhouettes, deep navy and gold palette, glamorous but ominous, no faces, no text, 4:3'],
 'intro' => [
  'Thursday 31 December, New Year’s Eve at The Harbour Club in Kingsmouth, a private members’ club with a roof terrace over the harbour. Forty guests, a DJ, champagne – and a professional firework show booked for midnight.',
  'At 00:20 the sommelier goes down to the wine cellar for the reserve magnums and finds the club’s owner, Julian Marsh (61), dead on the floor, struck with a magnum bottle. Six people close to Julian had a reason to be angry with him tonight. All six say the same thing: <i>“At midnight I was on the terrace – I’m in the midnight photo.”</i>',
 ],
 'mission' => [
  'Find out who killed Julian Marsh.',
  'Explain why the “midnight photo” does not give anyone an alibi.',
  'Show how the killer got into the cellar – and how the others are ruled out.',
  'Name the motive, and back up your accusation with at least five document numbers.',
 ],
 'questions' => [
  'When exactly did the guests shout “Happy New Year”?',
  'When did Julian die – as precisely as the documents allow?',
  'Who opened the cellar door, with which code, and when?',
  'Who is in the firework video – and who is not? (Match the clothes.)',
  'Which statements can be checked against a clock you trust?',
  'What did Julian want to “settle” in the cellar before the fireworks?',
 ],
 'suspects' => [
  ['id' => 'hannah-price', 'name' => 'Hannah Price', 'role' => 'Club manager, runs the cellar and the stock book'],
  ['id' => 'celia-marsh', 'name' => 'Celia Marsh', 'role' => 'Julian’s wife'],
  ['id' => 'felix-marsh', 'name' => 'Felix Marsh', 'role' => 'Julian’s son, worked at the club for years'],
  ['id' => 'oliver-pike', 'name' => 'Oliver Pike', 'role' => 'Julian’s business partner, wants to sell the club'],
  ['id' => 'rosa-linden', 'name' => 'Rosa Linden', 'role' => 'Sommelier, found the body'],
  ['id' => 'danny-cole', 'name' => 'Danny Cole', 'role' => 'DJ, ran the countdown'],
 ],
 'packets' => [
  'START' => ['label' => 'Start folder', 'docs' => ['A01', 'A02', 'A03', 'A04', 'A05', 'A06', 'A07', 'A08']],
  'B' => ['label' => 'Envelope B', 'when' => 'you agree what time it really was when the guests cheered “Happy New Year” – and what that does to everybody’s alibi', 'docs' => ['B01', 'B02', 'B03', 'B04', 'B05', 'B06', 'B07', 'B08']],
  'C' => ['label' => 'Envelope C', 'when' => 'you can say who could have been inside the cellar between 23:58 and 00:06 – and who is ruled out', 'docs' => ['C01', 'C02', 'C03', 'C04', 'C05', 'C06', 'C07', 'C08', 'C09']],
 ],
 'docs' => [
  'A01' => ['kind' => 'report', 'title' => 'The first police report', 'meta' => 'Kingsmouth Police · 1 January, 01:10', 'body' => '
    <p>At 00:20 sommelier Rosa Linden finds club owner Julian Marsh (61) on the floor of the wine cellar, between racks B and C. She calls 999 at 00:21.</p>
    <dl class="rows"><dt>Cause of death</dt><dd>One heavy blow to the back of the head. A magnum of champagne from rack C lies next to him, cracked but not broken.</dd><dt>Police doctor</dt><dd>Death between 23:50 and 00:10. It cannot be narrowed down further from the body.</dd><dt>On the body</dt><dd>Phone, wallet, smartwatch (still on his wrist), reading glasses</dd><dt>Cellar</dt><dd>One door only, at the bottom of the back stairs. Keypad entry; the door opens from inside with a button.</dd></dl>
    <p class="note">The party was on the roof terrace and in the bar on the first floor. The back stairs to the cellar start in the staff corridor behind the kitchen.</p>'],
  'A02' => ['kind' => 'list', 'title' => 'Who was in the house', 'meta' => 'Guest list and staff rota · New Year’s Eve', 'body' => '
    ' . gn_t([['Julian Marsh', 'Owner', 'Host'], ['Celia Marsh', 'Julian’s wife', 'Guest'], ['Felix Marsh', 'Julian’s son', 'Guest'], ['Oliver Pike', 'Co-owner (40 %)', 'Guest'], ['Hannah Price', 'Club manager', 'Staff – runs the evening'], ['Rosa Linden', 'Sommelier', 'Staff – champagne service'], ['Marco Rossi', 'Head chef', 'Staff – kitchen all evening'], ['Danny Cole', 'DJ', 'Hired for the night'], ['34 members and partners', '', 'Guests']], ['Name', 'Who', 'Tonight']) . '
    <p class="note">The 34 members were questioned and released: none of them had a connection to the cellar, and the firework video shows them on the terrace. The investigation concentrates on the people above.</p>'],
  'A03' => ['kind' => 'photo', 'title' => 'The photo-booth strips', 'meta' => 'Photo booth in the bar · 22:30 · names written on the back by Hannah', 'img' => ['file' => 'the-last-countdown/photo-booth.jpg', 'caption' => 'Two of the strips from 22:30', 'prompt' => 'Two vintage black-and-white photo booth strips lying on a dark bar counter next to a champagne glass and gold confetti, each strip with four small frames of party guests in evening wear with party hats, faces small and slightly blurred, warm bar light, documentary photograph, no readable text'], 'body' => '
    ' . gn_t([['Julian Marsh', 'Gold brocade waistcoat, no jacket'], ['Celia Marsh', 'Long silver sequin dress'], ['Felix Marsh', 'Black dinner jacket, green velvet bow tie'], ['Oliver Pike', 'Navy velvet dinner jacket'], ['Hannah Price', 'Red silk dress, black headset for the staff radio'], ['Rosa Linden', 'Black waistcoat, white shirt, long black apron'], ['Danny Cole', 'Silver sequin jacket, headphones round his neck']], ['Name on the back', 'Wearing']) . '
    {{IMG}}
    <p class="note">Nobody changed clothes during the evening – the coats were in the cloakroom all night.</p>'],
  'A04' => ['kind' => 'interview', 'title' => 'Interview: Hannah Price', 'meta' => 'Club manager · 1 January, 01:30', 'body' => '
    <p>“At midnight I was up on the terrace for the countdown – I’m in the midnight photo, right next to Julian. I stayed for the fireworks, they were gorgeous, and then I went down to the kitchen to bring up the desserts.”</p>
    <p>“The cellar? I didn’t go near it tonight. Rosa does the champagne. I had forty guests to look after.”</p>'],
  'A05' => ['kind' => 'interview', 'title' => 'Interview: Celia Marsh', 'meta' => 'Julian’s wife · 1 January, 01:45', 'body' => '
    <p>“The moment the countdown finished, Julian kissed me and said he had to ‘settle something in the cellar before the fireworks’. He was in a foul mood all day – something about the stock.”</p>
    <p>“I stayed on the terrace. I watched the whole firework show from the railing. You can ask anyone – I was the one in silver.”</p>'],
  'A06' => ['kind' => 'photo', 'title' => 'The midnight photo', 'meta' => 'Event photographer · camera time 23:54:10', 'img' => ['file' => 'the-last-countdown/midnight-photo.jpg', 'caption' => 'The group photo taken as the countdown reached zero', 'prompt' => 'Flash photograph of a crowd of elegant party guests cheering on a roof terrace at night, raising champagne glasses, gold and silver balloons, a DJ booth with a sequin-jacketed DJ in the background, dark sky with no fireworks yet, joyful, faces small and slightly blurred, documentary event photo, no text'], 'body' => '
    <p>The photographer’s shot “as the countdown hit zero”. Everybody named on the strips (A03) is in it – Julian in his gold waistcoat in the middle, Hannah beside him, Danny at the decks.</p>
    {{IMG}}
    <p class="note">The photographer set the camera clock from the speaking clock at 20:00 and checked it again at 02:00: it was right to the second. The sky in the photo is still dark.</p>'],
  'A07' => ['kind' => 'interview', 'title' => 'Interview: Danny Cole', 'meta' => 'DJ · 1 January, 02:00', 'body' => '
    <p>“I count down from the clock on my laptop, same as every year – ten, nine, eight, big drop, <i>Auld Lang Syne</i>. Then you wait for the fireworks. Tonight they took ages, the firework guys were late as usual.”</p>
    <p>“I never left the decks. Who leaves the decks at New Year?”</p>'],
  'A08' => ['kind' => 'messages', 'title' => 'Happy New Year messages', 'meta' => 'Screenshots handed over by guests', 'body' => '
    <div class="chat"><p class="msg out"><span>Celia → her sister in Spain · sent 23:54</span>HAPPY NEW YEAR!!! 🥂🎆 Love you!</p>
    <p class="msg in"><span>Sister → Celia · 23:55</span>Happy New Year! (It’s 00:55 here – an hour ahead, as always 😉)</p>
    <p class="msg out"><span>Felix → Maya · sent 23:54</span>Happy New Year babe 🎉</p>
    <p class="msg in"><span>Maya → Felix · 23:55</span>?? it’s not midnight yet here, are you in another time zone 😂</p>
    <p class="msg in"><span>Kingsmouth Fireworks → Hannah · 00:00</span>Show is live. Happy New Year from the barge!</p></div>
    <p class="note">The time stamps are set by the phone network, not by the phone owners.</p>'],
  'B01' => ['kind' => 'log', 'title' => 'Firing log', 'meta' => 'Kingsmouth Fireworks · barge in the harbour', 'body' => '
    ' . gn_t([['23:30', 'Barge in position, system armed'], ['23:52', 'Radio from the club (manager): “Can you go on the DJ’s countdown?” – refused, we fire on GPS time'], ['00:00:00', 'First shell (GPS-timed)'], ['00:08:00', 'Finale, show ends']], ['Time (GPS)', 'Event']) . '
    <p class="note">The firing system is locked to GPS time. It cannot start early or late.</p>'],
  'B02' => ['kind' => 'photo', 'title' => 'The firework video', 'meta' => 'Shot from the DJ booth · 00:00–00:08 · stills and notes by DC Ward', 'img' => ['file' => 'the-last-countdown/firework-video.jpg', 'caption' => 'Still at 00:03 – the terrace during the fireworks', 'prompt' => 'Video still of a roof terrace at night lit by bursting fireworks over a harbour, party guests seen from behind and in silhouette watching the sky, one woman in a long silver sequin dress at the railing, a waiter in a black waistcoat and long apron pouring champagne, slightly motion-blurred, documentary phone video look, no text'], 'body' => '
    ' . gn_t([['Long silver sequin dress', 'At the railing, 00:00–00:08'], ['Black dinner jacket, green velvet bow tie', 'Near the bar door, 00:00–00:08'], ['Silver sequin jacket, headphones', 'At the decks, 00:00–00:08'], ['Black waistcoat, white shirt, long black apron', 'Pouring champagne, 00:00–00:05; leaves towards the bar at 00:05'], ['Navy velvet dinner jacket', 'Not in the video until 00:06, then comes out onto the terrace'], ['Gold brocade waistcoat', 'Not in the video'], ['Red silk dress, black headset', 'Not in the video']], ['Clothes', 'Seen']) . '
    {{IMG}}
    <p class="note">The video shows the whole terrace in one slow pan every 30 seconds. Nobody can be on the terrace and stay out of it.</p>'],
  'B03' => ['kind' => 'log', 'title' => 'Cellar door keypad', 'meta' => 'Door controller · clock synchronised with the internet', 'body' => '
    ' . gn_t([['21:10', '1231', 'Staff code', 'Door opened'], ['23:55', '0101', 'Personal code J. MARSH', 'Door opened'], ['23:57', '0808', '—', 'Code refused'], ['23:58', '1231', 'Staff code', 'Door opened'], ['00:06', '—', 'Exit button (inside)', 'Door opened'], ['00:20', '1231', 'Staff code', 'Door opened']], ['Time', 'Code', 'Type', 'Event']) . '
    <p class="note">The staff code does not say which member of staff typed it. The keypad does not log anyone leaving unless the exit button is pressed.</p>'],
  'B04' => ['kind' => 'lab', 'title' => 'Julian’s smartwatch', 'meta' => 'Heart-rate export · watch clock synchronised with his phone', 'body' => '
    ' . gn_t([['23:53', '84'], ['23:55', '112 (stairs)'], ['23:58', '96'], ['00:01', '138'], ['00:02', 'Signal lost – no pulse'], ['00:02–00:20', 'No reading']], ['Time', 'Heart rate (bpm)']) . '
    <p class="note">The forensic technician: “A sudden spike followed by nothing. This is the moment of the blow.”</p>'],
  'B05' => ['kind' => 'photo', 'title' => 'Lobby camera', 'meta' => 'Front desk, ground floor · camera clock correct', 'body' => '
    ' . gn_t([['23:56', 'Navy velvet dinner jacket comes down the main stairs, phone to his ear'], ['23:57–00:05', 'Same man at the front desk on the phone, back to the camera, pacing'], ['00:05', 'Goes back up the main stairs']], ['Time', 'What the camera shows']) . '
    <p class="note">The camera covers the front desk and the main stairs only. The staff corridor and the back stairs to the cellar are not covered.</p>'],
  'B06' => ['kind' => 'interview', 'title' => 'Interview: Oliver Pike', 'meta' => 'Co-owner · 1 January, 02:15', 'body' => '
    <p>“Julian and I had a blazing row this week – he refused to sell the club, and I have a buyer waiting. I won’t pretend I liked him tonight.”</p>
    <p>“After the countdown my broker in New York rang. I went down to the lobby to hear him over the music. Fireworks bore me anyway.”</p>'],
  'B07' => ['kind' => 'interview', 'title' => 'Interview: Rosa Linden', 'meta' => 'Sommelier · 1 January, 02:30', 'body' => '
    <p>“When the fireworks started I was pouring champagne on the terrace. At about five past I ran down to the bar for more bottles – we went through them faster than Hannah planned.”</p>
    <p>“At twenty past I went down to the cellar for the reserve magnums. The door was shut. I typed the staff code and found him. I screamed for Marco.”</p>'],
  'B08' => ['kind' => 'audit', 'title' => 'Staff memo: new cellar code', 'meta' => 'Notice in the staff room · 1 December · signed H. Price', 'body' => '
    <p>From today the cellar staff code is 1231. The old code 0808 no longer works.</p>
    ' . gn_t([['Hannah Price', 'Manager'], ['Rosa Linden', 'Sommelier'], ['Marco Rossi', 'Head chef']], ['Staff with the code', 'Role']) . '
    <p class="note">Julian has his own personal code. The code was changed after “a few bottles went missing” – the memo does not say which.</p>'],
  'C01' => ['kind' => 'photo', 'title' => 'Kitchen camera', 'meta' => 'Kitchen pass · camera clock correct', 'body' => '
    ' . gn_t([['23:48–00:12', 'Marco Rossi at the pass, plating 40 desserts, never out of shot'], ['00:08', 'A woman in a red dress with a headset comes in from the staff corridor and picks up two dessert trays'], ['00:09', 'She leaves towards the service lift with the trays']], ['Time', 'What the camera shows']) . '
    <p class="note">The staff corridor connects the back stairs (cellar) and the kitchen. The service lift goes up to the bar.</p>'],
  'C02' => ['kind' => 'interview', 'title' => 'Interview: Marco Rossi', 'meta' => 'Head chef · 1 January, 02:45', 'body' => '
    <p>“I didn’t leave the pass all night – forty desserts don’t plate themselves. Hannah came for the trays at about eight minutes past twelve, a bit out of breath. Something grey on the hem of her dress – flour, I thought, my kitchen is full of it.”</p>
    <p>“The fireworks? I heard them, I didn’t see them.”</p>'],
  'C03' => ['kind' => 'audit', 'title' => 'Julian’s own stock count', 'meta' => 'Wine cellar · 30 December · in Julian’s handwriting', 'body' => '
    ' . gn_t([['Château Lafite 1982', '6', '2'], ['Krug Clos du Mesnil 1996', '4', '0'], ['Romanée-Conti 1990', '3', '1'], ['Dom Pérignon P2 1998', '6', '2']], ['Wine', 'Stock book says', 'Actually in the cellar']) . '
    <p class="handwriting">14 bottles missing – about £38,000. Stock book signed “complete” every month since June by H. Price.</p>'],
  'C04' => ['kind' => 'list', 'title' => 'Online wine auctions', 'meta' => 'Sales found by the police · June–December', 'body' => '
    ' . gn_t([['July', 'Château Lafite 1982 × 2', 'hp_finewines', 'Kingsmouth'], ['September', 'Krug Clos du Mesnil 1996 × 4', 'hp_finewines', 'Kingsmouth'], ['October', 'Romanée-Conti 1990 × 2', 'hp_finewines', 'Kingsmouth'], ['December', 'Dom Pérignon P2 1998 × 4', 'hp_finewines', 'Kingsmouth'], ['December', 'Château Lafite 1982 × 2', 'hp_finewines', 'Kingsmouth']], ['Month', 'Lot', 'Seller', 'Ships from']) . '
    <p class="note">The seller account was opened in May. The auction house will only reveal the account holder with a court order (applied for).</p>'],
  'C05' => ['kind' => 'messages', 'title' => 'Julian’s last messages', 'meta' => 'From Julian’s phone · found on the body', 'body' => '
    <div class="chat"><p class="msg out"><span>Julian → Oliver · 19:12</span>The answer is still no. I am not selling. Stop asking.</p>
    <p class="msg out"><span>Julian → Felix · 21:30</span>You know why. Not tonight.</p>
    <p class="msg out"><span>Julian → “Staff – Marsh Club” group (Hannah, Rosa, Marco) · 23:41</span>Whoever has been signing the stock book: cellar, straight after the countdown. Bring it.</p>
    <p class="msg in"><span>Rosa → group · 23:43</span>Not me, I only pour it 😅</p></div>
    <p class="note">The stock book was not found in the cellar, the office or the bar.</p>'],
  'C06' => ['kind' => 'lab', 'title' => 'Forensic report: the cellar', 'meta' => 'Scene examination · 1 January', 'body' => '
    <dl class="rows"><dt>Magnum (the weapon)</dt><dd>Wiped. No usable prints.</dd><dt>Rack C, at shoulder height</dt><dd>Three fibres of red silk caught on a splinter</dd><dt>Floor</dt><dd>Fine grey dust from the old brick floor – it clings to fabric and shoes</dd><dt>Under rack B</dt><dd>An empty space where a heavy book or ledger has stood; the dust around it is undisturbed</dd></dl>
'],
  'C07' => ['kind' => 'interview', 'title' => 'Interview: Felix Marsh (second interview)', 'meta' => 'Julian’s son · 2 January', 'body' => '
    <p>“All right – it was me at the cellar door at 23:57. I worked here for six summers and I still had the old code in my head. Dad promised me a bottle of the ’82 Lafite for my thirtieth, then cut me off after our row. I wanted to take it myself.”</p>
    <p>“The code didn’t work, so I went straight back up for the fireworks. I never got in. Check the video.”</p>'],
  'C08' => ['kind' => 'letter', 'title' => 'From the solicitor', 'meta' => 'Hargreaves & Lowe · 2 January', 'body' => '
    <p>Mr Marsh changed his will on 20 November. The club shares go to his wife, Celia Marsh; his son Felix receives nothing. Mr Pike’s 40 % share is not affected, but under the partnership agreement he may now buy Mr Marsh’s share from the estate at a fixed price.</p>
    <p class="note">Mrs Marsh says she did not know about the new will. Mr Pike says he did.</p>'],
  'C09' => ['kind' => 'list', 'title' => 'Search of the staff lockers', 'meta' => '1 January, 04:00', 'body' => '
    ' . gn_t([['Rosa Linden', 'Empty wooden box “Krug Clos du Mesnil 1996”, corkscrews, spare apron'], ['Marco Rossi', 'Knives, chef’s whites, painkillers'], ['Hannah Price', 'Handbag, spare headset battery, a roll of auction-house shipping labels']], ['Locker', 'Contents']) . '
    <p class="note">Rosa: “The empty box is from the Krug tasting in November – we keep them for the display shelf.”</p>'],
 ],
 'checkpoints' => [
  'A' => ['title' => 'Six minutes too early', 'prompt' => 'Everybody is in the midnight photo. But when was the midnight photo really taken?',
          'gate' => ['q' => 'When did the guests really shout “Happy New Year”?', 'choices' => ['At midnight, as the photo says', 'At 23:54 – the DJ counted down from a laptop clock that was six minutes fast', 'At 00:06, after the fireworks had started'], 'answer' => 1,
                     'ok' => 'The camera, which is right to the second, says 23:54:10 (A06). The network time stamps on the “Happy New Year” messages say 23:54 (A08), and the sky in the photo is still dark. Danny counted from his own laptop (A07). So the midnight photo only proves where people were at 23:54 – not when Julian died. Open envelope B.'],
          'hints' => ['Which clocks in the start folder can you trust? Look at the notes under A06 and A08.', 'Compare the camera time (A06) with the message times (A08) – and with what the people who received them said.']],
  'B' => ['title' => 'The door and the video', 'prompt' => 'Julian went down at 23:55. Someone with the staff code followed at 23:58. Who was not on the terrace?',
          'gate' => ['q' => 'Who could have been in the cellar between 23:58 and 00:06?', 'choices' => ['Felix – he tried the cellar door at 23:57', 'Someone with the staff code who is missing from the firework video', 'Oliver – he left the terrace after the countdown', 'Rosa – she fetched bottles after the fireworks began'], 'answer' => 1,
                     'ok' => 'Julian’s watch stops at 00:02 (B04). The staff code opened the door at 23:58 and someone pressed the exit button at 00:06 (B03). Only three people know the staff code (B08). Rosa is pouring champagne in the video until 00:05 (B02, A03). Felix’s old code was refused and he is in the video; Oliver is on the lobby camera (B05). That leaves the chef and the manager. Open envelope C.'],
          'hints' => ['Translate the clothes in the video (B02) into names with the photo-booth list (A03).', 'Then put the keypad (B03), the watch (B04) and the staff memo (B08) side by side.']],
  'final' => ['title' => 'The accusation', 'prompt' => 'Who killed Julian, how did the alibi work, and why?',
          'hints' => ['Who was in the kitchen all the time – and who came in from the staff corridor at 00:08 (C01)?', 'Julian asked for whoever signed the stock book. Whose signature is it – and whose clothes leave red silk behind?']],
 ],
 'accuse' => [
  'culprit_q' => 'Who killed Julian Marsh?',
  'wrong' => 'That’s not the person who killed Julian.',
  'items' => ['where' => ['The alibi trick', 'Why did the “midnight photo” not clear anyone?', 4], 'trace' => ['The giveaway', 'What puts the killer in the cellar?', 4], 'hide' => ['The motive', 'Why did Julian have to die before the fireworks ended?', 3]],
 ],
 'choices' => [
  'where' => [
   'a' => 'The photographer’s camera clock was wrong.',
   'b' => 'The DJ counted down six minutes early from his laptop, so the “midnight” photo was taken at 23:54 – before Julian even went down to the cellar.',
   'c' => 'The killer was not in the midnight photo at all.',
   'd' => 'The firework company started the show early.',
  ],
  'trace' => [
   'a' => 'Felix’s old code at the cellar door at 23:57.',
   'b' => 'Oliver’s missing minutes on the terrace.',
   'c' => 'The staff code opened the door at 23:58; Rosa and Marco are on camera, Hannah is missing from the firework video, comes in from the staff corridor at 00:08 with cellar dust on her red dress – and red silk is caught on rack C.',
   'd' => 'Rosa found the body and knew the staff code.',
  ],
  'hide' => [
   'a' => 'Julian had found 14 missing bottles signed off as “complete” by Hannah and sold online from Kingsmouth – he wanted the stock book in the cellar straight after the countdown.',
   'b' => 'To inherit the club.',
   'c' => 'To force the sale of the club.',
   'd' => 'To steal a bottle of the 1982 Lafite.',
  ],
 ],
 'worksheet' => ['What time was the “midnight” photo really taken?', 'When did Julian die?', 'Who opened the cellar at 23:58 – and who is ruled out?', 'Where was each suspect between 23:58 and 00:06?', 'What was the motive – and which details were red herrings?'],
 'solution_title' => 'What really happened at the countdown',
];
