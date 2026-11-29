from lib import *  # evidence helpers

# Round 45 (29 Nov): pilot of the "Based on a True Story" series – historic cases only
# (all people involved long dead, no child victims, no sexual violence). Names, place and
# details are changed; the mechanics of the real case are kept. `true_story` adds a bonus
# question after the solution: which real case inspired it (1 real + 5 invented options).
STD = "Find all 6 clues, compare the statements and the evidence, and work out who did it."
ADDED = "2026-11-29"

# ---------------------------------------------------------------- THE WIRELESS MESSAGE (L2)
wireless = {
 "slug": "the-wireless-message", "level": 2, "crime": "MURDER", "who": "killer", "added": ADDED,
 "caseno": "CASE NO. 1911", "title_html": "THE WIRELESS<br>MESSAGE", "title_plain": "The Wireless Message",
 "teaser": "1911. A music-hall singer vanishes, and her husband says she sailed for America. Based on a true story – can you crack it before the ship docks?",
 "intro": "<b>Northport, July 1911.</b> Music-hall singer <b>Lily Lark</b> has not been seen since a dinner party at her home on the night of 31 January. "
          "Her husband says she sailed for New York and died there. Today the police lifted the cellar floor at 14 Larkspur Row and found her remains – "
          "with traces of a rare sleeping drug, <b>hyoscine</b>. Based on a true story. " + STD,
 "clues": [
  {"name": "Marie Duval", "role": "Singer, Lily's best friend", "label": "SHIPPING LINE REPLY",
   "quote": "Lily never went anywhere without her diamond rings, and she would never have sailed without saying goodbye. So I wrote to the shipping line myself.",
   "evidence": ev_rows("Northport & Atlantic Line – letter of 14 March 1911", [
       ("To", "Miss M. Duval, Music Hall Ladies' Guild"),
       ("Sailings checked", "All ships Northport–New York, 1 to 14 February 1911"),
       ("Passenger lists", "Saloon, second and steerage class"),
       ("Result", "No passenger named Pell, Lark or Varga on any sailing"),
       ("Boat train", "The 08:00 boat train runs on sailing days only: 3 and 10 February"),
     ], "Yours faithfully, H. Booth, Passenger Office")},
  {"name": "Dr Arthur Pell", "role": "Lily's husband, sells patent medicines", "label": "PAWNBROKER'S TICKET",
   "quote": "On the morning of 1 February I carried Lily's trunk to the cab myself, and she caught the 08:00 boat train for the New York ship. In March a cable came – she had died of pneumonia over there.",
   "evidence": ev_receipt([
       ("h", "J. ABRAHAMS – PAWNBROKER"),
       ("s", "Dock Street, Northport"),
       ("hr", ""),
       ("", "Date: 2 February 1911"),
       ("", "Pledged by: Dr A. Pell, 14 Larkspur Row"),
       ("", "2 diamond rings (ladies')"),
       ("", "1 pair pearl earrings"),
       ("hr", ""),
       ("b", "Advanced: £80"),
     ])},
  {"name": "Edith Marsh", "role": "Arthur's secretary", "label": "LANDLADY'S NOTE",
   "quote": "Arthur told me Lily had left him for America. He gave me her star brooch – he said she'd left it behind. I took a letter to the Guild for him, and in March I moved into Larkspur Row. The night of the dinner I was at my lodgings.",
   "evidence": ev_note("MRS JACKSON, LANDLADY", [
       "31 January – Miss Marsh in all evening.",
       "Cards with me in the parlour till half past twelve.",
       "I bolted the front door at 23:00 – the only key is mine.",
       "Unbolted it at 07:30 for the milk.",
       "Miss Marsh went out to work at 08:15."],
     "– Ada Jackson")},
  {"name": "Mr Lewis Hart", "role": "Chemist", "label": "POISONS REGISTER",
   "quote": "Every sale of poison is signed for in my register – the law says so. Dr Pell bought from me often, for his remedies.",
   "evidence": ev_table("Hart's Pharmacy – poisons register, January 1911", ["Date", "Poison", "Buyer", "Reason given"], [
       ("09 Jan", "Laudanum, 1 oz", "Mrs R. Cole", "Toothache"),
       ("12 Jan", "Arsenic weed-killer", "Mr C. Mills", "Rats at lodgings"),
       ("19 Jan", "Hyoscine, 5 grains", "Dr A. Pell", "Homeopathic remedies"),
       ("23 Jan", "Strychnine, 1 tin", "Mr T. Barr", "Moles"),
     ], mono_cols=(0,))},
  {"name": "Conrad Mills", "role": "Comic singer, a former lodger", "label": "TOUR BILL",
   "quote": "Yes – Lily and I were very fond of each other once, and Arthur knew it. I moved out two years ago. The weed-killer was for the rats at my lodgings.",
   "evidence": ev_table("Variety tour – 'Conrad Mills, the Singing Comic'", ["Dates", "Theatre", "Shows"], [
       ("23–28 Jan", "Empire, Glasgow", "Twice nightly"),
       ("30 Jan–4 Feb", "Palace, Aberdeen", "Twice nightly, 18:30 and 21:00"),
       ("6–11 Feb", "Royal, Dundee", "Twice nightly"),
     ], note="Aberdeen is 14 hours from Northport by train. Mills appeared on 31 Jan and 1 Feb – the theatre's pay book is signed.")},
  {"name": "Captain James Harlow", "role": "Master of the SS Margarethe", "label": "WIRELESS MESSAGE",
   "quote": "Two of my passengers, 'Mr Robinson and son', kept holding hands like sweethearts. The boy's trousers were pinned up at the back. I had seen the newspapers, so I used our new wireless.",
   "evidence": ev_rows("Marconi wireless – sent from SS Margarethe, 22 July 1911", [
       ("To", "Northport Police, via the shipping line"),
       ("Message", "Strong suspicion that the wanted Dr Pell and his companion are aboard."),
       ("Details", "Moustache shaved off, beard growing. Companion dressed as a boy."),
       ("Booked as", "'Mr John Robinson and son', saloon cabin 5"),
       ("Ship due", "Halifax, Canada – 31 July"),
     ])},
 ],
 "solution": {"killer": "Dr Arthur Pell",
   "motive": "Arthur wanted to be free of Lily and start a new life with Edith – and Lily's jewels paid for it (clues 2 and 3).",
   "proof": ["Lily was poisoned with hyoscine, and the only hyoscine sold that month went to Dr Pell, twelve days before she vanished (clue 4).",
             "Arthur says Lily caught the 08:00 boat train on 1 February – but that train only runs on sailing days, and no Lily Pell, Lark or Varga sailed for New York at all (clue 1).",
             "The day after she 'left', Arthur pawned her diamond rings – the rings Lily never travelled without (clues 1 and 2).",
             "When the police closed in, Arthur fled under a false name, shaved and in disguise (clue 6)."],
   "cleared": ["<b>Edith</b> looks suspicious – she wore Lily's brooch and carried the letter – but she was locked in at her lodgings all night on 31 January (clue 3). Arthur gave her the brooch and the letter.",
               "<b>Conrad</b> had a motive and bought poison, but his was arsenic, not hyoscine (clue 4), and he was on stage in Aberdeen on 31 January and 1 February (clue 5).",
               "<b>Marie</b>, <b>Mr Hart</b> and <b>Captain Harlow</b> only report what they found."]},
 "true_story": {
   "question": "Bonus: this case is based on a real crime. Which one?",
   "options": [
     "The Crippen case – London, 1910",
     "The Hamburg cellar case – 1912",
     "The Lady Ashcombe affair – Bath, 1897",
     "The Montreal music-hall poisoning – 1908",
     "The Dundee pier murder – 1923",
     "The Lighthouse Keeper's Wife – Cornwall, 1904",
   ],
   "answer": 0,
   "text": "In early 1910 the music-hall singer Cora Crippen (stage name Belle Elmore) vanished from her home in north London. "
           "Her husband, the American homeopath Dr Hawley Harvey Crippen, said she had gone to America and died there, while his secretary Ethel Le Neve moved in and wore Cora's jewellery. "
           "Cora's friends went to Scotland Yard. After a visit from Inspector Walter Dew, Crippen fled – and remains were found under the cellar floor, with traces of hyoscine, a drug he had bought weeks before. "
           "Crippen and Le Neve, dressed as a boy, sailed for Canada on the SS Montrose, but Captain Henry Kendall recognised them and sent a wireless message – the first time wireless helped to catch a suspect. "
           "Crippen was hanged in November 1910; Le Neve was acquitted. The other five cases in the list are invented.",
   "parallels": [
     ["Lily Lark, music-hall singer", "Cora Crippen, music-hall singer known as Belle Elmore"],
     ["Dr Arthur Pell, sells patent medicines", "Dr Hawley Harvey Crippen, homeopath and patent-medicine salesman"],
     ["Edith Marsh, his secretary, wears Lily's star brooch", "Ethel Le Neve, his typist, wore Cora's jewellery – her friends recognised a diamond brooch"],
     ["'She sailed for New York and died there'", "Crippen said Cora had gone to America and later died there"],
     ["Marie Duval, Lily's friend, starts asking questions", "Cora's music-hall friends took their suspicions to Scotland Yard"],
     ["Conrad Mills, a former lodger who was close to Lily", "Cora had had an affair with one of the couple's lodgers"],
     ["Hyoscine bought on 19 January", "Crippen bought hyoscine on 19 January 1910"],
     ["Remains under the cellar floor", "Remains found under the cellar floor at 39 Hilldrop Crescent, London"],
     ["'Mr Robinson and son' holding hands aboard the SS Margarethe", "Crippen and Le Neve, disguised as father and son, aboard the SS Montrose"],
     ["Captain Harlow's wireless message", "Captain Henry Kendall's wireless message – the first arrest helped by wireless"],
   ],
   "changed": "Changed for the game: names, the city (Northport) and the year (1911). The pawnbroker's ticket, the shipping-line letter, the boat train and the chemist's other customers are invented clues.",
   "sources": [
     ["Hawley Harvey Crippen – Wikipedia", "https://en.wikipedia.org/wiki/Hawley_Harvey_Crippen"],
     ["Henry Kendall and the capture of Dr Crippen – Royal Museums Greenwich", "https://rmg.co.uk/stories/blog/library-archive/henry-kendalls-extra-masters-certificate-capture-dr-crippen"],
     ["The Execution of Dr Crippen – History Today", "https://www.historytoday.com/archive/execution-dr-crippen"],
     ["Secrets of the Dead: Hawley Crippen – PBS", "https://www.pbs.org/wnet/secrets/hawley-crippen/199/"],
   ],
 },
}

MYSTERIES = [wireless]
