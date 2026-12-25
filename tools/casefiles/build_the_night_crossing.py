#!/usr/bin/env python3
"""Builds app/casefiles/the-night-crossing.json (premium Case File, premium of 'Overboard at Midnight').
Truth (spoilers): Tobias Wahl pushed Johan Ekberg over the stern rail at 01:22. He left his phone on table 14 in the
bar (Wi-Fi alibi), wore his rain jacket, came back in through D9-AFT with Karin's card 9114-B (he had kept it since
fetching the pills at 23:34), then paid for a whisky with the same card at 01:31. CAM-9-AFT runs 6 min 40 s slow;
the MOB radar alarm at 01:22:10 was dismissed as a bird. Motive: proxy for Johan's 38 % at the 10:00 EGM + NOK 1.5 m
from Halvorsen Maritime to his partner's company."""
import json, pathlib
ROOT = pathlib.Path(__file__).resolve().parents[2]

P = {  # people
 'johan-ekberg': 'Johan Ekberg', 'karin-ekberg': 'Karin Ekberg', 'mikkel-ekberg': 'Mikkel Ekberg',
 'sofia-lind': 'Sofia Lind', 'tobias-wahl': 'Tobias Wahl', 'elin-moe': 'Elin Moe', 'lars-henning': 'Lars Henning'}

D = {
 "slug": "the-night-crossing",
 "case_no": "OPD-2026-1113-P",
 "title": "The Night Crossing",
 "tagline": "A shipping heir goes over the side at night. Every alibi on board was built for the wrong minute.",
 "teaser": "Friday 13 November 2026, the night ferry MS Polaris from Kiel to Oslo. Shipping heir Johan Ekberg tells his family at dinner that he will vote down the sale of his company at ten the next morning. At breakfast his cabin is empty and one of his shoes lies by the stern rail. The ship's report says he went over at ten to one. The ship's own systems disagree.",
 "level": "Difficulty: CRITICAL",
 "players": "1–6",
 "hours": "2–3",
 "access_code": "NC-POLARIS-1113",
 "img": "/assets/img/casefiles/the-night-crossing/",
 "premium_of": "overboard-at-midnight",
 "unit": "OSLO POLICE DISTRICT",
 "sig": "M. Aas",
 "interviewer": "Politioverbetjent M. Aas",
 "location": "Oslo Police District / MS Polaris",
 "env_a_desc": "the briefing, the suspect profiles, the first statements, the ship's notice, the deck plan, the cabin list and the captain's first report",
 "how_desc": "how they got to Johan, and how they got back inside",
 "lock_desc": "each one opens when your team submits a case note – the right conclusion plus the evidence that proves it",
 "labels": {"security": "Getting into the ship's systems", "phone": "Opening the seized phones", "how": "How was it done?", "who": "Who killed Johan Ekberg?", "method": "How did the killer get to Johan – and back inside?"},
 "briefing": {
  "title": "Briefing – Politioverbetjent Aas",
  "from": "Politioverbetjent Marte Aas, Oslo Police District",
  "to": "Consulting investigator",
  "date": "Monday 30 November 2026",
  "body": [
   "Thank you for taking this on.",
   "On the night of Friday 13 to Saturday 14 November, Johan Ekberg (66), chairman and 38 % owner of Ekberg Shipping AS, disappeared from the night ferry MS Polaris between Kiel and Oslo. His suite, 9114, was empty at breakfast. At 06:40 a crew member found his left shoe by the rail of the stern smoking area on deck 9. He has not been found. The sea was 9 °C.",
   "The captain's first report says Johan left the Polaris Bar at 00:47 and probably fell or jumped at about 00:50. Six people around him had good reasons to want him gone, and every one of them has an alibi for ten to one. That is exactly what bothers me.",
   "At dinner Johan announced that he would attend the extraordinary general meeting in Oslo at 10:00 himself and vote against the sale of Ekberg Shipping to Halvorsen Maritime. He added: 'And I know that somebody at this table has been talking to Halvorsen.' Fourteen hours later the sale was approved.",
   "Envelope A holds what we had on the Saturday: the people, their first statements, the ship's notice to passengers, the deck plan and the captain's report. The ship's systems and the seized phones are on the evidence drive behind two locks. I release them when your case notes hold up.",
   "Trust the machines over the people. But check the machines too – one of them on that deck has been lying to us since 9 November.",
   "M. Aas"]},
 "victim": {"id": "johan-ekberg", "name": "Johan Ekberg", "age": 66, "dob": "2 April 1960", "occupation": "Chairman and 38 % owner, Ekberg Shipping AS (Bergen)", "height": "1.80 m", "hands": "Right-handed", "card": "Cabin card 9114-A (suite 9114)",
  "notes": ["Missing from MS Polaris on the night of 13–14 November 2026. Left shoe found by the stern rail, deck 9, at 06:40.", "Smoked one cigar every night 'at the back of the ship' – the stern smoking area on deck 9 – whatever the weather.", "Takes heart medication (pills kept by his bed).", "Told the dinner table at about 20:05 that he would vote NO to the sale to Halvorsen Maritime at 10:00 on Saturday – 'and I know somebody here has been talking to Halvorsen'."]},
 "suspects": [
  {"id": "karin-ekberg", "name": "Karin Ekberg", "age": 63, "dob": "21 August 1963", "occupation": "Johan's wife; board member, Ekberg Shipping AS", "height": "1.65 m", "weight": "58 kg", "eyes": "Blue", "hair": "Silver, pinned up", "hands": "Right-handed", "card": "Cabin card 9114-B (shares suite 9114)",
   "features": ["White knitted cardigan over a grey dress", "Reading glasses on a chain", "Phone: +47 913 40 228"],
   "public": ["Married to Johan for 38 years.", "Runs the Ekberg family foundation.", "Has publicly supported the sale: 'Johan should have retired ten years ago.'"],
   "private": ["Inherits Johan's shares.", "Has been paying her son's gambling debts behind Johan's back.", "Was heard arguing with Johan in the suite at about 00:30."],
   "relation": "Wife. Would control 38 % of the company if Johan were declared dead."},
  {"id": "mikkel-ekberg", "name": "Mikkel Ekberg", "age": 34, "dob": "9 January 1992", "occupation": "Johan's son; 'between projects'", "height": "1.78 m", "weight": "80 kg", "eyes": "Brown", "hair": "Dark, short beard", "hands": "Left-handed", "card": "Cabin card 9118-A (cabin 9118)",
   "features": ["Navy 'Polaris' rain jacket from the ship's shop over a hoodie", "Silver ring on his right thumb", "Phone: +47 404 17 880"],
   "public": ["Left the family firm in 2023 after 'creative differences'.", "Plays high-stakes online poker."],
   "private": ["Owes a fellow player, 'Rune', €2,300 – due 'by Oslo'.", "Johan cut his allowance in October.", "Spent the evening in the ship's casino."],
   "relation": "Son. Johan told him at dinner: 'Not one more krone. Not from me, not from your mother.'"},
  {"id": "sofia-lind", "name": "Sofia Lind", "age": 47, "dob": "30 May 1979", "occupation": "CFO, Ekberg Shipping AS", "height": "1.68 m", "weight": "62 kg", "eyes": "Hazel", "hair": "Blonde, shoulder-length", "hands": "Right-handed", "card": "Cabin card 8022-A (cabin 8022)",
   "features": ["Black trouser suit, red scarf", "Smartwatch on her left wrist", "Phone: +47 952 66 014"],
   "public": ["Architect of the Halvorsen deal.", "Gets a bonus of NOK 4 million if the sale goes through."],
   "private": ["Has been unhappy about how the company sends old ships to be scrapped.", "Johan called her 'the accountant who wants to be captain'."],
   "relation": "CFO. Stood to lose her bonus – and possibly her job – if Johan voted no."},
  {"id": "tobias-wahl", "name": "Tobias Wahl", "age": 31, "dob": "17 February 1995", "occupation": "Personal assistant to Johan Ekberg (since 2022)", "height": "1.91 m", "weight": "84 kg", "eyes": "Grey", "hair": "Fair, swept back", "hands": "Right-handed", "card": "Cabin card 9116-A (cabin 9116, next to the suite)",
   "features": ["Navy blazer, white open-neck shirt", "Smartwatch on his left wrist", "Phone: +47 977 21 350"],
   "public": ["Known for never being more than a phone call away from Johan.", "Organised the trip, the cabins and the meeting in Oslo."],
   "private": ["Lives with his partner Ida Berg in Oslo.", "Johan had promised him 'a real job' after the meeting."],
   "relation": "Assistant. Handled Johan's diary, papers and – since 2 November – a signed proxy for the meeting in case Johan could not attend."},
  {"id": "elin-moe", "name": "Elin Moe", "age": 38, "dob": "4 December 1987", "occupation": "Investigative journalist, Dagsavisen Vest", "height": "1.72 m", "weight": "64 kg", "eyes": "Green", "hair": "Red, short", "hands": "Left-handed", "card": "Cabin card 8031-A (cabin 8031)",
   "features": ["Navy 'Polaris' rain jacket from the ship's shop", "Canvas notebook bag", "Phone: +47 481 09 773"],
   "public": ["Has written three critical articles about Ekberg Shipping's 'beach scrapping' of old ships in South Asia.", "Was sued by Johan for defamation in 2025 (case dropped)."],
   "private": ["Booked the crossing the day after the dinner seating plan was set.", "Confronted Johan in the restaurant at 21:15 – 'You'll read about yourself on Monday.'"],
   "relation": "Journalist. Johan's lawyers called her 'a stalker with a press card'."},
  {"id": "lars-henning", "name": "Lars Henning", "age": 49, "dob": "12 July 1977", "occupation": "Deal director, Halvorsen Maritime ASA", "height": "1.85 m", "weight": "90 kg", "eyes": "Blue", "hair": "Grey, cropped", "hands": "Right-handed", "card": "Cabin card 9120-A (cabin 9120)",
   "features": ["Dark grey suit, no tie", "Heavy steel wristwatch", "Phone: +47 920 55 601"],
   "public": ["Leads Halvorsen's bid for Ekberg Shipping.", "Says he was on the ferry 'by coincidence – I always take the boat'."],
   "private": ["Was seen by the whole restaurant when Johan told him to 'get off my ship' at the buffet at 20:15.", "Halvorsen loses its bank financing if the deal is not approved by 30 November."],
   "relation": "The buyer's man. Two cabins down the corridor from Johan."}],
 "statements_first": [
  {"id": "st-karin-1", "who": "karin-ekberg", "time": "14 Nov, 10:50", "text": "Johan and I went back to the suite together just after midnight and had words there – about Mikkel, as always. He walked out at about twenty to one to have his cigar. I stayed in the suite and went to bed.\nAt some point in the evening I lost my key card. I had to get a new one from reception in the night, I think. I don't remember the time.\nMy husband did not jump. Johan was far too stubborn to die before a vote."},
  {"id": "st-mikkel-1", "who": "mikkel-ekberg", "time": "14 Nov, 11:20", "text": "I was in the casino until it closed at one. Then I went straight to my cabin and slept. I didn't see my father after dinner.\nYes, we argued at dinner. We always argue. That's not a reason to throw your father off a boat."},
  {"id": "st-sofia-1", "who": "sofia-lind", "time": "14 Nov, 11:45", "text": "I went to my cabin at about half past eleven and prepared for the meeting. I didn't leave it until the morning.\nI wanted the sale. Everybody knows that. But I wanted it voted through in a meeting room, not like this."},
  {"id": "st-tobias-1", "who": "tobias-wahl", "time": "14 Nov, 12:10", "text": "I fetched Johan's pills from the suite at about half past eleven – Karin gave me her card for it – and brought them to him in the Polaris Bar. I gave Karin her card back in the lounge straight after.\nFrom midnight until nearly two I sat at my table in the bar. I never left. Ask the barman. My phone was on the bar Wi-Fi the whole night, if you need proof.\nJohan left the bar at about a quarter to one and said he was going for his cigar. That's the last time I saw him."},
  {"id": "st-elin-1", "who": "elin-moe", "time": "14 Nov, 12:40", "text": "I was in my cabin, writing, from about eleven. Alone. I know how that sounds.\nI didn't come on board to hurt Johan Ekberg. I came to ask him questions he never answered. Dead men answer even fewer."},
  {"id": "st-lars-1", "who": "lars-henning", "time": "14 Nov, 13:05", "text": "I went to my cabin just before midnight and stayed there until seven. I had a long day in Oslo ahead of me.\nMr Ekberg was rude to me at the buffet. That is not news in our industry. Halvorsen does not need anyone to die to buy a company."}],
 "docs": {
  "A": [
   {"id": "notice", "type": "memo", "title": "MS Polaris – notice to passengers (in every cabin)", "from": "Nordic Sea Line · Hotel department", "date": "valid from 1 October 2026", "body": [
     "YOUR CABIN CARD is your key and your wallet. Each cabin has one card per guest (A, B …). Pay in the bar, shop and casino by holding your card to the terminal – the purchase is charged to the cabin and the card.",
     "CABIN DOORS log every card used and every time the door is opened from the inside.",
     "OPEN DECKS AT NIGHT (00:00–06:00): the doors to the open decks open outward freely. To come back in, hold your cabin card to the reader by the door (D9-AFT at the stern, D9-FWD at the bow). The reader logs the card.",
     "SMOKING is only allowed in the stern smoking area, deck 9 aft.",
     "LOST CARD? Reception (deck 7, midship) is open 24 hours. A lost card is blocked when a new one is issued.",
     "FREE WI-FI 'Polaris-Free' on all decks. For your safety, CCTV covers corridors, stairs, the ATM and the open decks."]},
   {"id": "deckplan", "type": "plan", "title": "Deck plan – MS Polaris, decks 7–9", "img": "deckplan.png", "caption": "Simplified plan from the ship's safety drawings. Wi-Fi access points shown as AP-…, cameras as CAM-…", "notes": [
     "The Polaris Bar (deck 8 aft) is one flight of stairs below the stern smoking area (deck 9 aft) – about a minute on foot.",
     "Reception, the shop and the ATM are on deck 7 midship – two decks down and about 110 m forward of the stern smoking area.",
     "The Sky Lounge (deck 9 forward) is at the opposite end of the ship from the stern."]},
   {"id": "cabins", "type": "table", "title": "Purser's list – the Ekberg party and others of interest", "note": "Cards issued at check-in in Kiel, 13 November.", "cols": ["Cabin", "Guest", "Card", "Deck / position"], "rows": [
     ["9114 (suite)", "Johan Ekberg", "9114-A", "9 aft, starboard"], ["9114 (suite)", "Karin Ekberg", "9114-B", "9 aft, starboard"], ["9116", "Tobias Wahl", "9116-A", "9 aft, next to the suite"],
     ["9118", "Mikkel Ekberg", "9118-A", "9 aft"], ["9120", "Lars Henning", "9120-A", "9 aft"], ["8022", "Sofia Lind", "8022-A", "8 forward"], ["8031", "Elin Moe", "8031-A", "8 forward"], ["9112", "Ingrid Bergström", "9112-A", "9 aft, next to the suite"]]},
   {"id": "captain", "type": "report", "title": "Master's preliminary report – person missing", "org": "NORDIC SEA LINE · MS POLARIS", "head": "Preliminary report to the police – passenger missing, voyage 1113 Kiel–Oslo", "date": "14 November 2026, 08:55 · Captain T. Nyhus", "found": "Handed to the police at the quay in Oslo, 09:50.", "pages": [
     {"no": 1, "h": "Summary", "body": ["At 07:35 the purser reported that the guest in suite 9114, Mr Johan Ekberg, could not be found. A full search of the ship was made 07:40–08:30 without result.", "At 06:40 deck hand P. Olsen found a brown leather loafer (left) by the rail of the stern smoking area, deck 9 aft. Mrs Ekberg identified it as her husband's.", "The bartender in the Polaris Bar saw Mr Ekberg leave at 00:47, saying he would smoke a cigar. In my opinion Mr Ekberg most probably went over the side at about 00:50."]},
     {"no": 2, "h": "Ship's systems", "body": ["The man-overboard (MOB) radar on the stern recorded no relevant alarms during the night, according to the officer of the watch.", "Weather: rain from 00:40 to 03:10, wind SW 12 m/s, sea 9 °C.", "Coast guard and rescue services were alerted at 07:52. The ship continued to Oslo on their advice."]}]},
   {"id": "clothes", "type": "list", "title": "Officer's note – what everyone wore that night", "by": "Constable R. Lie, 14 November, from statements and the dinner photos", "lines": [
     "Johan Ekberg – camel overcoat over a dark suit, brown leather loafers.",
     "Karin Ekberg – white knitted cardigan, grey dress.",
     "Mikkel Ekberg – navy 'Polaris' rain jacket over a grey hoodie.",
     "Sofia Lind – black trouser suit, red scarf.",
     "Tobias Wahl – navy blazer, white shirt.",
     "Elin Moe – navy 'Polaris' rain jacket, jeans.",
     "Lars Henning – dark grey suit.",
     "The ship's shop sells the 'Polaris' rain jacket in one colour only: navy with a reflective band on the left sleeve."]},
   {"id": "dinner", "type": "photo", "title": "Dinner – Explorer restaurant, 20:02", "img": "dinner.jpg", "caption": "From Sofia Lind's phone, 20:02 – three minutes before Johan announced that he would vote no."},
   {"id": "news", "type": "newspaper", "title": "Finansavisen Vest – 12 November 2026", "paper": "FINANSAVISEN VEST", "date": "Thursday 12 November 2026", "kicker": "SHIPPING", "headline": "Ekberg sale goes to the vote on Saturday", "sub": "Halvorsen Maritime needs 60 % – the founder's family holds the key", "body": [
     "Shareholders in Ekberg Shipping AS meet in Oslo on Saturday at 10:00 to vote on Halvorsen Maritime's offer of NOK 2.1 billion. Under the company's articles the sale needs 60 % of the votes.", "Chairman Johan Ekberg holds 38 %. The rest is split between his wife Karin (8 %), CFO Sofia Lind (2 %) and a group of investors who have said yes. 'Without Johan the deal is dead – or done,' a source close to the board says.", "Johan Ekberg has not said how he will vote. He is expected to travel to the meeting by the night boat from Kiel, as he always does."]},
   {"id": "st-bartender-1", "type": "statement", "who": "Jonas Berge (bartender, Polaris Bar)", "time": "14 Nov, 08:20", "text": "Mr Ekberg came in at about twenty to one, had a cognac and left at 00:47 – I looked at the till clock because he said 'time for my cigar' and paid. Raining hard by then.\nHis assistant, the tall one in the blazer, was in the bar most of the night at table 14. Busy night – a stag party from Kiel."},
   {"id": "st-neighbour", "type": "statement", "who": "Ingrid Bergström (cabin 9112)", "time": "14 Nov, 09:05", "text": "Around half past twelve there was shouting next door in the big suite. A woman said: 'Then I hope you just disappear, Johan.' A man laughed. A door slammed a little later.\nAfter that it was quiet. I fell asleep at about one."}],
  "B": [
   {"id": "bridge-log", "type": "ticket", "title": "Bridge – MOB radar and alarm log, night 13–14 Nov", "lines": [
     ["23:58:40", "MOB S-3 (port, deck 5)", "Detection – classified FALSE by OOW (spray). No action."],
     ["01:22:10", "MOB S-6 (stern)", "Detection: object falling, est. 1.2 s from deck level 9. Classified FALSE by OOW at 01:22:40 ('large bird – gulls on the stern all evening'). No action."],
     ["03:47:05", "MOB S-2 (starboard, deck 5)", "Detection – classified FALSE by OOW (spray). No action."],
     ["07:52:00", "Bridge", "Coast guard informed: passenger missing."]]},
   {"id": "it-ticket", "type": "ticket", "title": "IT service desk – ticket #4471 (CCTV)", "lines": [
     ["09/11 14:20", "System", "Firmware update 4.2 installed on cameras CAM-9-AFT, CAM-9-FWD."],
     ["09/11 14:31", "System", "CAM-9-AFT: time server not reachable – running on internal clock."],
     ["10/11 08:05", "E. Kvist (IT)", "Will fix on next call at Kiel."],
     ["14/11 07:55", "E. Kvist (IT)", "Checked for police: CAM-9-AFT runs 6 min 40 s BEHIND ship time (bridge clock). All other cameras correct to the second."]]},
   {"id": "forensics", "type": "list", "title": "Forensic summary – stern smoking area, deck 9", "by": "Kripos crime-scene unit, examined in Oslo 14 November, 11:00–15:30", "lines": [
     "Left loafer (Johan Ekberg's) lying by the rail, soaked through – consistent with lying out in the rain.",
     "Cigar stub in the shelter ashtray, smoked about half-way; Johan's DNA.",
     "Fresh scratch marks on the top rail 2.1 m from the shelter, consistent with a struggle.",
     "A single navy polyamide fibre with a silver reflective coating caught on a rail bolt – the same fabric as the 'Polaris' rain jacket sold in the ship's shop. The shop sold three such jackets on 13 November (see shop till).",
     "No usable fingerprints on the wet rail.",
     "The doors to the deck: D9-AFT opens outward freely at night; there is no other way back in from the stern deck."]},
   {"id": "reception", "type": "table", "title": "Reception log (deck 7) – night 13–14 Nov", "note": "Kept by the night receptionist, A. Holm.", "cols": ["Time", "Cabin", "Note"], "rows": [
     ["23:51", "8410", "Stag party – complaint about noise from 8412."],
     ["01:44", "9114", "Mrs K. Ekberg: lost her key card. New card 9114-C issued; 9114-B blocked."],
     ["02:10", "8205", "Guest asks for seasickness tablets."],
     ["07:20", "—", "Lost and found: key card 9114-B handed in by cleaner M. Sandvik – found under a seat cushion in the Polaris Bar."],
     ["07:35", "9114", "Mrs Ekberg reports her husband missing."]]},
   {"id": "atm-log", "type": "table", "title": "ATM log – deck 7 midship (Sparebank Nord)", "note": "Bank records obtained 16 November. Times from the ATM, checked against the bank's server.", "cols": ["Time", "Card", "Transaction"], "rows": [
     ["00:31:16", "…8820", "Balance enquiry"], ["01:21:05", "…4471 (K. Ekberg)", "Withdrawal €1,000 – approved"], ["01:23:42", "…4471 (K. Ekberg)", "Withdrawal €1,000 – refused (daily limit)"], ["02:05:50", "…1093", "Withdrawal €100"]]},
   {"id": "st-steward", "type": "statement", "who": "Rasmus Dahl (cabin steward)", "time": "15 Nov, 10:00", "text": "I was restocking the shop trolley on deck 7 midship. At about 01:24 – I'd just checked my watch for my break – an older lady in a white cardigan came from the cash machine and asked me where reception was. She said she'd lost her key card and couldn't get back into her cabin. I pointed her forward. She stayed and talked about her son for ages, ten minutes at least."},
   {"id": "st-karin-2", "type": "statement", "who": "karin-ekberg", "time": "16 Nov, 14:00", "text": "Detective: The ATM shows your card at 01:21 and 01:23. You told us you went to bed.\nKarin Ekberg: ...I left the suite at about ten to one. I needed cash for Mikkel – he owes a man €2,300 and Johan would not pay. I didn't want Johan to know.\nDetective: And your key card?\nKarin Ekberg: I gave it to Tobias at half past eleven so he could fetch Johan's pills. He never gave it back. I only noticed when I wanted to go back in. I said 'lost' at reception because I didn't want to make trouble for him."},
   {"id": "st-mikkel-2", "type": "statement", "who": "mikkel-ekberg", "time": "16 Nov, 15:10", "text": "Detective: Your card opened the stern door D9-AFT at 01:12:40. You were on the deck.\nMikkel Ekberg: Fine. After the casino I went up for a smoke. Dad came out with his cigar at about ten past one. He said Mum wasn't going to pay my debts any more and he'd see to it. I told him to go to hell and went in. He was standing under the shelter, alive and very pleased with himself.\nDetective: Why lie?\nMikkel Ekberg: Because I'm the son with the debts who was last seen shouting at him. Would you have told the truth?"},
   {"id": "st-sofia-2", "type": "statement", "who": "sofia-lind", "time": "17 Nov, 09:30", "text": "Detective: Your cabin door opened from inside at 00:51 and your card opened it again at 01:44. Your phone was in the Sky Lounge.\nSofia Lind: I was with Elin Moe in the Sky Lounge from about five to one until twenty to two. I gave her the files on how Ekberg sends old ships to the beaches in Chittagong. If that comes out, it comes out. I didn't want my name on it – that's why I lied.\nDetective: Did either of you leave?\nSofia Lind: No. We sat in the corner by the bow windows. The waiter brought us tea twice."},
   {"id": "st-lars-2", "type": "statement", "who": "lars-henning", "time": "17 Nov, 11:00", "text": "Detective: Your message at 20:20 says: 'Our friend says he has it handled.' Who is 'our friend'?\nLars Henning: A figure of speech. Someone close to the family who believed Johan could be persuaded.\nDetective: A name.\nLars Henning: I will discuss that with my lawyer present. I did not leave my cabin. Your own door log will tell you that."}],
  "C": [
   {"id": "watch", "type": "table", "title": "Health data – 'Tobias's Watch' (synced to Tobias Wahl's iPhone)", "note": "Court order of 18 November. The watch counts steps, floors and heart rate on its own and syncs to the phone when they are close again. Times are the watch's own clock (correct to the second).", "cols": ["Period", "Steps", "Floors climbed", "Heart rate (avg / max)"], "rows": [
     ["00:50–01:00", "14", "0", "76 / 81"], ["01:00–01:10", "22", "0", "79 / 84"], ["01:10–01:13", "9", "0", "80 / 83"], ["01:13–01:16", "188", "1", "98 / 112"], ["01:16–01:20", "64", "0", "115 / 124"], ["01:20–01:23", "41", "0", "139 / 151"], ["01:23–01:26", "172", "0", "137 / 146"], ["01:26–01:29", "148", "0", "121 / 130"], ["01:29–01:35", "20", "0", "104 / 112"], ["01:35–01:50", "35", "0", "88 / 95"]]},
   {"id": "st-bartender-2", "type": "statement", "who": "Jonas Berge (bartender, Polaris Bar)", "time": "19 Nov, 13:00", "text": "Detective: Look at the till. 01:31:40, a double malt whisky on card 9114-B.\nJonas Berge: That's the tall one, the assistant. I remember because he held the card to the terminal and then looked at it funny, like it was the wrong one. His hair was wet. I said 'Been out for air?' and he said he'd been in the toilet.\nDetective: Was he at table 14 all the time before that?\nJonas Berge: I said 'most of the night'. Around a quarter past one his table was empty for a while – his phone lying there on the table. I noticed because the stag lot wanted the table."},
   {"id": "proxy", "type": "memo", "title": "Proxy – extraordinary general meeting, Ekberg Shipping AS", "from": "Johan Ekberg (signed) · witnessed by advokat H. Strand", "date": "2 November 2026", "body": [
     "I, Johan Ekberg, owner of 38 % of the shares in Ekberg Shipping AS, authorise Tobias Wahl to attend and vote for my shares at the extraordinary general meeting on 14 November 2026 if I am not present myself.",
     "The proxy holder shall vote as I instruct. If no instruction has been given, the proxy holder may vote as he sees fit.",
     "This proxy can be withdrawn by me at any time in writing to the company's lawyer.",
     "Note by advokat Strand, 20 November: no withdrawal was received. No written instruction was received."]},
   {"id": "draft-mail", "type": "memo", "title": "Unsent email – found on Johan Ekberg's laptop (suite 9114)", "from": "Johan Ekberg → advokat Henrik Strand", "date": "Draft saved 13 November, 23:10 – not sent (the ship's Wi-Fi in the suite was down 23:05–23:20)", "body": [
     "Henrik – withdraw the proxy for Tobias first thing tomorrow, before the meeting. I will be there myself and I vote NO.", "I have seen the payment. Halvorsen paid NOK 1.5 million to a company owned by Tobias's girlfriend. He has been feeding them everything since the summer.", "I'll deal with him in Oslo. Not a word to Karin yet. – J."]},
   {"id": "egm", "type": "report", "title": "Minutes – extraordinary general meeting, Ekberg Shipping AS", "org": "EKBERG SHIPPING AS", "head": "Extraordinary general meeting, Hotel Continental, Oslo", "date": "Saturday 14 November 2026, 10:00", "found": "Obtained from the company register.", "pages": [
     {"no": 1, "h": "Item 1 – the offer from Halvorsen Maritime ASA", "body": ["Represented: 100 % of the shares. The chairman of the board, Johan Ekberg, was not present. His shares (38 %) were represented by proxy holder Tobias Wahl under a proxy of 2 November.", "The board member Karin Ekberg asked for the meeting to be postponed because her husband was missing. The proxy holder objected: 'Johan's instructions were clear.' The request was voted down.", "Result: FOR 91 % (incl. 38 % by proxy), AGAINST 8 % (K. Ekberg), abstained 1 %. The offer was approved."]}]},
   {"id": "brreg", "type": "table", "title": "Brønnøysund Register Centre – company extract", "note": "Public register, printed 19 November.", "cols": ["Field", "Entry"], "rows": [
     ["Name", "Nordkapp Rådgivning AS"], ["Org. no.", "931 554 207"], ["Registered", "6 June 2026"], ["Business address", "Thorvald Meyers gate 61, 0552 Oslo"], ["General manager and sole shareholder", "Ida Berg"], ["Activity", "Advisory services"], ["Employees", "0"]]},
   {"id": "transfer", "type": "table", "title": "Bank statement – Nordkapp Rådgivning AS (extract)", "note": "Obtained by court order, 20 November.", "cols": ["Date", "Text", "In (NOK)", "Out (NOK)"], "rows": [
     ["07.06.2026", "Share capital", "30,000", ""], ["15.07.2026", "Halvorsen Maritime ASA – advisory fee", "750,000", ""], ["16.07.2026", "Transfer to T. Wahl", "", "200,000"], ["02.10.2026", "Halvorsen Maritime ASA – advisory fee", "750,000", ""], ["13.11.2026", "Card – Sea Store MS Polaris", "", "1,180"]]},
   {"id": "search-cabin", "type": "list", "title": "Search of cabin 9116, rain jackets and the lost key card", "by": "Constable R. Lie, 14 November, 10:15–11:30 (quay, Oslo)", "lines": [
     "Cabin 9118 (Mikkel Ekberg): navy 'Polaris' rain jacket, size L, damp. Intact – no tears.",
     "Cabin 8031 (Elin Moe): navy 'Polaris' rain jacket, size M, dry. Intact.",
     "Cabin 9116 (Tobias Wahl): no rain jacket found. The shop till shows card 9116-A bought one at 18:40. Tobias Wahl: 'I left it on a chair in the bar. Someone must have taken it.' Not in lost and found.",
     "Cabin 9116: navy blazer, damp across the shoulders.", "Cleaner M. Sandvik (statement 19 Nov): the key card 9114-B was under the seat cushion of the corner booth by the aft stairs – table 14."]},
   {"id": "st-tobias-2", "type": "statement", "who": "tobias-wahl", "time": "19 Nov, 15:30", "text": "Detective: Karin's card 9114-B came in through the stern door at 01:24:40 and paid for a whisky at your table at 01:31. The cleaner found it under your seat cushion.\nTobias Wahl: Then Karin must have dropped it in the bar earlier. Anyone could have picked it up.\nDetective: Your watch climbed a floor at 01:14 and your pulse hit 151 at 01:22.\nTobias Wahl: I went for a walk. I needed air. I didn't go near the stern.\nDetective: You voted Johan's shares at ten o'clock while he was missing.\nTobias Wahl: I followed his instructions. ...I want a lawyer."}]},
 "drive": {"folders": [
  {"id": "scene", "title": "Stern smoking area, deck 9", "items": ["scene-stern", "shoe"]},
  {"id": "soco", "title": "Scene photos (Kripos)", "items": ["rail", "cigar", "door-reader", "bar", "suite"]},
  {"id": "bags", "title": "Evidence bags", "items": ["bag-card", "fibre", "jacket"]},
  {"id": "cctv", "title": "Stern camera (CAM-9-AFT)", "items": ["cam-list", "cam-0058", "cam-0101", "cam-0115", "cam-0117"]},
  {"id": "open", "title": "Open sources", "items": ["gossip"]},
  {"id": "security", "title": "Ship's systems (doors, Wi-Fi, tills)", "lock": "security", "items": ["doors", "readers", "wifi", "bar-till", "shop-till", "casino", "atm-cam"]},
  {"id": "phone", "title": "Seized phones (court order)", "lock": "phone", "items": ["chat-karin", "chat-tobias", "chat-mikkel", "chat-sofia", "chat-lars"]}]},
 "items": {
  "scene-stern": {"type": "photo", "title": "Stern smoking area – 06:55", "img": "scene-stern.jpg", "caption": "Photographed by the second officer at 06:55, before the area was closed off. The shelter with the ashtray is on the left; the loafer lies by the rail on the right. The deck is still wet."},
  "shoe": {"type": "photo", "title": "Left loafer by the rail", "img": "shoe.jpg", "caption": "Brown leather loafer, size 43, lying on its side 2.3 m from the shelter. Soaked through."},
  "rail": {"type": "photo", "title": "Top rail – scratch marks and fibre", "img": "rail.jpg", "caption": "Fresh scratches on the top rail. The marker shows where a single navy fibre was caught on a bolt (see forensic summary, envelope B)."},
  "cigar": {"type": "photo", "title": "Shelter ashtray", "img": "cigar.jpg", "caption": "Cigar stub, about half smoked. Johan bought a box of five in the ship's shop at 19:02."},
  "door-reader": {"type": "photo", "title": "Door D9-AFT – inside the stern deck", "img": "door-reader.jpg", "caption": "The door from the stern deck back into the aft stairwell. At night it opens from the deck side only with a cabin card held to the reader."},
  "bar": {"type": "photo", "title": "Polaris Bar, deck 8 aft – table 14", "img": "bar.jpg", "caption": "Photographed at 08:10. Table 14 is the corner booth by the aft stairs. The stairs go straight up to deck 9 aft."},
  "suite": {"type": "photo", "title": "Suite 9114 – bedside", "img": "suite.jpg", "caption": "Johan's laptop (open, draft email on screen – see envelope C), his pill box and reading glasses. Karin's side of the bed has not been slept in."},
  "bag-card": {"type": "photo", "title": "Evidence bag – key card", "img": "bag-card.jpg", "caption": "Cabin card for suite 9114, card letter B. Handed in to the ship's lost and found at 07:20. Blocked at 01:44."},
  "fibre": {"type": "photo", "title": "Fibre from the rail bolt (microscope, ×80)", "img": "fibre.jpg", "caption": "Navy polyamide with a silver reflective coating."},
  "jacket": {"type": "photo", "title": "Reference: 'Polaris' rain jacket (ship's shop)", "img": "jacket.jpg", "caption": "Bought for comparison. Navy, hood, reflective band on the left sleeve. €59."},
  "cam-list": {"type": "table", "title": "CAM-9-AFT – motion stills saved 00:30–01:40", "note": "The camera saves one still per motion event. Times as stamped by the camera.", "cols": ["Stamp", "Still", "Police description"], "rows": [
    ["00:41:12", "#2201", "Rain starts. Gulls on the rail."],
    ["00:58:20", "#2202", "Man in a navy rain jacket, hood up, lights a cigarette in the shelter."],
    ["01:00:30", "#2203", "Older man in a camel overcoat comes out of door D9-AFT with a cigar."],
    ["01:01:50", "#2204", "The two men face each other in the shelter. The younger man points at the older one."],
    ["01:05:30", "#2205", "The man in the rain jacket walks towards door D9-AFT. The older man stays in the shelter."],
    ["01:09:05", "#2206", "Older man alone under the shelter, smoking."],
    ["01:12:44", "#2207", "A figure in a navy rain jacket, hood up, comes out of door D9-AFT. Back to camera."],
    ["01:15:31", "#2208", "Two figures at the rail in heavy rain. Very poor visibility."],
    ["01:17:58", "#2209", "One figure, hood up, at door D9-AFT."],
    ["01:31:20", "#2210", "Gulls. Deck empty."]]},
  "cam-0058": {"type": "cctv", "title": "CAM-9-AFT · still #2202", "img": "cam-0058.jpg", "stamp": "2026-11-14 00:58:20", "cam": "CAM-9-AFT"},
  "cam-0101": {"type": "cctv", "title": "CAM-9-AFT · still #2204", "img": "cam-0101.jpg", "stamp": "2026-11-14 01:01:50", "cam": "CAM-9-AFT"},
  "cam-0115": {"type": "cctv", "title": "CAM-9-AFT · still #2208", "img": "cam-0115.jpg", "stamp": "2026-11-14 01:15:31", "cam": "CAM-9-AFT"},
  "cam-0117": {"type": "cctv", "title": "CAM-9-AFT · still #2209", "img": "cam-0117.jpg", "stamp": "2026-11-14 01:17:58", "cam": "CAM-9-AFT"},
  "atm-cam": {"type": "cctv", "title": "CAM-7-ATM · deck 7 midship", "img": "atm-cam.jpg", "stamp": "2026-11-14 01:21:08", "cam": "CAM-7-ATM"},
  "gossip": {"type": "tabloid", "title": "shippingsladder.no – printout", "site": "shippingsladder.no", "section": "QUAYSIDE WHISPERS", "date": "10 November 2026", "headline": "Does Halvorsen have a friend inside the Ekberg camp?", "body": ["Halvorsen Maritime seems to know remarkably much about the Ekberg board's thinking, two brokers tell us. 'They had the draft valuation before half the board did,' one says.", "Johan Ekberg is said to be 'furious' and to have hired a firm to find the leak. Ekberg's CFO Sofia Lind, who has championed the deal from day one, declined to comment."]},
  "doors": {"type": "table", "title": "Cabin door log – deck 8 and 9 (selected), 23:00–02:00", "note": "Exported by the ship's technical officer. CARD = a card opened the door from outside. INSIDE = the door was opened from inside.", "cols": ["Time", "Door", "Event"], "rows": [
    ["23:05:12", "9118", "INSIDE"], ["23:14:30", "9114", "INSIDE"], ["23:34:10", "9114", "CARD 9114-B"], ["23:35:02", "9114", "INSIDE"], ["23:56:40", "9116", "CARD 9116-A"], ["23:58:11", "9120", "CARD 9120-A"], ["00:01:10", "9116", "INSIDE"],
    ["00:12:33", "9114", "CARD 9114-A"], ["00:38:05", "9114", "INSIDE"], ["00:49:05", "8031", "INSIDE"], ["00:51:30", "8022", "INSIDE"], ["00:52:40", "9114", "INSIDE"],
    ["01:16:20", "9118", "CARD 9118-A"], ["01:44:50", "8022", "CARD 8022-A"], ["01:47:22", "8031", "CARD 8031-A"], ["01:49:12", "9114", "CARD 9114-C"], ["01:52:30", "9116", "CARD 9116-A"]]},
  "readers": {"type": "table", "title": "Deck door readers D9-AFT and D9-FWD – night 13–14 Nov", "note": "Only re-entry from the open decks is logged. Reader clocks synchronised with the bridge.", "cols": ["Time", "Reader", "Card"], "rows": [
    ["00:04:51", "D9-FWD", "8412-A"], ["00:22:18", "D9-FWD", "8412-B"], ["01:12:40", "D9-AFT", "9118-A"], ["01:24:40", "D9-AFT", "9114-B"], ["03:31:02", "D9-FWD", "8205-A"], ["06:42:15", "D9-AFT", "CREW 0712 (P. Olsen)"]]},
  "wifi": {"type": "table", "title": "'Polaris-Free' – Wi-Fi sessions (selected devices), 23:00–02:00", "note": "A device appears under the access point it is connected to. Smartwatches connect through their phone and do not show up on their own.", "cols": ["Device", "Access point", "From", "To"], "rows": [
    ["Johan's iPhone", "AP-9-CAB", "23:00", "23:14"], ["Johan's iPhone", "AP-8-BAR", "23:16", "00:10"], ["Johan's iPhone", "AP-9-CAB", "00:12", "00:38"], ["Johan's iPhone", "AP-8-BAR", "00:39", "00:48"], ["Johan's iPhone", "AP-9-MID", "00:49", "01:05"], ["Johan's iPhone", "AP-9-AFT", "01:06", "01:22:14 – lost"],
    ["Karin iPhone", "AP-8-MID", "23:00", "00:10"], ["Karin iPhone", "AP-9-CAB", "00:12", "00:52"], ["Karin iPhone", "AP-7-MID", "00:56", "01:46"], ["Karin iPhone", "AP-9-CAB", "01:49", "02:00 +"],
    ["Mikkel-Pixel", "AP-8-CASINO", "23:10", "00:59"], ["Mikkel-Pixel", "AP-9-AFT", "01:03", "01:12"], ["Mikkel-Pixel", "AP-9-CAB", "01:15", "02:00 +"],
    ["Tobias iPhone", "AP-8-MID", "23:00", "23:32"], ["Tobias iPhone", "AP-9-CAB", "23:33", "23:37"], ["Tobias iPhone", "AP-8-BAR", "23:39", "23:55"], ["Tobias iPhone", "AP-9-CAB", "23:57", "00:01"], ["Tobias iPhone", "AP-8-BAR", "00:02", "01:51"], ["Tobias iPhone", "AP-9-CAB", "01:53", "02:00 +"],
    ["SofiaL", "AP-8-FWD", "23:00", "00:51"], ["SofiaL", "AP-9-FWD", "00:55", "01:41"], ["SofiaL", "AP-8-FWD", "01:44", "02:00 +"],
    ["Elin iPhone", "AP-8-FWD", "23:00", "00:49"], ["Elin iPhone", "AP-9-FWD", "00:54", "01:43"], ["Elin iPhone", "AP-8-FWD", "01:47", "02:00 +"],
    ["LH-Galaxy", "AP-9-CAB", "23:58", "02:00 +"]]},
  "bar-till": {"type": "table", "title": "Polaris Bar – till, 00:00–02:00", "note": "Paid with cabin cards. Till clock correct to the second.", "cols": ["Time", "Card", "Item", "€"], "rows": [
    ["00:06:12", "9116-A", "Lager 0.5", "8.50"], ["00:22:40", "8410-B", "2 × prosecco", "18.00"], ["00:41:03", "9114-A", "Cognac XO", "16.00"], ["00:47:10", "9114-A", "— tab closed", ""], ["00:52:31", "8410-A", "6 × aquavit", "42.00"],
    ["01:05:17", "9116-A", "Gin & tonic", "12.00"], ["01:09:44", "8410-B", "2 × lager", "17.00"], ["01:18:02", "9233-A", "Mojito", "13.00"], ["01:31:40", "9114-B", "Double malt whisky", "19.00"], ["01:40:10", "9116-A", "Mineral water", "3.00"], ["01:48:55", "9116-A", "— tab closed", ""]]},
  "shop-till": {"type": "table", "title": "Sea Store (deck 7) – till, 13 November (selected)", "note": "", "cols": ["Time", "Card", "Item", "€"], "rows": [
    ["16:05", "9118-A", "'Polaris' rain jacket, navy, L", "59.00"], ["17:20", "8031-A", "'Polaris' rain jacket, navy, M", "59.00"], ["18:40", "9116-A", "'Polaris' rain jacket, navy, XL", "59.00"], ["18:41", "9116-A", "Travel adapter", "14.00"], ["19:02", "9114-A", "Cigars, box of 5", "48.00"], ["19:10", "Card (Nordkapp Rådgivning AS)", "Perfume", "104.00"]]},
  "casino": {"type": "table", "title": "Casino Polaris – cage log, night 13–14 Nov", "note": "", "cols": ["Time", "Card", "Event"], "rows": [
    ["23:12", "9118-A", "Chips bought €500"], ["00:41", "9118-A", "Chips bought €300"], ["00:57", "9118-A", "Credit request €1,000 – refused"], ["00:58", "9118-A", "Chips cashed €40"], ["01:00", "—", "Casino closed"]]},
  "chat-karin": {"type": "chat", "me": "Karin", "title": "Karin Ekberg's phone – messages with Johan", "msgs": [
    ["13 Nov 23:28", "Johan", "Forgot my pills. By the bed. Can you bring them? I'm in the bar."], ["13 Nov 23:29", "Karin", "Having a nightcap with Tobias in the Sea Lounge. Sending him with my card."], ["13 Nov 23:41", "Johan", "Got them. Thank you."],
    ["14 Nov 00:53", "Karin", "I'm sorry about what I said. I will sort out Mikkel's mess myself."], ["14 Nov 01:09", "Johan", "At the back with my cigar. Mikkel was here, gone now. Come up if you want to talk."], ["14 Nov 01:18", "Karin", "Coming in a bit. Just getting something first."], ["14 Nov 01:23", "Karin", "On my way now."], ["14 Nov 01:23", "—", "(not delivered)"]]},
  "chat-tobias": {"type": "chat", "me": "Tobias", "title": "Tobias Wahl's phone – messages with 'Ida ♥'", "msgs": [
    ["13 Nov 20:31", "Tobias", "He knows. He said it at dinner."], ["13 Nov 20:33", "Ida ♥", "Knows WHAT exactly?"], ["13 Nov 20:34", "Tobias", "That someone talked to Halvorsen. He's going to the meeting himself."], ["13 Nov 20:36", "Ida ♥", "Then we have to give the money back. We can't. It's gone."], ["13 Nov 20:37", "Tobias", "It won't come to that."], ["13 Nov 23:50", "Ida ♥", "?"], ["14 Nov 01:58", "Tobias", "Go to sleep. Everything is fine. Meeting at 10 as planned."]]},
  "chat-mikkel": {"type": "chat", "me": "Mikkel", "title": "Mikkel Ekberg's phone – messages with 'Rune'", "msgs": [
    ["14 Nov 00:57", "Rune", "€2,300 by Oslo or I talk to your father."], ["14 Nov 00:59", "Mikkel", "Mum will sort it."], ["14 Nov 01:14", "Mikkel", "Dad says no. Talk to whoever you like."], ["14 Nov 01:15", "Rune", "Then I will."]]},
  "chat-sofia": {"type": "chat", "me": "Sofia", "title": "Sofia Lind's phone – messages with Elin Moe", "msgs": [
    ["14 Nov 00:50", "Sofia", "Sky Lounge in 5. I have the scrapping files."], ["14 Nov 00:51", "Elin Moe", "On my way."], ["14 Nov 01:41", "Sofia", "Not a word about where you got them."], ["14 Nov 01:42", "Elin Moe", "Never."]]},
  "chat-lars": {"type": "chat", "me": "Lars", "title": "Lars Henning's phone – messages with 'P. Halvorsen'", "msgs": [
    ["13 Nov 20:20", "Lars", "He is on board. He says he will vote no. Our friend says he has it handled."], ["13 Nov 20:22", "P. Halvorsen", "Handled how?"], ["13 Nov 20:23", "Lars", "Don't know and don't want to. Proxy is in place if he doesn't show."], ["14 Nov 10:41", "Lars", "Approved. 91 %."]]}},
 "locks": {
  "security": {"title": "Ship's systems", "prompt": "The ship's technical officer exported the door, Wi-Fi and till logs. Aas releases them when your first case note holds up.", "answers": [], "note": {
    "q": "The captain believes Johan went over the side at about 00:50, just after he left the bar. Where is Johan seen alive after that?",
    "options": ["Nowhere – 00:47 in the bar is the last sighting.", "Under the stern shelter, smoking, after the man in the rain jacket had gone.", "In suite 9114, arguing with Karin.", "In the casino, with his son.", "At reception, asking for a new card."],
    "answer": 1, "why": "Which piece of evidence shows it?", "evidence": ["cam-list"]},
   "after": "Case note accepted. The ship's systems are open – and you may open ENVELOPE B."},
  "phone": {"title": "Seized phones", "prompt": "The court has released five phones. Aas releases them when your second case note holds up.", "answers": [], "note": {
    "q": "CAM-9-AFT stamps the two figures at the rail at 01:15:31. When did Johan really go over the side?",
    "options": ["At about 00:50.", "At about 01:08.", "At 01:15.", "At about 01:22.", "At about 01:31."],
    "answer": 3, "why": "Which piece of evidence proves it?", "evidence": ["bridge-log", "it-ticket", "wifi"]},
   "after": "Case note accepted. The phones are open – and you may open ENVELOPE C."}},
 "accuse": {
  "culprits": ["karin-ekberg", "mikkel-ekberg", "sofia-lind", "tobias-wahl", "elin-moe", "lars-henning"],
  "pick": 4,
  "methods": [
   {"id": "m1", "text": "The killer followed Johan out of the bar at 00:47 and pushed him over the rail at about 00:50."},
   {"id": "m2", "text": "The killer argued with Johan at the rail, pushed him over at 01:15 and came straight back in on their own cabin card."},
   {"id": "m3", "text": "The killer left the bar with their phone still on the table, pushed Johan over at about 01:22, came back in through D9-AFT with Karin's card 9114-B and returned to the bar."},
   {"id": "m4", "text": "The killer left the bar with their phone still on the table, pushed Johan over at about 01:22, came back in through D9-AFT on their own cabin card and returned to the bar."},
   {"id": "m5", "text": "The killer pushed Johan over at about 01:22, came back in with Karin's card 9114-B and went down to the ATM on deck 7 to be seen there."},
   {"id": "m6", "text": "The killer attacked Johan in suite 9114, carried him to the stern and left his shoe by the rail to make it look like a fall."},
   {"id": "m7", "text": "The killer went out through the bow door D9-FWD, walked aft along the open deck in the dark and pushed Johan over at about 01:22."}],
  "evidence": [
   {"id": "e1", "text": "Door reader D9-AFT, 01:24:40 – card 9114-B"},
   {"id": "e2", "text": "Bar till, 01:31:40 – whisky on card 9114-B"},
   {"id": "e3", "text": "Health data from Tobias Wahl's watch, 01:13–01:29"},
   {"id": "e4", "text": "Wi-Fi: Tobias's iPhone on AP-8-BAR 00:02–01:51"},
   {"id": "e5", "text": "CAM-9-AFT still #2208 (stamped 01:15:31)"},
   {"id": "e6", "text": "IT ticket #4471: CAM-9-AFT runs 6 min 40 s behind"},
   {"id": "e7", "text": "Bridge log: MOB alarm S-6 at 01:22:10"},
   {"id": "e8", "text": "Wi-Fi: Johan's iPhone lost at 01:22:14"},
   {"id": "e9", "text": "ATM log and CAM-7-ATM: Karin on deck 7 at 01:21–01:23"},
   {"id": "e10", "text": "Card 9114-B found under the seat cushion at table 14"},
   {"id": "e11", "text": "The bartender's second statement"},
   {"id": "e12", "text": "Shop till: 'Polaris' rain jacket bought on card 9116-A at 18:40"},
   {"id": "e13", "text": "Search of cabin 9116: Tobias's rain jacket missing"},
   {"id": "e14", "text": "Forensic summary: navy reflective fibre on the rail bolt"},
   {"id": "e15", "text": "Proxy of 2 November: Tobias votes Johan's 38 %"},
   {"id": "e16", "text": "Johan's unsent email to his lawyer, 23:10"},
   {"id": "e17", "text": "Minutes of the general meeting, 14 November 10:00"},
   {"id": "e18", "text": "Company extract: Nordkapp Rådgivning AS (Ida Berg)"},
   {"id": "e19", "text": "Bank statement: Halvorsen Maritime pays Nordkapp Rådgivning"},
   {"id": "e20", "text": "Cabin door 9118: Mikkel's card at 01:16:20"},
   {"id": "e21", "text": "Ingrid Bergström's statement: the argument at 00:30"},
   {"id": "e22", "text": "Sofia Lind's message to Elin Moe at 00:50"},
   {"id": "e23", "text": "Casino cage log: Mikkel refused credit at 00:57"},
   {"id": "e24", "text": "Johan's message to Karin at 01:09"},
   {"id": "e25", "text": "Lars Henning's message at 20:20: 'Our friend says he has it handled'"}],
  "answer": {"culprit": "tobias-wahl", "method": "m3", "must": ["e1", "e3"], "one_of": [["e15", "e16", "e17", "e18", "e19", "e25"]],
   "valid": ["e1", "e2", "e3", "e5", "e6", "e7", "e8", "e9", "e10", "e11", "e12", "e13", "e14", "e15", "e16", "e17", "e18", "e19", "e24", "e25"]}},
 "hints": {
  "security": ["The captain stopped looking at 00:47. Did anything keep watching the stern after that?", "Read the stern camera's list of motion stills from top to bottom – who comes out of the door with a cigar, and who stays behind?", "The older man in the camel coat is still alive under the shelter after the man in the rain jacket has left: answer 2, evidence: the CAM-9-AFT stills."],
  "phone": ["The camera list and the door reader do not agree about when the man in the rain jacket went back in. One of them is wrong – which one?", "Envelope B has an IT ticket about that camera, and the bridge has its own alarm log. Johan's phone also tells you when it left the network.", "Add 6 min 40 s to the camera's 01:15:31 and you get 01:22:11 – the MOB alarm at 01:22:10 and Johan's phone lost at 01:22:14: answer 4."],
  "who": ["Every alibi on board was built for 00:50. Check each suspect against 01:22 instead – with things that cannot lie: doors, readers, Wi-Fi, tills and the ATM.", "Somebody came back in from the stern at 01:24:40 on Karin's card. Where was Karin at that moment – and who had held that card since 23:34?", "A phone can stay on a table. A watch goes where its owner goes."],
  "how": ["There is only one way back in from the stern deck at night – and it logs the card.", "Who was where when card 9114-B opened D9-AFT – and where did that card turn up afterwards?", "The phone stayed in the bar to give an alibi. The card that came back in was not the killer's own."],
  "proof": ["A jury needs: the killer at the stern at 01:22, how they got back in, and why.", "The door reader (card 9114-B at 01:24:40) and the watch data are the heart of it. Add one piece that shows why.", "Essential: the D9-AFT reader log and the watch data. Then one motive document (the proxy, the unsent email, the minutes, the company extract, the bank statement or Lars Henning's message) – and one more piece from the time-line or the card trail."]},
 "feedback": {
  "culprit_wrong": "The evidence does not support that accusation. Most of these people lied to you – but lying about where you were is not the same as being at the stern at the moment Johan went over. Find that moment first, then test every alibi against it.",
  "method_wrong": "You have the right person – but that is not how it happened. When did Johan really go over, how did the killer keep an alibi in the bar, and whose card brought them back inside?",
  "evidence_wrong": "Right person, right method – but a jury would not convict on that. Put them at the stern at 01:22, show how they got back in, and show why.",
  "solved": "Case closed."},
 "solution": [
  "Tobias Wahl killed Johan Ekberg.",
  "Since June 2026 Tobias had been passing inside information about Ekberg Shipping to the buyer, Halvorsen Maritime. Halvorsen paid NOK 1.5 million to Nordkapp Rådgivning AS – a company with no employees, owned by Tobias's partner Ida Berg – and NOK 200,000 went straight on to Tobias. Johan found the payment. At dinner he announced that he would vote no himself and that he knew someone had been 'talking to Halvorsen'. At 23:10 he wrote to his lawyer to withdraw Tobias's proxy before the meeting – but the suite's Wi-Fi was down and the email was never sent.",
  "At 23:29 Karin gave Tobias her card, 9114-B, to fetch Johan's pills. He used it at 23:34 and kept it.",
  "From midnight Tobias sat at table 14 in the Polaris Bar, in a corner booth by the stairs that lead straight up to the stern deck. He knew Johan smoked a cigar there every night. Johan left the bar at 00:47, walked on the promenade, and stepped out on the stern deck at about 01:07. Mikkel was already there; they quarrelled, and Mikkel went back in on his own card at 01:12:40.",
  "At about 01:13 Tobias left his table – his phone stayed on it, logged on the bar's access point all night. His watch went with him: one floor up at 01:14, his pulse climbing to 151 between 01:20 and 01:23. Wearing the navy 'Polaris' rain jacket he had bought at 18:40, he went out through D9-AFT and pushed Johan over the stern rail. The MOB radar saw an object fall at 01:22:10; the officer of the watch called it a gull. Johan's phone dropped off the Wi-Fi at 01:22:14. The rain jacket left a fibre on a rail bolt – and was never found.",
  "The stern camera stamped the struggle 01:15:31, but it had been running 6 min 40 s slow since a firmware update on 9 November: the real time was 01:22:11.",
  "To get back in, Tobias needed a cabin card – and his own would have put him on the stern deck. He used Karin's: D9-AFT logged 9114-B at 01:24:40. At that moment Karin was on deck 7 at the ATM and talking to a steward, two decks down and 110 m forward. Back in the bar, rattled and soaked, Tobias paid for a double whisky at 01:31:40 – with the same card. The bartender noticed the wet hair. Later he pushed the card under the seat cushion at table 14, where a cleaner found it at 07:20.",
  "At 10:00 the next morning, with Johan missing, Tobias voted Johan's 38 % for the sale under the proxy of 2 November, and argued against postponing the meeting. The sale passed with 91 %.",
  "The others lied for their own reasons: Karin about leaving the suite (cash for Mikkel's debt), Mikkel about the stern deck (he was there before the murder), Sofia and Elin about the Sky Lounge (a leak about ship-scrapping), and Lars Henning about who 'our friend' was. None of them could have been at the stern at 01:22.",
  "Key evidence: D9-AFT reader log (9114-B, 01:24:40), Tobias's watch data (01:13–01:29), the bar till (9114-B, 01:31:40), the bridge MOB log and IT ticket (01:22), the proxy, the unsent email and the money trail to Nordkapp Rådgivning AS."],
 "interrogations": {
  "karin-ekberg": {"intro": "Karin Ekberg keeps her reading glasses in her hands and turns them over and over.", "default": "“I don't know what you want me to say about that.”", "questions": [
    {"q": "What was the argument at half past twelve about?", "a": "“Mikkel. Johan wanted to cut him off completely. I said something I regret. Mrs Bergström heard it, I'm sure. Half the ship did.”"},
    {"q": "When did you last have your key card?", "a": "“I… I'm not sure. Some time in the evening.” She looks at the table."},
    {"q": "Did you leave the suite after Johan went out?", "a": "“I went to bed.”"},
    {"q": "Did you want the sale?", "a": "“I wanted my husband to stop. Yes. But I voted against it on Saturday – because he would have.”"}], "confront": [
    {"ev": "doors", "a": "“Ten to one. Yes, I went out. I needed some air after the argument.”", "need": "security"},
    {"ev": "atm-cam", "a": "She closes her eyes. “For Mikkel. €2,300 to some card player. Johan would never have known. And then I couldn't get back in, because Tobias still had my card.”", "need": "security"},
    {"ev": "chat-karin", "a": "“‘Come up if you want to talk.’ I was going to. I was getting the money first.” Her voice breaks. “Ten minutes. I was ten minutes away.”", "need": "phone"},
    {"ev": "st-neighbour", "a": "“‘I hope you just disappear.’ Yes. I said that. Thirty-eight years, and those are the last words I said to his face.”"}]},
  "mikkel-ekberg": {"intro": "Mikkel Ekberg slouches in the chair, hood up, left leg bouncing.", "default": "He shrugs. “No idea.”", "questions": [
    {"q": "Where were you between one and half past one?", "a": "“Casino, then bed. I told the last guy.”"},
    {"q": "How much do you owe?", "a": "“Not your business.” Pause. “Two thousand three hundred. Euro. It's not a lot for my family.”"},
    {"q": "Did you see your father after dinner?", "a": "“No.” Too fast."},
    {"q": "Do you own a 'Polaris' rain jacket?", "a": "“Bought it at four o'clock because it was raining in Kiel. So did half the boat.”"}], "confront": [
    {"ev": "readers", "a": "He stops bouncing his leg. “Fine. I was up there. He came out with his stupid cigar and told me Mum was finished paying for me. I left him there. Alive.”", "need": "security"},
    {"ev": "cam-list", "a": "“That's me pointing at him, yeah. And that's me walking off. Look at your own pictures – I went in, he stayed.”"},
    {"ev": "casino", "a": "“They wouldn't give me more credit. So I went for a smoke. That's the whole crime.”", "need": "security"},
    {"ev": "chat-mikkel", "a": "“‘Dad says no.’ I wrote that at quarter past one from my cabin, where I'd just got in. Check your door thing.”", "need": "phone"}]},
  "sofia-lind": {"intro": "Sofia Lind has brought her own lawyer and her own bottle of water.", "default": "“My client – sorry, I mean I – have nothing to add to that.”", "questions": [
    {"q": "Where were you between midnight and two?", "a": "“In my cabin, preparing for the meeting.”"},
    {"q": "What did the sale mean for you?", "a": "“A bonus I'd earned and a company that would survive. Johan was running it into the ground for sentimental reasons.”"},
    {"q": "Who was Halvorsen's source inside the company?", "a": "She hesitates. “People assumed it was me. It wasn't. Halvorsen always knew things a day before the board did. Things only Johan's office knew.”"},
    {"q": "Why was Elin Moe on this boat?", "a": "“You'd have to ask her.”"}], "confront": [
    {"ev": "wifi", "a": "A long breath. “The Sky Lounge. With Elin Moe. I gave her files about the scrapping. That's a leak, not a murder.”", "need": "security"},
    {"ev": "chat-sofia", "a": "“‘Not a word about where you got them.’ And now you know. Congratulations.”", "need": "phone"},
    {"ev": "gossip", "a": "“‘A friend inside the Ekberg camp.’ Not me. Look at who sat next to Johan in every meeting and carried his laptop.”"}]},
  "tobias-wahl": {"intro": "Tobias Wahl is polite, composed and very helpful. He has prepared a timeline on a sheet of A4.", "default": "“I'm not sure that's relevant, but I'm happy to help.”", "questions": [
    {"q": "Where were you between one and half past one?", "a": "“At table 14 in the Polaris Bar. I didn't leave. My phone was on the bar Wi-Fi – you can check that.”"},
    {"q": "What happened to Karin's card?", "a": "“I gave it back to her in the lounge at twenty to twelve. She must have lost it later.”"},
    {"q": "Where is your rain jacket?", "a": "“I hung it on a chair in the bar. Someone took it. Things go missing on boats.”"},
    {"q": "What was your role at the meeting on Saturday?", "a": "“Johan gave me a proxy in case he couldn't attend. He couldn't attend. I did what he would have wanted.”"}], "confront": [
    {"ev": "readers", "a": "“9114-B. That's Karin's card. Ask Karin.”", "need": "security"},
    {"ev": "bar-till", "a": "A flicker. “I… may have picked up a card from the floor. I thought it was mine. It was a long night.”", "need": "security"},
    {"ev": "watch", "a": "He looks at his left wrist, then puts his hand under the table. “I went for a short walk. Inside. I needed to clear my head.”", "need": "phone"},
    {"ev": "chat-tobias", "a": "“‘It won't come to that.’ I meant I'd talk to Johan. Explain. That's all.”", "need": "phone"},
    {"ev": "proxy", "a": "“A perfectly normal document. Witnessed by his own lawyer.”", "need": "phone"},
    {"ev": "draft-mail", "a": "Tobias goes very still. “I've never seen that.” A pause. “I'd like to speak to a lawyer now.”", "need": "phone"}]},
  "elin-moe": {"intro": "Elin Moe takes notes during her own interview.", "default": "“No comment – and I mean that professionally.”", "questions": [
    {"q": "Where were you between midnight and two?", "a": "“In my cabin, writing.”"},
    {"q": "Why were you on this ferry?", "a": "“Because Johan Ekberg always takes this ferry, and he never answers his phone.”"},
    {"q": "What did you say to him in the restaurant?", "a": "“That he'd read about himself on Monday. He laughed and told me to get a real job.”"},
    {"q": "Do you own a 'Polaris' rain jacket?", "a": "“Bought it at five because my own jacket is in Bergen. Size M. Your colleagues took it.”"}], "confront": [
    {"ev": "doors", "a": "“My door opened at 00:49. Yes. I went to meet a source. I will not name my source.”", "need": "security"},
    {"ev": "wifi", "a": "“The Sky Lounge, then. At the other end of the ship from where he died. Draw your own conclusions.”", "need": "security"},
    {"ev": "chat-sofia", "a": "She sighs. “Well. My source has apparently named herself.”", "need": "phone"}]},
  "lars-henning": {"intro": "Lars Henning checks his heavy steel watch before every answer.", "default": "“I'll leave that to my lawyer.”", "questions": [
    {"q": "Why were you on the ferry?", "a": "“I always take the boat. Coincidence.”"},
    {"q": "What happened at the buffet?", "a": "“Mr Ekberg told me to get off his ship. It isn't his ship. I finished my salmon.”"},
    {"q": "Did Halvorsen have a source inside Ekberg Shipping?", "a": "“Halvorsen has good advisers.”"},
    {"q": "Where were you between midnight and two?", "a": "“In cabin 9120. Asleep by half past twelve.”"}], "confront": [
    {"ev": "doors", "a": "“In at 23:58, out at seven. As I told you. Your machines agree with me.”", "need": "security"},
    {"ev": "chat-lars", "a": "His jaw tightens. “‘Our friend.’ I was told the Ekberg vote would be taken care of. I was not told how, and I did not ask.”", "need": "phone"},
    {"ev": "transfer", "a": "“Advisory fees. Perfectly legal. Our compliance department approved them.”", "need": "phone"}]}}
}

# ---------------- EXPANSION v2 (25 Dec evening): harder, more paper, more smoke ----------------
def doc(env, id):
    return next(x for x in D['docs'][env] if x['id'] == id)
def stmt_first(id):
    return next(x for x in D['statements_first'] if x['id'] == id)
# 1) fewer giveaways
stmt_first('st-tobias-1')['text'] = "I fetched Johan's pills from the suite at about half past eleven – Karin gave me her card for it – and brought them to him in the Polaris Bar. I gave Karin her card back in the lounge straight after.\nFrom midnight until nearly two I sat in the bar. Ask the barman. Johan left at about a quarter to one and said he was going for his cigar. That's the last time I saw him."
doc('C', 'st-bartender-2')['text'] = "Detective: Look at the till. 01:31:40, a double malt whisky on card 9114-B.\nJonas Berge: Half past one on a stag night? I couldn't tell you who ordered what. The tall one in the blazer had a whisky at some point, I think. People came in wet all night – the smokers went up and down those stairs every ten minutes.\nDetective: Did anyone leave table 14 between one and half past?\nJonas Berge: I was making forty aquavits. I didn't look at table 14."
doc('B', 'st-karin-2')['text'] = "Detective: The ATM shows your card at 01:21 and 01:23. You told us you went to bed.\nKarin Ekberg: ...I left the suite at about ten to one. I needed cash for Mikkel – he owes a man €2,300 and Johan would not pay. I didn't want Johan to know.\nDetective: And your key card?\nKarin Ekberg: I gave it to Tobias at half past eleven so he could fetch Johan's pills. Did he give it back? I thought so. Maybe. I'd had two glasses of wine. When I wanted to go back in, it wasn't in my bag. I said 'lost' at reception because that's what it was."
dm = doc('C', 'draft-mail')
dm['body'] = ["Henrik – withdraw the proxy first thing tomorrow, before the meeting. I will be there myself and I vote NO.", "I have seen the payments. Halvorsen has paid NOK 1.5 million to a little 'advisory' company in Grünerløkka that was set up in June and has no staff. I know whose bed that money sleeps in. Someone has been feeding them everything since the summer.", "I'll deal with it in Oslo. Not a word to Karin yet. – J."]
# 2) more paper in envelope A
D['docs']['A'] += [
 {"id": "programme", "type": "list", "title": "'Polaris Today' – ship's programme, Friday 13 November", "by": "Slipped under every cabin door at 15:00", "lines": [
   "17:00–22:00 Sea Store open (deck 7) – 20 % off 'Polaris' rain jackets today!",
   "18:00 & 20:00 Explorer restaurant – dinner seatings (deck 8)",
   "20:00–01:00 Casino Polaris (deck 8)",
   "21:00–02:00 Polaris Bar (deck 8 aft) – live music 21:30–01:30: 'The Kiel Brothers'",
   "21:00–02:00 Sky Lounge (deck 9 forward) – tea, coffee, quiet",
   "Stern smoking area (deck 9 aft) open all night. Please do not feed the gulls – they nest on the stern rails!",
   "Ship's time = Norwegian time all voyage. Breakfast from 06:30. Arrival Oslo 09:45."]},
 {"id": "seating", "type": "list", "title": "Explorer restaurant – reservation card, table 3, 20:00", "by": "From the head waiter's book", "lines": [
   "Ekberg party, 5 covers. Booked by T. Wahl.",
   "Head of table: Mr J. Ekberg. Right: Mrs K. Ekberg. Left: Ms S. Lind. Then Mr M. Ekberg, Mr T. Wahl.",
   "Note from head waiter: 20:05 Mr Ekberg stood and gave a short speech; Mr M. Ekberg left the table 20:10, came back 20:25.",
   "20:15 Gentleman from table 9 (Mr Henning) spoke to Mr Ekberg at the buffet – raised voices.",
   "21:15 Lady from table 11 (Ms Moe) at table 3 – 'please ask her to sit down'.",
   "Bill: charged to cabin 9116 (T. Wahl), 21:48."]},
 {"id": "karin-bag", "type": "list", "title": "Contents of Karin Ekberg's handbag (shown voluntarily, 14 Nov 10:40)", "by": "Constable R. Lie", "lines": [
   "Envelope marked 'M.' containing €1,000 in €50 notes.",
   "Pharmacy bag, Apotheke am Hafen, Kiel: 1 pack zopiclone 7.5 mg (sleeping tablets), 20 tablets, 4 missing. Receipt inside.",
   "Reading glasses, lipstick, a folded 'Polaris Today' programme.",
   "Bank card …4471. Cabin card 9114-C (issued 01:44).",
   "No cabin card 9114-B."]},
 {"id": "pharmacy", "type": "invoice", "head": "KASSENBON", "cols": ["Item", "Qty", "Price EUR", "Amount EUR"], "title": "Receipt – Apotheke am Hafen, Kiel", "from": "Apotheke am Hafen", "addr": "Kaistraße 12 · 24103 Kiel", "no": "Beleg 0448-117", "date": "13.11.2026 12:41", "to": "Privatrezept – K. Ekberg", "lines": [["Zopiclon 7,5 mg, 20 Tbl.", "1", "14,90", "14,90"], ["Reisetabletten (seasickness)", "1", "6,20", "6,20"]], "subtotal": "EUR 21,10", "vat": "incl. MwSt 19 %", "total": "EUR 21,10", "pay": "EC-Karte …4471"}]
# 3) more in envelope B
D['docs']['B'] += [
 {"id": "st-oow", "type": "statement", "who": "Kari Brandvik (2nd officer, officer of the watch 00:00–04:00)", "time": "15 Nov, 09:00", "text": "Detective: Your log says the S-6 detection at 01:22:10 was a bird.\nKari Brandvik: We'd had gulls on the stern all evening and two false alarms that week. The screen showed a short track, about a second. I called it at 01:22:40.\nDetective: Did it look like a bird?\nKari Brandvik: ...Birds usually go sideways or up. That one went straight down. I didn't think about it until the purser called at half past seven. I told the captain 'no relevant alarms' because I hadn't connected it. I regret that."},
 {"id": "st-cleaner", "type": "statement", "who": "Marit Sandvik (night cleaner)", "time": "15 Nov, 11:30", "text": "I clean the aft stairwell decks 8 and 9 at night. At about twenty-five past one a big man came down the stairs from deck 9, fast, wet through. Grey suit, I think – or dark. The light on that landing is poor. He didn't look at me.\nThe card? I found that in the morning when I did the bar, 07:15 or so. Gave it to reception."},
 {"id": "st-deckhand", "type": "statement", "who": "Per Olsen (deck hand)", "time": "14 Nov, 08:10", "text": "I came out on the stern deck at 06:40 to hose off the gull mess. The shoe was by the rail, lying on its side, full of water. In the shelter ashtray: one cigar, about half smoked, and two cigarette butts. Door D9-AFT was shut and working normally. I came back in with my crew card at 06:42 and told the bridge."},
 {"id": "mikkel-iou", "type": "notebook", "title": "Note found in Mikkel Ekberg's jacket pocket", "lines": ["IOU – €2,300 – to Rune H. – by arrival Oslo.", "(signed) M. Ekberg", "On the back, in different handwriting: 'Or I tell your father what you did with the company card. R.'"]},
 {"id": "mikkel-hand", "type": "list", "title": "Medical note – Mikkel Ekberg (examined at Oslo police station, 14 Nov 14:00)", "by": "Police doctor E. Haug", "lines": ["Fresh abrasion across the knuckles of the right hand, 3 cm, less than 24 h old.", "Mikkel Ekberg: 'I punched the casino door when they refused me credit.' Casino staff confirm a 'bang' on the cage door at about 00:57.", "No other injuries. Jacket (size L) damp, intact."]}]
# 4) more in envelope C
D['docs']['C'] += [
 {"id": "booking", "type": "table", "title": "Nordic Sea Line – booking 77-41120 (cabins 9114, 9116, 9118)", "note": "Booking record obtained from the shipping line.", "cols": ["Field", "Entry"], "rows": [["Booked by", "Tobias Wahl, on behalf of Ekberg Shipping AS"], ["Booked on", "28 October 2026"], ["Cabins", "9114 (suite), 9116, 9118"], ["Payment", "Company card Ekberg Shipping AS"], ["Emergency contact (cabin 9116)", "Ida Berg, partner – +47 916 03 552"], ["Special requests", "Cabin 9116 next to the suite, please. Quiet corner booth in the Polaris Bar reserved 23:30–02:00 (table 14)."]]},
 {"id": "elin-notes", "type": "notebook", "title": "Elin Moe – notebook (seized 14 Nov, pages from 13 Nov)", "lines": ["J.E. never answers mail. Crew say: cigar at the stern ~01:00 every night, rain or not.", "Corner him there? Alone, no lawyers. Photo + 3 questions.", "21:15 – table 3. Told him Monday. He laughed. Tall assistant watched me the whole time – writes everything down.", "00:50 – S.L. text!! Sky Lounge 5 min. FILES.", "→ forget the stern tonight."]},
 {"id": "diary", "type": "notebook", "title": "Johan Ekberg – pocket diary, week 46 (found in his suite)", "lines": ["Fri 13 – Night boat. Dinner 20:00. Say it at dinner – watch their faces.", "Sat 14 – 10:00 EGM Continental. GO MYSELF. Vote NO.", "H.S. – proxy?! Tomorrow 08:00 latest.", "Ask T. about 'Nordkapp'. Let him explain first.", "M. – not one krone more.", "K. – foundation lunch Tue."]},
 {"id": "halvorsen-letter", "type": "memo", "title": "Letter – Halvorsen Maritime ASA to the board of Ekberg Shipping AS", "from": "Peder Halvorsen, CEO", "date": "30 October 2026", "body": ["Our offer of NOK 2.1 billion is final. It lapses at midnight on 30 November 2026, when our bank financing expires.", "We have every confidence that the shareholders will see the value of the offer at the meeting on 14 November.", "Our deal director Lars Henning remains at your disposal."]}]
# 5) drive: public posts (open from the start)
D['items']['insta-stag'] = {"type": "post", "title": "@jonte.kiel.stag – Instagram post (public)", "account": "jonte.kiel.stag", "posted": "14 November 2026, 01:19", "img": "insta-stag.jpg", "caption": "LAST NIGHT OF FREEDOM 🍻⚓ the boys took over the boat bar #stag #kieloslo #polterabend", "likes": 41, "exif": {"Camera": "iPhone 14", "Taken": "2026:11:14 01:17:42", "Location": "56.98 N, 10.94 E (Kattegat)"}, "note": "Found by the police on 20 November. The photographer was in the Polaris Bar with the stag party from cabins 8410–8412."}
D['items']['insta-elin'] = {"type": "post", "title": "@elinmoe.journalist – post (public)", "account": "elinmoe.journalist", "posted": "13 November 2026, 22:14", "caption": "On a night boat with a man who has not answered a single question in three years. Tonight he might. #shipping #scrapping", "likes": 212}
next(f for f in D['drive']['folders'] if f['id'] == 'open')['items'] += ['insta-stag', 'insta-elin']
# 6) accusation: more options, stricter
A = D['accuse']
A['evidence'] += [
 {"id": "e26", "text": "Instagram post by @jonte.kiel.stag, taken 01:17:42"},
 {"id": "e27", "text": "Night cleaner: a big wet man on the aft stairs at about 01:25"},
 {"id": "e28", "text": "Karin's sleeping tablets from Kiel"},
 {"id": "e29", "text": "Elin Moe's notebook: 'Corner him there?'"},
 {"id": "e30", "text": "Mikkel's IOU and the scraped knuckles"},
 {"id": "e31", "text": "Booking record: Ida Berg is Tobias's partner"},
 {"id": "e32", "text": "Johan's pocket diary: 'Ask T. about Nordkapp'"}]
A['pick'] = 5
A['answer']['must'] = ["e1", "e3"]
A['answer']['one_of'] = [["e15", "e16", "e17", "e18", "e19", "e25", "e31", "e32"], ["e2", "e10", "e26", "e11", "e13", "e14", "e27", "e12"]]
A['answer']['valid'] += ["e26", "e27", "e31", "e32"]
D['hints']['who'][2] = "A phone can stay on a table. A watch goes where its owner goes – and somebody at that party was taking photos."
D['hints']['proof'][2] = "Essential: the D9-AFT reader log and the watch data. Then one piece showing why (proxy, unsent email, minutes, company extract, bank statement, booking record, diary or Lars Henning's message), one piece tying card 9114-B or the empty table to the killer, and one more from the time-line."
D['feedback']['evidence_wrong'] = "Right person, right method – but a jury would not convict on that. Put them at the stern at 01:22, show how they got back in, tie Karin's card to them, and show why."
D['interrogations']['karin-ekberg']['confront'] += [{"ev": "pharmacy", "a": "“Sleeping tablets. I haven't slept properly since Mikkel started gambling. Four are gone because I took four – one a night since Monday. Johan's body is in the sea, Detective. You can't test him for my pills.”"}]
D['interrogations']['mikkel-ekberg']['confront'] += [{"ev": "mikkel-hand", "a": "He looks at his knuckles. “The casino door. Ask them. I didn't touch my father.”", "need": "security"}]
D['interrogations']['elin-moe']['confront'] += [{"ev": "elin-notes", "a": "“‘Corner him there.’ With a camera and three questions. Then Sofia texted, and I had something better than Johan Ekberg's lies.”", "need": "phone"}]
D['interrogations']['tobias-wahl']['confront'] += [{"ev": "insta-stag", "a": "He studies the photo for a long time. “That could be any table.” A pause. “And any phone.”"}, {"ev": "booking", "a": "“I booked a quiet table. Johan liked a quiet table.”", "need": "phone"}]
D['solution'].insert(4, "Look closely at the stag party's Instagram photo, taken at 01:17:42: in the background the corner booth by the aft stairs – table 14, which Tobias had reserved – is empty, with a phone lying on the table.")

out = ROOT / 'app/casefiles/the-night-crossing.json'
out.write_text(json.dumps(D, ensure_ascii=False, indent=1))
# integrity checks
ids = set(D['items']) | {x['id'] for e in D['docs'].values() for x in e} | {s['id'] for s in D['statements_first']}
for f in D['drive']['folders']:
    for i in f['items']: assert i in D['items'], i
for s in D['interrogations'].values():
    for c in s['confront']: assert c['ev'] in ids, c['ev']
for l in D['locks'].values():
    for e in l['note']['evidence']: assert e in ids, e
ev = {e['id'] for e in D['accuse']['evidence']}; a = D['accuse']['answer']
assert set(a['must']) <= set(a['valid']) <= ev
print('ok', out, out.stat().st_size)
