#!/usr/bin/env python3
"""Villa Nordlys v2: more paper, more smoke, stricter proof. Idempotent (skips ids that already exist)."""
import json, pathlib
p = pathlib.Path(__file__).resolve().parents[2] / 'app/casefiles/villa-nordlys.json'
D = json.loads(p.read_text())
have = {x['id'] for e in D['docs'].values() for x in e}

def add(env, d):
    if d['id'] not in have: D['docs'][env].append(d); have.add(d['id'])
    else:
        for e in D['docs'].values():
            for i, x in enumerate(e):
                if x['id'] == d['id']: e[i] = d

add('A', {"id": "menu", "type": "list", "title": "Dinner, Saturday 17 October – menu card and the house manager's notes", "by": "Viktor Holm's copy, found in the kitchen", "lines": [
    "19:30 Jerusalem artichoke soup · 20:00 Fried plaice, brown butter · 20:45 Apple cake",
    "Wine: Chablis 2022 (6 bottles opened), port with dessert.",
    "Seating: A.V. head – right Nora, left Mara – then Elias, Emil, Liv at the foot (near the door, 'for the phone').",
    "20:50 A.V. speech: the audit report goes out Sunday 09:00. Mara left the table, came back 21:05.",
    "21:20 A.V. to Emil, loud: 'Monday the IOU goes to Elias. Monday.'",
    "21:40 Coffee in the library. Liv took A.V.'s laptop bag up to the study 21:45."]})
add('A', {"id": "viktor-list", "type": "notebook", "title": "Viktor Holm – shopping list, kitchen notice board", "lines": [
    "Saturday – Bilka Hjørring:",
    "– 63 A fuse for the inverter (!!!) – ask the electrician AGAIN",
    "– brass polish – A.V. wants the bronzes in the study done before the guests",
    "– rat bait for the cellar (NOT near the wine)",
    "– candles, matches – just in case",
    "– coffee, cream, 2 × butter, plaice for 7"]})
add('A', {"id": "taxi", "type": "invoice", "head": "RECEIPT", "title": "Receipt – Aarhus Taxa", "from": "Aarhus Taxa ApS", "addr": "Sønder Allé 9 · 8000 Aarhus C", "no": "Tur 88-21704", "date": "17.10.2026", "to": "Mara Voss", "lines": [["Aarhus C → Kystvejen 18, Løkken (15:40–18:35)", "1", "2,940.00", "2,940.00"], ["Pre-booked return: Kystvejen 18 → Aarhus, pickup 23:15", "1", "booked", "—"]], "subtotal": "DKK 2,940.00", "vat": "incl. VAT", "total": "DKK 2,940.00", "pay": "Card …3381 · Return booking cancelled by phone at 23:31"})
add('B', {"id": "pawn", "type": "invoice", "head": "PAWN TICKET", "cols": ["Item", "Qty", "Loan DKK", "Total DKK"], "title": "Pawn ticket – Aalborg Pantelånerkontor", "from": "Aalborg Pantelånerkontor", "addr": "Algade 41 · 9000 Aalborg", "no": "Pant 2026-3317", "date": "15.10.2026", "to": "Emil Voss", "lines": [["Rolex Submariner, steel, papers", "1", "38,000.00", "38,000.00"]], "subtotal": "Loan: DKK 38,000.00", "vat": "Interest 3 % per month", "total": "Redeem by 15.01.2027", "pay": "Paid out in cash"})
add('B', {"id": "halberg-draft", "type": "memo", "title": "Draft letter on Nora Vale's laptop (seized 18 Oct)", "from": "Nora Vale → Halberg Capital (draft, not sent)", "date": "Saved 17 October, 18:02", "body": [
    "Jens – if Alexander will not sell his 50 % to you, I will. My price stands until 1 November.", "After Sunday's report he will either be very reasonable or very dangerous. Either way, this house has to be sold.", "Not a word to anyone in the family."]})
add('B', {"id": "st-neighbour", "type": "statement", "who": "Jytte Kjær (Kystvejen 22, neighbour)", "time": "18 Oct, 11:00", "text": "My doorbell camera points at the road. Nobody came along the road or the beach path between nine and eleven – only the taxi that came and turned round at about half past eleven, without anyone.\nAt about half past ten I saw a light upstairs in the villa go on and off. Then all the lights went out a little later. A storm night, you know."})
add('C', {"id": "netto", "type": "invoice", "head": "RECEIPT", "title": "Receipt found in the pocket of a grey staff cardigan (seized, laundry basket)", "from": "Netto Løkken", "addr": "Søndergade 24 · 9480 Løkken", "no": "Bon 4471-0093", "date": "17.10.2026 16:12", "to": "—", "lines": [["Charger, USB, basic phones", "1", "79.00", "79.00"], ["Chewing gum", "1", "12.00", "12.00"]], "subtotal": "DKK 91.00", "vat": "incl. VAT 18.20", "total": "DKK 91.00", "pay": "Business card – NV ADVISORY APS – cardholder S. MIKKELSEN – …5506"})
add('C', {"id": "st-sara-2", "type": "statement", "who": "Sara Mikkelsen", "time": "22 Oct, 13:00", "text": "Detective: The NV Advisory card was used in Løkken at 16:12 on Saturday. Where were you?\nSara Mikkelsen: In Copenhagen. At work until five, my colleagues can tell you.\nDetective: Who has the card?\nSara Mikkelsen: ...Liv looks after the company. I signed what she asked me to sign. She said it was a way to save tax on her freelance work. I never had the card. I never had the phone either."})
add('C', {"id": "post-emil", "type": "post", "title": "@emilvoss.food – story (public), 17 October 21:58", "account": "emilvoss.food", "posted": "17 October 2026, 21:58", "caption": "Family dinners at the big house 🙃 Some people count spoons, some count IOUs. #family #sundaytomorrow", "likes": 64})
add('C', {"id": "elias-bank", "type": "memo", "title": "Email – Elias Lund to Jyske Bank (from his iPad, court order)", "from": "Elias Lund → private banking", "date": "16 October 2026, 23:40", "body": ["I will cover the overdraft in full by 1 November. A large fee is due to me from a client's estate work. Please do not contact the Bar Council."]})


A = D['accuse']; ev = {e['id'] for e in A['evidence']}
for i, t in [("e26", "Netto Løkken receipt, 16:12, paid with the NV Advisory card"), ("e27", "Mara's taxi, pre-booked return at 23:15"), ("e28", "Viktor's shopping list: the 63 A fuse"), ("e29", "Emil's pawn ticket, 15 October"), ("e30", "Nora's unsent draft to Halberg Capital"), ("e31", "Sara Mikkelsen's second statement")]:
    if i not in ev: A['evidence'].append({"id": i, "text": t})
A['pick'] = 5
A['answer']['must'] = ["e2", "e4"]
A['answer']['one_of'] = [["e5", "e6", "e7", "e19", "e20", "e21", "e22", "e26", "e31"], ["e1", "e3", "e10", "e9"]]
for i in ["e26", "e31"]:
    if i not in A['answer']['valid']: A['answer']['valid'].append(i)
D['feedback']['evidence_wrong'] = "Right person, right method – but a jury would not convict on that. Put their phone in the study at 22:30, show how they got through the door and locked it, and show why they had to."
D['hints']['proof'][-1] = "Essential: the Wi-Fi roaming log and the DHCP table with the device sheet. Then one piece of the money trail (CVR, the 22:27 text, Sara's statements, the Instagram post, the invoices, the search history, the auditor's page 3 or the Netto receipt), one piece about the door (K2 log, lock log, hall stills or the fibres) – and one more that fits."
sol = D['solution']
line = "A Netto receipt in the pocket of her grey cardigan shows the NV Advisory company card – in Sara's name – buying a charger for a basic phone in Løkken at 16:12 that afternoon, while Sara was at work in Copenhagen."
if line not in sol: sol.insert(-1, line)
I = D['interrogations']
def conf(who, d):
    if all(c['ev'] != d['ev'] for c in I[who]['confront']): I[who]['confront'].append(d)
conf('mara-voss', {"ev": "taxi", "a": "“I booked the taxi home for 23:15 before I even arrived. I always do with Alexander – I knew I'd want to leave. I cancelled it when… when they found him.”"})
conf('viktor-holm', {"ev": "viktor-list", "a": "He reddens. “Three times I asked for that fuse. Three times. Yes, I knew it would go one day. That's not the same as making it go.”"})
conf('emil-voss', {"ev": "pawn", "a": "“My watch. To pay my staff their last wages. Not everything I do is about Alexander.”", "need": "security"})
conf('nora-vale', {"ev": "halberg-draft", "a": "“A business letter, Detective. If I had wanted Alexander gone I would have bought him out, not hit him with a statue.”", "need": "security"})
conf('liv-brandt', {"ev": "netto", "a": "A very long pause. “That's not my cardigan.” Another pause. “All the staff cardigans look the same.”", "need": "phone"})
conf('elias-lund', {"ev": "elias-bank", "a": "“An overdraft is not a motive. It is Tuesday for a lawyer in Aalborg.”", "need": "phone"})
p.write_text(json.dumps(D, ensure_ascii=False, indent=1))
ids = {x['id'] for e in D['docs'].values() for x in e} | set(D['items']) | {s['id'] for s in D['statements_first']}
for s in I.values():
    for c in s['confront']: assert c['ev'] in ids, c['ev']
print('ok', p.stat().st_size)
