<?php
// SPOILERS. Answer key and solution text for The Secret Santa.
return [
 'culprit' => 'louise-frost',
 'where' => 'c',
 'trace' => 'b',
 'hide' => 'b',
 'evidence' => ['C07', 'A02', 'A03', 'A04', 'A06', 'B01', 'B02', 'B03', 'B04', 'C01', 'C02', 'C03', 'C04', 'C05', 'C06'],
 'summary' => [
  'The culprit is <b>Louise Frost</b>, the finance controller. Henrik had found 23 false dinner claims on her expense card (…4471) and was going to present them to the partners on Monday.',
  'Louise drew Sofie in the Secret Santa and bought her a cherry liqueur – with her own expense card – wrapped in gold reindeer paper. Before the exchange she dissolved a sleeping medicine in the bottle and swapped the loose name cards: the bottle got the HENRIK card from Mads’s book, and the book got the SOFIE card. So Henrik opened the bottle and Sofie got the book.',
  'When Henrik collapsed, Louise offered to fetch his jacket for the paramedics and took his access card from the inside pocket. At 22:05 she used it to open the finance office, logged in on the shared PC with his card and the PIN from his sticky note, and deleted his report at 22:08. She claimed she was in the ground-floor toilet – but it was locked for cleaning, and she is missing from every photo between 22:03 and 22:12.',
 ],
 'conclusions' => [
  ['At 19:00 the bottle was Sofie’s gift and the book Henrik’s – at the exchange the cards had been swapped.', 'A02, A03, A04, A06'],
  ['Henrik’s card opened the 4th floor at 22:05, while he was on his way to hospital without it.', 'A01, B01, B02'],
  ['Only Louise handled Henrik’s jacket, and only she is missing from the photos 22:03–22:12.', 'B03, B04'],
  ['The deleted report was about Louise’s expense card – the same card that paid for the liqueur.', 'C01, C02, C03'],
  ['Louise’s alibi is false: the toilet was locked for cleaning.', 'C04, C05'],
  ['The card and PIN were dumped next to the PC that deleted the report.', 'C06'],
 ],
 'timeline' => [
  ['16:12', 'Louise buys the liqueur and gold paper with card …4471', 'C02'],
  ['19:00', 'Bottle under the tree tagged SOFIE, book tagged HENRIK', 'A03'],
  ['19:00–21:00', 'The name cards are swapped', 'A04, A06'],
  ['21:20', 'Henrik drinks from the bottle', 'A01'],
  ['21:40', 'Henrik collapses', 'A01'],
  ['21:47–21:51', 'Louise fetches Henrik’s jacket and hands it over – without the card', 'B02, B03'],
  ['21:52', 'The ambulance leaves', 'A01'],
  ['22:03–22:12', 'Everyone except Louise is in the photo series', 'B04'],
  ['22:05', 'Henrik’s card opens the finance office', 'B01'],
  ['22:06–22:09', 'Henrik’s report deleted on FIN-03', 'C03'],
 ],
 'others' => [
  '<b>Mads</b> made a stupid joke, but his gift was the red book – and he is in every photo from 22:03 (A03, A05, B04).',
  '<b>Tobias</b> wanted the partnership badly (A07), but he was back for the photos from 22:03 (B04, B05).',
  '<b>Camilla</b> carries sleeping tablets (C08), but the liqueur, the paper and the card number all lead to Louise (C02, C07); and she could not rig the draw – it was drawn from a hat and signed by all seven (B06) – and she is in the photos.',
  '<b>Peter</b> runs the card system, but the login needed Henrik’s physical card in the reader on the 4th floor while Peter was posing by the tree (B04, C03).',
  '<b>Sofie</b> received the book that was meant for Henrik and was in every photo (A04, B04).',
 ],
 'fairness' => 'Nobody saw the cards being swapped. The case rests on comparing the draw, the 19:00 checklist and what people received – then following Henrik’s access card: who had the jacket, who was missing from the photos, and whose alibi a locked door breaks.',
];
