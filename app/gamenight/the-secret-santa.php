<?php
// Game Night case 021: The Secret Santa. Server-side only. Christmas office-party case (no deaths – the victim recovers).
return [
 'slug' => 'the-secret-santa',
 'no' => '021',
 'title' => 'The Secret Santa',
 'tagline' => 'Somebody changed one little name tag – and the finance director never made it home.',
 'teaser' => 'At the office Christmas party the finance director opens his Secret Santa gift, drinks a toast and collapses. He will recover. But who wanted him asleep – and why did his gift come from the wrong Santa?',
 'genre' => 'Office Christmas party',
 'level' => 2,
 'minutes' => [90, 120],
 'players' => [2, 6],
 'revision' => '1.0',
 'caseref' => 'SSX-2026-1211',
 'stamp' => 'SWAPPED',
 'envelope' => '#D9C2B4', 'flap' => '#C4A48F',
 'cast' => true,
 'cover' => ['file' => 'the-secret-santa/cover.jpg', 'prompt' => 'Cinematic illustration of an office Christmas party at night, a decorated tree in a modern design studio lounge with wrapped presents underneath, one bottle-shaped present in gold paper with little reindeer standing out in the foreground, blurred colleagues with paper crowns and fairy lights in the background, warm red and gold palette, festive but mysterious mood, no faces, no text, 4:3'],
 'intro' => [
  'Friday 11 December, the Christmas party at Larkfield Design, a London design studio. Seven colleagues, one tree, one rule: everybody brings a wrapped gift for the colleague they drew in the Secret Santa.',
  'At 21:40 finance director Henrik Dahl collapses in the lounge, twenty minutes after toasting with the cherry liqueur from his Secret Santa gift. The hospital finds a strong sleeping medicine in the bottle. Henrik will be fine – but someone wanted him asleep tonight.',
 ],
 'mission' => [
  'Find out who put the sleeping medicine in Henrik’s gift.',
  'Explain how the bottle ended up in Henrik’s hands.',
  'Work out what the culprit really wanted while Henrik was asleep.',
  'Back up your accusation with at least four document numbers.',
 ],
 'questions' => [
  'Who drew whom in the Secret Santa – and who should have given Henrik his gift?',
  'Which parcel did Henrik actually open?',
  'Where did Henrik’s access card go after he collapsed?',
  'Who was where between 22:00 and 22:15?',
  'Which statements can be checked – and which cannot?',
  'Who had a reason to want Henrik out of the way on a Friday night?',
 ],
 'suspects' => [
  ['id' => 'louise-frost', 'name' => 'Louise Frost', 'role' => 'Finance controller, reports to Henrik'],
  ['id' => 'mads-kjaer', 'name' => 'Mads Kjaer', 'role' => 'Junior designer, Henrik’s Secret Santa'],
  ['id' => 'tobias-lind', 'name' => 'Tobias Lind', 'role' => 'Creative director, Henrik’s rival for partner'],
  ['id' => 'camilla-berg', 'name' => 'Camilla Berg', 'role' => 'HR manager, ran the Secret Santa draw'],
  ['id' => 'sofie-amini', 'name' => 'Sofie Amini', 'role' => 'Studio manager, party host'],
  ['id' => 'peter-holm', 'name' => 'Peter Holm', 'role' => 'IT manager, looks after access cards'],
 ],
 'packets' => [
  'START' => ['label' => 'Start folder', 'docs' => ['A01', 'A02', 'A03', 'A04', 'A05', 'A06', 'A07']],
  'B' => ['label' => 'Envelope B', 'when' => 'you agree which parcel Henrik really opened – and whose gift it was meant to be', 'docs' => ['B01', 'B02', 'B03', 'B04', 'B05', 'B06']],
  'C' => ['label' => 'Envelope C', 'when' => 'you can say who had Henrik’s access card after he collapsed – and who could not have used it at 22:05', 'docs' => ['C01', 'C02', 'C03', 'C04', 'C05', 'C06', 'C07', 'C08']],
 ],
 'docs' => [
  'A01' => ['kind' => 'report', 'title' => 'The incident report', 'meta' => 'Police note · Friday night', 'body' => '
    <p>At 21:40 finance director Henrik Dahl (52) collapses on the sofa in the lounge. Colleagues call an ambulance at 21:41.</p>
    <dl class="rows"><dt>Ambulance arrives</dt><dd>21:45</dd><dt>Ambulance leaves with Henrik</dt><dd>21:52</dd><dt>Hospital finding</dt><dd>A strong prescription sleeping medicine, dissolved in the cherry liqueur</dd><dt>Condition</dt><dd>Stable – expected to recover fully</dd></dl>
    <p class="note">Henrik opened the bottle at the gift exchange (21:00–21:20) and was the only one who drank from it.</p>'],
  'A02' => ['kind' => 'list', 'title' => 'The Secret Santa draw', 'meta' => 'Drawn from a hat · 1 December · kept by Camilla', 'body' => '
    ' . gn_t([['Camilla Berg', 'Peter Holm'], ['Henrik Dahl', 'Louise Frost'], ['Louise Frost', 'Sofie Amini'], ['Mads Kjaer', 'Henrik Dahl'], ['Peter Holm', 'Mads Kjaer'], ['Sofie Amini', 'Tobias Lind'], ['Tobias Lind', 'Camilla Berg']], ['Gives a gift to …', '… this colleague']) . '
    <p class="note">Rules: budget £25, wrap it yourself, tie on a name card with the receiver’s name only, put it under the tree before 19:00.</p>'],
  'A03' => ['kind' => 'list', 'title' => 'Sofie’s party checklist', 'meta' => 'Gifts under the tree · checked 19:00', 'img' => ['file' => 'the-secret-santa/gift-table.jpg', 'caption' => 'Sofie’s photo of the tree at 19:00', 'prompt' => 'Photograph of wrapped Christmas presents under a decorated tree in a modern office lounge, one bottle-shaped present in gold paper with small reindeer and a white name card tied with ribbon, next to a flat rectangular present in plain red paper, several other parcels, warm fairy lights, documentary phone-photo style, the name cards too small to read, no people, no readable text'], 'body' => '
    ' . gn_t([['1', 'Plain red paper, flat and heavy', 'HENRIK'], ['2', 'Gold paper with reindeer, bottle-shaped', 'SOFIE'], ['3', 'Green paper, small box', 'PETER'], ['4', 'Silver paper, soft', 'TOBIAS'], ['5', 'Brown paper and string, round', 'CAMILLA'], ['6', 'Blue paper, square box', 'LOUISE'], ['7', 'Striped paper, long tube', 'MADS']], ['#', 'Parcel', 'Name card']) . '
    {{IMG}}
    <p class="note">The name cards are loose cards tied on with ribbon. Seven parcels, seven names – everything was in place at 19:00.</p>'],
  'A04' => ['kind' => 'interview', 'title' => 'Interview: Sofie Amini', 'meta' => 'Studio manager · Friday, 23:00', 'body' => '
    <p>“The tree was in the lounge. Between seven and nine I was mostly at the door letting in the caterers – people were in and out of the lounge all evening.”</p>
    <p>“At the exchange I got a flat red parcel with my name on it – a heavy book about Danish modernist furniture. Lovely, but a bit of a strange choice for me. Henrik got the gold one.”</p>'],
  'A05' => ['kind' => 'interview', 'title' => 'Interview: Mads Kjaer', 'meta' => 'Junior designer · Friday, 23:10', 'body' => '
    <p>“I drew Henrik. He loves furniture design, so I bought him a book on Danish modernism and wrapped it in plain red paper.”</p>
    <p>“And yes – at lunch I said I’d like to ‘put something in his drink’ after he cut my overtime. It was a stupid joke. I would never do it.”</p>'],
  'A06' => ['kind' => 'interview', 'title' => 'Henrik’s statement', 'meta' => 'Hospital · Saturday morning', 'body' => '
    <p>“My parcel was in gold paper with little reindeer, shaped like a bottle, with a card saying ‘Henrik’. A cherry liqueur – I took a proper glass for the toast.”</p>
    <p>“I worked upstairs in the finance office until about seven, then came down for the party. I don’t remember much after half past nine. On Monday I was going to present a sensitive report to the partners. It’s on the shared drive.”</p>'],
  'B01' => ['kind' => 'log', 'title' => 'Access card log', 'meta' => 'Building system · card H.DAHL', 'body' => '
    ' . gn_t([['08:51', 'Ground floor main door', 'H.DAHL'], ['13:02', 'Ground floor main door', 'H.DAHL'], ['18:40', '4th floor – finance office', 'H.DAHL'], ['22:05', '4th floor – finance office', 'H.DAHL']], ['Time', 'Door', 'Card']) . '
    <p class="note">The party was on the ground floor. Doors on the 4th floor only open with a card after 18:00.</p>'],
  'B02' => ['kind' => 'list', 'title' => 'Hospital property list', 'meta' => 'Admitted 22:14 · H. Dahl', 'body' => '
    <dl class="rows"><dt>Jacket</dt><dd>Wallet, phone, house keys, a paper crown</dd><dt>Access card</dt><dd>Not among his belongings</dd></dl>
    <p class="note">Henrik always keeps his access card in the inside pocket of his jacket. He had taken the jacket off for the party.</p>'],
  'B03' => ['kind' => 'note', 'title' => 'Sofie’s notes on the evening', 'meta' => 'Written for the police', 'body' => '
    <p class="handwriting">21:41 – Called 999. Camilla sat with Henrik.<br>21:47 – Louise fetched Henrik’s jacket from the cloakroom “for the paramedics”.<br>21:51 – Louise handed the jacket to the paramedics at the door.<br>21:52 – Ambulance gone.</p>
    <p class="note">Nobody else went to the cloakroom between 21:40 and 21:52.</p>'],
  'B04' => ['kind' => 'photo', 'title' => 'The photo series', 'meta' => 'Party photographer · burst mode, one frame a minute', 'img' => ['file' => 'the-secret-santa/photo-series.jpg', 'caption' => 'Frame 22:07 of the series by the tree', 'prompt' => 'Contact sheet style photograph of a small group of five office colleagues in paper Christmas crowns posing in front of a decorated tree in a modern lounge, warm flash light, festive, faces small and slightly blurred, documentary party photo, no text'], 'body' => '
    ' . gn_t([['22:03–22:12', 'Camilla, Peter, Mads, Sofie, Tobias', 'All five in every frame'], ['22:03–22:12', 'Louise', 'Not in any frame']], ['Frames', 'Who', 'Note']) . '
    {{IMG}}
    <p class="note">The camera’s clock was checked against the building system the same night: it is correct to the minute. From the lounge to the 4th floor takes at least two minutes.</p>'],
  'B05' => ['kind' => 'interview', 'title' => 'Interview: Tobias Lind', 'meta' => 'Creative director · Friday, 23:20', 'body' => '
    <p>“Everyone knows Henrik and I both want the partnership. That doesn’t make me a poisoner.”</p>
    <p>“I went outside for a cigarette at about ten to ten, when the ambulance had gone, and came straight back in for the group photos.”</p>'],
  'B06' => ['kind' => 'audit', 'title' => 'How the draw was made', 'meta' => 'Camilla’s note · signed by all seven', 'body' => '
    <p>On 1 December at lunch everyone drew a name from a hat and wrote it on Camilla’s sheet next to their own name, then signed it. Nobody drew their own name.</p>
'],
  'C01' => ['kind' => 'report', 'title' => 'Henrik’s draft report', 'meta' => 'Restored from backup · for the partners, Monday', 'body' => '
    <p class="quote">“Expense card …4471: 23 claims for client dinners between June and November that never took place – £3,960 in total. I will ask for the card holder to be suspended on Monday.”</p>
    <p class="note">The file was deleted from the shared drive on Friday night. IT found it on the backup.</p>'],
  'C02' => ['kind' => 'receipt', 'title' => 'Receipt from the bin', 'meta' => 'Found in the 4th floor kitchen', 'body' => '
    ' . gn_t([['Friday 11 Dec, 16:12', 'Holloway Wines'], ['Cherry liqueur 50 cl', '£19.00'], ['Gold wrapping paper, reindeer', '£3.50'], ['Paid with card', '…4471']], []) . '
    <p class="note">Company expense cards are registered to one person each.</p>'],
  'C03' => ['kind' => 'log', 'title' => 'Shared drive log', 'meta' => 'IT · Peter Holm', 'body' => '
    ' . gn_t([['22:06', 'FIN-03 (shared finance PC, 4th floor)', 'Logged in with H.DAHL’s card and PIN'], ['22:08', 'FIN-03', 'File ‘Q4 expense review.docx’ deleted'], ['22:09', 'FIN-03', 'Logged out']], ['Time', 'Computer', 'Event']) . '
    <p class="note">The finance PCs use a card reader plus a 4-digit PIN. Henrik’s PIN was on a sticky note under his keyboard – something his own team had teased him about for months.</p>'],
  'C04' => ['kind' => 'interview', 'title' => 'Interview: Louise Frost', 'meta' => 'Finance controller · Friday, 23:30', 'body' => '
    <p>“I drew Sofie, and yes, I bought her a cherry liqueur. How it ended up with Henrik’s name on it, I have no idea. Somebody must have swapped the cards.”</p>
    <p>“I fetched his jacket to help. After the ambulance left I felt sick and sat in the ground-floor ladies’ toilet from about ten until quarter past.”</p>'],
  'C05' => ['kind' => 'note', 'title' => 'Cleaning sign', 'meta' => 'Ground floor toilets · cleaning company log', 'body' => '
    <p class="handwriting">Ladies’ and gents’ toilets, ground floor: CLOSED FOR CLEANING 21:55 – 22:20. Door locked. Please use the 4th floor.</p>
    <p class="note">The cleaner confirms the door was locked the whole time and that nobody asked to come in.</p>'],
  'C06' => ['kind' => 'report', 'title' => 'Monday morning', 'meta' => 'Police note · 08:40', 'body' => '
    <p>In the shredder bin next to FIN-03 the police find Henrik’s access card and the yellow sticky note with his PIN.</p>
    <p class="note">The paramedics confirm they were given only the jacket – nobody handed them an access card.</p>'],
  'C07' => ['kind' => 'list', 'title' => 'Expense cards – register extract', 'meta' => 'Finance department', 'body' => '
    ' . gn_t([['…4402', 'T. Lind', 'Creative'], ['…4415', 'C. Berg', 'Office'], ['…4458', 'H. Dahl', 'Finance'], ['…4471', 'L. Frost', 'Finance'], ['…4489', 'P. Holm', 'IT']], ['Card', 'Holder', 'Department']) . ''],
  'C08' => ['kind' => 'list', 'title' => 'Camilla’s handbag', 'meta' => 'Shown voluntarily, Friday 23:45', 'body' => '
    <p>Prescription sleeping tablets (for jet lag after a work trip to Singapore), half the strip used. Lipstick, keys, a Secret Santa sheet.</p><p class="note">The hospital has not yet named the exact medicine found in the liqueur.</p>'],
  'A07' => ['kind' => 'messages', 'title' => 'Tobias’s message to a friend', 'meta' => 'Friday 18:12 · handed over by Tobias', 'body' => '
    <div class="chat"><p class="msg out"><span>18:12 · Tobias</span>If Henrik gets the partnership instead of me I swear I’ll quit by New Year. Tonight I just have to smile at him.</p></div>'],
 ],
 'checkpoints' => [
  'A' => ['title' => 'The wrong Santa', 'prompt' => 'Henrik’s Secret Santa bought him a book. So where did the bottle come from?',
          'gate' => ['q' => 'Which parcel did Henrik really open?', 'choices' => ['Mads’s flat red parcel', 'The gold bottle-shaped parcel that stood under the tree for Sofie', 'A parcel nobody had seen before the exchange'], 'answer' => 1,
                     'ok' => 'At 19:00 the gold bottle was tagged SOFIE and the red book was tagged HENRIK (A03). At the exchange they had swapped (A04, A06): the name cards were moved. The bottle was Louise’s gift to Sofie (A02) – but that alone doesn’t say who swapped the cards. Open envelope B.'],
          'hints' => ['Compare the draw (A02) with the checklist at 19:00 (A03).', 'Then compare what Sofie (A04) and Henrik (A06) actually received.']],
  'B' => ['title' => 'The card in the jacket', 'prompt' => 'Henrik was in an ambulance – so who opened the finance office with his card at 22:05?',
          'gate' => ['q' => 'Who could have used Henrik’s access card at 22:05?', 'choices' => ['Henrik himself', 'Someone who handled his jacket and was away from the party at 22:05', 'Anyone at the party – the photos prove nothing', 'The paramedics'], 'answer' => 1,
                     'ok' => 'The card was no longer in the jacket when Henrik reached hospital (B02). Only Louise handled the jacket (B03), and she is the only one missing from every frame between 22:03 and 22:12 (B04). Open envelope C.'],
          'hints' => ['Where was Henrik at 22:05?', 'Where did he keep his card – who touched that – and who cannot be seen at the party at 22:05?']],
  'final' => ['title' => 'The accusation', 'prompt' => 'Who drugged Henrik, how did the bottle reach him, and what was it all for?',
          'hints' => ['What was deleted while Henrik was in the ambulance – and whose card number is in it?', 'Test every alibi for 22:05 against the building, not the people.']],
 ],
 'accuse' => [
  'culprit_q' => 'Who drugged Henrik?',
  'wrong' => 'That’s not the person who drugged Henrik.',
  'items' => ['where' => ['The swap', 'How did the bottle reach Henrik?', 4], 'trace' => ['The giveaway', 'What gives the culprit away?', 4], 'hide' => ['The real goal', 'What did the culprit want while Henrik was asleep?', 3]],
 ],
 'choices' => [
  'where' => [
   'a' => 'Mads gave it to him – he drew Henrik in the Secret Santa.',
   'b' => 'Camilla rigged the draw so Henrik would get the bottle.',
   'c' => 'The name cards on the bottle (for Sofie) and the book (for Henrik) were swapped under the tree.',
   'd' => 'Henrik brought the bottle himself.',
  ],
  'trace' => [
   'a' => 'Mads’s joke at lunch about Henrik’s drink.',
   'b' => 'Henrik’s card opened the 4th floor at 22:05 – after Louise had taken his jacket, while she was missing from every photo and the toilet she claims she sat in was locked.',
   'c' => 'Tobias’s cigarette break at ten to ten.',
   'd' => 'The PIN on the sticky note under Henrik’s keyboard.',
  ],
  'hide' => [
   'a' => 'To win the partnership instead of Henrik.',
   'b' => 'To use Henrik’s card and PIN to delete his report on the false expense claims before Monday.',
   'c' => 'To steal Henrik’s wallet.',
   'd' => 'To keep the liqueur away from Sofie.',
  ],
 ],
 'worksheet' => ['Who drugged Henrik?', 'How did the bottle reach him?', 'What happened to Henrik’s access card?', 'What did the culprit do at 22:05–22:09?', 'Which details were red herrings?'],
 'solution_title' => 'What really happened at the Christmas party',
];
