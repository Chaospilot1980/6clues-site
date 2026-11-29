from lib import *  # evidence helpers

# Round 46 (29 Nov): "Based on a True Story" #2–#4 – historic cases, names/places/years changed,
# mechanics kept. Facts in true_story were checked against the listed sources on 29 Nov 2026.
STD = "Find all 6 clues, compare the statements and the evidence, and work out who did it."
ADDED = "2026-11-29"

# ---------------------------------------------------------------- THE TELEPHONE ALIBI (L3) – Wallace 1931
phone = {
 "slug": "the-telephone-alibi", "level": 3, "crime": "MURDER", "who": "killer", "added": ADDED,
 "caseno": "CASE NO. 1932", "title_html": "THE TELEPHONE<br>ALIBI", "title_plain": "The Telephone Alibi",
 "teaser": "A stranger phones a chess club and invites a man to an address that doesn't exist. While he searches for it, his wife is killed. Based on a true story.",
 "intro": "<b>Kingsmere, January 1932.</b> On Monday evening a caller calling himself <b>'R. M. Quayle'</b> left a message at the Grand Café chess club for insurance agent "
          "<b>Walter Hale</b>: please call at 25 Elmwood Gardens East on Tuesday at 19:30. There is no Elmwood Gardens East. While Walter searched for it on Tuesday, "
          "his wife <b>Margaret</b> was killed in the parlour of their house at 17 Larch Road, and Tuesday's insurance money vanished from the cash box. Based on a true story. " + STD,
 "clues": [
  {"name": "Samuel Bates", "role": "Captain of the chess club", "label": "MESSAGE SLIP",
   "quote": "I took the call myself on Monday. A gruff voice – he said he couldn't wait for Walter, it was his daughter's twenty-first. Walter came in a bit later and swore he'd never heard of any Quayle.",
   "evidence": ev_note("GRAND CAFÉ – MESSAGE SLIP", [
       "Mon 18 Jan, 19:15. For Mr W. Hale.",
       "Mr R. M. Quayle asks him to call Tues 19:30",
       "at 25 Elmwood Gardens East – business,",
       "a policy for his daughter.",
       "Mr Hale arrived 19:42. Board 3 v. Chandler (fixture list by the phone)."],
     "– S. Bates")},
  {"name": "Miss Lillian Kerr", "role": "Telephone operator", "label": "EXCHANGE LOG",
   "quote": "Monday was busy. One caller in a street box had lost his pennies, so I put him through myself and wrote it down.",
   "evidence": ev_table("Kingsmere exchange – Mon 18 Jan, evening log", ["Time", "From", "To", "Note"], [
       ("19:13", "Box 14, Larch Rd / Ash Grove", "Directory", "Asked for Grand Café number"),
       ("19:15", "Box 14, Larch Rd / Ash Grove", "Central 4071 (Grand Café)", "Coins lost – put through"),
       ("19:30", "Box 9, Park Lane", "Central 4071 (Grand Café)", "–"),
     ], mono_cols=(0,), note="Box 14 stands at the corner of Larch Road and Ash Grove, by the No. 5 tram stop – 400 yards from No. 17.")},
  {"name": "Victor Lane", "role": "Former insurance agent", "label": "BRIDGE SCORECARD",
   "quote": "I've nothing to hide. Monday evening I took the tram from my lodgings in Park Lane to my fiancée's in Holly Street. Tuesday I was at the Brennans' bridge evening from half past five till half past eight – here's the scorecard.",
   "evidence": ev_table("Bridge at the Brennans', 3 Ash Grove – Tue 19 Jan (5 players, one sits out each rubber)", ["Rubber", "Time", "North–South", "East–West"], [
       ("1", "17:35–18:35", "Mr Brennan / V. Lane", "Mrs Brennan / Dr Fry"),
       ("2", "18:40–19:50", "Mr Brennan / Mrs Lowe", "Mrs Brennan / Dr Fry"),
       ("3", "19:55–20:30", "V. Lane / Mrs Lowe", "Mr Brennan / Dr Fry"),
     ], mono_cols=(0, 1))},
  {"name": "Lily Ward", "role": "Victor's fiancée", "label": "LILY'S DIARY",
   "quote": "Victor was with me from seven o'clock on Monday, all evening. He's a gentle soul – he'd never hurt anyone.",
   "evidence": ev_note("LILY'S DIARY", [
       "Mon 18 – V. came at 19:35, straight off the No. 5.",
       "Cold – we had cocoa and played rummy.",
       "Tue 19 – V. at the Brennans' for bridge.",
       "He called in at 20:55 and paid back the £3",
       "he owed me – all in shillings and half-crowns."],
     "", "right")},
  {"name": "Mrs Florence Johns", "role": "Next-door neighbour", "label": "NEIGHBOUR'S NOTES",
   "quote": "The walls are thin. I wrote down everything I heard on Tuesday for the inspector.",
   "evidence": ev_rows("Mrs Johns' notes – Tuesday 19 January", [
       ("18:35", "Baker's man at No. 17 – Margaret at the door"),
       ("18:45", "Walter goes out, front door"),
       ("19:00", "Knock at No. 17. Margaret: 'Oh – it's you. Come in out of the cold.'"),
       ("19:00–19:20", "Two voices in the parlour, low"),
       ("19:30", "Back gate of No. 17 clicks shut"),
       ("20:45", "Walter at the back door, can't get in – we go in with him"),
     ])},
  {"name": "Walter Hale", "role": "Margaret's husband, insurance agent", "label": "TRAM WAYBILL",
   "quote": "I left at quarter to seven and rode the No. 5 to find this Quayle. Nobody had heard of Elmwood Gardens East – I even asked a constable. When I got home the cash box with Tuesday's collections, about £4 in silver, was empty. Victor Lane used to do my round – he knew the house.",
   "evidence": ev_table("No. 5 tram – evening timetable (same every day)", ["Stop", "Car A", "Car B", "Car C"], [
       ("Larch Road (terminus)", "18:49", "19:19", "19:49"),
       ("Holly Street", "19:05", "19:35", "20:05"),
       ("Belmont Road", "19:20", "19:50", "20:20"),
     ], mono_cols=(1, 2, 3), note="Conductor, Car A, Tue 19 Jan: 'Mr Hale rode with me from Larch Road; at Belmont Road he asked me for Elmwood Gardens East.' The No. 5 runs Larch Road – Holly Street – Belmont Road only; it does not pass Park Lane.")},
 ],
 "solution": {"killer": "Victor Lane",
   "motive": "Victor, sacked from the insurance company and short of money, knew Walter's habits and that Tuesday's collections sat in the cash box (clues 4 and 6).",
   "proof": ["The 'Quayle' call came from Box 14 at 19:15 on Monday – a caller who had to ask for the Grand Café's number, which a regular club member like Walter would know (clue 2).",
             "Box 14 is at the Larch Road tram stop. The next No. 5 left Larch Road at 19:19 and reached Holly Street at 19:35 (clue 6) – exactly when Victor arrived at Lily's 'straight off the No. 5' (clue 4). Park Lane isn't even on that route, so his story of coming from his lodgings is false (clues 3 and 6).",
             "On Tuesday Victor sat out rubber 2 at the Brennans' in Ash Grove, from 18:40 to 19:50 (clue 3). In that gap, at 19:00, someone Margaret knew was let into No. 17, and the back gate clicked at 19:30 (clue 5).",
             "At 20:55 Victor paid Lily back £3 in silver coins (clue 4) – the cash box had held about £4 in silver (clue 6)."],
   "cleared": ["<b>Walter</b> looks suspicious – a made-up address, a busy search, the empty cash box – but he left at 18:45 and was on the No. 5 tram from Larch Road all the way to Belmont Road (clue 6), while Margaret was still talking to her visitor from 19:00 to 19:20 (clue 5).",
               "<b>Lily</b> lied that Victor was with her from seven on Monday – to protect him; her own diary says 19:35 (clue 4).",
               "<b>Samuel</b>, <b>Miss Kerr</b> and <b>Mrs Johns</b> only report what they heard."]},
 "true_story": {
   "question": "Bonus: this case is based on a real crime. Which one?",
   "options": [
     "The Wallace case – Liverpool, 1931",
     "The Quayle telephone murder – Douglas, 1929",
     "The Sheffield chess-club killing – 1934",
     "The Brighton exchange case – 1927",
     "The Leeds tram murder – 1922",
     "The Glasgow Gardens mystery – 1930",
   ],
   "answer": 0,
   "text": "On Monday 19 January 1931 a caller giving the name 'R. M. Qualtrough' left a message at the Liverpool Central Chess Club, which met at the City Café, for insurance agent William Herbert Wallace: call at 25 Menlove Gardens East at 7.30 the next evening. "
           "There were Menlove Gardens North, South and West – but no East. While Wallace searched for it, asking several people including a policeman, his wife Julia was killed at their home in Wolverton Street, Anfield. "
           "The call was traced to a call box about 400 yards from the Wallaces' house, although the club captain who took it was sure the voice was not Wallace's. "
           "Wallace was convicted on circumstantial evidence, but the appeal court quashed the conviction in 1931 – the first time a murder conviction was overturned because the verdict could not be supported by the evidence. "
           "Police also looked at a former colleague who knew the house and Wallace's collection days, but he appeared to have an alibi and was never charged. The case has never been solved. The other five cases in the list are invented.",
   "parallels": [
     ["Walter Hale, insurance agent and chess player", "William Herbert Wallace, insurance agent and keen chess player"],
     ["'R. M. Quayle' phones the Grand Café chess club", "'R. M. Qualtrough' phoned the Liverpool Central Chess Club at the City Café"],
     ["Samuel Bates, the captain, takes the message", "Club captain Samuel Beattie took the message"],
     ["25 Elmwood Gardens East – a street that doesn't exist", "25 Menlove Gardens East – there were North, South and West, but no East"],
     ["The call came from a box 400 yards from 17 Larch Road", "The call was traced to a box about 400 yards from the Wallaces' home"],
     ["Walter asks a constable the way", "Wallace asked several people, including a policeman, for directions"],
     ["The neighbours, the Johnses, go in with Walter at 20:45", "Wallace came home at about 8.45 pm, and neighbours John and Florence Johnston were with him"],
     ["Victor Lane, a former colleague who knew the house", "Police investigated a former colleague who knew the house and the collection days"],
   ],
   "changed": "Changed for the game: names, the city (Kingsmere) and the year (1932). The solution is invented – in real life nobody was ever convicted, and the former colleague was never charged. The bridge scorecard, the diary, the tram times and the exchange log are invented clues.",
   "sources": [
     ["R v Wallace – Wikipedia", "https://en.wikipedia.org/wiki/R_v_Wallace"],
     ["William Herbert Wallace – Wikipedia", "https://en.wikipedia.org/wiki/William_Herbert_Wallace"],
     ["Chess and the Wallace Murder Case – Edward Winter, Chess Notes", "https://www.chesshistory.com/winter/extra/wallace.html"],
     ["The 'impossible' 1930s murder that still fascinates crime writers – Mental Floss", "https://www.mentalfloss.com/article/551903/impossible-1930s-murder-still-fascinates-crime-writers"],
   ],
 },
}

# ---------------------------------------------------------------- THE BULLION BOAT TRAIN (L2) – Great Gold Robbery 1855
gold = {
 "slug": "the-bullion-boat-train", "level": 2, "crime": "THEFT", "who": "thief", "added": ADDED,
 "caseno": "CASE NO. 1858", "title_html": "THE BULLION<br>BOAT TRAIN", "title_plain": "The Bullion Boat Train",
 "teaser": "Three boxes of gold leave on the night boat train. In Ostend they are opened – full of lead shot. Where did the gold turn to lead? Based on a true story.",
 "intro": "<b>June 1858.</b> Three sealed boxes of gold travelled in the iron safe of the guard's van on the night boat train from Kingsbridge to Seahaven harbour, then by steamer to Ostend. "
          "The safe needs two keys – one is kept in Kingsbridge, the other in Seahaven. When the boxes were opened in Ostend, the gold was gone and the boxes were full of <b>lead shot</b>. "
          "The railway blames the steamer, the steamer blames the railway. Somebody on the railway helped. Based on a true story. " + STD,
 "clues": [
  {"name": "Mr Charles Rees", "role": "Clerk, Ashby & Co. bullion merchants", "label": "LOADING CERTIFICATE",
   "quote": "I watched every box sealed with our own seal and weighed at Kingsbridge in front of the railway's men. They went into the safe in the guard's van, and the safe was locked with both keys.",
   "evidence": ev_table("Kingsbridge goods office – bullion weighed 15 June 1858, 19:40", ["Box", "Sender", "Contents", "Weight"], [
       ("A", "Ashby & Co.", "Gold bars", "200 lb"),
       ("B", "Bell & Sons", "Gold coin", "150 lb"),
       ("C", "Spencer Bros.", "Gold coin", "150 lb"),
       ("Total", "", "", "500 lb"),
     ], mono_cols=(3,))},
  {"name": "Monsieur Henri Dubois", "role": "Purser of the Ostend steamer", "label": "OSTEND WEIGHING",
   "quote": "When we opened the boxes in Ostend – lead shot! But the seals looked perfect, and the total weight was exactly right. The gold must have been stolen before it ever reached my ship.",
   "evidence": ev_table("Ostend customs – weighed 16 June, 08:10", ["Box", "Weight", "Opened – found"], [
       ("A", "160 lb", "Lead shot, a few gold bars"),
       ("B", "168 lb", "Lead shot, some coin"),
       ("C", "172 lb", "Lead shot, some coin"),
       ("Total", "500 lb", ""),
     ], mono_cols=(1,))},
  {"name": "Mr George Pike", "role": "Harbour master, Seahaven", "label": "HARBOUR WEIGH-BRIDGE",
   "quote": "Every bullion box is weighed again on my harbour scales before it goes aboard the steamer. The steamer sailed at 23:30 with the boxes locked in its strongroom.",
   "evidence": ev_table("Seahaven harbour – weigh-bridge book, 15 June", ["Time", "Item", "Weight"], [
       ("22:55", "Mail bags (9)", "312 lb"),
       ("23:05", "Bullion box A", "160 lb"),
       ("23:06", "Bullion box B", "168 lb"),
       ("23:07", "Bullion box C", "172 lb"),
       ("23:15", "Passengers' trunks (14)", "1,120 lb"),
     ], mono_cols=(0, 2))},
  {"name": "Mr William Hester", "role": "Roster clerk, Kingsbridge office", "label": "DUTY ROSTER",
   "quote": "Yes, I write the letters to the lock-makers about the safe keys – that's my job. I was at my desk in Kingsbridge all night; the night office book shows it. Changing guards on the roster is routine.",
   "evidence": ev_table("Guards' roster – week of 14 June 1858", ["Date", "Train", "Guard", "Note"], [
       ("14 June", "Night boat train", "J. Moss", "–"),
       ("15 June", "Night boat train", "T. Bell", "Swapped with J. Moss – asked by T. Bell"),
       ("15 June", "Day mail", "J. Moss", "Swapped – see above"),
       ("15 June", "Night office", "W. Hester", "On desk 20:00–06:00 (signed in/out)"),
     ], mono_cols=(0,))},
  {"name": "Sam Rudd", "role": "Porter, Kingsbridge", "label": "PORTER'S NOTE",
   "quote": "I loaded the van that night. Mr Bell had me put two carpet bags in with him – heavy as anvils. I said, 'What've you got in there, Tom – cannonballs?' He just laughed.",
   "evidence": ev_note("SAM'S NOTE", [
       "15 June, 20:25 – night boat train.",
       "Guard's van: 9 mail bags, 3 boxes to the safe.",
       "2 carpet bags for Mr Bell – into the van.",
       "Each about 40 lb – I had to use both hands.",
       "Van door shut 20:28."],
     "– S. Rudd")},
  {"name": "Thomas Bell", "role": "Guard of the boat train", "label": "GUARD'S JOURNAL",
   "quote": "Company rule: nobody rides in my van, and nothing goes in but the mail. I never even asked for that train – I was just put on the roster. The gold was stolen in Ostend, mark my words.",
   "evidence": ev_table("Guard's journal – night boat train, 15 June", ["Time", "Station", "Entry"], [
       ("20:30", "Kingsbridge", "Depart. Safe locked, van locked"),
       ("21:20", "Redford", "2 mail bags off"),
       ("21:52", "Ashcombe", "Water for engine"),
       ("22:40", "Seahaven Town", "1 mail bag off"),
       ("22:50", "Seahaven Harbour", "Arrive. Boxes to the weigh-bridge"),
     ], mono_cols=(0,))},
 ],
 "solution": {"killer": "Thomas Bell",
   "motive": "Bell let an accomplice swap the gold for lead shot inside his van on the way to the coast, and took his share (clues 4, 5 and 6).",
   "proof": ["The total weight never changed – 500 lb in Kingsbridge, 500 lb in Ostend – but the boxes did: A lost 40 lb, while B and C gained 18 and 22 lb (clues 1 and 2). Someone opened them and swapped gold for lead shot.",
             "The boxes already had their new weights on the harbour scales at 23:05 – before they ever went aboard the steamer (clue 3). So the swap happened on the train, between Kingsbridge and the harbour.",
             "Bell says nothing went into his van but the mail – yet the porter loaded two carpet bags of about 40 lb each for him (clue 5): the lead shot.",
             "Bell says he never asked for that train, but the roster shows he swapped onto it himself (clue 4)."],
   "cleared": ["<b>Monsieur Dubois</b> gets the blame, but the boxes were already wrong at the harbour before they reached his ship (clue 3).",
               "<b>Mr Hester</b> handles the key letters, which looks bad, but he was signed in at the Kingsbridge night office from 20:00 to 06:00 while the swap happened on the moving train (clue 4).",
               "<b>Mr Rees</b>, <b>Mr Pike</b> and <b>Sam</b> only report what they weighed and loaded."]},
 "true_story": {
   "question": "Bonus: this case is based on a real crime. Which one?",
   "options": [
     "The Great Gold Robbery – England, 1855",
     "The Ostend Bullion Affair – 1862",
     "The Night Mail Sovereign Theft – Scotland, 1849",
     "The Calais Strongroom Robbery – 1871",
     "The Lead-Box Swindle – Liverpool, 1866",
     "The Dover Harbour Gold Plot – 1840",
   ],
   "answer": 0,
   "text": "On the night of 15 May 1855 a shipment of gold travelling from London to Paris was stolen from the guard's van of a South Eastern Railway boat train between London Bridge and Folkestone. "
           "The boxes sat in Chubb 'railway safes' that needed two keys, held separately in London and Folkestone. The thieves – the career criminal Edward Agar, the former railway employee William Pierce, the railway clerk William Tester and the guard James Burgess – had copied the keys from wax impressions. "
           "On the train Agar opened the boxes, swapped the gold for lead shot and resealed them. About 224 lb of gold, worth £12,000, was taken. "
           "The theft was only discovered in Paris, after the weights at Boulogne no longer matched those in London. The case was cracked in 1856, when Agar's partner Fanny Kay and then Agar himself told what they knew. Pierce got two years' hard labour; Tester and Burgess were sentenced to 14 years' transportation. "
           "The other five cases in the list are invented.",
   "parallels": [
     ["The night boat train from Kingsbridge to Seahaven harbour", "The South Eastern Railway boat train from London Bridge to Folkestone, for Paris"],
     ["An iron safe that needs two keys, kept in Kingsbridge and Seahaven", "Chubb railway safes with two keys, one held in London and one in Folkestone"],
     ["Gold swapped for lead shot inside the guard's van", "Agar swapped the gold for lead shot on the moving train"],
     ["Box A 40 lb lighter, boxes B and C heavier", "At Boulogne the Abell & Co. box was 40 lb lighter, while the other two weighed more"],
     ["The theft is discovered in Ostend", "The theft was discovered when the boxes were opened in Paris"],
     ["Thomas Bell, the guard who asked for the train", "James Burgess, the guard who was on duty for the robbery"],
     ["William Hester, the clerk who writes about the keys", "William Tester, the clerk who smuggled out the new keys and altered the rosters"],
   ],
   "changed": "Changed for the game: names, places and the year (1858). In real life four men did it together – here only the guard is the 'inside man', and the clerk is innocent. The carpet-bag note and the journals are invented clues.",
   "sources": [
     ["Great Gold Robbery – Wikipedia", "https://en.wikipedia.org/wiki/Great_Gold_Robbery"],
     ["Bullion box containing lead shot – Science Museum Group", "https://collection.sciencemuseumgroup.org.uk/objects/co224559/bullion-box-containing-lead-shot"],
     ["Turning gold to lead: the first Great Train Robbery – National Railway Museum", "https://blog.railwaymuseum.org.uk/turning-gold-to-lead-the-first-great-train-robbery"],
     ["The Great Gold Robbery of 1855 – Historic UK", "https://www.historic-uk.com/HistoryUK/HistoryofBritain/Great-Gold-Robbery-1855"],
   ],
 },
}

# ---------------------------------------------------------------- THE EMPTY FRAME AT THE GRAND MUSÉE (L1) – Mona Lisa 1911
portrait = {
 "slug": "the-lady-who-left-the-museum", "level": 1, "crime": "THEFT", "who": "thief", "added": ADDED,
 "caseno": "CASE NO. 1912", "title_html": "THE LADY WHO<br>LEFT THE MUSEUM", "title_plain": "The Lady Who Left the Museum",
 "teaser": "On a Monday, when the museum is closed, the most famous painting in the city vanishes. Only an empty frame is left behind. Based on a true story.",
 "intro": "<b>Valmont, August 1912.</b> The Grand Musée is closed on Mondays – only staff in white work smocks are inside. On Tuesday morning a painter came to copy "
          "<b>'The Lady of the Lilies'</b> and found four bare hooks on the wall. The empty frame and its glass case turned up on a back staircase. Based on a true story. " + STD,
 "clues": [
  {"name": "Louis Bérard", "role": "Painter who copies the masterpieces", "label": "VISITORS' BOOK",
   "quote": "I came on Tuesday to paint my copy. Four iron hooks – and nothing on them! The guards said she must be at the photographer's. She wasn't.",
   "evidence": ev_table("Grand Musée – visitors' book", ["Day", "Time", "Name", "Purpose"], [
       ("Sat", "10:00", "L. Bérard", "Copying – Salon Carré"),
       ("Mon", "–", "CLOSED", "Staff and workmen only"),
       ("Tue", "09:05", "L. Bérard", "Copying – Salon Carré"),
       ("Tue", "09:40", "L. Bérard", "Reports painting missing"),
     ], mono_cols=(1,))},
  {"name": "Auguste Martin", "role": "Head guard", "label": "POLICE REPORT",
   "quote": "On Mondays dozens of workmen come and go in white smocks – nobody looks twice at a smock. The thief left the frame and the glass case on the service stair, and a thumbprint on the glass.",
   "evidence": ev_rows("Police report – empty frame on the service stair", [
       ("Found", "Frame and glass case, service staircase, Tue 11:00"),
       ("Thumbprint", "One clear LEFT thumbprint on the inside of the glass"),
       ("Compared with", "Thumbprints on the museum's staff cards, past and present"),
       ("Match", "Staff card no. 81 – M. Venturi, glazier (left the museum in March)"),
     ])},
  {"name": "Paul Sorel", "role": "Museum plumber", "label": "PLUMBER'S NOTE",
   "quote": "Monday, about quarter to eight, a little fellow in a white smock was stuck at the locked door at the bottom of the service stair – the knob had been taken off. I let him out with my pliers. I thought he was one of ours.",
   "evidence": ev_note("SOREL'S NOTE FOR THE INSPECTOR", [
       "Mon 07:45 – service stair, bottom door.",
       "Man in a white smock, short (about 1.60 m),",
       "dark moustache, Italian accent.",
       "Carrying something flat under his smock.",
       "He knew his way out to the courtyard."],
     "– P. Sorel")},
  {"name": "Marco Venturi", "role": "Glazier, built the museum's glass cases", "label": "STAFF CARD",
   "quote": "I built the glass cases for the big paintings, yes – including hers. But I finished in March and I haven't set foot in the museum since. On Monday I was asleep in my room.",
   "evidence": ev_rows("Staff card no. 81", [
       ("Name", "Marco Venturi"),
       ("Trade", "Glazier – glass cases for the Salon Carré"),
       ("Height", "1.60 m"),
       ("Employed", "October 1911 – March 1912"),
       ("Address", "Room 6, 5 Rue de l'Hôpital"),
     ])},
  {"name": "Felix Ardent", "role": "Art dealer", "label": "HOTEL BILL",
   "quote": "Yes, I once offered the museum a fortune for her – and they laughed at me. But I was in Rome all week, buying for a client. Here's my hotel bill.",
   "evidence": ev_receipt([
       ("h", "HOTEL MINERVA – ROME"),
       ("hr", ""),
       ("", "Guest: M. Felix Ardent"),
       ("", "Arrived: Sat 17 August"),
       ("", "Left: Fri 23 August"),
       ("", "Room 12 – 6 nights"),
       ("hr", ""),
       ("b", "Paid in full"),
     ])},
  {"name": "Claude Morel", "role": "Museum photographer", "label": "PHOTO PERMIT",
   "quote": "I had permission to work on Monday – that's why the guards thought the painting was with me. But I was in the Egyptian wing all morning with my assistant.",
   "evidence": ev_rows("Photography permit – Monday", [
       ("Photographer", "C. Morel + assistant J. Petit"),
       ("Room", "Egyptian wing, rooms 4–6"),
       ("Time", "07:00–13:00"),
       ("Plates taken", "24 – all of statues"),
       ("Signed out", "13:05, by the head guard"),
     ])},
 ],
 "solution": {"killer": "Marco Venturi",
   "motive": "Venturi knew the painting and its glass case better than anyone – he built the case himself (clue 4).",
   "proof": ["Venturi says he hasn't set foot in the museum since March, but his left thumbprint was on the inside of the glass case found on the service stair (clue 2).",
             "On Monday at 07:45 the plumber let a short man in a white smock with something flat under it out of the service stair (clue 3) – and Venturi is exactly 1.60 m tall (clue 4)."],
   "cleared": ["<b>Felix Ardent</b> had a motive, but he was in Rome all week (clue 5). <b>Claude Morel</b> was photographing statues in the Egyptian wing with his assistant (clue 6).",
               "<b>Louis Bérard</b> only came on Saturday and Tuesday (clue 1), and <b>Auguste Martin</b> and <b>Paul Sorel</b> only report what they found and saw."]},
 "true_story": {
   "question": "Bonus: this case is based on a real crime. Which one?",
   "options": [
     "The theft of the Mona Lisa – Paris, 1911",
     "The theft of the Night Watch – Amsterdam, 1907",
     "The Uffizi Madonna theft – Florence, 1919",
     "The Prado glass-case robbery – Madrid, 1921",
     "The Vienna Belvedere portrait theft – 1909",
     "The Brussels Lily Lady affair – 1913",
   ],
   "answer": 0,
   "text": "On Monday 21 August 1911, when the Louvre was closed, the Mona Lisa was stolen. The thief was Vincenzo Peruggia, an Italian decorator who had worked at the Louvre and had even helped to make the painting's protective glass case. "
           "Dressed in the white smock that all the museum's workers wore, he took the painting out of its frame, and a plumber who thought he was a member of staff unlocked a door for him. "
           "He left a fingerprint on the discarded frame, but at the time the police filed their records under Bertillon's system and the print did not lead them to him. "
           "For more than two years the painting lay hidden in a trunk in his Paris room. In December 1913 he wrote to the Florence art dealer Alfredo Geri, who called in Giovanni Poggi, director of the Uffizi, and Peruggia was arrested. He said he wanted to return the painting to Italy. "
           "The theft made the Mona Lisa the most famous painting in the world. The other five cases in the list are invented.",
   "parallels": [
     ["'The Lady of the Lilies' at the Grand Musée", "The Mona Lisa at the Louvre"],
     ["Stolen on a Monday, when the museum is closed", "Stolen on Monday 21 August 1911, when the Louvre was closed"],
     ["Marco Venturi, the glazier who built her glass case", "Vincenzo Peruggia, who had worked at the Louvre and helped make its protective glass case"],
     ["A white work smock – 'nobody looks twice'", "Peruggia wore the white smock that all the museum's workers wore"],
     ["The plumber lets him through the locked door", "A plumber, thinking he was staff, unlocked a door for him"],
     ["The empty frame left on the service stair", "The empty frame was left behind in the museum"],
     ["A thumbprint on the glass is matched to his staff card", "He left a fingerprint, but in 1911 it did not lead police to him – in the game we let it"],
   ],
   "changed": "Changed for the game: names, the city (Valmont) and the year (1912). In real life the fingerprint did not catch the thief – it took more than two years and a letter to an art dealer. The visitors' book, permit, hotel bill and notes are invented clues.",
   "sources": [
     ["Vincenzo Peruggia – Wikipedia", "https://en.wikipedia.org/wiki/Vincenzo_Peruggia"],
     ["The heist that made the Mona Lisa famous – History.com", "https://www.history.com/news/the-heist-that-made-the-mona-lisa-famous"],
     ["The art of fingerprints – Law Gazette", "https://www.lawgazette.co.uk/analysis/art-of-fingerprints/2654.article"],
     ["The Mona Lisa is stolen from the Louvre – History Today", "https://historytoday.com/node/50732"],
   ],
 },
}

MYSTERIES = [phone, gold, portrait]
