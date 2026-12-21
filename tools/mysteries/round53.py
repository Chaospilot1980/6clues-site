from lib import *  # evidence helpers

# Round 53 (21 Dec 2026): Easter round – one case per level, public from 20 Feb 2027 (library, no daily date),
# so the Easter landing page has fresh cases indexed well before Easter (28 March 2027).
STD = "Find all 6 clues, compare the statements and the evidence, and work out who did it."
ADDED = "2026-12-21"

# ---------------------------------------------------------------- THE STOLEN SIMNEL CAKE (L1)
cake = {
 "slug": "the-stolen-simnel-cake", "level": 1, "crime": "THEFT", "who": "cake thief", "added": ADDED,
 "caseno": "CASE NO. 0328", "title_html": "THE STOLEN<br>SIMNEL CAKE", "title_plain": "The Stolen Simnel Cake",
 "teaser": "Edith Hollis has won the Easter bake-off five years in a row with her simnel cake. Fifteen minutes before the judging, her cake vanishes from the judges' table!",
 "intro": "It's Easter Saturday at the <b>St Bride's Church Hall bake-off</b>. Edith Hollis has won “Best Simnel Cake” five years in a row. "
          "At 14:30 her cake – golden marzipan, eleven marzipan balls and a thick dusting of icing sugar – was on the judges' table. At 14:45 it was gone! The hall's side door goes straight out to the car park. " + STD,
 "clues": [
  {"name": "Edith Hollis", "role": "Champion baker", "label": "BAKE-OFF PHOTOS",
   "quote": "Who would do such a thing? At half past two I put my cake on the judges' table. Then I took over the tea urn from Mabel and poured teas until the cake was gone.",
   "evidence": ev_photos("Edith's photos – Easter bake-off", [
       ("IMG_101", "14:30", "Edith's simnel cake on the judges' table: eleven marzipan balls and thick white icing sugar."),
       ("IMG_102", "14:32", "Gordon Webb in his blue baker's apron, standing by the side door."),
       ("IMG_104", "14:45", "The cake is GONE! White icing-sugar footprints lead to the side door."),
     ])},
  {"name": "Gordon Webb", "role": "Baker, second place five years running", "label": "SHOP RECEIPT",
   "quote": "I'm allergic to almonds – I'd never go near a simnel cake! I was out in the car park all afternoon, changing a flat tyre on my van.",
   "evidence": ev_receipt([
       ("h", "HOLLYBROOK VILLAGE SHOP"),
       ("s", "Easter Saturday · 13:10"),
       ("hr", ""),
       ("", "Marzipan 500 g .......... £3.80"),
       ("", "Flaked almonds ......... £2.40"),
       ("", "Icing sugar 1 kg ....... £1.90"),
       ("hr", ""),
       ("b", "PAID: G. WEBB (ACCOUNT)"),
     ])},
  {"name": "Ann Croft", "role": "Vicar and judge", "label": "JUDGES' NOTE",
   "quote": "Mr Patel and I were locked in the vestry tasting scones. Judges must never see the cakes before the judging starts.",
   "evidence": ev_note("JUDGES' NOTE", [
       "Scone tasting in the vestry.",
       "Rev. Croft and Mr Patel.",
       "In: 14:20. Out: 14:50.",
       "Door locked – no peeking!"],
     "– Raj Patel, judge")},
  {"name": "Danny Price", "role": "Egg hunter, aged 10", "label": "EGG HUNT PHOTOS",
   "quote": "I was in the egg hunt in the churchyard – I found nine eggs! I took photos with Mum's phone.",
   "evidence": ev_photos("Danny's photos – Easter egg hunt", [
       ("IMG_201", "14:36", "Tilly hiding eggs behind the churchyard wall."),
       ("IMG_202", "14:38", "Through the hall's open side door: a man in a blue apron, covered in white sugar, carries a big round cake tin out to the car park."),
       ("IMG_204", "14:41", "Danny's basket with nine eggs."),
     ])},
  {"name": "Mabel Fry", "role": "Tea lady", "label": "TEA LIST",
   "quote": "I gave Edith the tea urn at half past two and went out to the churchyard to help Tilly with the egg hunt.",
   "evidence": ev_table("Tea urn list – Easter Saturday", ["Time", "Pouring", "Cups"], [
       ("14:00", "Mabel", "18"),
       ("14:31", "Edith", "6"),
       ("14:38", "Edith", "9"),
       ("14:44", "Edith", "8"),
     ], mono_cols=(0, 2))},
  {"name": "Tilly Ross", "role": "Egg hunt helper, aged 12", "label": "EGG HUNT LIST",
   "quote": "I ran the egg hunt with Mrs Fry. I walked past Mr Webb's van in the car park – all four tyres looked fine to me!",
   "evidence": ev_table("Egg hunt list – churchyard", ["Time", "What happened"], [
       ("14:32", "Mrs Fry blows the whistle – the hunt starts"),
       ("14:36", "Tilly hides the last eggs"),
       ("14:40", "Danny Price finds his ninth egg"),
       ("14:44", "Mrs Fry hands out the prizes"),
     ], mono_cols=(0,))},
 ],
 "solution": {"killer": "Gordon Webb",
   "motive": "Gordon had come second to Edith's simnel cake five years in a row. He hid her cake in his van so that, this year, his own cake would win.",
   "proof": ["Gordon says he is allergic to almonds, but at 13:10 he bought marzipan, flaked almonds and icing sugar (clue 2).",
             "He says he was changing a flat tyre, but Tilly saw that all four tyres on his van were fine (clue 6).",
             "At 14:32 Gordon was standing by the side door in his blue apron (clue 1), and at 14:38 a man in a blue apron covered in white sugar carried a big cake tin out of that door to the car park (clue 4). The icing-sugar footprints led to the same door (clue 1)."],
   "cleared": ["<b>Edith</b> was pouring tea at the urn at 14:31, 14:38 and 14:44 (clue 5).",
               "<b>Ann</b> was locked in the vestry with Mr Patel from 14:20 to 14:50 (clue 3).",
               "<b>Danny</b> was in the egg hunt in the churchyard and found his ninth egg at 14:40 (clues 4 and 6).",
               "<b>Mabel</b> was running the egg hunt: she started it at 14:32 and handed out prizes at 14:44 (clue 6).",
               "<b>Tilly</b> was hiding eggs behind the churchyard wall at 14:36 (clue 4)."]},
}

# ---------------------------------------------------------------- THE EASTER MARKET CASH BOX (L2)
market = {
 "slug": "the-easter-market-cash-box", "level": 2, "crime": "THEFT", "who": "thief", "added": ADDED,
 "caseno": "CASE NO. 1104", "title_html": "THE EASTER MARKET<br>CASH BOX", "title_plain": "The Easter Market Cash Box",
 "teaser": "On Easter Sunday the hot-cross-bun stall raises £640 for the children's hospice. Twenty minutes later the cash box has vanished from under the stall.",
 "intro": "It's Easter Sunday at the <b>Hollybrook Easter Market</b> in the church square. Joyce Kemp's hot-cross-bun stall is raising money for the children's hospice. "
          "At 11:05 Joyce counted <b>£640</b> into the cash box and put it under the stall. At 11:25 the box was gone! " + STD,
 "clues": [
  {"name": "Joyce Kemp", "role": "Bun stall owner", "label": "JOYCE'S MESSAGES",
   "quote": "I counted the box at five past eleven, then popped over to feed the lambs for a few minutes. Priya was minding the stall – I'd trust that girl with my life.",
   "evidence": ev_phone("Joyce's phone", "Messages to her husband, Easter Sunday", [
       ("Ron", "11:05", "Box counted – £640 for the hospice! It's under the table."),
       ("Ron", "11:08", "Going to feed the lambs for a bit. Priya's in charge 🐑"),
       ("Ron", "11:25", "RON. THE BOX IS GONE."),
     ])},
  {"name": "Priya Nair", "role": "Stall helper, aged 16", "label": "PRIYA'S MESSAGES",
   "quote": "I didn't leave the stall – well, only once, for two minutes, because Mr Grant asked me to.",
   "evidence": ev_table("Priya's phone – messages with Mr Grant", ["Time", "From", "Message"], [
       ("11:14", "Mr Grant", "Priya, the coffee van has run out of change. Can you take them £20 in coins from your float? I'll keep an eye on your stall."),
       ("11:15", "Priya", "OK, going now!"),
       ("11:18", "Priya", "Back. Thanks Mr Grant – where did you go?"),
     ], mono_cols=(0,))},
  {"name": "Oliver Grant", "role": "Market organiser", "label": "STAGE PROGRAMME",
   "quote": "I was on the stage from ten past eleven until half past, announcing the egg hunt. Hundreds of people saw me.",
   "evidence": ev_table("Stage programme – Easter Sunday", ["Time", "On stage", "Who"], [
       ("11:00", "Morris dancers (10 min)", "Hollybrook Morris"),
       ("11:10", "Egg hunt rules", "Oliver Grant"),
       ("11:15", "Easter medley (10 min)", "Hollybrook Brass Band"),
       ("11:25", "Egg hunt starts", "Oliver Grant"),
       ("11:40", "Easter bonnet parade", "Joyce Kemp"),
     ], mono_cols=(0,))},
  {"name": "Fred Bowen", "role": "Bandmaster", "label": "BAND NOTE",
   "quote": "We played our Easter medley right through. Mr Grant handed over to us and hopped off the stage, twisting that big gold signet ring of his, like he always does.",
   "evidence": ev_note("HOLLYBROOK BRASS BAND", [
       "Easter Sunday, church square.",
       "On stage 11:14. First note 11:15.",
       "Last note 11:25.",
       "All 12 players present."],
     "– Fred Bowen, bandmaster")},
  {"name": "Ellie Shaw", "role": "Photographer", "label": "ELLIE'S PHOTOS",
   "quote": "I never went near the bun stall – I can't stand hot cross buns. I spent the whole morning photographing the lambs.",
   "evidence": ev_photos("Ellie's camera – Easter market", [
       ("IMG_501", "11:14", "The bun stall, with Priya serving behind it."),
       ("IMG_503", "11:17", "Nobody behind the bun stall. A hand with a big gold signet ring reaches under the tablecloth; the rest is hidden by bunting."),
       ("IMG_504", "11:18", "Far side of the square: Joyce feeding a lamb."),
     ])},
  {"name": "Ken Dale", "role": "Coffee van owner", "label": "COFFEE VAN TILL",
   "quote": "I never leave my van on market day. And I didn't ask anybody for change – a girl just turned up with £20 in coins. Very kind of her.",
   "evidence": ev_receipt([
       ("h", "KEN'S COFFEE VAN"),
       ("s", "Easter Sunday · church square"),
       ("hr", ""),
       ("", "11:12  Flat white ....... £3.20"),
       ("", "11:16  COINS IN: £20.00 (Priya)"),
       ("", "11:17  Hot chocolate .... £3.00"),
       ("", "       Card: E. SHAW"),
       ("", "11:21  2 teas ........... £4.00"),
       ("hr", ""),
       ("b", "HAPPY EASTER!"),
     ])},
 ],
 "solution": {"killer": "Oliver Grant",
   "motive": "Oliver's market had lost money, and he had promised the council it would break even. He needed £640 to pay the bill for the stage before anyone found out.",
   "proof": ["Oliver says he was on the stage from 11:10 to 11:30, but the brass band played from 11:15 to 11:25 (clues 3 and 4), and Fred saw him hop off the stage.",
             "At 11:14 Oliver sent Priya away to take change to the coffee van and offered to watch the stall (clue 2) – but Ken never asked for change (clue 6). Oliver made it up to get the stall empty.",
             "At 11:17, with the stall empty, a hand wearing a big gold signet ring reached under the tablecloth (clue 5). Oliver always wears a big gold signet ring (clue 4)."],
   "cleared": ["<b>Joyce</b> was feeding a lamb at the far side of the square at 11:18 (clue 5).",
               "<b>Priya</b> was at the coffee van handing over the coins at 11:16 (clue 6).",
               "<b>Fred</b> was on the stage leading the band from 11:14 to 11:25 (clue 4).",
               "<b>Ellie</b> lied – she did go near the bun stall – but at 11:17 she was the one taking the photo of the hand, and she paid for a hot chocolate at the van at 11:17 (clues 5 and 6).",
               "<b>Ken</b> was serving in his van at 11:16 and 11:17 (clue 6)."]},
}

# ---------------------------------------------------------------- DEATH AT THE CHOCOLATE WORKS (L3)
works = {
 "slug": "death-at-the-chocolate-works", "level": 3, "crime": "MURDER", "who": "killer", "added": ADDED,
 "caseno": "CASE NO. 1910", "title_html": "DEATH AT THE<br>CHOCOLATE WORKS", "title_plain": "Death at the Chocolate Works",
 "teaser": "Good Friday night is the busiest night of the year at the Bellamy chocolate works. At 22:40 the owner is found dead under the stairs to his office.",
 "intro": "It's Good Friday night at <b>Bellamy &amp; Daughter</b>, the old chocolate works on Mill Street – 3,000 Easter eggs must be ready by morning. "
          "At 22:40 the owner, <b>Victor Bellamy</b>, was found dead at the foot of the stairs to his office, struck with a heavy copper egg mould. The doctor says he died between 22:10 and 22:30. "
          "His office is on the mezzanine, and the only way up is through the moulding hall. The moulding hall door opens only with a key card, and every card is logged. " + STD,
 "clues": [
  {"name": "Clara Bellamy", "role": "Victor's daughter, chocolatier", "label": "CLARA'S PHONE",
   "quote": "Father wanted to sell the company to Mr Lyle's firm and I was going to stop him. But I was in the packing room on the phone to our buyer in Tokyo from two minutes past ten.",
   "evidence": ev_table("Clara's phone – Good Friday evening", ["Time", "What", "Details"], [
       ("22:02", "Call", "Tokyo buyer – 32 minutes"),
       ("22:18", "Text from Dad", "Rafe just poked his head in – I sent him back down. My 22:15 meeting is here now. This won't be pleasant."),
       ("22:34", "Call ended", "–"),
     ], mono_cols=(0,))},
  {"name": "Martin Reyes", "role": "Head of tempering", "label": "TEMPERING LOG",
   "quote": "I never left the tempering machine all night. If you stop stirring for more than ten minutes the chocolate blooms, and three hundred eggs go in the bin. I didn't see or hear a thing.",
   "evidence": ev_table("Tempering machine 2 – batch 7 log", ["Time", "Stirred", "Temp."], [
       ("22:00", "✔", "31.5 °C"),
       ("22:10", "✔", "31.6 °C"),
       ("22:32", "✔", "33.8 °C – BLOOM WARNING"),
       ("22:40", "✔", "31.7 °C"),
     ], mono_cols=(0, 2))},
  {"name": "Maud Fenn", "role": "Quality controller", "label": "COLD STORE LOG",
   "quote": "Victor and I argued this afternoon – I wanted the whole of batch 5 thrown away. At about ten past ten I went to check the eggs in the cold store, and at twenty to eleven I found him.",
   "evidence": ev_table("Cold store door – card log", ["Time", "Card", "Door"], [
       ("22:09", "M. FENN", "IN (from loading bay)"),
       ("22:31", "M. FENN", "OUT (to loading bay)"),
     ], mono_cols=(0,), note="The cold store opens only onto the loading bay, not the moulding hall.")},
  {"name": "Gus Doyle", "role": "Night porter", "label": "GUARD TOUR CLOCK",
   "quote": "Yes, I was angry – he owed me three months' back pay. But I was doing my round of the yard all evening. I never set foot in the factory.",
   "evidence": ev_table("Guard tour clock – checkpoints scanned", ["Time", "Checkpoint"], [
       ("22:05", "Main gate"),
       ("22:14", "Loading bay (outside)"),
       ("22:22", "Staff car park"),
       ("22:29", "Boiler house"),
       ("22:37", "Main gate"),
     ], mono_cols=(0,))},
  {"name": "Nisha Ali", "role": "Apprentice, aged 17", "label": "VICTOR'S DIARY",
   "quote": "I took Mr Bellamy his tea at ten to ten and saw his diary open on the desk. Then I was foiling eggs in the packing room with Clara until the alarm went off.",
   "evidence": ev_note("VICTOR'S DESK DIARY – GOOD FRIDAY", [
       "21:30  Rafe Lyle – the sale??",
       "22:00  Clara → Tokyo call (packing room)",
       "22:15  M. – THE INVOICES. Last chance.",
       "23:00  Gus – back pay"],
     "V.B.")},
  {"name": "Rafe Lyle", "role": "Buyer for a rival company", "label": "HALL DOOR LOG",
   "quote": "I waited in reception the whole evening for Victor to sign. I never went into the factory itself.",
   "evidence": ev_table("Moulding hall door – card log", ["Time", "Card", "Door"], [
       ("21:55", "M. REYES", "IN"),
       ("22:08", "M. FENN", "OUT"),
       ("22:16", "VISITOR 3", "IN"),
       ("22:19", "VISITOR 3", "OUT"),
       ("22:38", "M. FENN", "IN"),
     ], mono_cols=(0,), note="Visitor card 3 was given to Mr R. Lyle at reception.")},
 ],
 "solution": {"killer": "Martin Reyes",
   "motive": "Martin had been stealing cocoa and covering it with false invoices. Victor had found out and gave him one last chance to explain at 22:15 – then he would call the police.",
   "proof": ["Victor was still alive at 22:18, when he texted that his 22:15 meeting had just arrived (clue 1). His diary says the 22:15 meeting was with “M.” about the invoices (clue 5).",
             "Two suspects start with M: Martin and Maud. But Maud was in the cold store from 22:09 to 22:31, and the cold store opens only onto the loading bay (clue 3).",
             "The office can only be reached through the moulding hall. Martin was inside the hall the whole time – he came in at 21:55 and never went out (clue 6).",
             "Martin says he never stopped stirring, but the machine was not stirred between 22:10 and 22:32 and the chocolate bloomed (clue 2). He was upstairs in Victor's office."],
   "cleared": ["<b>Clara</b> wanted to stop the sale, but she was on the Tokyo call from 22:02 to 22:34 and never used her card on the moulding hall door (clues 1 and 6).",
               "<b>Maud</b> was in the cold store from 22:09 to 22:31 (clue 3).",
               "<b>Gus</b> was owed money, but he was scanning checkpoints outside all evening (clue 4).",
               "<b>Nisha</b> was in the packing room with Clara and never entered the moulding hall (clue 6).",
               "<b>Rafe</b> lied about staying in reception – he went into the hall from 22:16 to 22:19 – but Victor sent him back down and was still alive after Rafe left. Rafe never came back in (clues 1 and 6)."]},
}

MYSTERIES = [cake, market, works]
